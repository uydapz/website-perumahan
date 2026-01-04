<?php

namespace App\Http\Controllers;

use App\Models\Rumah;
use Illuminate\Http\Request;

class LapKasHarianController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-kasHarian',[
            'title' => 'Laporan Kas Harian',
            'induk' => 'Laporan',
            'lap_kas' => Rumah::all()
        ]);
    }
}
