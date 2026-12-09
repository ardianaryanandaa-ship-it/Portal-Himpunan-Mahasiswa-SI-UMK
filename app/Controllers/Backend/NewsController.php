<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Libraries\HtmlSanitizer;
use App\Libraries\Slugger;
use App\Libraries\Uploader;
use App\Models\NewsImageModel;
use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;

class NewsController extends BaseController
{
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');

        $model = model(NewsModel::class);
        if ($keyword !== '') {
            $model->groupStart()->like('title', $keyword)->orLike('excerpt', $keyword)->groupEnd();
        }
        if (in_array($status, ['draft', 'published'], true)) {
            $model->where('status', $status);
        }

        return view('backend/news/index', [
            'title'   => 'Kelola Berita',
            'news'    => $model->orderBy('created_at', 'DESC')->findAll(),
            'keyword' => $keyword,
            'status'  => $status,
        ]);
    }

    public function create()
    {
        return view('backend/news/form', [
            'title' => 'Tambah Berita',
            'news'  => null,
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = model(NewsModel::class);
        $title = trim((string) $this->request->getPost('title'));
        $data  = [
            'title'        => $title,
            'slug'         => Slugger::unique($model, $title),
            'excerpt'      => trim((string) $this->request->getPost('excerpt')),
            'content'      => HtmlSanitizer::clean((string) $this->request->getPost('content')),
            'status'       => $this->request->getPost('status') === 'published' ? 'published' : 'draft',
            'published_at' => $this->request->getPost('status') === 'published' ? date('Y-m-d H:i:s') : null,
            'created_by'   => (int) session('user_id'),
        ];

        try {
            $galleryImages = $this->uploadGalleryImages();
            $thumbnail = (new Uploader())->image($this->request->getFile('thumbnail'), 'news');
            if ($thumbnail !== null) {
                $data['thumbnail'] = $thumbnail;
            }
        } catch (RuntimeException $exception) {
            $this->removeUploadedImages($galleryImages ?? []);
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }

        $model->insert($data);
        $newsId = (int) $model->getInsertID();
        $this->saveGalleryImages($newsId, $galleryImages);

        return redirect()->to(site_url('admin/berita'))->with('message', 'Berita berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $news = model(NewsModel::class)->find($id);
        if ($news === null) {
            throw new PageNotFoundException('Berita tidak ditemukan.');
        }

        return view('backend/news/form', [
            'title' => 'Edit Berita',
            'news'  => $news,
            'galleryImages' => model(NewsImageModel::class)
                ->where('news_id', $id)
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $model = model(NewsModel::class);
        $news  = $model->find($id);
        if ($news === null) {
            throw new PageNotFoundException('Berita tidak ditemukan.');
        }

        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = trim((string) $this->request->getPost('title'));
        $data  = [
            'title'   => $title,
            'slug'    => Slugger::unique($model, $title, $id),
            'excerpt' => trim((string) $this->request->getPost('excerpt')),
            'content' => HtmlSanitizer::clean((string) $this->request->getPost('content')),
            'status'  => $this->request->getPost('status') === 'published' ? 'published' : 'draft',
        ];

        if ($data['status'] === 'published' && empty($news['published_at'])) {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        $removeThumbnailPath = null;
        try {
            $galleryImages = $this->uploadGalleryImages();
            $thumbnail = (new Uploader())->image($this->request->getFile('thumbnail'), 'news');
            if ($thumbnail !== null) {
                $data['thumbnail'] = $thumbnail;
            } elseif ($this->request->getPost('remove_thumbnail') === '1' && ! empty($news['thumbnail'])) {
                $data['thumbnail'] = null;
                $removeThumbnailPath = $news['thumbnail'];
            }
        } catch (RuntimeException $exception) {
            $this->removeUploadedImages($galleryImages ?? []);
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }

        if (! $model->update($id, $data)) {
            $uploadedImages = $galleryImages ?? [];
            if (isset($data['thumbnail']) && $data['thumbnail'] !== ($news['thumbnail'] ?? null)) {
                $uploadedImages[] = $data['thumbnail'];
            }
            $this->removeUploadedImages($uploadedImages);

            return redirect()->back()->withInput()->with('error', 'Berita gagal diperbarui.');
        }

        $imageModel = model(NewsImageModel::class);
        $removeGalleryImageIds = array_values(array_unique(array_filter(
            array_map('intval', (array) $this->request->getPost('remove_gallery_images')),
            static fn (int $imageId): bool => $imageId > 0
        )));
        $this->deleteGalleryImages($id, $removeGalleryImageIds);
        if ($removeThumbnailPath !== null) {
            $this->removeNewsImageFile($removeThumbnailPath);
        }
        $sortOrder = (int) $imageModel->where('news_id', $id)->countAllResults();
        $this->saveGalleryImages($id, $galleryImages, $sortOrder);

        return redirect()->to(site_url('admin/berita'))->with('message', 'Berita berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = model(NewsModel::class);
        if ($model->find($id) === null) {
            return redirect()->to(site_url('admin/berita'))->with('error', 'Berita tidak ditemukan.');
        }

        $model->delete($id);

        return redirect()->to(site_url('admin/berita'))->with('message', 'Berita berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'title'   => 'required|max_length[200]',
            'excerpt' => 'permit_empty|max_length[1000]',
            'content' => 'required',
            'status'  => 'required|in_list[draft,published]',
        ];
    }

    private function messages(): array
    {
        return [
            'title' => ['required' => 'Judul berita wajib diisi.', 'max_length' => 'Judul berita maksimal 200 karakter.'],
            'content' => ['required' => 'Isi berita wajib diisi.'],
            'status' => ['required' => 'Status berita wajib dipilih.', 'in_list' => 'Status berita tidak valid.'],
        ];
    }

    private function uploadGalleryImages(): array
    {
        $files = $this->request->getFileMultiple('gallery_images') ?? [];
        $uploader = new Uploader();
        $paths = [];

        try {
            foreach ($files as $file) {
                $path = $uploader->image($file, 'news');
                if ($path !== null) {
                    $paths[] = $path;
                }
            }
        } catch (RuntimeException $exception) {
            foreach ($paths as $path) {
                $absolutePath = FCPATH . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
                if (is_file($absolutePath)) {
                    unlink($absolutePath);
                }
            }

            throw $exception;
        }

        return $paths;
    }

    private function saveGalleryImages(int $newsId, array $images, int $sortOrder = 0): void
    {
        $imageModel = model(NewsImageModel::class);
        foreach ($images as $image) {
            $imageModel->insert([
                'news_id' => $newsId,
                'image' => $image,
                'sort_order' => $sortOrder++,
            ]);
        }
    }

    private function removeUploadedImages(array $images): void
    {
        foreach ($images as $image) {
            $this->removeNewsImageFile($image);
        }
    }

    private function deleteGalleryImages(int $newsId, array $imageIds): void
    {
        if ($imageIds === []) {
            return;
        }

        $imageModel = model(NewsImageModel::class);
        $images = $imageModel
            ->where('news_id', $newsId)
            ->whereIn('id', $imageIds)
            ->findAll();

        foreach ($images as $image) {
            if (! $imageModel->delete((int) $image['id'])) {
                throw new RuntimeException('Foto berita gagal dihapus.');
            }

            $this->removeNewsImageFile((string) $image['image']);
        }
    }

    private function removeNewsImageFile(string $path): void
    {
        $relativePath = str_replace('\\', '/', $path);
        if (strpos($relativePath, 'uploads/news/') !== 0) {
            return;
        }

        $newsDirectory = realpath(FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'news');
        $absolutePath = realpath(FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relativePath));
        if ($newsDirectory === false || $absolutePath === false) {
            return;
        }

        $directoryPrefix = $newsDirectory . DIRECTORY_SEPARATOR;
        $isInsideNewsDirectory = DIRECTORY_SEPARATOR === '\\'
            ? strncasecmp($absolutePath, $directoryPrefix, strlen($directoryPrefix)) === 0
            : strncmp($absolutePath, $directoryPrefix, strlen($directoryPrefix)) === 0;

        if ($isInsideNewsDirectory && is_file($absolutePath) && ! unlink($absolutePath)) {
            throw new RuntimeException('File foto berita gagal dihapus dari penyimpanan.');
        }
    }
}
