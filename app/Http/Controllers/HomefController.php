<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Auth;
use Illuminate\Http\Request;



class HomefController extends Controller
{   

    public function index(){
        
        // echo "FEfe";
        
        return view('home');
    }
    
    public function cart(){
        
        return view('cart');
    }
}
