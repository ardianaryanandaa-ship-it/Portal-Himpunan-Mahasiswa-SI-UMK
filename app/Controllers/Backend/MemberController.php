<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Libraries\Uploader;
use App\Models\DivisionModel;
use App\Models\MemberModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;

class MemberController extends BaseController
{
    public function index()
    {
        $divisionId = trim((string) $this->request->getGet('division_id'));
        $keyword    = trim((string) $this->request->getGet('q'));

        $model = model(MemberModel::class)
            ->select('members.*, divisions.name AS division_name')
            ->join('divisions', 'divisions.id = members.division_id', 'left');

        if ($divisionId === 'bph') {
            $model->where('members.division_id', null);
        } elseif (ctype_digit($divisionId) && (int) $divisionId > 0) {
            $model->where('members.division_id', $divisionId);
        }
        if ($keyword !== '') {
            $model->groupStart()->like('members.name', $keyword)->orLike('members.position', $keyword)->groupEnd();
        }

        return view('backend/members/index', [
            'title'      => 'Anggota Organisasi',
            'members'    => $model->orderBy('members.division_id', 'ASC')->orderBy('members.sort_order', 'ASC')->findAll(),
            'divisions'  => model(DivisionModel::class)->where('division_type', 'department')->orderBy('sort_order', 'ASC')->findAll(),
            'divisionId' => $divisionId === '' ? '0' : $divisionId,
            'keyword'    => $keyword,
        ]);
    }

    public function create()
    {
        return view('backend/members/form', [
            'title'     => 'Tambah Anggota',
            'member'    => null,
            'divisions' => model(DivisionModel::class)->where('division_type', 'department')->orderBy('sort_order', 'ASC')->findAll(),
            'selectedDivision' => trim((string) $this->request->getGet('division_id')),
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->memberData();

        try {
            $photo = (new Uploader())->image($this->request->getFile('photo'), 'members');
        } catch (RuntimeException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }

        if ($data['division_id'] === null && $photo === null) {
            return redirect()->back()->withInput()->with('error', 'Foto wajib diunggah untuk pengurus inti.');
        }

        if ($photo !== null) {
            $data['photo'] = $photo;
        }

        if (! model(MemberModel::class)->insert($data)) {
            if ($photo !== null && ! $this->removeUploadedPhoto($photo)) {
                log_message('error', 'Foto anggota gagal dibersihkan setelah penyimpanan gagal: ' . $photo);
            }

            return redirect()->back()->withInput()->with('error', 'Anggota belum dapat disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/divisi/anggota'))->with('message', 'Anggota berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $member = model(MemberModel::class)->find($id);
        if ($member === null) {
            throw new PageNotFoundException('Anggota tidak ditemukan.');
        }

        return view('backend/members/form', [
            'title'     => 'Edit Anggota',
            'member'    => $member,
            'divisions' => model(DivisionModel::class)->where('division_type', 'department')->orderBy('sort_order', 'ASC')->findAll(),
            'selectedDivision' => $member['division_id'] === null ? 'bph' : (string) $member['division_id'],
        ]);
    }

    public function update(int $id)
    {
        $model  = model(MemberModel::class);
        $member = $model->find($id);
        if ($member === null) {
            throw new PageNotFoundException('Anggota tidak ditemukan.');
        }

        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->memberData();

        try {
            $photo = (new Uploader())->image($this->request->getFile('photo'), 'members');
        } catch (RuntimeException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }

        if ($photo !== null) {
            $data['photo'] = $photo;
        } elseif ($this->request->getPost('remove_photo') === '1') {
            $data['photo'] = null;
        }

        if (! $model->update($id, $data)) {
            if ($photo !== null && ! $this->removeUploadedPhoto($photo)) {
                log_message('error', 'Foto anggota gagal dibersihkan setelah pembaruan gagal: ' . $photo);
            }

            return redirect()->back()->withInput()->with('error', 'Data anggota belum dapat diperbarui. Silakan coba lagi.');
        }

        if (array_key_exists('photo', $data) && ! $this->removeUploadedPhoto($member['photo'] ?? null)) {
            return redirect()->to(site_url('admin/divisi/anggota'))
                ->with('warning', 'Data anggota diperbarui, tetapi foto lama belum dapat dibersihkan.');
        }

        return redirect()->to(site_url('admin/divisi/anggota'))->with('message', 'Anggota berhasil diperbarui.');
    }

    public function toggleActive(int $id)
    {
        $model  = model(MemberModel::class);
        $member = $model->find($id);
        if ($member === null) {
            throw new PageNotFoundException('Anggota tidak ditemukan.');
        }

        $model->update($id, ['is_active' => (int) $member['is_active'] === 1 ? 0 : 1]);

        return redirect()->back()->with('message', 'Status anggota berhasil diubah.');
    }

    public function delete(int $id)
    {
        $model = model(MemberModel::class);
        $member = $model->find($id);
        if ($member === null) {
            return redirect()->to(site_url('admin/divisi/anggota'))->with('error', 'Anggota tidak ditemukan.');
        }

        if (! $model->delete($id)) {
            return redirect()->to(site_url('admin/divisi/anggota'))->with('error', 'Anggota belum dapat dihapus. Silakan coba lagi.');
        }

        if (! $this->removeUploadedPhoto($member['photo'] ?? null)) {
            return redirect()->to(site_url('admin/divisi/anggota'))
                ->with('warning', 'Anggota berhasil dihapus, tetapi fotonya belum dapat dibersihkan.');
        }

        return redirect()->to(site_url('admin/divisi/anggota'))->with('message', 'Anggota berhasil dihapus.');
    }

    private function rules(): array
    {
        $divisionIds = array_map(
            static fn (array $division): string => (string) $division['id'],
            model(DivisionModel::class)->where('division_type', 'department')->findAll()
        );
        $divisionIds[] = 'bph';

        return [
            'division_id' => 'required|in_list[' . implode(',', $divisionIds) . ']',
            'name'        => 'required|max_length[150]',
            'position'    => 'required|max_length[150]',
            'period'      => 'permit_empty|max_length[50]',
            'sort_order'  => 'permit_empty|integer',
        ];
    }

    private function messages(): array
    {
        return [
            'division_id' => [
                'required' => 'Divisi atau kategori pengurus inti wajib dipilih.',
                'in_list' => 'Divisi tidak valid.',
            ],
            'name' => ['required' => 'Nama anggota wajib diisi.', 'max_length' => 'Nama maksimal 150 karakter.'],
            'position' => ['required' => 'Jabatan wajib diisi.', 'max_length' => 'Jabatan maksimal 150 karakter.'],
        ];
    }

    private function memberData(): array
    {
        $divisionValue = (string) $this->request->getPost('division_id');

        return [
            'division_id' => $divisionValue === 'bph' ? null : (int) $divisionValue,
            'name'        => trim((string) $this->request->getPost('name')),
            'position'    => trim((string) $this->request->getPost('position')),
            'period'      => trim((string) $this->request->getPost('period')),
            'sort_order'  => (int) $this->request->getPost('sort_order'),
            'is_active'   => (int) $this->request->getPost('is_active') === 1 ? 1 : 0,
        ];
    }

    private function removeUploadedPhoto(?string $path): bool
    {
        if ($path === null || ! str_starts_with($path, 'uploads/members/')) {
            return true;
        }

        $filename = basename($path);
        if ($filename === '' || $filename === '.' || $filename === '..') {
            return true;
        }

        $absolutePath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'members' . DIRECTORY_SEPARATOR . $filename;
        return ! is_file($absolutePath) || unlink($absolutePath);
    }
}
