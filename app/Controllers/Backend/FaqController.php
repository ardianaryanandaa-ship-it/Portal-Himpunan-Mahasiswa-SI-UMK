<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Models\FaqModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class FaqController extends BaseController
{
    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');
        $model   = model(FaqModel::class);

        if ($keyword !== '') {
            $model->groupStart()
                ->like('question', $keyword)
                ->orLike('answer', $keyword)
                ->orLike('category', $keyword)
                ->groupEnd();
        }
        if (in_array($status, ['pending', 'published', 'draft'], true)) {
            $model->where('status', $status);
        }

        return view('backend/faq/index', [
            'title'   => 'Kelola FAQ',
            'faqs'    => $model->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->paginate(10, 'faqs'),
            'pager'   => $model->pager,
            'keyword' => $keyword,
            'status'  => $status,
        ]);
    }

    public function create()
    {
        return view('backend/faq/form', [
            'title' => 'Tambah FAQ',
            'faq'   => null,
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $inserted = model(FaqModel::class)->insert($this->faqData());
        if (! $inserted) {
            return redirect()->back()->withInput()->with('error', 'FAQ belum dapat disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/faq'))->with('message', 'FAQ berhasil ditambahkan.');
    }

    public function submitQuestion()
    {
        $throttlerKey = 'public-faq-question-' . sha1($this->request->getIPAddress());
        if (! service('throttler')->check($throttlerKey, 5, 300)) {
            $message = 'Terlalu banyak pertanyaan dikirim dari jaringan ini. Coba lagi beberapa menit lagi.';
            if ($this->request->isAJAX()) {
                return $this->questionJsonResponse(false, $message, 429);
            }

            return redirect()->to(site_url('/#faq'))
                ->with('faq_question_error', $message);
        }

        $rules = [
            'question' => 'required|min_length[5]|max_length[255]',
        ];
        $messages = [
            'question' => [
                'required'   => 'Pertanyaan wajib diisi.',
                'min_length' => 'Pertanyaan minimal 5 karakter.',
                'max_length' => 'Pertanyaan maksimal 255 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            if ($this->request->isAJAX()) {
                $errors = $this->validator->getErrors();
                return $this->questionJsonResponse(false, reset($errors) ?: 'Pertanyaan tidak valid.', 422, $errors);
            }

            return redirect()->to(site_url('/#faq'))->withInput()
                ->with('faq_question_errors', $this->validator->getErrors());
        }

        $inserted = model(FaqModel::class)->insert([
            'question'   => trim((string) $this->request->getPost('question')),
            'answer'     => '',
            'category'   => 'Pertanyaan Pengguna',
            'status'     => 'pending',
            'sort_order' => 0,
        ]);
        if (! $inserted) {
            $message = 'Pertanyaan belum dapat dikirim. Silakan coba lagi.';
            if ($this->request->isAJAX()) {
                return $this->questionJsonResponse(false, $message, 500);
            }

            return redirect()->to(site_url('/#faq'))->withInput()
                ->with('faq_question_error', $message);
        }

        $message = 'Pertanyaan berhasil dikirim dan akan ditinjau oleh pengurus.';
        if ($this->request->isAJAX()) {
            return $this->questionJsonResponse(true, $message);
        }

        return redirect()->to(site_url('/#faq'))
            ->with('faq_question_success', $message);
    }

    public function edit(int $id)
    {
        $faq = model(FaqModel::class)->find($id);
        if ($faq === null) {
            throw new PageNotFoundException('FAQ tidak ditemukan.');
        }

        return view('backend/faq/form', [
            'title' => 'Edit FAQ',
            'faq'   => $faq,
        ]);
    }

    public function update(int $id)
    {
        $model = model(FaqModel::class);
        if ($model->find($id) === null) {
            throw new PageNotFoundException('FAQ tidak ditemukan.');
        }
        if (! $this->validate($this->rules(), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        if (! $model->update($id, $this->faqData())) {
            return redirect()->back()->withInput()->with('error', 'FAQ belum dapat diperbarui. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/faq'))->with('message', 'FAQ berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = model(FaqModel::class);
        if ($model->find($id) === null) {
            return redirect()->to(site_url('admin/faq'))->with('error', 'FAQ tidak ditemukan.');
        }
        if (! $model->delete($id)) {
            return redirect()->to(site_url('admin/faq'))->with('error', 'FAQ belum dapat dihapus. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/faq'))->with('message', 'FAQ berhasil dihapus.');
    }

    private function faqData(): array
    {
        $category = trim((string) $this->request->getPost('category'));

        return [
            'question'  => trim((string) $this->request->getPost('question')),
            'answer'    => trim((string) $this->request->getPost('answer')),
            'category'  => $category !== '' ? $category : 'Umum',
            'status'     => (string) $this->request->getPost('status'),
            'sort_order'=> (int) $this->request->getPost('sort_order'),
        ];
    }

    private function questionJsonResponse(
        bool $success,
        string $message,
        int $statusCode = 200,
        array $errors = []
    ): \CodeIgniter\HTTP\ResponseInterface {
        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON([
                'success'  => $success,
                'message'  => $message,
                'errors'   => $errors,
                'csrfHash' => csrf_hash(),
            ]);
    }

    private function rules(): array
    {
        return [
            'question'   => 'required|min_length[5]|max_length[255]',
            'answer'     => 'required|min_length[5]|max_length[10000]',
            'category'   => 'permit_empty|max_length[100]',
            'status'     => 'required|in_list[pending,draft,published]',
            'sort_order' => 'permit_empty|integer|greater_than_equal_to[0]',
        ];
    }

    private function messages(): array
    {
        return [
            'question' => [
                'required'   => 'Pertanyaan wajib diisi.',
                'min_length' => 'Pertanyaan minimal 5 karakter.',
                'max_length' => 'Pertanyaan maksimal 255 karakter.',
            ],
            'answer' => [
                'required'   => 'Jawaban wajib diisi.',
                'min_length' => 'Jawaban minimal 5 karakter.',
                'max_length' => 'Jawaban maksimal 10.000 karakter.',
            ],
            'category' => ['max_length' => 'Kategori maksimal 100 karakter.'],
            'status' => [
                'required' => 'Status FAQ wajib dipilih.',
                'in_list'  => 'Status FAQ tidak valid.',
            ],
            'sort_order' => [
                'integer'              => 'Urutan FAQ harus berupa angka.',
                'greater_than_equal_to'=> 'Urutan FAQ tidak boleh kurang dari 0.',
            ],
        ];
    }
}
