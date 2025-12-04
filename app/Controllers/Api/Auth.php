<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        $json = $this->request->getJSON(true);

        if (!$json) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'msg' => 'Invalid JSON body'
            ]);
        }

        $username = $json['username'] ?? null;
        $password = $json['password'] ?? null;

        if (!$username || !$password) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => false,
                'msg' => 'Field username dan password wajib diisi'
            ]);
        }

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();

        if (!$user || $user['pass'] !== $password) {
            return $this->response->setJSON([
                'status' => false,
                'msg' => 'Username atau password salah'
            ]);
        }

        // SIMPAN role + id di response
        return $this->response->setJSON([
            'status' => true,
            'msg' => 'Login berhasil',
            'redirect' => $user['role'] === 'admin'
                ? 'dashboard-admin.html'
                : 'dashboard-member.html',

            'user' => [
                'id_user' => $user['id_user'],
                'username' => $user['username'],
                'role' => $user['role']
            ]
        ]);
    }
}
