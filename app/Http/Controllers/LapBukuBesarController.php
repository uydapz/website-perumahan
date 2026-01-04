<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapBukuBesarController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-bukubesar',[
            'title' => 'Laporan Buku Besar',
            'induk' => 'Akuntansi',
        ]);
    }
}
