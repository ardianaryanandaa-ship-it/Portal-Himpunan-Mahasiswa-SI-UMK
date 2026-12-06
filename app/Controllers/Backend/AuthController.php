<?php

namespace App\Controllers\Backend;

use App\Controllers\BaseController;
use App\Models\PenggunaModel;

class AuthController extends BaseController
{
    public function showLoginForm()
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('admin'));
        }

        return view('backend/auth/login', [
            'title'      => 'Masuk - ' . config('Organization')->name,
            'identifier' => session()->getFlashdata('identifier') ?? '',
        ]);
    }

    public function attemptLogin()
    {
        $identifierInput = $this->request->getPost('identifier');
        $identifier      = is_string($identifierInput) ? trim($identifierInput) : '';
        $passwordInput   = $this->request->getPost('password');
        $password        = is_string($passwordInput) ? $passwordInput : '';

        $rules = [
            'identifier' => 'required|max_length[150]',
            'password'   => 'required|max_length[255]',
        ];
        $messages = [
            'identifier' => [
                'required' => 'Username atau email wajib diisi.',
                'max_length' => 'Username atau email terlalu panjang.',
            ],
            'password' => [
                'required' => 'Kata sandi wajib diisi.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->with('identifier', $identifier)
                ->with('errors', $this->validator->getErrors());
        }

        $throttlerKey = 'backend-login-' . sha1($this->request->getIPAddress());
        if (! service('throttler')->check($throttlerKey, 5, 300)) {
            return redirect()->back()
                ->with('identifier', $identifier)
                ->with('error', 'Terlalu banyak percobaan masuk. Coba lagi beberapa menit lagi.');
        }

        $userModel = model(PenggunaModel::class);
        $user      = $userModel->findByIdentifier($identifier);

        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->back()
                ->with('identifier', $identifier)
                ->with('error', 'Username/email atau kata sandi tidak valid.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()
                ->with('identifier', $identifier)
                ->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi Super Admin.');
        }

        service('throttler')->remove($throttlerKey);
        session()->regenerate(true);
        session()->set([
            'user_id'   => $user['id'],
            'role_id'   => $user['role_id'],
            'user_name' => $user['full_name'],
            'username'  => $user['username'],
            'role_slug' => $user['role_slug'],
            'role_name' => $user['role_name'] ?: role_label($user['role_slug']),
        ]);

        $userModel->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        $destination = $user['role_slug'] === 'user' ? 'admin/profil' : 'admin';
        return redirect()->to(site_url($destination))->with('message', 'Selamat datang, ' . $user['full_name'] . '.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'))->with('message', 'Anda telah keluar.');
    }

    public function showForgotPassword()
    {
        $organization = config('Organization');

        return view('backend/auth/forgot_password', [
            'title' => 'Bantuan Kata Sandi - ' . $organization->name,
            'organization' => $organization,
        ]);
    }

    public function showRegistration()
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('admin'));
        }
        return view('backend/auth/register', [
            'title'           => 'Daftar Akun - ' . config('Organization')->name,
            'authLayoutClass' => 'auth-register-layout',
        ]);
    }

    public function register()
    {
        $rules = [
            'full_name' => 'required|max_length[150]',
            'username' => 'required|alpha_numeric_punct|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[150]',
            'whatsapp_number' => 'required|min_length[8]|max_length[20]',
            'password' => 'required|min_length[8]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = [
            'full_name' => ['required' => 'Nama lengkap wajib diisi.', 'max_length' => 'Nama lengkap terlalu panjang.'],
            'username' => ['required' => 'Username wajib diisi.', 'alpha_numeric_punct' => 'Username hanya boleh berisi huruf, angka, dan tanda baca.', 'min_length' => 'Username minimal 3 karakter.', 'max_length' => 'Username terlalu panjang.'],
            'email' => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.', 'max_length' => 'Email terlalu panjang.'],
            'whatsapp_number' => ['required' => 'Nomor WhatsApp wajib diisi.', 'min_length' => 'Nomor WhatsApp terlalu pendek.', 'max_length' => 'Nomor WhatsApp terlalu panjang.'],
            'password' => ['required' => 'Kata sandi wajib diisi.', 'min_length' => 'Kata sandi minimal 8 karakter.', 'max_length' => 'Kata sandi terlalu panjang.'],
            'password_confirm' => ['required' => 'Konfirmasi kata sandi wajib diisi.', 'matches' => 'Konfirmasi kata sandi tidak sesuai.'],
        ];
        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $whatsappNumber = normalize_whatsapp_number((string) $this->request->getPost('whatsapp_number'));
        if ($whatsappNumber === null) {
            return redirect()->back()->withInput()->with(
                'error',
                'Nomor WhatsApp tidak valid. Gunakan format 08..., 628..., atau +62....'
            );
        }

        $model = model(PenggunaModel::class);
        if ($model->withDeleted()->where('username', $username)->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('error', 'Username sudah digunakan.');
        }
        if ($model->withDeleted()->where('email', $email)->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('error', 'Email sudah terdaftar.');
        }

        $role = db_connect()->table('roles')->where('slug', 'user')->get()->getRowArray();
        if ($role === null) {
            return redirect()->back()->withInput()->with('error', 'Pendaftaran sementara tidak tersedia.');
        }

        $model->insert([
            'role_id' => (int) $role['id'],
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'username' => $username,
            'email' => $email,
            'whatsapp_number' => $whatsappNumber,
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'is_active' => 1,
        ]);

        return redirect()->to(site_url('login'))->with(
            'message',
            'Pendaftaran berhasil. Akun Anda sudah aktif dan siap digunakan.'
        );
    }
}
