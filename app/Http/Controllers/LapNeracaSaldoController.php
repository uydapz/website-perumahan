<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapNeracaSaldoController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-neracasaldo',[
            'title' => 'Laporan Neraca Saldo',
            'induk' => 'Akuntansi',
        ]);
    }
}
