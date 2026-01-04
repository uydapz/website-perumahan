<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MasterHPPRekapController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.master-hpprekap',[
            'title' => 'Master HPP Rekap',
            'induk' => 'Laporan',
        ]);
    }
}
