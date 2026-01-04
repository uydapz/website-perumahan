<?php

namespace App\Http\Controllers;

use App\Models\Rumah;
use Illuminate\Http\Request;

class LaporanAllController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.laporan-all',[
            'title' => 'Laporan All',
            'rumah' => Rumah::with(['konsumen','perumahan'])->get()
        ]);
    }
    
    public function read($id){

        $fla = Rumah::findOrFail($id);

        return view('components.pages.read-laporan-all',[
            'induk' => 'Laporan All',   
            'title' => 'Laporan Rumah Unit ' .  $fla->blok,
            'rumah' => $fla
        ]);
    }
}
