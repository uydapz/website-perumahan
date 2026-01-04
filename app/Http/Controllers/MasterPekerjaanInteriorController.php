<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MasterPekerjaanInteriorController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.master-pekerjaaninterior',[
            'title' => 'Master Pekerjaan Interior',
            'induk' => 'Opname Interior',
        ]);
    }
}
