<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GiftboxController extends Controller
{
    public function customisegiftbox(){
        return view('customisegiftbox');
    }
   
    public function giftboxcustome(){
        return view('giftboxcustome');
    }
}
