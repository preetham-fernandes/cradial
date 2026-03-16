<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

if (!function_exists('getslidepanel')) {
    function getslidepanel()
    {
        return DB::table('tbl_home_edit')->select('side_panel_banner')->where('id','=',1)->first(); // Fetch all products
    }
}

if (!function_exists('getcartcount')) {
    function getcartcount()
    {   

    $sessionId = session('custom_session_id');
   $userId = session('user_id');

   if (!empty($sessionId) || !empty($userId)) {
    $query = DB::table('tbl_cart')->where(function ($query) use ($sessionId, $userId) {
        if (!empty($sessionId)) {
            $query->where('session_id', $sessionId);
        }

        if (!empty($userId)) {
            $query->orWhere('user_id', $userId);
        }
    });

    $cartcount = $query->count();
} else {
    $cartcount = 0;
}

return $cartcount;


        
    }
}

if (!function_exists('getwhishlistdata')) {
    function getwhishlistdata($product_id)
    {
        
             if (Session::has('user_id')) {
            // If user is logged in, use their user_id
            $userId= Session::get('user_id');
        } else {
            // Check if a custom session ID exists
            if (!Session::has('custom_session_id')) {
                // Generate and store a new session ID only if it doesn't exist
                $newSessionId = session()->getId(); // Get Laravel's session ID
                Session::put('custom_session_id', $newSessionId);
            }
        
            // Retrieve the stored custom session ID
            $sessionId = Session::get('custom_session_id');
        }



        // $sessionId = session('custom_session_id');
        // $userId = session('user_id');

        $query = DB::table('tbl_wishlist')
            ->select('product_id', 'id', 'wishtype')
            ->where('product_id', $product_id);

        if (!empty($sessionId)) {
            $query->where('session_id', $sessionId);
        } 
        elseif (!empty($userId)) {
            $query->where('user_id', $userId);
        }

        return $query->first();
    }
}


if (!function_exists('getwhislistcartconvert')) {
    function getwhislistcartconvert()
    {   

    //    echo session('custom_session_id');

        $wishlistdata = DB::table('tbl_wishlist')
        ->where(function ($query) {
            $query->where('session_id', '=',Session::get('custom_session_id'));
        })
        ->get();


        // print_r($wishlistdata);
        // die;
        if (!$wishlistdata->isEmpty()) { 
            foreach ($wishlistdata as $wish) {
                $udata['user_id'] = session('user_id');
                $udata['session_id'] = null; // Set to null instead of empty string
        
                DB::table('tbl_wishlist')
                    ->where('id', '=', $wish->id) // Use primary key
                    ->update($udata);
            }
        }
        


        $cartdata = DB::table('tbl_cart')
        ->where(function ($query) {
            $query->where('session_id', session('custom_session_id'));
        })
        ->get();


        if(!empty($cartdata)){

            foreach($cartdata as $cart){

                $cdata['user_id'] = session('user_id');
                
                DB::table('tbl_cart')
                ->where('session_id','=',$cart->session_id)
                ->update($cdata);
            }

        }


        return;
        

       
    }
}



