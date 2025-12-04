<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UserModel;

class User extends BaseController
{
    public function index()
    {
        $model = new UserModel();
        $users = $model->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $users
        ]);
    }
}
