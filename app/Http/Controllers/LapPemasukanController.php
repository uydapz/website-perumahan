<?php

namespace App\Http\Controllers;

use App\Models\Rumah;
use Illuminate\Http\Request;

class LapPemasukanController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-pemasukan',[
            'title' => 'Laporan Pemasukan',
            'induk' => 'Laporan',
            'lap_pemasukan' => Rumah::all()
        ]);
    }

    public function read($id){
        $fla = Rumah::findOrFail($id);

        return view('components.pages.read-laporan-pemasukan',[
            'induk' => 'Laporan All',   
            'title' => 'Laporan Rumah Unit ' .  $fla->blok,
            'rumah' => $fla
        ]);
    }
}
