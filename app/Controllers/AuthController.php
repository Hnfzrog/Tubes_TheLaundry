<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\PelangganModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to(session()->get('role') === 'admin' ? '/admin/dashboard' : '/pelanggan/dashboard');
        }
        return view('auth/login');
    }

    public function processLogin()
    {
        $userModel = new UserModel();
        $username  = $this->request->getPost('username');
        $password  = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user && password_verify((string)$password, $user['password'])) {
            session()->set([
                'id_user'    => $user['id_user'],
                'username'   => $user['username'],
                'role'       => $user['role'],
                'isLoggedIn' => true,
            ]);

            return redirect()->to($user['role'] === 'admin' ? '/admin/dashboard' : '/pelanggan/dashboard');
        }

        return redirect()->back()->with('error', 'Username atau Password salah.');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function processRegister()
    {
        $rules = [
            'username'     => 'required|min_length[3]|is_unique[users.username]',
            'email'        => 'required|valid_email|is_unique[users.email]',
            'password'     => 'required|min_length[6]',
            'nama_lengkap' => 'required',
            'no_hp'        => 'required',
            'alamat'       => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $pelangganModel = new PelangganModel();

        // Transaction untuk memastikan kedua tabel terisi
        $db = \Config\Database::connect();
        $db->transStart();

        $userModel->insert([
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash((string)$this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'     => 'pelanggan'
        ]);

        $userId = $userModel->getInsertID();

        $pelangganModel->insert([
            'id_user'      => $userId,
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'no_hp'        => $this->request->getPost('no_hp'),
            'alamat'       => $this->request->getPost('alamat')
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat pendaftaran.');
        }

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
