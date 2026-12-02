<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    protected $allowedFields = [
        'username', 'password', 'nama_lengkap', 'email', 'role', 'id_cabor'
    ];

    // Optional helper untuk login
    public function getUserByUsername($username)
    {
        return $this->where('username', $username)->first();
    }
}
