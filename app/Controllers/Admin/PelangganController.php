<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PelangganModel;
use App\Models\UserModel;

class PelangganController extends BaseController
{
    public function index()
    {
        $pelangganModel = new PelangganModel();
        $data['pelanggans'] = $pelangganModel->findAll();
        $data['title'] = 'Data Pelanggan';
        return view('admin/pelanggan/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Pelanggan';
        return view('admin/pelanggan/create', $data);
    }

    public function store()
    {
        $userModel = new UserModel();
        $pelangganModel = new PelangganModel();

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

        return redirect()->to('/admin/pelanggan')->with('success', 'Pelanggan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pelangganModel = new PelangganModel();
        $data['pelanggan'] = $pelangganModel->find($id);
        $data['title'] = 'Edit Pelanggan';
        return view('admin/pelanggan/edit', $data);
    }

    public function update($id)
    {
        $pelangganModel = new PelangganModel();
        $pelangganModel->update($id, [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'no_hp'        => $this->request->getPost('no_hp'),
            'alamat'       => $this->request->getPost('alamat')
        ]);
        return redirect()->to('/admin/pelanggan')->with('success', 'Data Pelanggan berhasil diupdate');
    }
}
