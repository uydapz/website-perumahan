<?php

namespace App\Http\Controllers;

use App\Models\Konsumen;
use Illuminate\Http\Request;

class DataKonsumenController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.data-konsumen',[
            'title' => 'Data Konsumen',
            'induk' => 'Konsumen',
            'konsumen' => Konsumen::all()
        ]);
    }
}
