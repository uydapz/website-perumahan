<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapJurnalPenyesuaianController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-jurnalpenyesuaian',[
            'title' => 'Laporan Jurnal Penyesuaian',
            'induk' => 'Akuntansi',
        ]);
    }
}
