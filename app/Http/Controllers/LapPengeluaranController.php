<?php

namespace App\Http\Controllers;

use App\Models\Rumah;
use Illuminate\Http\Request;

class LapPengeluaranController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.lap-pengeluaran',[
            'title' => 'Laporan Pengeluaran',
            'induk' => 'Laporan',
            'lap_pengeluaran' => Rumah::all()
        ]);
    }
    
    public function read($id){
        $fla = Rumah::findOrFail($id);

        return view('components.pages.read-laporan-pengeluaran',[
            'induk' => 'Laporan All',   
            'title' => 'Laporan Rumah Unit ' .  $fla->blok,
            'rumah' => $fla
        ]);
    }
}
