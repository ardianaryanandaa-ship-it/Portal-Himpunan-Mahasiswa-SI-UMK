<?php

use Config\Organization;

if (! function_exists('current_user')) {
    /**
     * Data pengguna yang sedang masuk dari session.
     *
     * @return array<string, mixed>
     */
    function current_user(): array
    {
        return [
            'id'        => session('user_id'),
            'name'      => session('user_name'),
            'username'  => session('username'),
            'role_slug' => session('role_slug'),
            'role_name' => session('role_name'),
        ];
    }
}

if (! function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return (bool) session('user_id');
    }
}

if (! function_exists('has_role')) {
    /**
     * Cek apakah pengguna memiliki salah satu role yang diminta.
     */
    function has_role(string ...$slugs): bool
    {
        $role = (string) session('role_slug');

        return $role !== '' && in_array($role, $slugs, true);
    }
}

if (! function_exists('has_permission')) {
    function has_permission(string $permission): bool
    {
        if (has_role('super-admin')) {
            return true;
        }

        $permissions = (array) session('permissions');

        if (in_array($permission, $permissions, true)) {
            return true;
        }

        if (str_ends_with($permission, '.view')) {
            $managePermission = substr($permission, 0, -strlen('.view')) . '.manage';
            return in_array($managePermission, $permissions, true);
        }

        return false;
    }
}

if (! function_exists('role_label')) {
    function role_label(?string $slug): string
    {
        return [
            'super-admin'   => 'Super Admin',
            'admin'         => 'Admin',
            'user'          => 'User',
        ][$slug ?? ''] ?? 'Pengguna';
    }
}

if (! function_exists('organization')) {
    function organization(): Organization
    {
        return config(Organization::class);
    }
}
