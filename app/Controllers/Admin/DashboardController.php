<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PelangganModel;
use App\Models\TransaksiModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $pelangganModel = new PelangganModel();
        $transaksiModel = new TransaksiModel();

        $data = [
            'title'           => 'Admin Dashboard - TheLaundry',
            'total_pelanggan' => $pelangganModel->countAllResults(),
            'total_transaksi' => $transaksiModel->countAllResults(),
            'transaksi_baru'  => $transaksiModel->where('status', 'pending')->countAllResults()
        ];

        return view('admin/dashboard/index', $data);
    }
}
