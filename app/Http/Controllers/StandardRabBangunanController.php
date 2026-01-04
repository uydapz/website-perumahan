<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StandardRabBangunanController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.std-rabbangunan',[
            'title' => 'Standard RAB Bangunan',
            'induk' => 'Standard RAB',
        ]);
    }
}
