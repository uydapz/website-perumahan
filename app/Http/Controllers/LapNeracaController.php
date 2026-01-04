<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapNeracaController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-neraca',[
            'title' => 'Laporan Neraca',
            'induk' => 'Akuntansi',
        ]);
    }
}
