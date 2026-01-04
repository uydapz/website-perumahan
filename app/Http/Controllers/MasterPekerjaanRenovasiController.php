<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MasterPekerjaanRenovasiController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.master-pekerjaanrenovasi',[
            'title' => 'Master Pekerjaan Renovasi',
            'induk' => 'Opname Renovasi',
        ]);
    }
}
