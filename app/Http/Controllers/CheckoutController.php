<?php

namespace App\Http\Controllers;

use Razorpay\Api\Api;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class CheckoutController extends Controller
{

public function checkoutlogin(Request $request){
    
    
    if (!isset($request->agreepolicy) || $request->agreepolicy == "") {
        
        return redirect('cart')->with('error', 'Please accept Agree Return Policy.');
        
            
    }
    

    if(!Session::has('user_id')){
      session(['checkout_redirect' => (string) Str::uuid()]);
        return redirect('sendotp')->with('error', 'Please login to continue.');
    }


    $user_id="";
    $session_id="";
    if (Session::has('user_id')) {
        // If user is logged in, use their user_id
        $user_id = Session::get('user_id');
    } else {
        // Check if a custom session ID exists
        if (!Session::has('custom_session_id')) {
            // Generate and store a new session ID only if it doesn't exist
            $newSessionId = session()->getId(); // Get Laravel's session ID
            Session::put('custom_session_id', $newSessionId);
            
          
        }
    
        // Retrieve the stored custom session ID
        $session_id = Session::get('custom_session_id');
    }



    $data['checkforuser']= DB::table('tbl_users')
    ->where('id', $user_id)->first();



    // $data['categories']=DB::table('tbl_categories')->where('status','=',1)->where('parent_id','=',NULL)->orderBy('order','asc')->get();
    return view('checkoutlogin',$data);
}
public function checkoutredirect(Request $request){
    
    

    

    if(!Session::has('user_id')){
      session(['checkout_redirect' => (string) Str::uuid()]);
        return redirect('sendotp')->with('error', 'Please login to continue.');
    }


    $user_id="";
    $session_id="";
    if (Session::has('user_id')) {
        // If user is logged in, use their user_id
        $user_id = Session::get('user_id');
    } else {
        // Check if a custom session ID exists
        if (!Session::has('custom_session_id')) {
            // Generate and store a new session ID only if it doesn't exist
            $newSessionId = session()->getId(); // Get Laravel's session ID
            Session::put('custom_session_id', $newSessionId);
            
          
        }
    
        // Retrieve the stored custom session ID
        $session_id = Session::get('custom_session_id');
    }



    $data['checkforuser']= DB::table('tbl_users')
    ->where('id', $user_id)->first();



    // $data['categories']=DB::table('tbl_categories')->where('status','=',1)->where('parent_id','=',NULL)->orderBy('order','asc')->get();
    return view('checkoutlogin',$data);
}

public function checkforaddress(Request $request){

    $user_id="";
    $session_id="";
    if (Session::has('user_id')) {
        // If user is logged in, use their user_id
        $user_id = Session::get('user_id');
    } else {
        
        // Check if a custom session ID exists
        if (!Session::has('custom_session_id')) {
            // Generate and store a new session ID only if it doesn't exist
            $newSessionId = session()->getId(); // Get Laravel's session ID
            Session::put('custom_session_id', $newSessionId);
        }
    
        // Retrieve the stored custom session ID
        $session_id = Session::get('custom_session_id');
    }



    $user = DB::table('tbl_users')->where('id', $user_id)->first();
    $userByMobile = DB::table('tbl_users')->where('mobile', $request->mobile)->first();
    
    $data = [
        'first_name' => $request->first_name,
        'last_name'  => $request->last_name,
        'email'      => $request->email,
        'mobile'     => $request->mobile,
        'address'    => $request->address,
        'pincode'    => $request->pincode,
    ];
    
    if (!empty($userByMobile)) {
        DB::table('tbl_users')->where('mobile', $request->mobile)->update($data);
        $user_id = $userByMobile->id;
        
        
    }else{
        
        $data['password'] = Hash::make('123456');
        $user_id = DB::table('tbl_users')->insertGetId($data);
    }

    // die;

    
    if (!empty($user_id)) {
        $user = DB::table('tbl_users')->where('id', $user_id)->first();
    
        session([
            'user_id'    => $user->id,
            'user_name'  => $user->first_name,
            'user_email' => $user->email,
            'user_mobile'=> $user->mobile
        ]);
    
        getwhislistcartconvert();
    }
    

    return redirect()->action([CheckoutController::class, 'checkout']);


}

public function checkout(){
    
    $user_id="";
    $session_id="";
    if (Session::has('user_id')) {
        // If user is logged in, use their user_id
        $user_id = Session::get('user_id');
    } else {
        // Check if a custom session ID exists
        if (!Session::has('custom_session_id')) {
            // Generate and store a new session ID only if it doesn't exist
            $newSessionId = session()->getId(); // Get Laravel's session ID
            Session::put('custom_session_id', $newSessionId);
        }
    
        // Retrieve the stored custom session ID
        $session_id = Session::get('custom_session_id');
    }
    
    // echo $session_id;

    // $data['categories']=DB::table('tbl_categories')->where('status','=',1)->where('parent_id','=',NULL)->orderBy('order','asc')->get();
    
    $data['users']=DB::table('tbl_users')->where('id','=',$user_id)->first();
    
    $data['cartdetail'] = $cartdata = DB::table('tbl_cart')
    ->leftJoin('tbl_products', 'tbl_cart.product_id', '=', 'tbl_products.id')
    ->leftJoin('tbl_giftbox', 'tbl_cart.product_id', '=', 'tbl_giftbox.id')
    ->leftJoin('tbl_product_varients', 'tbl_cart.varient_id', '=', 'tbl_product_varients.id')
    ->select(
        'tbl_cart.*',
        'tbl_products.thumbnail',
        'tbl_products.images',
        'tbl_products.title',
        'tbl_products.subtitle',
        'tbl_product_varients.original_image',
        DB::raw('
            CASE 
                WHEN tbl_cart.product_type = 5 THEN tbl_giftbox.final_price
                ELSE tbl_products.price 
            END as product_price
        '),
        DB::raw('
            CASE 
                WHEN tbl_cart.product_type = 5 THEN tbl_giftbox.giftbox_title
                ELSE tbl_products.title 
            END as title
        '),
        DB::raw('
            CASE 
                WHEN tbl_cart.product_type = 5 THEN tbl_giftbox.thumbnail
                ELSE tbl_products.images 
            END as images
        ')
    )
    ->where('user_id', $user_id)
    ->orWhere('session_id', $session_id)
    ->get();


    $data['cartdetailbox'] = $cartdetailboxs = 0;
    $data['cart_addon_price']=$cart_addon_price = 0;
        $customcartprice=0;
    foreach($cartdata as $cart){
// echo $cart->quantity;
        $customcartprice += $cart->price * $cart->quantity;
        $cart_id=$cart->id;
        $cartdetailbox=DB::table('tbl_cart_detail')
            ->select(DB::raw('sum(card_value) as card_price'), DB::raw('sum(giftbox_value) as giftbox_price'))
            ->where('cart_id', $cart_id)
            ->first();


        $data['cartdetailbox']=$cartdetailboxs = $cartdetailbox->card_price + $cartdetailbox->giftbox_price;

        $data['cart_addon_price'] = $cart_addon_price = $cart->addon_chain_price;
    }


    $data['carttotal'] =$carttotal= DB::table('tbl_cart')
    ->leftJoin('tbl_products', 'tbl_cart.product_id', '=', 'tbl_products.id')
    ->leftJoin('tbl_giftbox', 'tbl_cart.product_id', '=', 'tbl_giftbox.id')
    ->select(
        DB::raw('SUM(tbl_cart.price * tbl_cart.quantity) as cart_total'),
        DB::raw('SUM(tbl_products.price * tbl_cart.quantity) as product_total'),
        DB::raw('SUM(
            CASE 
                WHEN tbl_cart.product_type = 5 THEN tbl_giftbox.final_price * tbl_cart.quantity
                ELSE tbl_products.price * tbl_cart.quantity
            END
        ) as total_price')
    )
    ->where('tbl_cart.user_id', $user_id)
    ->orWhere('tbl_cart.session_id', $session_id)
    ->first();


    
    $discount= DB::table('tbl_discount')->where('discount_code',Session::get('discount_code'))->first();


    
    
    
    
    if($carttotal->total_price + $cartdetailboxs + $cart_addon_price + $customcartprice >= 700){

        $total_value = $carttotal->total_price + $cartdetailboxs + $cart_addon_price + $customcartprice;

    }else{
    
        // shipping changes
        $total_value = $carttotal->total_price + $cartdetailboxs + 50 + $cart_addon_price + $customcartprice;
    }
    // echo $customcartprice;
    // die;

    $discount_amount=0;
    if ($discount) {
        $discount_value = $discount->discount_value;
        $discount_type = $discount->discount_type;
        
        if($discount->discount_type == 1){

            $discount_value = $discount->discount_value / 100;

            $discount_amount = $total_value * $discount_value;

        

        }else{

            $discount_amount =  $discount->discount_value;

        }
    }
    
    $data['final_amount'] = $total_value - $discount_amount;


    


    // $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

    // $data['order'] = $api->order->create([
    //     'receipt'         => '123',
    //     'amount'          => 50000, // amount in paise = INR 500
    //     'currency'        => 'INR',
    //     'payment_capture' => 1 // auto capture
    // ]);

    
    return view('checkout',$data);
}

public function createOrder(Request $request)
{   

    

    
    $user_id="";
    $session_id="";
    if (Session::has('user_id')) {
        // If user is logged in, use their user_id
        $user_id = Session::get('user_id');
    } else {
        // Check if a custom session ID exists
        if (!Session::has('custom_session_id')) {
            // Generate and store a new session ID only if it doesn't exist
            $newSessionId = session()->getId(); // Get Laravel's session ID
            Session::put('custom_session_id', $newSessionId);
        }
    
        // Retrieve the stored custom session ID
        $session_id = Session::get('custom_session_id');
    }


    $cartdata=DB::table('tbl_cart')->leftJoin('tbl_products','tbl_cart.product_id','=','tbl_products.id')
    ->leftJoin('tbl_giftbox', 'tbl_cart.product_id', '=', 'tbl_giftbox.id')
                ->select('tbl_cart.*','tbl_products.title','tbl_products.images',
                
                DB::raw('
            CASE 
                WHEN tbl_cart.product_type = 5 THEN tbl_giftbox.final_price
                ELSE tbl_products.price 
            END as product_price
        '))
                ->where('user_id',$user_id)->orWhere('session_id',$session_id)->get();
    $cartdetailbox=0;
    $productprice=0;
    $cart_addon_price = 0;
    $customcartprice=0;
    foreach($cartdata as $cart){

        $customcartprice += $cart->price * $cart->quantity;
        $cart_id=$cart->id;
        $cartdetailbox=DB::table('tbl_cart_detail')
            ->select(DB::raw('sum(card_value) as card_price'), DB::raw('sum(giftbox_value) as giftbox_price'))
            ->where('cart_id', $cart_id)
            ->first();


        $cartdetailbox = $cartdetailbox->card_price + $cartdetailbox->giftbox_price;

        $cart_addon_price = $cart->addon_chain_price;
        $productprice += $cart->product_price * $cart->quantity;


        
    }   

    
    // die;


    $discount= DB::table('tbl_discount')->where('discount_code',Session::get('discount_code'))->first();

    
    
    

    
    
    if($productprice + $cartdetailbox + $cart_addon_price + $customcartprice >= 700){

        $total_value = $productprice + $cartdetailbox + $cart_addon_price + $customcartprice;

    }else{
        // shipping changes
        $total_value = $productprice + $cartdetailbox + 50 + $cart_addon_price + $customcartprice;
    }
    // echo $total_value;
    // die;

    

    $discount_amount=0;
    if ($discount) {
        $discount_value = $discount->discount_value;
        $discount_type = $discount->discount_type;
        
        if($discount->discount_type == 1){

            $discount_value = $discount->discount_value / 100;

            $discount_amount = $total_value * $discount_value;

        

        }else{

            $discount_amount =  $discount->discount_value;

        }
    }
    
    $final_amount = $total_value - $discount_amount;
    


    $api = new Api('rzp_live_JS5CQyU4Moxk5d', 'IhSryZebVnvT6eoHaywCaWqG');
    // $api = new Api('rzp_test_wIYcg8XauTi23G', 'ZR7kzFQPt89sOyHSf4NGcUls');

    $orderData = [
        'receipt'         => 'rcptid_' . time(),
        'amount'          => $final_amount * 100, // amount in paise
        'currency'        => 'INR'
    ];

    // print_r($orderData);

    // echo "in";
    // die;

    $order = $api->order->create($orderData);

    return response()->json([
        'id' => $order->id,
        'amount' => $order->amount
    ]);


    
}



public function paymentSuccess(Request $request)
{   
    
    
    $input = $request->all();

    // 1. Get your keys
    $api = new Api('rzp_live_JS5CQyU4Moxk5d', 'IhSryZebVnvT6eoHaywCaWqG');
    // $api = new Api('rzp_test_wIYcg8XauTi23G', 'ZR7kzFQPt89sOyHSf4NGcUls');
    try {
        $attributes = [
            'razorpay_order_id'   => $input['razorpay_order_id'],
            'razorpay_payment_id' => $input['razorpay_payment_id'],
            'razorpay_signature'  => $input['razorpay_signature'],
        ];

        $api->utility->verifyPaymentSignature($attributes);


        $this->proccessOrder($input['razorpay_order_id'], $input['razorpay_payment_id'], $input['razorpay_signature']);
        
        // return redirect('/')->with('success', 'Payment successful! Thank you for your order.');

   return redirect()->action([CheckoutController::class, 'ordersuccess']);

        // ✅ Signature verified, proceed with DB logic
        // Save payment to DB, mark order paid, etc.
        // return response()->json(['status' => 'Payment successful']);

    } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
        // ❌ Invalid Signature
        Log::error('Razorpay Signature Error: ' . $e->getMessage());
        // return response()->json(['status' => 'Payment failed', 'error' => $e->getMessage()], 400);

        // return redirect('/')->with('error', 'Payment verification failed.');
        
         return redirect()->action([CheckoutController::class, 'orderfailed']);
    }

    // 2. Signature verification
    // $generatedSignature = hash_hmac('sha256', $input['razorpay_order_id'] . '|' . $input['razorpay_payment_id'], env('RAZORPAY_SECRET'));

    // if ($generatedSignature === $input['razorpay_signature']) {
        // Payment is valid
        
        // ✅ Save payment info into database (example)
        // Payment::create([
        //     'payment_id' => $input['razorpay_payment_id'],
        //     'order_id' => $input['razorpay_order_id'],
        //     'status' => 'success'
        // ]);

        

        // return response()->json(['success' => true]);
    // } else {
    //     // 🛑 Invalid payment - maybe fraud
    //     // Log::error('Razorpay Payment Failed - Signature Mismatch', $input);
    //     // return response()->json(['success' => false]);

    //     return redirect('/')->with('error', 'Payment verification failed.');
    // }
}

public function ordersuccess(){
    return view('thankyou');
}
public function orderfailed(){
    return view('failed');
}


public function proccessOrder($order_id, $payment_id, $signature)
{
    // Process the order here (e.g., save to database, send confirmation email, etc.)
    // Example: Save order details to the database
    $user_id = Session::get('user_id');
    $session_id = Session::get('custom_session_id');


    
    $data['cartdetail'] = $cartdata = DB::table('tbl_cart')
    ->leftJoin('tbl_products', 'tbl_cart.product_id', '=', 'tbl_products.id')
    ->leftJoin('tbl_giftbox', 'tbl_cart.product_id', '=', 'tbl_giftbox.id')
    ->leftJoin('tbl_product_varients', 'tbl_cart.varient_id', '=', 'tbl_product_varients.id')
    ->select(
        'tbl_cart.*',
        'tbl_products.thumbnail',
        'tbl_products.images',
        'tbl_products.title',
        'tbl_products.subtitle',
        'tbl_product_varients.original_image',
        DB::raw('
            CASE 
                WHEN tbl_cart.product_type = 5 THEN tbl_giftbox.final_price
                ELSE tbl_products.price 
            END as product_price
        '),
        DB::raw('
            CASE 
                WHEN tbl_cart.product_type = 5 THEN tbl_giftbox.giftbox_title
                ELSE tbl_products.title 
            END as title
        '),
        DB::raw('
            CASE 
                WHEN tbl_cart.product_type = 5 THEN tbl_giftbox.thumbnail
                ELSE tbl_products.images 
            END as images
        ')
    )
    ->where('user_id', $user_id)
    ->orWhere('session_id', $session_id)
    ->get();


    $data['cartdetailbox'] = $cartdetailboxs = 0;
    $data['cart_addon_price']=$cart_addon_price = 0;
        $customcartprice=0;
      $shipping_charges=0;
        
    foreach($cartdata as $cart){
// echo $cart->quantity;
        $customcartprice += $cart->price * $cart->quantity;
        $cart_id=$cart->id;
        $cartdetailbox=DB::table('tbl_cart_detail')
            ->select(DB::raw('sum(card_value) as card_price'), DB::raw('sum(giftbox_value) as giftbox_price'))
            ->where('cart_id', $cart_id)
            ->first();


        $data['cartdetailbox']=$cartdetailboxs = $cartdetailbox->card_price + $cartdetailbox->giftbox_price;

        $data['cart_addon_price'] = $cart_addon_price = $cart->addon_chain_price;
    }


    $data['carttotal'] =$carttotal= DB::table('tbl_cart')
    ->leftJoin('tbl_products', 'tbl_cart.product_id', '=', 'tbl_products.id')
    ->leftJoin('tbl_giftbox', 'tbl_cart.product_id', '=', 'tbl_giftbox.id')
    ->select(
        DB::raw('SUM(tbl_cart.price * tbl_cart.quantity) as cart_total'),
        DB::raw('SUM(tbl_products.price * tbl_cart.quantity) as product_total'),
        DB::raw('SUM(
            CASE 
                WHEN tbl_cart.product_type = 5 THEN tbl_giftbox.final_price * tbl_cart.quantity
                ELSE tbl_products.price * tbl_cart.quantity
            END
        ) as total_price')
    )
    ->where('tbl_cart.user_id', $user_id)
    ->orWhere('tbl_cart.session_id', $session_id)
    ->first();


    
    $discount= DB::table('tbl_discount')->where('discount_code',Session::get('discount_code'))->first();


    
    
    
    
    if($carttotal->total_price + $cartdetailboxs + $cart_addon_price + $customcartprice >= 700){

        $total_value = $carttotal->total_price + $cartdetailboxs + $cart_addon_price + $customcartprice;

    }else{
     $shipping_charges=50;
        // shipping changes
        $total_value = $carttotal->total_price + $cartdetailboxs + $shipping_charges + $cart_addon_price + $customcartprice;
    }
    // echo $customcartprice;
    // die;

    $discount_type=NULL;
    $discount_amount=0;
    if ($discount) {
        $discount_value = $discount->discount_value;
        $discount_type = $discount->discount_type;
        
        if($discount->discount_type == 1){

            $discount_value = $discount->discount_value / 100;

            $discount_amount = $total_value * $discount_value;

        

        }else{

            $discount_amount =  $discount->discount_value;

        }
    }
    
    
    
    $final_amount = $total_value - $discount_amount;


    // Save order details in your database
    DB::table('tbl_orders')->insert([
        'user_id' => $user_id,
        'order_no' => $order_id,
        'payment_id' => $payment_id,
        'signature' => $signature,
        'discount_value'=>$discount_amount,
        'discount_type'=>$discount_type,
        'amount'=>$final_amount,
        'shipping_charges'=>$shipping_charges,
        'status' => 1,
        'created' => now(),
        // 'updated_at' => now()
    ]);


    // Get the last inserted order ID
    $order_id = DB::getPdo()->lastInsertId();   

    // Save cart details to the order details table
    foreach ($cartdata as $cart) {

        // Insert each cart item into the order details table
        if($cart->product_type==1 || $cart->product_type==8){
            $product=DB::table('tbl_products')->select('price')->where('id', $cart->product_id)->first();
        }else if($cart->product_type==5){
            $product=DB::table('tbl_giftbox')->select('final_price as price')->where('id', $cart->product_id)->first();
        }


        DB::table('tbl_order_details')->insert([
            'order_id' => $order_id,
            'product_id' => $cart->product_id,
            'product_type' => $cart->product_type,
            'quantity' => $cart->quantity,
            'productdescription' => $cart->productdescription,
            'price' => $product->price ?? $cart->price,
            'addon_chain_price' => $cart->addon_chain_price,
            'addon_chain_type' => $cart->addon_chain_type,
            'varient_id' => $cart->varient_id,
            'agegroup' => $cart->agegroup,
            'handSize' => $cart->handSize,
            'bead_size' => $cart->bead_size,
            // 'created_at' => now(),
        ]);

        $productdescription = json_decode($cart->productdescription);

        if ($cart->product_type == 1) {

            DB::table('tbl_products')
                ->where('id', $cart->product_id)
                ->decrement('qty', $cart->quantity);



                  $product = DB::table('tbl_products')
        ->select('tbl_products.qty','tbl_products.category_id','tbl_product_varients.varient_type', 'tbl_product_varients.quantity')
        ->leftJoin('tbl_product_varients', 'tbl_product_varients.product_id', '=', 'tbl_products.id')
        ->where('tbl_products.id', $cart->product_id)->first();
    
        if (isset($request->varient_id) && ($product->varient_type == 2 || $product->varient_type == 1 || $product->category_id == 9)) {
            // For alphabet or size variations, return the quantity of the specific variant
            DB::table('tbl_product_varients')
                ->where('id', $cart->varient_id)
            
                ->decrement('quantity',$cart->quantity);

            // return response()->json(['available_qty' => $availableQty]);

        }
                
        }


        
        if ($cart->product_type == 2) {
            foreach ($productdescription as $v) {
                if ($v->charm_type == "charms" || $v->charm_type == "alphabet") {
                    DB::table('tbl_charm_bracelet_product')
                        ->where('id', $v->charm_id)
                        ->decrement('qty', 1);
                }
            }
        }
        
        if($cart->product_type==3){
            foreach($productdescription as $v){
                if($v->charm_type=="charms"){
                    DB::table('tbl_hq_charms_product')->where('id', $v->charm_id)->decrement('qty',1);
                }
                if($v->charm_type=="alphabet"){
                    DB::table('tbl_hq_charms_product')->where('id', $v->charm_id)->decrement('qty',1);
                }
            }
        }
        
        if($cart->product_type==4){
            foreach($productdescription as $v){
                if($v->charm_type=="charms"){
                    DB::table('tbl_charm_necklace_product')->where('id', $v->charm_id)->decrement('qty',1);
                }
            
            }
        }
        
        if($cart->product_type==6){
            foreach($productdescription as $v){
                if($v->charm_type=="charms"){
                    DB::table('tbl_phone_product')->where('id', $v->charm_id)->decrement('qty',1);
                }
                if($v->charm_type=="phonethread"){
                    DB::table('tbl_phone_threads')->where('id', $v->charm_id)->decrement('qty',1);
                }
            }
        }
        if($cart->product_type==7){
            foreach($productdescription as $v){
                if($v->charm_type=="charms"){
                    DB::table('tbl_watch_product')->where('id', $v->charm_id)->decrement('qty',1);
                }
                
            }
        }
        if($cart->product_type==8){
            foreach ($productdescription as $v) {
                if ($v->charm_type == "charms" || $v->charm_type == "alphabet") {
                    DB::table('tbl_charm_bracelet_product')
                        ->where('id', $v->charm_id)
                        ->decrement('qty', 1);
                }
            }
        }

        if($cart->product_type==5){
            foreach ($productdescription as $v) {
                
                    $giftbox = DB::table('tbl_giftbox_category')
                        ->where('id', $v->giftbox_id)
                        ->first();
                        $products = json_decode($giftbox->products, true);
                        
                        foreach ($products as &$product) {
                        if ($product['gid'] == $v->giftbox_product_id && $product['qty'] > 0) {
                            $product['qty'] -= 1;
                            break;
                        }
                    }
                    
                        DB::table('tbl_giftbox_category')
                        ->where('id', $v->giftbox_id)
                        ->update(['products' => json_encode($products)]);
                                        
            }
        }
        

        // DB::table('tbl_products')->where('id', $cart->product_id)->decrement('qty', $cart->quantity);
    }


    

    Session::forget('discount_code');
    Session::save();


    // Clear the cart after successful payment
    DB::table('tbl_cart')->where('user_id', $user_id)->delete();


        $user = DB::table('tbl_users')->where('id', $user_id)->first();


    $response = Http::get('http://wa.iconicsolution.co.in/wapp/api/v2/send/bytemplate', [
            'apikey' => '8d10a05235e84d23888b652d953d941f',
            'templatename' => 'thankyou_template',
            'mobile' => $user->mobile,
        ]);

        
    
    return;
}
public function paymentFailed()
{
    return view('payment-failed');
}


}
