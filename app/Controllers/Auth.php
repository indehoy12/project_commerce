<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class Auth extends BaseController
{
    protected $customerModel;

    public function __construct()
    {
        $this->customerModel = new CustomerModel();
    }

    // Halaman Login Customer
    public function login()
    {
        if (session()->get('customer_logged_in')) {
            return redirect()->to('/shop');
        }
        return view('auth/login');
    }

    public function loginProcess()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $customer = $this->customerModel->where('email', $email)->first();

        if (!$customer || !password_verify($password, $customer['password'])) {
            return redirect()->back()
                ->with('error', 'Email atau password salah!')
                ->withInput();
        }

        session()->set([
            'customer_logged_in' => true,
            'customer_id'        => $customer['id'],
            'user_nama'          => $customer['nama'],
            'user_email'         => $customer['email'],
            'user_hp'            => $customer['no_hp'],
        ]);

        return redirect()->to('/shop')
            ->with('success', 'Selamat datang, ' . $customer['nama'] . '!');
    }

    // Halaman Register Customer
    public function register()
    {
        if (session()->get('customer_logged_in')) {
            return redirect()->to('/login');
        }
        return view('auth/register');
    }

    public function registerProcess()
    {
        $nama     = $this->request->getPost('nama');
        $email    = trim(strtolower($this->request->getPost('email')));
        $password = $this->request->getPost('password');
        $no_hp    = $this->request->getPost('no_hp');

        if ($this->customerModel->where('email', $email)->first()) {
            return redirect()->back()
                ->with('error', 'Email sudah terdaftar!')
                ->withInput();
        }

        $data = [
            'nama'     => $nama,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'no_hp'    => $no_hp,
        ];

        if (!$this->customerModel->insert($data)) {
            dd($this->customerModel->errors()); // 🔥 DEBUG
        }

        return redirect()->to('/login')
            ->with('success', 'Akun berhasil dibuat! Silakan login 👍');
    }

    // =====================
    // LUPA PASSWORD
    // =====================

    public function lupaPassword()
    {
        return view('auth/lupa_password');
    }

    public function lupaPasswordProcess()
    {
        $email = trim(strtolower($this->request->getPost('email')));
        $no_hp = trim($this->request->getPost('no_hp'));

        $customer = $this->customerModel->where('email', $email)
                                        ->where('no_hp', $no_hp)
                                        ->first();

        if (!$customer) {
            return redirect()->back()
                ->with('error', 'Email dan No HP tidak cocok atau tidak terdaftar!')
                ->withInput();
        }

        // Buat token unik
        $token = bin2hex(random_bytes(16));
        $expires = date('Y-m-d H:i:s', strtotime('+30 minutes'));

        $this->customerModel->update($customer['id'], [
            'reset_token'   => $token,
            'reset_expires' => $expires,
        ]);

        return redirect()->to('/reset-password/' . $token)
            ->with('success', 'Identitas cocok! Silakan buat password baru.');
    }

    // =====================
    // RESET PASSWORD
    // =====================

    public function resetPassword($token)
    {
        $customer = $this->customerModel
            ->where('reset_token', $token)
            ->where('reset_expires >', date('Y-m-d H:i:s'))
            ->first();

        if (!$customer) {
            return redirect()->to('/lupa-password')
                ->with('error', 'Link reset tidak valid atau sudah kadaluarsa (30 menit).');
        }

        return view('auth/reset_password', ['token' => $token]);
    }

    public function resetPasswordProcess()
    {
        $token    = $this->request->getPost('token');
        $password = $this->request->getPost('password');
        $konfirm  = $this->request->getPost('konfirmasi_password');

        if ($password !== $konfirm) {
            return redirect()->back()
                ->with('error', 'Password dan konfirmasi tidak cocok!')
                ->withInput();
        }

        if (strlen($password) < 6) {
            return redirect()->back()
                ->with('error', 'Password minimal 6 karakter!')
                ->withInput();
        }

        $customer = $this->customerModel
            ->where('reset_token', $token)
            ->where('reset_expires >', date('Y-m-d H:i:s'))
            ->first();

        if (!$customer) {
            return redirect()->to('/lupa-password')
                ->with('error', 'Token tidak valid atau kadaluarsa.');
        }

        $this->customerModel->update($customer['id'], [
            'password'      => password_hash($password, PASSWORD_DEFAULT),
            'reset_token'   => null,
            'reset_expires' => null,
        ]);

        return redirect()->to('/login')
            ->with('success', 'Password berhasil direset! Silakan login.');
    }
    // Logout Customer
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')
            ->with('success', 'Berhasil keluar. Sampai jumpa!');
    }
}
