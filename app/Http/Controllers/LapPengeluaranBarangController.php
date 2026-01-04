<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapPengeluaranBarangController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-pengeluaranbarang',[
            'title' => 'Laporan Pengeluaran Barang',
            'induk' => 'Laporan',
        ]);
    }
}
