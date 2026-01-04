<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapStokGudangController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-stokgudang',[
            'title' => 'Laporan Stok Gudang',
            'induk' => 'Laporan',
        ]);
    }
}
