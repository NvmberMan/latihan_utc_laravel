<?php

namespace App\Http\Controllers;

use App\Models\Events;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        //3. Menampilkan 5 event yang akan datang
        $events = Events::limit(5)->get();

        return view('home', compact('events'));
    }
}
