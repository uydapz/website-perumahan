<?php

namespace App\Http\Controllers;

use App\Models\Rumah;
use Illuminate\Http\Request;

class PermintaanSpbController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.permintaan-spb',[
            'title' => 'Permintaan SPB',
            'p_spb' => Rumah::all()
        ]);
    }
}
