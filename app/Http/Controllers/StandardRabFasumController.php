<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StandardRabFasumController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.std-rabfasum',[
            'title' => 'Standard RAB Fasum',
            'induk' => 'Standard RAB',
        ]);
    }
}
