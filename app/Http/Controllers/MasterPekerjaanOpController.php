<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MasterPekerjaanOpController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.master-pekerjaanop',[
            'title' => 'Master Pekerjaan Opname',
            'induk' => 'Opname Tukang',
        ]);
    }
}
