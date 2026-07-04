<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Models\PelangganModel;
use App\Models\UserModel;

class ProfilController extends BaseController
{
    public function index()
    {
        $pelangganModel = new PelangganModel();
        $userModel = new UserModel();

        $data['user'] = $userModel->find(session()->get('id_user'));
        $data['pelanggan'] = $pelangganModel->where('id_user', session()->get('id_user'))->first();
        $data['title'] = 'Profil Saya';

        return view('pelanggan/profil/index', $data);
    }

    public function update()
    {
        $pelangganModel = new PelangganModel();
        $pelanggan = $pelangganModel->where('id_user', session()->get('id_user'))->first();

        $pelangganModel->update($pelanggan['id_pelanggan'], [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'no_hp'        => $this->request->getPost('no_hp'),
            'alamat'       => $this->request->getPost('alamat')
        ]);

        return redirect()->to('/pelanggan/profil')->with('success', 'Profil berhasil diupdate');
    }
}
