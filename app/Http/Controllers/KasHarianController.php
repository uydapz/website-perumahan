<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KasHarianController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.kas-harian',[
            'title' => 'Kas Harian',
        ]);
    }
}
