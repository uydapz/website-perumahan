<?php

namespace App\Http\Controllers;

use App\Models\Rumah;
use Illuminate\Http\Request;

class SerahTerimaController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.serah-terima',[
            'title' => 'Serah Terima',
            'rumah' => Rumah::with(['konsumen','perumahan'])->get()
        ]);
    }
}
