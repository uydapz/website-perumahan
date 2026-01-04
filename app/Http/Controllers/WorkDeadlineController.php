<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WorkDeadlineController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.work-deadline',[
            'title' => 'Pekerjaan Deadline',
            'induk' => 'Log Pekerjaan',
        ]);
    }
}
