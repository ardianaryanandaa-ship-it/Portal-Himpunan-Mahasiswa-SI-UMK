<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Libraries\Uploader;
use App\Models\DivisionModel;
use App\Models\MemberModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;

class DivisionController extends BaseController
{
    public function index()
    {
        $divisions = model(DivisionModel::class)->orderBy('sort_order', 'ASC')->orderBy('name', 'ASC')->findAll();

        return view('backend/divisions/index', [
            'title'     => 'Struktur Organisasi',
            'divisions' => $divisions,
        ]);
    }

    public function create()
    {
        return view('backend/divisions/form', [
            'title'    => 'Tambah Divisi',
            'division' => null,
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (
            $this->request->getPost('division_type') === 'bph'
            && model(DivisionModel::class)->where('division_type', 'bph')->countAllResults() > 0
        ) {
            return redirect()->back()->withInput()->with(
                'error',
                'Divisi BPH sudah tersedia. Edit data BPH yang ada agar hanya tampil satu kartu BPH.'
            );
        }

        try {
            $posterImage = (new Uploader())->image($this->request->getFile('poster_image'), 'division-posters');
        } catch (RuntimeException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }

        $inserted = model(DivisionModel::class)->insert([
            'name'          => trim((string) $this->request->getPost('name')),
            'description'   => trim((string) $this->request->getPost('description')),
            'division_type' => (string) $this->request->getPost('division_type'),
            'poster_image'  => $posterImage,
            'sort_order'    => (int) $this->request->getPost('sort_order'),
        ]);

        if (! $inserted) {
            if ($posterImage !== null && ! $this->removeUploadedFile($posterImage, 'division-posters')) {
                log_message('error', 'Poster divisi gagal dibersihkan setelah penyimpanan gagal: ' . $posterImage);
            }

            return redirect()->back()->withInput()->with('error', 'Divisi belum dapat disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/divisi'))->with('message', 'Divisi berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $division = model(DivisionModel::class)->find($id);
        if ($division === null) {
            throw new PageNotFoundException('Divisi tidak ditemukan.');
        }

        return view('backend/divisions/form', [
            'title'    => 'Edit Divisi',
            'division' => $division,
        ]);
    }

    public function update(int $id)
    {
        $model = model(DivisionModel::class);
        $division = $model->find($id);
        if ($division === null) {
            throw new PageNotFoundException('Divisi tidak ditemukan.');
        }

        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (
            $this->request->getPost('division_type') === 'bph'
            && model(DivisionModel::class)
                ->where('division_type', 'bph')
                ->where('id !=', $id)
                ->countAllResults() > 0
        ) {
            return redirect()->back()->withInput()->with(
                'error',
                'Divisi BPH lainnya sudah tersedia. Hanya satu divisi yang dapat menggunakan jenis BPH.'
            );
        }

        if (
            $this->request->getPost('division_type') === 'bph'
            && ($division['division_type'] ?? 'department') !== 'bph'
            && model(MemberModel::class)->where('division_id', $id)->countAllResults() > 0
        ) {
            return redirect()->back()->withInput()->with(
                'error',
                'Jenis divisi tidak dapat diubah menjadi BPH selama masih memiliki anggota. Anggota BPH tetap dikelola melalui kategori BPH khusus.'
            );
        }

        try {
            $posterImage = (new Uploader())->image($this->request->getFile('poster_image'), 'division-posters');
        } catch (RuntimeException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }

        $data = [
            'name'          => trim((string) $this->request->getPost('name')),
            'description'   => trim((string) $this->request->getPost('description')),
            'division_type' => (string) $this->request->getPost('division_type'),
            'sort_order'    => (int) $this->request->getPost('sort_order'),
        ];
        if ($posterImage !== null) {
            $data['poster_image'] = $posterImage;
        } elseif ($this->request->getPost('remove_poster') === '1') {
            $data['poster_image'] = null;
        }

        if (! $model->update($id, $data)) {
            if ($posterImage !== null && ! $this->removeUploadedFile($posterImage, 'division-posters')) {
                log_message('error', 'Poster divisi gagal dibersihkan setelah pembaruan gagal: ' . $posterImage);
            }

            return redirect()->back()->withInput()->with('error', 'Divisi belum dapat diperbarui. Silakan coba lagi.');
        }

        if (
            ! empty($division['poster_image'])
            && array_key_exists('poster_image', $data)
            && $division['poster_image'] !== $data['poster_image']
            && ! $this->removeUploadedFile($division['poster_image'], 'division-posters')
        ) {
            return redirect()->to(site_url('admin/divisi'))
                ->with('warning', 'Divisi berhasil diperbarui, tetapi poster lama belum dapat dibersihkan.');
        }

        return redirect()->to(site_url('admin/divisi'))->with('message', 'Divisi berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = model(DivisionModel::class);
        $division = $model->find($id);
        if ($division === null) {
            return redirect()->to(site_url('admin/divisi'))->with('error', 'Divisi tidak ditemukan.');
        }

        if (model(MemberModel::class)->where('division_id', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', 'Divisi masih memiliki anggota. Pindahkan atau hapus anggotanya terlebih dahulu.');
        }

        if (! $model->delete($id)) {
            return redirect()->to(site_url('admin/divisi'))->with('error', 'Divisi belum dapat dihapus. Silakan coba lagi.');
        }

        if (! empty($division['poster_image']) && ! $this->removeUploadedFile($division['poster_image'], 'division-posters')) {
            return redirect()->to(site_url('admin/divisi'))
                ->with('warning', 'Divisi berhasil dihapus, tetapi poster lama belum dapat dibersihkan.');
        }

        return redirect()->to(site_url('admin/divisi'))->with('message', 'Divisi berhasil dihapus.');
    }

    private function removeUploadedFile(?string $path, string $directory): bool
    {
        $relativeDirectory = 'uploads/' . $directory . '/';
        if ($path === null || ! str_starts_with($path, $relativeDirectory)) {
            return true;
        }

        $filename = basename($path);
        if ($filename === '' || $filename === '.' || $filename === '..') {
            return true;
        }

        $absolutePath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $directory . DIRECTORY_SEPARATOR . $filename;
        return ! is_file($absolutePath) || unlink($absolutePath);
    }

    private function rules(): array
    {
        return [
            'name'          => 'required|max_length[150]',
            'division_type' => 'required|in_list[bph,department]',
            'sort_order'    => 'permit_empty|integer',
        ];
    }

    private function messages(): array
    {
        return [
            'name' => ['required' => 'Nama divisi wajib diisi.', 'max_length' => 'Nama divisi maksimal 150 karakter.'],
            'division_type' => [
                'required' => 'Jenis divisi wajib dipilih.',
                'in_list' => 'Jenis divisi tidak valid.',
            ],
            'sort_order' => ['integer' => 'Urutan harus berupa angka.'],
        ];
    }
}
