<?php

namespace App\Filters;

use App\Controllers\Backend\RolePermissionController;
use App\Models\PenggunaModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('auth');
        helper('url');
        $session = session();
        $userId  = $session->get('user_id');

        if (! $userId) {
            return redirect()->to(site_url('login'))->with('error', 'Silakan masuk terlebih dahulu.');
        }

        // Ambil ulang role dari database agar perubahan hak akses langsung berlaku.
        $user = model(PenggunaModel::class)
            ->select('users.id, users.role_id, users.username, users.full_name, users.avatar, roles.slug AS role_slug, roles.name AS role_name')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->where('users.id', $userId)
            ->where('users.is_active', 1)
            ->first();

        if ($user === null) {
            $session->destroy();

            return redirect()->to(site_url('login'))->with('error', 'Sesi berakhir. Silakan masuk kembali.');
        }

        $permissionNames = [];
        $db = db_connect();
        if ($user['role_slug'] === 'super-admin') {
            $permissionNames = array_keys(RolePermissionController::PERMISSIONS);
        } elseif ($db->tableExists('role_permissions')) {
            $permissionNames = array_column(
                $db->table('role_permissions')
                    ->select('permission')
                    ->where('role_id', (int) $user['role_id'])
                    ->get()
                    ->getResultArray(),
                'permission'
            );
        }
        $permissions = array_map('encrypt_permission', $permissionNames);

        $session->set([
            'user_id'       => $user['id'],
            'role_id'       => $user['role_id'],
            'user_name'     => $user['full_name'],
            'user_avatar'   => $user['avatar'],
            'username'      => $user['username'],
            'role_slug'     => $user['role_slug'],
            'role_name'     => $user['role_name'] ?: role_label($user['role_slug']),
            'permissions'   => $permissions,
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
