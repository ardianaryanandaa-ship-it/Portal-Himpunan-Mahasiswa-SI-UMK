<?php

namespace App\Controllers\Frontend;

use App\Controllers\BaseController;
use App\Libraries\Uploader;
use App\Models\RecruitmentApplicationModel;
use App\Models\RecruitmentPeriodModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;

class RecruitmentController extends BaseController
{
    public static function landingData(): array
    {
        $periods = model(RecruitmentPeriodModel::class)
            ->where('status', 'published')
            ->where('end_date >=', date('Y-m-d'))
            ->orderBy('start_date', 'ASC')
            ->findAll();

        return ['recruitmentPeriods' => $periods];
    }

    public function index()
    {
        return $this->renderIndex();
    }

    public function checkStatus()
    {
        $nim = trim((string) $this->request->getPost('nim'));
        if (! preg_match('/^20[0-9]{2}53[0-9]{3}$/', $nim)) {
            return $this->renderIndex([], 'NIM tidak valid. Pastikan data NIM yang dimasukkan benar.', $nim);
        }

        $throttlerKey = 'public-recruitment-status-' . sha1($this->request->getIPAddress());
        if (! service('throttler')->check($throttlerKey, 5, 300)) {
            return $this->renderIndex([], 'Batas pemeriksaan status telah tercapai. Silakan coba kembali beberapa menit lagi.', $nim);
        }

        $results = model(RecruitmentApplicationModel::class)
            ->select('recruitment_applications.status, recruitment_applications.created_at, recruitment_periods.title AS period_title')
            ->join('recruitment_periods', 'recruitment_periods.id = recruitment_applications.period_id')
            ->where('recruitment_applications.nim', $nim)
            ->orderBy('recruitment_applications.created_at', 'DESC')
            ->findAll();

        $message = $results === []
            ? 'Data pendaftaran dengan NIM tersebut belum ditemukan. Pastikan NIM yang dimasukkan sesuai dengan NIM pada saat pendaftaran.'
            : null;

        return $this->renderIndex($results, $message, $nim);
    }

    private function renderIndex(?array $statusResults = null, ?string $statusMessage = null, string $nim = '')
    {
        return view('frontend/recruitment/index', [
            'title'          => 'Open Recruitment - HIMA SI',
            'periods'        => self::landingData()['recruitmentPeriods'],
            'statusResults'  => $statusResults,
            'statusMessage'  => $statusMessage,
            'statusNim'      => $nim,
            'applicationStatuses' => RecruitmentApplicationModel::STATUSES,
        ]);
    }

    private function activePeriod(string $slug): ?array
    {
        return model(RecruitmentPeriodModel::class)
            ->where('slug', $slug)
            ->where('status', 'published')
            ->where('end_date >=', date('Y-m-d'))
            ->first();
    }

    public function show(string $slug)
    {
        $period = $this->activePeriod($slug);
        if ($period === null) {
            throw new PageNotFoundException('Periode rekrutmen tidak ditemukan.');
        }

        return view('frontend/recruitment/show', [
            'title'    => $period['title'] . ' - Rekrutmen HIMA SI',
            'period'   => $period,
            'isOpen'   => $period['start_date'] <= date('Y-m-d') && $period['end_date'] >= date('Y-m-d'),
        ]);
    }

    public function submit(string $slug)
    {
        $period = $this->activePeriod($slug);
        if ($period === null) {
            throw new PageNotFoundException('Periode rekrutmen tidak ditemukan.');
        }
        if ($period['start_date'] > date('Y-m-d')) {
            return redirect()->back()->with('recruitment_error', 'Pendaftaran belum dibuka.');
        }

        $rules = [
            'name'          => 'required|max_length[150]',
            'nim'           => 'required|exact_length[9]|regex_match[/^20[0-9]{2}53[0-9]{3}$/]',
            'email'         => 'required|valid_email|max_length[150]',
            'phone'         => 'required|max_length[30]|regex_match[/^[0-9+\-\s()]+$/]',
            'study_program' => 'required|max_length[100]',
            'motivation'    => 'required|min_length[20]|max_length[5000]',
            'cv'            => 'uploaded[cv]|max_size[cv,5120]|ext_in[cv,pdf,doc,docx]|mime_in[cv,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document]',
            'ktm'           => 'uploaded[ktm]|max_size[ktm,5120]|ext_in[ktm,jpg,jpeg,png,webp,pdf]|mime_in[ktm,image/jpeg,image/png,image/webp,application/pdf]',
        ];
        $messages = [
            'name'          => ['required' => 'Nama wajib diisi.', 'max_length' => 'Nama maksimal 150 karakter.'],
            'nim'           => [
                'required' => 'NIM wajib diisi.',
                'exact_length' => 'NIM harus terdiri dari 9 digit.',
                'regex_match' => 'NIM tidak valid. Pastikan data NIM yang dimasukkan benar.',
            ],
            'email'         => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.', 'max_length' => 'Email maksimal 150 karakter.'],
            'phone'         => ['required' => 'Nomor WhatsApp wajib diisi.', 'max_length' => 'Nomor WhatsApp maksimal 30 karakter.', 'regex_match' => 'Format nomor WhatsApp tidak valid.'],
            'study_program' => ['required' => 'Program studi wajib diisi.', 'max_length' => 'Program studi maksimal 100 karakter.'],
            'motivation'    => ['required' => 'Motivasi wajib diisi.', 'min_length' => 'Motivasi minimal 20 karakter.', 'max_length' => 'Motivasi maksimal 5000 karakter.'],
            'cv'            => ['uploaded' => 'CV wajib diunggah.', 'max_size' => 'Ukuran CV maksimal 5 MB.', 'ext_in' => 'CV harus berformat PDF, DOC, atau DOCX.', 'mime_in' => 'Format file CV tidak valid.'],
            'ktm'           => ['uploaded' => 'KTM wajib diunggah.', 'max_size' => 'Ukuran KTM maksimal 5 MB.', 'ext_in' => 'KTM harus berformat JPG, JPEG, PNG, WEBP, atau PDF.', 'mime_in' => 'Format file KTM tidak valid.'],
        ];
        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('recruitment_errors', $this->validator->getErrors());
        }

        $throttlerKey = 'public-recruitment-' . sha1($this->request->getIPAddress());
        if (! service('throttler')->check($throttlerKey, 5, 300)) {
            return redirect()->back()->withInput()
                ->with('recruitment_error', 'Terlalu banyak percobaan pendaftaran. Coba lagi beberapa menit lagi.');
        }

        $applications = model(RecruitmentApplicationModel::class);
        $nim = trim((string) $this->request->getPost('nim'));
        if ($applications->where('period_id', (int) $period['id'])->where('nim', $nim)->first() !== null) {
            return redirect()->back()->withInput()
                ->with('recruitment_error', 'NIM tersebut sudah terdaftar pada periode ini.');
        }

        $cv = null;
        $ktm = null;
        try {
            $uploader = new Uploader();
            $cv = $uploader->privateDocument($this->request->getFile('cv'), 'recruitment');
            $ktm = $uploader->privateIdentityDocument($this->request->getFile('ktm'), 'recruitment');
        } catch (RuntimeException $exception) {
            $this->removeRecruitmentUpload($cv);
            return redirect()->back()->withInput()->with('recruitment_error', $exception->getMessage());
        }

        $inserted = $applications->insert([
            'period_id'     => (int) $period['id'],
            'name'          => trim((string) $this->request->getPost('name')),
            'nim'           => $nim,
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'         => trim((string) $this->request->getPost('phone')),
            'study_program' => trim((string) $this->request->getPost('study_program')),
            'motivation'    => trim((string) $this->request->getPost('motivation')),
            'cv'            => $cv,
            'ktm'           => $ktm,
            'status'        => 'pending',
        ]);

        if (! $inserted) {
            $this->removeRecruitmentUpload($cv);
            $this->removeRecruitmentUpload($ktm);
            log_message('error', 'Failed to store a recruitment application for period {periodId}.', ['periodId' => $period['id']]);
            return redirect()->back()->withInput()
                ->with('recruitment_error', 'Lamaran belum dapat dikirim. Silakan coba lagi.');
        }

        return redirect()->to(site_url('rekrutmen'))
            ->with('recruitment_success', 'Pendaftaran berhasil dikirim. Pengurus HIMA SI akan menghubungi Anda melalui kontak yang didaftarkan.');
    }

    private function removeRecruitmentUpload(?string $relativePath): void
    {
        if ($relativePath === null || ! str_starts_with($relativePath, 'uploads/recruitment/')) {
            return;
        }

        $directory = realpath(rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'recruitment');
        if ($directory === false) {
            return;
        }

        $path = realpath($directory . DIRECTORY_SEPARATOR . basename($relativePath));
        if ($path !== false && dirname($path) === $directory && is_file($path) && ! unlink($path)) {
            log_message('error', 'Failed to remove a temporary recruitment upload.');
        }
    }
}
