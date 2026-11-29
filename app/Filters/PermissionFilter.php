<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('auth');

        $permission = is_array($arguments) ? (string) ($arguments[0] ?? '') : (string) $arguments;
        if ($permission !== '' && has_permission($permission)) {
            return null;
        }

        $response = service('response');
        if ($request->isAJAX()) {
            return $response->setStatusCode(403)->setJSON([
                'error' => 'Anda tidak memiliki izin untuk tindakan ini.',
            ]);
        }

        return $response
            ->setStatusCode(403)
            ->setBody(view('errors/html/error_403', ['title' => 'Akses Ditolak']));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
