<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OpInteriorController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.op-interior',[
            'title' => 'Opname Interior',
            'induk' => 'Opname Interior',
        ]);
    }
}
