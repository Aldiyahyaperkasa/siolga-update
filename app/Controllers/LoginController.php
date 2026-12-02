<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class LoginController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('login'); // Buat view login sederhana nanti
    }

    public function auth()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Simpan session
            session()->set([
                'id_user'   => $user['id_user'],
                'username'  => $user['username'],
                'role'      => $user['role'],
                'id_cabor'  => $user['id_cabor'],
                'isLoggedIn'=> true,
            ]);

            // Redirect berdasarkan role
            if ($user['role'] === 'superadmin') {
                return redirect()->to(base_url('superadmin/dashboard'));
            } elseif ($user['role'] === 'admin') {
                return redirect()->to(base_url('admin/dashboard'));
            } elseif ($user['role'] === 'admin_cabor') {
                return redirect()->to(base_url('admin-cabor/dashboard-cabor'));
            } elseif ($user['role'] === 'admin_berita') {
                return redirect()->to(base_url('admin-berita'));
            }
        }

        return redirect()->back()->with('error', 'Username atau password salah.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('/login'));
    }
}
