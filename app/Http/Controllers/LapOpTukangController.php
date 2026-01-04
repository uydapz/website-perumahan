<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapOpTukangController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-optukang',[
            'title' => 'Laporan Op Tukang',
            'induk' => 'Laporan',
        ]);
    }
}
