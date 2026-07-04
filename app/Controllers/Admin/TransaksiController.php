<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\PelangganModel;
use App\Models\LayananModel;
use App\Models\DetailTransaksiModel;

class TransaksiController extends BaseController
{
    public function index()
    {
        $transaksiModel = new TransaksiModel();
        $db      = \Config\Database::connect();
        $builder = $db->table('transaksi');
        $builder->select('transaksi.*, pelanggan.nama_lengkap');
        $builder->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan');
        $builder->orderBy('transaksi.created_at', 'DESC');
        $data['transaksis'] = $builder->get()->getResultArray();
        
        $data['title'] = 'Data Transaksi';
        return view('admin/transaksi/index', $data);
    }

    public function create()
    {
        $pelangganModel = new PelangganModel();
        $layananModel = new LayananModel();

        $data['pelanggans'] = $pelangganModel->findAll();
        $data['layanans'] = $layananModel->where('is_active', 1)->findAll();
        $data['title'] = 'Tambah Transaksi Baru';
        return view('admin/transaksi/create', $data);
    }

    public function store()
    {
        $transaksiModel = new TransaksiModel();
        $detailTransaksiModel = new DetailTransaksiModel();
        $layananModel = new LayananModel();

        $db = \Config\Database::connect();
        $db->transStart();

        $idPelanggan = $this->request->getPost('id_pelanggan');
        $catatan = $this->request->getPost('catatan');
        $layanans = $this->request->getPost('layanan'); // array of id_layanan => berat_kg

        $kodeTransaksi = 'TRX-' . date('Ymd') . '-' . rand(1000, 9999);
        
        $transaksiId = $transaksiModel->insert([
            'kode_transaksi' => $kodeTransaksi,
            'id_pelanggan'   => $idPelanggan,
            'tanggal_masuk'  => date('Y-m-d'),
            'status'         => 'pending',
            'total_harga'    => 0, // dihitung nanti
            'catatan'        => $catatan,
            'created_by'     => session()->get('id_user')
        ]);

        $totalHarga = 0;
        $estimasiTerlama = 0;

        foreach ($layanans as $idLayanan => $berat) {
            if ($berat > 0) {
                $layanan = $layananModel->find($idLayanan);
                $subtotal = $layanan['harga_per_kg'] * $berat;
                $totalHarga += $subtotal;

                if ($layanan['estimasi_hari'] > $estimasiTerlama) {
                    $estimasiTerlama = $layanan['estimasi_hari'];
                }

                $detailTransaksiModel->insert([
                    'id_transaksi' => $transaksiId,
                    'id_layanan'   => $idLayanan,
                    'berat_kg'     => $berat,
                    'harga_satuan' => $layanan['harga_per_kg'],
                    'subtotal'     => $subtotal
                ]);
            }
        }

        $tanggalSelesai = date('Y-m-d', strtotime("+$estimasiTerlama days"));

        $transaksiModel->update($transaksiId, [
            'total_harga' => $totalHarga,
            'tanggal_selesai' => $tanggalSelesai
        ]);

        $db->transComplete();

        return redirect()->to('/admin/transaksi')->with('success', 'Transaksi berhasil dibuat');
    }

    public function updateStatus($id)
    {
        $transaksiModel = new TransaksiModel();
        $status = $this->request->getPost('status');

        $transaksiModel->update($id, [
            'status' => $status
        ]);

        return redirect()->to('/admin/transaksi')->with('success', 'Status Transaksi berhasil diupdate');
    }
}
