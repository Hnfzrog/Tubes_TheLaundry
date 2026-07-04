<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LayananModel;

class LayananController extends BaseController
{
    public function index()
    {
        $layananModel = new LayananModel();
        $data['layanans'] = $layananModel->findAll();
        $data['title'] = 'Data Layanan';
        return view('admin/layanan/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Layanan';
        return view('admin/layanan/create', $data);
    }

    public function store()
    {
        $layananModel = new LayananModel();
        $layananModel->insert([
            'nama_layanan'  => $this->request->getPost('nama_layanan'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'harga_per_kg'  => $this->request->getPost('harga_per_kg'),
            'estimasi_hari' => $this->request->getPost('estimasi_hari'),
            'is_active'     => $this->request->getPost('is_active') ?? 1
        ]);
        return redirect()->to('/admin/layanan')->with('success', 'Layanan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $layananModel = new LayananModel();
        $data['layanan'] = $layananModel->find($id);
        $data['title'] = 'Edit Layanan';
        return view('admin/layanan/edit', $data);
    }

    public function update($id)
    {
        $layananModel = new LayananModel();
        $layananModel->update($id, [
            'nama_layanan'  => $this->request->getPost('nama_layanan'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
            'harga_per_kg'  => $this->request->getPost('harga_per_kg'),
            'estimasi_hari' => $this->request->getPost('estimasi_hari'),
            'is_active'     => $this->request->getPost('is_active')
        ]);
        return redirect()->to('/admin/layanan')->with('success', 'Layanan berhasil diupdate');
    }

    public function delete($id)
    {
        $layananModel = new LayananModel();
        $layananModel->delete($id);
        return redirect()->to('/admin/layanan')->with('success', 'Layanan berhasil dihapus');
    }
}
