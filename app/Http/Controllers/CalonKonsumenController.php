<?php

namespace App\Http\Controllers;

use App\Models\Konsumen;
use Illuminate\Http\Request;

class CalonKonsumenController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.calon-konsumen',[
            'title' => 'Calon Konsumen',
            'induk' => 'Konsumen',
            'konsumen' => Konsumen::all()
        ]);
    }
}
