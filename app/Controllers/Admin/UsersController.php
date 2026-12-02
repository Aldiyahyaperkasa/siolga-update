<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\CaborModel;

class UsersController extends BaseController
{
    protected $userModel;
    protected $caborModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->caborModel = new CaborModel();
    }

    private function clearLandingCache()
    {
        $cache = \Config\Services::cache();
        $cache->delete('landing_page_html');
    } 

    public function index()
    {
        // Hanya role admin yang boleh
        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Akses ditolak.');
        }

        // Ambil input filter
        $role = $this->request->getGet('role');
        $search = $this->request->getGet('search');

        $userModel = $this->userModel
            ->select('users.*, cabor.nama_cabor')
            ->join('cabor', 'cabor.id_cabor = users.id_cabor', 'left');

        if ($role) {
            $userModel->where('users.role', $role);
        }

        if ($search) {
            $userModel->groupStart()
                    ->like('users.nama_lengkap', $search)
                    ->orLike('users.username', $search)
                    ->orLike('users.email', $search)
                    ->groupEnd();
        }

        // Pagination
        $perPage = 10; // ubah sesuai kebutuhan
        $data['users'] = $userModel->paginate($perPage, 'users');
        $data['pager'] = $userModel->pager;

        // Kirim variabel tambahan ke view
        $data['selectedRole'] = $role;
        $data['search'] = $search;

        return view('admin/users/view_users', $data);
    }


    public function create()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Akses ditolak.');
        }

        $data['cabors'] = $this->caborModel->findAll();
        return view('admin/users/create_users', $data);
    }

    public function store()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Akses ditolak.');
        }

        $this->userModel->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'role' => $this->request->getPost('role'),
            'id_cabor' => $this->request->getPost('id_cabor') ?: null,
        ]);

        $this->clearLandingCache(); 

        return redirect()->to(base_url('admin/users'))->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Akses ditolak.');
        }

        $data['user']   = $this->userModel->find($id);
        $data['cabors'] = $this->caborModel->findAll();
        
        return view('admin/users/edit_users', $data);
    }

    public function update($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Akses ditolak.');
        }

        $role = $this->request->getPost('role');

        $data = [
            'id_user'      => $id,
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'role'         => $role,
        ];

        // LOGIKA UTAMA (INI KUNCI)
        if ($role === 'admin_cabor') {
            $data['id_cabor'] = $this->request->getPost('id_cabor');
        } else {
            $data['id_cabor'] = null;
        }

        // Password opsional
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );
        }

        $this->userModel->save($data);

        $this->clearLandingCache(); 

        return redirect()->to(base_url('admin/users'))
                        ->with('success', 'User berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Akses ditolak.');
        }

        $this->userModel->delete($id);
        
        $this->clearLandingCache(); 
        return redirect()->to(base_url('admin/users'))->with('success', 'User berhasil dihapus.');
    }
}
