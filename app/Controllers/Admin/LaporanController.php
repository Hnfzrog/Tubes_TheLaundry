<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class LaporanController extends BaseController
{
    public function filter()
    {
        $data['title'] = 'Laporan Transaksi';
        
        $tgl_mulai = $this->request->getGet('tgl_mulai') ?? date('Y-m-01');
        $tgl_sampai = $this->request->getGet('tgl_sampai') ?? date('Y-m-t');

        $db      = \Config\Database::connect();
        $builder = $db->table('transaksi');
        $builder->select('transaksi.*, pelanggan.nama_lengkap');
        $builder->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan');
        $builder->where("transaksi.tanggal_masuk >=", $tgl_mulai);
        $builder->where("transaksi.tanggal_masuk <=", $tgl_sampai);
        $builder->orderBy('transaksi.tanggal_masuk', 'ASC');
        
        $transaksis = $builder->get()->getResultArray();

        $totalPendapatan = 0;
        foreach ($transaksis as $t) {
            $totalPendapatan += $t['total_harga'];
        }

        $data['transaksis'] = $transaksis;
        $data['tgl_mulai'] = $tgl_mulai;
        $data['tgl_sampai'] = $tgl_sampai;
        $data['total_pendapatan'] = $totalPendapatan;

        return view('admin/laporan/filter', $data);
    }
}
