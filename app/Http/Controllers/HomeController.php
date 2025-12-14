<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function introduction(){

        $stats = [
                    'users' => 0,
                    'sales' => 0,
                    'messages' => 0
        ];

        return view('dashboard', compact('stats'));
    }
    public function menu(){
        return view('menu');
    }
    public function contact(){
        return view('contact');
    }
    public function profile(){
            $user = Auth::user();
            return view('profile', compact('user'));
    }
    public function setting(){
        return view('setting');
    }

}
