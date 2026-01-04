<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapLabaRugiController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-labarugi',[
            'title' => 'Laporan Laba Rugi',
            'induk' => 'Akuntansi',
        ]);
    }
}
