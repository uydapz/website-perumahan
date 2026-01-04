<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapPengadaanBarangController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-pengadaanbarang',[
            'title' => 'Laporan Pengadaan Barang',
            'induk' => 'Laporan',
        ]);
    }
}
