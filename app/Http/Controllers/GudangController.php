<?php

namespace App\Http\Controllers;

use App\Models\Rumah;
use Illuminate\Http\Request;

class GudangController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.gudang',[
            'title' => 'Gudang',
            'gudang' => Rumah::all()
        ]);
    }
}
