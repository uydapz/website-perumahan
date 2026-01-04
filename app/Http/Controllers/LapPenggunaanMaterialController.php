<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapPenggunaanMaterialController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-penggunaanmaterial',[
            'title' => 'Laporan Penggunaan Material',
            'induk' => 'Laporan',
        ]);
    }
}
