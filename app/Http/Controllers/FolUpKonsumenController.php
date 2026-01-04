<?php

namespace App\Http\Controllers;

use App\Models\Folup;
use Illuminate\Http\Request;

class FolUpKonsumenController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.folup-konsumen',[
            'title' => 'Follow Up Konsumen',
            'induk' => 'Konsumen',
            'folup' => Folup::with(['konsumen'])->get()
        ]);
    }
}
