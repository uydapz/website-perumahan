<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DesignEngineeringController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.design-engineer',[
            'title' => 'Design Engineering',
        ]);
    }
}
