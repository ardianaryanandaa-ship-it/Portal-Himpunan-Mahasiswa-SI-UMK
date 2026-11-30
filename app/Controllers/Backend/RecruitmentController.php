<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Libraries\HtmlSanitizer;
use App\Libraries\Slugger;
use App\Models\RecruitmentPeriodModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class RecruitmentController extends BaseController
{
    private const PERIOD_STATUSES = [
        'draft'     => 'Draf',
        'published' => 'Terbit',
        'closed'    => 'Ditutup',
    ];

    private function periods(): RecruitmentPeriodModel
    {
        return model(RecruitmentPeriodModel::class);
    }

    public function index()
    {
        $model = $this->periods();

        return view('backend/recruitment/index', [
            'title'    => 'Rekrutmen Anggota',
            'periods'  => $model->orderBy('start_date', 'DESC')->paginate(10, 'rekrutmen'),
            'pager'    => $model->pager,
            'statuses' => self::PERIOD_STATUSES,
        ]);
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
            'requirements' => HtmlSanitizer::clean((string) $this->request->getPost('requirements')),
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
            'requirements' => HtmlSanitizer::clean((string) $this->request->getPost('requirements')),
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
