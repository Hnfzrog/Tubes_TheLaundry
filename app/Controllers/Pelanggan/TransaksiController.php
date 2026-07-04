<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\PelangganModel;
use App\Models\DetailTransaksiModel;

class TransaksiController extends BaseController
{
    public function index()
    {
        $pelangganModel = new PelangganModel();
        $pelanggan = $pelangganModel->where('id_user', session()->get('id_user'))->first();
        
        if (!$pelanggan) {
            return redirect()->to('/login')->with('error', 'Data pelanggan tidak ditemukan.');
        }

        $transaksiModel = new TransaksiModel();
        
        $db      = \Config\Database::connect();
        $builder = $db->table('transaksi');
        $builder->select('transaksi.*');
        $builder->where('id_pelanggan', $pelanggan['id_pelanggan']);
        $builder->orderBy('created_at', 'DESC');
        
        $data['transaksis'] = $builder->get()->getResultArray();
        $data['title'] = 'Riwayat Transaksi Saya';

        return view('pelanggan/transaksi/index', $data);
    }

    public function create()
    {
        $layananModel = new \App\Models\LayananModel();
        $data['layanans'] = $layananModel->where('is_active', 1)->findAll();
        $data['title'] = 'Buat Pesanan Baru';
        return view('pelanggan/transaksi/create', $data);
    }

    public function store()
    {
        $pelangganModel = new PelangganModel();
        $pelanggan = $pelangganModel->where('id_user', session()->get('id_user'))->first();
        
        $transaksiModel = new TransaksiModel();
        $detailTransaksiModel = new DetailTransaksiModel();
        $layananModel = new \App\Models\LayananModel();

        $db = \Config\Database::connect();
        $db->transStart();

        $catatan = $this->request->getPost('catatan');
        $layanans = $this->request->getPost('layanan'); // array of id_layanan => berat_kg

        $kodeTransaksi = 'TRX-' . date('Ymd') . '-' . rand(1000, 9999);
        
        $transaksiId = $transaksiModel->insert([
            'kode_transaksi' => $kodeTransaksi,
            'id_pelanggan'   => $pelanggan['id_pelanggan'],
            'tanggal_masuk'  => date('Y-m-d'),
            'status'         => 'pending',
            'total_harga'    => 0,
            'catatan'        => $catatan,
            'created_by'     => session()->get('id_user')
        ]);

        $totalHarga = 0;
        $estimasiTerlama = 0;

        if ($layanans) {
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
        }

        $tanggalSelesai = date('Y-m-d', strtotime("+$estimasiTerlama days"));

        $transaksiModel->update($transaksiId, [
            'total_harga' => $totalHarga,
            'tanggal_selesai' => $tanggalSelesai
        ]);

        $db->transComplete();

        return redirect()->to('/pelanggan/transaksi')->with('success', 'Pesanan berhasil dibuat!');
    }
}
