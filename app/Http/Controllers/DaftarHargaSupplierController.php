<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DaftarHargaSupplierController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.daftar-hargasupplier',[
            'title' => 'Daftar Harga Supplier',
        ]);
    }
}
