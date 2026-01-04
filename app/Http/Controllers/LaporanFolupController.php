<?php

namespace App\Http\Controllers;

use App\Models\Folup;
use Illuminate\Http\Request;

class LaporanFolupController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.laporan-folup',[
            'title' => 'Laporan Follow Up',
            'induk' => 'Laporan',
            'folup' => Folup::with(['konsumen'])->get()
        ]);
    }
}
