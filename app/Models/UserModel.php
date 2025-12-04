<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'id_user'; // ← WAJIB

    protected $allowedFields = ['username', 'email', 'pass', 'role']; // ini boleh
}
