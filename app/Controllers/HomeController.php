<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LayananModel;

class HomeController extends BaseController
{
    public function index()
    {
        // Jika user sudah login, arahkan langsung ke dashboard sesuai role
        if (session()->get('isLoggedIn')) {
            if (session()->get('role') === 'admin') {
                return redirect()->to('/admin/dashboard');
            } else {
                return redirect()->to('/pelanggan/dashboard');
            }
        }
        
        $layananModel = new LayananModel();
        $data['layanans'] = $layananModel->where('is_active', 1)->findAll();
        
        $data['title'] = 'TheLaundry - Layanan Cuci Pakaian Premium';
        return view('pages/landing', $data);
    }
}
