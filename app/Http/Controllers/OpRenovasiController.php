<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OpRenovasiController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.op-renovasi',[
            'title' => 'Opname Renovasi',
            'induk' => 'Opname Renovasi',
        ]);
    }
}
