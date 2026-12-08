<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Libraries\HtmlSanitizer;
use App\Libraries\Slugger;
use App\Libraries\Uploader;
use App\Models\RecruitmentApplicationModel;
use App\Models\RecruitmentPeriodModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use ErrorException;

class RecruitmentController extends BaseController
{
    private const PERIOD_STATUSES = [
        'draft'     => 'Draf',
        'published' => 'Terbit',
        'closed'    => 'Ditutup',
    ];

    private const APPLICATION_STATUSES = [
        'pending'         => 'Menunggu ditinjau',
        'document_review' => 'Seleksi berkas',
        'interview'       => 'Wawancara',
        'accepted'        => 'Diterima',
        'rejected'        => 'Tidak diterima',
    ];

    private function periods(): RecruitmentPeriodModel
    {
        return model(RecruitmentPeriodModel::class);
    }

    public function index()
    {
        $model = $this->periods();
        $applicationCounts = [];
        $db = db_connect();
        if ($db->tableExists('recruitment_applications')) {
            foreach ($db->table('recruitment_applications')
                ->select('period_id, COUNT(*) AS application_count')
                ->groupBy('period_id')
                ->get()
                ->getResultArray() as $row) {
                $applicationCounts[(int) $row['period_id']] = (int) $row['application_count'];
            }
        }

        return view('backend/recruitment/index', [
            'title'    => 'Rekrutmen Anggota',
            'periods'  => $model->orderBy('start_date', 'DESC')->findAll(),
            'statuses' => self::PERIOD_STATUSES,
            'applicationCounts' => $applicationCounts,
        ]);
    }

    public function applications(int $periodId)
    {
        $period = $this->periods()->find($periodId);
        if ($period === null) {
            throw new PageNotFoundException('Periode rekrutmen tidak ditemukan.');
        }

        $status = (string) $this->request->getGet('status');
        $keyword = trim((string) $this->request->getGet('q'));
        $applications = model(RecruitmentApplicationModel::class)->where('period_id', $periodId);
        if (array_key_exists($status, self::APPLICATION_STATUSES)) {
            $applications->where('status', $status);
        }
        if ($keyword !== '') {
            $applications->groupStart()
                ->like('name', $keyword)
                ->orLike('nim', $keyword)
                ->orLike('email', $keyword)
                ->groupEnd();
        }

        return view('backend/recruitment/applications', [
            'title'        => 'Pelamar - ' . $period['title'],
            'period'       => $period,
            'applications' => $applications->orderBy('created_at', 'DESC')->findAll(),
            'statuses'     => self::APPLICATION_STATUSES,
            'filterStatus' => $status,
            'keyword'      => $keyword,
        ]);
    }

    public function printApplications(int $periodId)
    {
        $period = $this->periods()->find($periodId);
        if ($period === null) {
            throw new PageNotFoundException('Periode rekrutmen tidak ditemukan.');
        }

        $applications = model(RecruitmentApplicationModel::class)
            ->where('period_id', $periodId)
            ->orderBy('created_at', 'ASC')
            ->findAll();

        return view('backend/recruitment/print-applications', [
            'period'       => $period,
            'applications' => $applications,
            'statuses'     => self::APPLICATION_STATUSES,
        ]);
    }

    public function application(int $periodId, int $applicationId)
    {
        $period = $this->periods()->find($periodId);
        $application = model(RecruitmentApplicationModel::class)
            ->where('period_id', $periodId)
            ->find($applicationId);
        if ($period === null || $application === null) {
            throw new PageNotFoundException('Detail pelamar tidak ditemukan.');
        }

        $query = [];
        $keyword = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status');
        if ($keyword !== '') {
            $query['q'] = $keyword;
        }
        if (array_key_exists($status, self::APPLICATION_STATUSES)) {
            $query['status'] = $status;
        }

        $returnUrl = site_url('admin/rekrutmen/' . $periodId . '/pelamar');
        if ($query !== []) {
            $returnUrl .= '?' . http_build_query($query);
        }

        return view('backend/recruitment/application', [
            'title'       => 'Detail Pelamar - ' . $application['name'],
            'period'      => $period,
            'application' => $application,
            'statuses'    => self::APPLICATION_STATUSES,
            'returnUrl'   => $returnUrl,
        ]);
    }

    public function updateApplicationStatus(int $periodId, int $applicationId)
    {
        $detailUrl = site_url('admin/rekrutmen/' . $periodId . '/pelamar/' . $applicationId);
        $status = (string) $this->request->getPost('status');
        if (! array_key_exists($status, self::APPLICATION_STATUSES)) {
            return redirect()->to($detailUrl)->with('error', 'Status pelamar tidak valid.');
        }

        $model = model(RecruitmentApplicationModel::class);
        $application = $model->where('period_id', $periodId)->find($applicationId);
        if ($application === null) {
            throw new PageNotFoundException('Lamaran tidak ditemukan.');
        }

        if (! $model->update($applicationId, ['status' => $status])) {
            log_message('error', 'Failed to update recruitment application status for application {id}.', ['id' => $applicationId]);
            return redirect()->to($detailUrl)->with('error', 'Status pelamar belum dapat diperbarui. Silakan coba lagi.');
        }

        return redirect()->to($detailUrl)->with('message', 'Status pelamar berhasil diperbarui.');
    }

    public function deleteApplication(int $periodId, int $applicationId)
    {
        $model = model(RecruitmentApplicationModel::class);
        $application = $model->where('period_id', $periodId)->find($applicationId);
        if ($application === null) {
            throw new PageNotFoundException('Pelamar tidak ditemukan.');
        }

        $listUrl = site_url('admin/rekrutmen/' . $periodId . '/pelamar');
        $query = [];
        $keyword = trim((string) $this->request->getGet('q'));
        $status = (string) $this->request->getGet('status');
        if ($keyword !== '') {
            $query['q'] = $keyword;
        }
        if (array_key_exists($status, self::APPLICATION_STATUSES)) {
            $query['status'] = $status;
        }
        if ($query !== []) {
            $listUrl .= '?' . http_build_query($query);
        }

        if (! $model->delete($applicationId)) {
            log_message('error', 'Failed to delete recruitment application {id}.', ['id' => $applicationId]);

            return redirect()->to($listUrl)->with('error', 'Data pelamar belum dapat dihapus. Silakan coba lagi.');
        }

        $filesRemoved = true;
        foreach (['cv', 'ktm'] as $field) {
            if (empty($application[$field])) {
                continue;
            }

            $path = $this->recruitmentDocumentPath((string) $application[$field], $applicationId);
            if ($path === null) {
                continue;
            }
            if ($path === false) {
                $filesRemoved = false;
                continue;
            }

            $fileRemoved = true;
            try {
                if (! unlink($path)) {
                    $fileRemoved = false;
                }
            } catch (ErrorException) {
                $fileRemoved = false;
            }

            if (! $fileRemoved) {
                $filesRemoved = false;
                log_message('error', 'Failed to remove recruitment document for application {id} ({field}).', [
                    'id'    => $applicationId,
                    'field' => $field,
                ]);
            }
        }

        if (! $filesRemoved) {
            return redirect()->to($listUrl)->with('warning', 'Data pelamar sudah dihapus, tetapi berkas CV atau KTM tidak dapat dihapus otomatis.');
        }

        return redirect()->to($listUrl)->with('message', 'Data pelamar berhasil dihapus.');
    }

    public function downloadCv(int $periodId, int $applicationId)
    {
        return $this->downloadRecruitmentDocument($periodId, $applicationId, 'cv');
    }

    public function downloadKtm(int $periodId, int $applicationId)
    {
        return $this->downloadRecruitmentDocument($periodId, $applicationId, 'ktm');
    }

    private function downloadRecruitmentDocument(int $periodId, int $applicationId, string $field)
    {
        $application = model(RecruitmentApplicationModel::class)
            ->where('period_id', $periodId)
            ->find($applicationId);
        if ($application === null || empty($application[$field])) {
            throw new PageNotFoundException('Dokumen tidak ditemukan.');
        }

        $path = $this->recruitmentDocumentPath((string) $application[$field], $applicationId);
        if (! is_string($path)) {
            throw new PageNotFoundException('Dokumen tidak ditemukan.');
        }

        return $this->response->download($path, null);
    }

    private function recruitmentDocumentPath(string $relativePath, int $applicationId): string|false|null
    {
        if (! str_starts_with($relativePath, 'uploads/recruitment/')) {
            log_message('warning', 'Skipped invalid recruitment document path for application {id}.', ['id' => $applicationId]);

            return false;
        }

        $expectedDirectory = realpath(rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'recruitment');
        if ($expectedDirectory === false) {
            return null;
        }

        $path = realpath($expectedDirectory . DIRECTORY_SEPARATOR . basename($relativePath));
        if ($path === false) {
            return null;
        }
        if (dirname($path) !== $expectedDirectory || ! is_file($path)) {
            log_message('warning', 'Skipped unsafe recruitment document path for application {id}.', ['id' => $applicationId]);

            return false;
        }

        return $path;
    }

    public function create()
    {
        return view('backend/recruitment/form', [
            'title'  => 'Tambah Periode Rekrutmen',
            'period' => null,
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $start = (string) $this->request->getPost('start_date');
        $end   = (string) $this->request->getPost('end_date');
        if (strtotime($end) < strtotime($start)) {
            return redirect()->back()->withInput()->with('error', 'Tanggal selesai tidak boleh sebelum tanggal mulai.');
        }

        $model = $this->periods();
        $title = trim((string) $this->request->getPost('title'));

        $model->insert([
            'title'        => $title,
            'slug'         => Slugger::unique($model, $title),
            'description'  => HtmlSanitizer::clean((string) $this->request->getPost('description')),
            'requirements' => null,
            'start_date'   => $start,
            'end_date'     => $end,
            'quota'        => $this->request->getPost('quota') !== '' ? (int) $this->request->getPost('quota') : null,
            'status'       => (string) $this->request->getPost('status'),
            'created_by'   => (int) session('user_id'),
        ]);

        return redirect()->to(site_url('admin/rekrutmen'))->with('message', 'Periode rekrutmen berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $period = $this->periods()->find($id);
        if ($period === null) {
            throw new PageNotFoundException('Periode rekrutmen tidak ditemukan.');
        }

        return view('backend/recruitment/form', [
            'title'  => 'Edit Periode Rekrutmen',
            'period' => $period,
        ]);
    }

    public function update(int $id)
    {
        $model  = $this->periods();
        $period = $model->find($id);
        if ($period === null) {
            throw new PageNotFoundException('Periode rekrutmen tidak ditemukan.');
        }

        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $start = (string) $this->request->getPost('start_date');
        $end   = (string) $this->request->getPost('end_date');
        if (strtotime($end) < strtotime($start)) {
            return redirect()->back()->withInput()->with('error', 'Tanggal selesai tidak boleh sebelum tanggal mulai.');
        }

        $title = trim((string) $this->request->getPost('title'));

        $model->update($id, [
            'title'        => $title,
            'slug'         => $period['title'] === $title ? $period['slug'] : Slugger::unique($model, $title, $id),
            'description'  => HtmlSanitizer::clean((string) $this->request->getPost('description')),
            'requirements' => null,
            'start_date'   => $start,
            'end_date'     => $end,
            'quota'        => $this->request->getPost('quota') !== '' ? (int) $this->request->getPost('quota') : null,
            'status'       => (string) $this->request->getPost('status'),
        ]);

        return redirect()->to(site_url('admin/rekrutmen'))->with('message', 'Periode rekrutmen berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = $this->periods();
        if ($model->find($id) === null) {
            return redirect()->to(site_url('admin/rekrutmen'))->with('error', 'Periode rekrutmen tidak ditemukan.');
        }

        $model->delete($id);

        return redirect()->to(site_url('admin/rekrutmen'))->with('message', 'Periode rekrutmen berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title'      => 'required|max_length[200]',
            'start_date' => 'required|valid_date[Y-m-d]',
            'end_date'   => 'required|valid_date[Y-m-d]',
            'quota'      => 'permit_empty|is_natural_no_zero',
            'status'     => 'required|in_list[draft,published,closed]',
        ];
    }

    private function messages(): array
    {
        return [
            'title'      => ['required' => 'Judul periode wajib diisi.', 'max_length' => 'Judul maksimal 200 karakter.'],
            'start_date' => ['required' => 'Tanggal mulai wajib diisi.', 'valid_date' => 'Tanggal mulai tidak valid.'],
            'end_date'   => ['required' => 'Tanggal selesai wajib diisi.', 'valid_date' => 'Tanggal selesai tidak valid.'],
            'quota'      => ['is_natural_no_zero' => 'Kuota harus berupa angka lebih dari nol.'],
            'status'     => ['required' => 'Status wajib dipilih.', 'in_list' => 'Status tidak valid.'],
        ];
    }

}
