<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\PelangganModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $transaksiModel = new TransaksiModel();
        $pelangganModel = new PelangganModel();

        $pelanggan = $pelangganModel->where('id_user', session()->get('id_user'))->first();
        $idPelanggan = $pelanggan ? $pelanggan['id_pelanggan'] : 0;

        $data = [
            'title'             => 'Pelanggan Dashboard - TheLaundry',
            'total_transaksi'   => $transaksiModel->where('id_pelanggan', $idPelanggan)->countAllResults(),
            'transaksi_aktif'   => $transaksiModel->where('id_pelanggan', $idPelanggan)->whereIn('status', ['pending', 'proses', 'selesai'])->countAllResults()
        ];

        return view('pelanggan/dashboard/index', $data);
    }
}
