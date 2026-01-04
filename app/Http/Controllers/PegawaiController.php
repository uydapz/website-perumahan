<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.pegawai',[
            'title' => 'Pegawai',
            'induk' => 'Master Data',
            'user' => User::get()
        ]);
    }
}
