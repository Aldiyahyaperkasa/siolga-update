<?php

namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\CaborModel;

class UsersController extends BaseController
{
    protected $userModel;
    protected $caborModel;

    public function __construct()
    {
        $this->userModel  = new UserModel();
        $this->caborModel = new CaborModel();
    }

    private function checkAccess()
    {
        if (session()->get('role') !== 'superadmin') {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }
    }

    public function index()
    {
        $this->checkAccess();

        $role   = $this->request->getGet('role');
        $search = $this->request->getGet('search');

        $query = $this->userModel
            ->select('users.*, cabor.nama_cabor, cabor.kode_cabor')
            ->join('cabor', 'cabor.id_cabor = users.id_cabor', 'left');

        if ($role) {
            $query->where('users.role', $role);
        }

        if ($search) {
            $query->groupStart()
                  ->like('users.nama_lengkap', $search)
                  ->orLike('users.username', $search)
                  ->orLike('users.email', $search)
                  ->groupEnd();
        }

        $data = [
            'users'        => $query->paginate(10, 'users'),
            'pager'        => $query->pager,
            'selectedRole' => $role,
            'search'       => $search
        ];

        return view('superadmin/users/index', $data);
    }

    public function create()
    {
        $this->checkAccess();

        return view('superadmin/users/create', [
            'cabors' => $this->caborModel->findAll()
        ]);
    }

    public function store()
    {
        $this->checkAccess();

        $role = $this->request->getPost('role');

        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'email'        => $this->request->getPost('email'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => $role,
            'id_cabor'     => ($role === 'admin_cabor') ? $this->request->getPost('id_cabor') : null
        ];

        $this->userModel->save($data);

        return redirect()->to('superadmin/users')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $this->checkAccess();

        return view('superadmin/users/edit', [
            'user'   => $this->userModel->find($id),
            'cabors' => $this->caborModel->findAll()
        ]);
    }

    public function update($id)
    {
        $this->checkAccess();

        $role = $this->request->getPost('role');

        $data = [
            'id_user'      => $id,
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'email'        => $this->request->getPost('email'),
            'role'         => $role,
            'id_cabor'     => ($role === 'admin_cabor') ? $this->request->getPost('id_cabor') : null
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );
        }

        $this->userModel->save($data);

        return redirect()->to('superadmin/users')->with('success', 'User berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->checkAccess();

        $this->userModel->delete($id);
        return redirect()->to('superadmin/users')->with('success', 'User berhasil dihapus.');
    }
}
