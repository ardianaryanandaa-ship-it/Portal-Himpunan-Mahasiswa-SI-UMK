<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Libraries\Uploader;
use App\Models\HeroSlideModel;
use App\Models\HeroSliderSettingsModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;

class HeroSlideController extends BaseController
{
    public function index()
    {
        $slides = model(HeroSlideModel::class)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
        $settings = model(HeroSliderSettingsModel::class)->first();

        return view('backend/hero_slides/index', [
            'title' => 'Pengaturan Slider Beranda',
            'slides' => $slides,
            'imagePath' => $settings['image_path'] ?? null,
        ]);
    }

    public function saveImage()
    {
        try {
            $imagePath = (new Uploader())->image($this->request->getFile('image'), 'hero-slides');
        } catch (RuntimeException $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }

        if ($imagePath === null && $this->request->getPost('remove_image') !== '1') {
            return redirect()->back()->withInput()->with('error', 'Pilih gambar baru atau centang untuk menggunakan gambar bawaan.');
        }

        $model = model(HeroSliderSettingsModel::class);
        $settings = $model->first();
        $data = ['image_path' => $imagePath];

        if ($settings === null && $imagePath === null) {
            return redirect()->to(site_url('admin/slider'))->with('message', 'Slider menggunakan gambar bawaan.');
        }

        if ($settings === null) {
            $saved = $model->insert($data);
        } else {
            $saved = $model->update($settings['id'], $data);
        }

        if (! $saved) {
            if ($imagePath !== null && ! $this->removeUploadedImage($imagePath)) {
                log_message('error', 'Gambar hero gagal dibersihkan setelah penyimpanan gagal: ' . $imagePath);
            }

            return redirect()->back()->withInput()->with('error', 'Pengaturan slider belum dapat disimpan. Silakan coba lagi.');
        }

        if (
            $settings !== null
            && ! $this->removeUploadedImage($settings['image_path'] ?? null)
        ) {
            return redirect()->to(site_url('admin/slider'))
                ->with('warning', 'Gambar berhasil diperbarui, tetapi gambar lama belum dapat dibersihkan.');
        }

        return redirect()->to(site_url('admin/slider'))->with('message', 'Gambar slider berhasil diperbarui.');
    }

    public function addText()
    {
        if (! $this->validate($this->textRules(), $this->textMessages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = model(HeroSlideModel::class);
        $lastSlide = $model->orderBy('sort_order', 'DESC')->first();
        if (! $model->insert([
            'slide_text' => trim((string) $this->request->getPost('slide_text')),
            'sort_order' => (int) ($lastSlide['sort_order'] ?? 0) + 1,
            'is_active' => 1,
        ])) {
            return redirect()->back()->withInput()->with('error', 'Teks belum dapat ditambahkan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/slider'))->with('message', 'Teks berhasil ditambahkan ke slider.');
    }

    public function updateText(int $id)
    {
        $model = model(HeroSlideModel::class);
        if ($model->find($id) === null) {
            throw new PageNotFoundException('Teks slider tidak ditemukan.');
        }
        if (! $this->validate($this->textRules(), $this->textMessages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (! $model->update($id, [
            'slide_text' => trim((string) $this->request->getPost('slide_text')),
            'sort_order' => (int) $this->request->getPost('sort_order'),
        ])) {
            return redirect()->back()->withInput()->with('error', 'Teks belum dapat diperbarui. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/slider'))->with('message', 'Teks slider berhasil diperbarui.');
    }

    public function toggleText(int $id)
    {
        $model = model(HeroSlideModel::class);
        $slide = $model->find($id);
        if ($slide === null) {
            throw new PageNotFoundException('Teks slider tidak ditemukan.');
        }

        if (! $model->update($id, ['is_active' => (int) ! (bool) $slide['is_active']])) {
            return redirect()->to(site_url('admin/slider'))->with('error', 'Status teks belum dapat diperbarui.');
        }

        return redirect()->to(site_url('admin/slider'))->with('message', 'Status teks slider berhasil diperbarui.');
    }

    public function deleteText(int $id)
    {
        $model = model(HeroSlideModel::class);
        if ($model->find($id) === null) {
            throw new PageNotFoundException('Teks slider tidak ditemukan.');
        }
        if (! $model->delete($id)) {
            return redirect()->to(site_url('admin/slider'))->with('error', 'Teks belum dapat dihapus. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/slider'))->with('message', 'Teks berhasil dihapus dari slider.');
    }

    private function textRules(): array
    {
        return [
            'slide_text' => 'required|max_length[150]',
            'sort_order' => 'permit_empty|integer|greater_than_equal_to[0]',
        ];
    }

    private function textMessages(): array
    {
        return [
            'slide_text' => [
                'required' => 'Teks slider wajib diisi.',
                'max_length' => 'Teks slider maksimal 150 karakter.',
            ],
            'sort_order' => [
                'integer' => 'Urutan teks harus berupa angka.',
                'greater_than_equal_to' => 'Urutan teks tidak boleh kurang dari 0.',
            ],
        ];
    }

    private function removeUploadedImage(?string $path): bool
    {
        if ($path === null || ! str_starts_with($path, 'uploads/hero-slides/')) {
            return true;
        }

        $filename = basename($path);
        if ($filename === '' || $filename === '.' || $filename === '..') {
            return true;
        }

        $absolutePath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'hero-slides' . DIRECTORY_SEPARATOR . $filename;
        return ! is_file($absolutePath) || unlink($absolutePath);
    }
}