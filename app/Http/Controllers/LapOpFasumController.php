<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LapOpFasumController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-opfasum',[
            'title' => 'Laporan Opname Fasum',
            'induk' => 'Laporan',
        ]);
    }
}
