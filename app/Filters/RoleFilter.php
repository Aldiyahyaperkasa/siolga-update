<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Cek apakah user sudah login
        if (! $session->get('isLoggedIn')) {
            return redirect()->to(base_url('/login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        // Cek apakah role sesuai dengan filter yang diminta
        if ($arguments && !in_array($session->get('role'), $arguments)) {
            return redirect()->to(base_url('/login'))->with('error', 'Akses ditolak.');
        }

        // Jika sesuai, lanjutkan
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak digunakan
    }
}
