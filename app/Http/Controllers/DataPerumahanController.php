<?php

namespace App\Http\Controllers;

use App\Models\Rumah;
use Illuminate\Http\Request;

class DataPerumahanController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.data-perumahan',[
            'title' => 'Data Perumahan',
            'induk' => 'Konsumen',
            'rumah' => Rumah::with(['konsumen','perumahan'])->get()
        ]);
    }
}
