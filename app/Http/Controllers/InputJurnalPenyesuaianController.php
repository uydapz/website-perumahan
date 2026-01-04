<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InputJurnalPenyesuaianController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.input-jurnalpenyesuaian',[
            'title' => 'Input Jurnal Penyesuaian',
            'induk' => 'Akuntansi',
        ]);
    }
}
