<?php

namespace App\Http\Controllers;

use App\Models\Deadline;
use Illuminate\Http\Request;

class SetDeadlineController extends Controller
{
    public function __construct() {
        app()->setLocale('id');
    }
    
    public function index(){
        return view('components.pages.set-deadline',[
            'title' => 'Setting Deadline',
            'induk' => 'Setting',
            'deadline' => Deadline::all()
        ]);
    }
}
