<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    //
    public function index(){
        $tasks = auth()->user()->tasks;

        return view('tasks.index', compact('tasks'));
    }
}
