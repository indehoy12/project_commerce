<?php

namespace App\Controllers;

use App\Models\AdminModel;

class AuthAdmin extends BaseController
{
    protected $adminModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
    }

    // ── Halaman Login Admin ─────────────────────────────────────────────────
    public function login()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to('/admin');
        }

        return view('admin/auth/login');
    }

    public function loginProcess()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $admin = $this->adminModel->findByEmail($email);

        if (! $admin || ! password_verify($password, $admin['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->set([
            'admin_logged_in' => true,
            'admin_id'        => $admin['id'],
            'admin_nama'      => $admin['nama'],
            'admin_email'     => $admin['email'],
        ]);

        return redirect()->to('/admin')->with('success', 'Selamat datang, ' . $admin['nama'] . '!');
    }

    // ── Logout Admin ────────────────────────────────────────────────────────
    public function logout()
    {
        session()->destroy();
        // ✅ Redirect ke login ADMIN, bukan login customer
        return redirect()->to('/admin/login');
    }
}
