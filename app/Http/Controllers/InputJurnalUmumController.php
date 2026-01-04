<?php

namespace App\Http\Controllers;

use App\Models\Perumahan;
use Illuminate\Http\Request;

class InputJurnalUmumController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.input-jurnalumum',[
            'title' => 'Input Jurnal Umum',
            'induk' => 'Akuntansi',
            'perumahan' => Perumahan::all()
        ]);
    }
}
