<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\Html\Editor\Fields\Select;

class CartController extends Controller
{
    
    public function index(){
        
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
       
        
        
        $data['cartdetail'] = $cartdata = DB::table('tbl_cart')
        ->leftJoin('tbl_products', 'tbl_cart.product_id', '=', 'tbl_products.id')
        ->leftJoin('tbl_giftbox', 'tbl_cart.product_id', '=', 'tbl_giftbox.id')
        ->leftJoin('tbl_product_varients', 'tbl_cart.varient_id', '=', 'tbl_product_varients.id')
        ->select(
            'tbl_cart.*',
            'tbl_products.thumbnail',
            'tbl_products.images',
            'tbl_products.subtitle',
            'tbl_products.slug',
            'tbl_product_varients.original_image',
            'tbl_product_varients.varient_title',
            // 'tbl_products.varient_type',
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


        


    

        $data['cart_addon_price'] = 0;

        foreach($cartdata as $cart){

            $data['cart_addon_price'] = $cart->addon_chain_price;
        }
        
        $data['cartdetailbox'] = 0;

        foreach($cartdata as $cart){
            $cart_id=$cart->id;
            $cartdetailbox=DB::table('tbl_cart_detail')
                ->select(DB::raw('sum(card_value) as card_price'), DB::raw('sum(giftbox_value) as giftbox_price'))
                ->where('cart_id', $cart_id)
                ->first();


            $data['cartdetailbox'] = $cartdetailbox->card_price + $cartdetailbox->giftbox_price;
        }


        $data['carttotal'] = DB::table('tbl_cart')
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



        // print_r($carttotal);
        // die;

        return view('cart',$data);
    }

   


    public function removecart(Request $request){
        $id=$request->id;
        DB::table('tbl_cart')->where('id',$id)->delete();
        return redirect()->back();
    }
    
    public function removecardboxandcart(Request $request){
        $id=$request->id;
        DB::table('tbl_cart_detail')->where('id',$id)->delete();
        return redirect()->back();
    }

    public function cardoptionupdate(Request $request){

        // $user_id="";
        // $session_id="";
        // if (Session::has('user_id')) {
        //     // If user is logged in, use their user_id
        //     $user_id = Session::get('user_id');
        // } else {
        //     // Check if a custom session ID exists
        //     if (!Session::has('custom_session_id')) {
        //         // Generate and store a new session ID only if it doesn't exist
        //         $newSessionId = session()->getId(); // Get Laravel's session ID
        //         Session::put('custom_session_id', $newSessionId);
        //     }
        
        //     // Retrieve the stored custom session ID
        //     $session_id = Session::get('custom_session_id');
        // }

        // $datadb=DB::table('tbl_cart')->where('user_id',$user_id)->orWhere('session_id',$session_id)->get();

        // foreach($datadb as $data){

        //     $cart_id=$data->id;
      
            $card_option=$request->card_option;
            $card_value=$request->card_value;
            $giftbox_option=$request->giftbox_option;
            $giftbox_value=$request->giftbox_value;
            $message=$request->message;

            DB::table('tbl_cart_detail')->insert([
                'cart_id'=>$request->cart_id,
                'card_option'=>$card_option,
                'card_value'=>$card_value,
                'giftbox_option'=>$giftbox_option,
                'giftbox_value'=>$giftbox_value,
                'message'=>$message
            ]);

            
        // }
        return redirect()->back();

    }


 public function updateQuantity(Request $request)
{
    $request->validate([
        'id' => 'required|integer',
        'quantity' => 'required|integer|min:1',
        'varient_id' => 'nullable|integer'
    ]);

    // Find the cart item
    $cartItem = DB::table('tbl_cart')->where('id', $request->id)->first();

    if (!$cartItem) {
        return response()->json([
            'success' => false,
            'message' => 'No item found.'
        ], 404);
    }

    // Get product & variant info
    $product = DB::table('tbl_products')
        ->select('tbl_products.qty','tbl_products.category_id', 'tbl_product_varients.varient_type', 'tbl_product_varients.quantity as varient_quantity')
        ->leftJoin('tbl_product_varients', 'tbl_product_varients.product_id', '=', 'tbl_products.id')
        ->where('tbl_products.id', $cartItem->product_id)
        ->first();

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found.'
        ], 404);
    }

    // Handle variant types
    if ($product->varient_type == 2 || $product->varient_type == 4 || $product->category_id == 9) {
        $availableQty = DB::table('tbl_product_varients')
            ->where('id', $request->varient_id)
            ->where('varient_type', $product->varient_type)
            ->value('quantity');

        if ($availableQty === null || $availableQty < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => $availableQty ?? 0
            ], 200);
        }

        return $this->updatecrtqty($request, $availableQty);
    }

    // Handle normal products
    if ($product->qty < $request->quantity) {
        return response()->json([
            'success' => false,
            'message' => $product->qty
        ], 200);
    }

    return $this->updatecrtqty($request, $product->qty);
}



    public function updatecrtqty(Request $request, $availableQty = null)
{
    // Update cart quantity
    DB::table('tbl_cart')->where('id', $request->id)->update([
        'quantity' => $request->quantity
    ]);

    $updatedCartItem = DB::table('tbl_cart')->where('id', $request->id)->first();

    // Determine session or user
    $user_id = Session::get('user_id', null);
    $session_id = Session::get('custom_session_id', null);

    if (!$user_id && !$session_id) {
        $session_id = session()->getId();
        Session::put('custom_session_id', $session_id);
    }

    // Fetch cart data
    $cartdata = DB::table('tbl_cart')
        ->leftJoin('tbl_products', 'tbl_cart.product_id', '=', 'tbl_products.id')
        ->select(
            'tbl_cart.*',
            'tbl_products.title',
            'tbl_products.images',
            DB::raw('CASE WHEN tbl_cart.price != 0 THEN tbl_cart.price ELSE tbl_products.price END as product_price')
        )
        ->where(function ($query) use ($user_id, $session_id) {
            if ($user_id) $query->orWhere('user_id', $user_id);
            if ($session_id) $query->orWhere('session_id', $session_id);
        })
        ->get();

    $productprice = 0;
    $addon_total = 0;
    $giftbox_total = 0;

    foreach ($cartdata as $cart) {
        $cartdetailbox = DB::table('tbl_cart_detail')
            ->select(
                DB::raw('SUM(card_value) as card_price'),
                DB::raw('SUM(giftbox_value) as giftbox_price')
            )
            ->where('cart_id', $cart->id)
            ->first();

        $giftbox_total += ($cartdetailbox->card_price ?? 0) + ($cartdetailbox->giftbox_price ?? 0);
        $addon_total += $cart->addon_chain_price;
        $productprice += $cart->product_price * $cart->quantity;
    }

    $subtotal = $productprice + $giftbox_total + $addon_total;
    $final_value = $subtotal > 700 ? $subtotal : $subtotal + 50;

    return response()->json([
        'success' => true,
        'quantity' => $updatedCartItem->quantity,
        'productprice' => $productprice,
        'final_value' => $final_value,
        'slidval' => $subtotal
    ]);
}


    public function applyDiscount(Request $request)
    {
        $request->validate([
            'code' => 'required|string'
        ]);
        
        
        $discount= DB::table('tbl_discount')->where('discount_code',$request->code)->first();

        

        if (!$discount) {
            return response()->json(['success' => false, 'message' => 'Invalid discount code'], 400);
        }else{
            session()->put('discount_code', $request->code);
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


        $cartdata=DB::table('tbl_cart')->leftJoin('tbl_products','tbl_cart.product_id','=','tbl_products.id')
                    ->select('tbl_cart.*','tbl_products.title', 'tbl_products.price as product_price','tbl_products.images')
                    ->where('user_id',$user_id)->orWhere('session_id',$session_id)->get();
        $cartdetailbox=0;
        $cart_addon_price=0;
    
        $productprice=0;
        foreach($cartdata as $cart){
            $cart_id=$cart->id;
            $cartdetailbox=DB::table('tbl_cart_detail')
                ->select(DB::raw('sum(card_value) as card_price'), DB::raw('sum(giftbox_value) as giftbox_price'))
                ->where('cart_id', $cart_id)
                ->first();


            $cartdetailbox = $cartdetailbox->card_price + $cartdetailbox->giftbox_price;


            $cart_addon_price = $cart->addon_chain_price;
            // $productprice+=$cart->product_price * $cart->quantity;


        }
        // die;
        

       $cartprice= DB::table('tbl_cart')
    ->leftJoin('tbl_products', 'tbl_cart.product_id', '=', 'tbl_products.id')
    ->select(
        DB::raw('SUM(tbl_cart.price * tbl_cart.quantity) as cart_total'),
        DB::raw('SUM(tbl_products.price * tbl_cart.quantity) as product_total'),
        DB::raw('COALESCE(SUM(tbl_cart.price * tbl_cart.quantity), 0) + COALESCE(SUM(tbl_products.price * tbl_cart.quantity), 0) as total_price')
    )
    ->where('tbl_cart.user_id', $user_id)
    ->orWhere('tbl_cart.session_id', $session_id)
    ->first();


    $productprice =$cartprice->total_price + $cart_addon_price;

        // foreach($cartdata as $cart){

        //     $productprice+=$cart->product_price * $cart->quantity;

        // }
        
        if($productprice + $cartdetailbox > 700){

            $total_value = $productprice + $cartdetailbox;

        }else{
            // shipping changes
            $total_value = $productprice + $cartdetailbox + 50;
        }


        if($discount->discount_type == 1){

            $discount_value = $discount->discount_value / 100;

            $discount_amount = $total_value * $discount_value;

        

        }else{

            $discount_amount =  $discount->discount_value;

        }

        $final_value = $total_value - $discount_amount;
        

        



        return response()->json(['success' => true, 'discount_amount' => round($discount_amount),  'final_value'=>round($final_value), 'discount_code'=>$request->code]);
    }

    public function removeDiscount(){
        session()->forget('discount_code');
        return response()->json(['success' => true]);
    }




    public function viewcartproductdata(Request $request){

            
        if($request->type==2){
            //charms
            $this->chrambraceletview($request);
        }elseif($request->type==3){

            // high quality charms
             $this->highqualitycharmview($request);
        
        }elseif($request->type==4){

            // neckacle charms
             $this->necklacecharmview($request);
        
        
        }elseif($request->type==5){

            // Gift box charms
             $this->giftboxview($request);
        
        }elseif($request->type==6){

            //phone charms
             $this->phonecharmview($request);
        }elseif($request->type==7){

            //watch charms
             $this->watchcharmview($request);
        }elseif($request->type==8){

            //watch charms
             $this->beadedbraceletview($request);
        }

           

    }

    public function chrambraceletview($request){

   
        $cartdata=DB::table('tbl_cart')->where('id', $request->cartid)->first();


        if(!empty($cartdata)){
            $str = "";
            $productdescription = json_decode($cartdata->productdescription, true); // Decode as an associative array

            // Filter out items where charm_type is NOT 'chain'
            $nonChainCharms = array_filter($productdescription, function ($charm) {
                return $charm['charm_type'] !== 'chain';
            });

            // Count the number of non-chain charms
            $nonChainCount = count($nonChainCharms);



            // Find the first object where charm_type is 'chain'
            $chainCharm = array_filter($productdescription, function ($charm) {
                return $charm['charm_type'] === 'chain';
            });

            // If a chain exists, proceed
            if (!empty($chainCharm)) {
                $chainCharm = reset($chainCharm); // Get the first matching chain charm

                // Fetch the chain details from the database
                $braceletcartchain = DB::table('tbl_charm_bracelet_chain')->where('id', $chainCharm['charm_id'])->first();

                // If chain data exists, append HTML
                if ($braceletcartchain) {
                    $str .= '
                                <div class="charmcustomise">
                                    <div class="chain-img1"></div>
                                    <div class="chain-slot">
                                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletcartchain->chain_png) . '" class="chain-img">
                                    </div>
                                    <ul class="charm-place" style="grid-template-columns: repeat('.$nonChainCount.', 1fr);">
                            ';
                }
            }




            foreach($productdescription as $pro){

            
                if($pro['charm_type']=='alphabet'){
                    $braceletproduct=DB::table('tbl_charm_bracelet_product')->where('charm_type',2)->where('id', $pro['charm_id'])->first();
                }else{
                    $braceletproduct=DB::table('tbl_charm_bracelet_product')->where('charm_type',1)->where('id',  $pro['charm_id'])->first();

                }
                
                if($pro['charm_type']!='chain'){

                    $str .= '<li>
                                <div class="charm-slot" data-index="0">
                                    <img src="' . asset('storage/app/public/uploads/charms/' . $braceletproduct->image) . '" class="placed-charm">
                                    
                                </div>
                            </li>';
                }
                           

                }

                $str .= ' </ul>
                        </div>

                        <a class="editcharms" href="' . route('edit-customise-bracelet', $cartdata->id) . '">Edit Charms</a>
                            
                    ';



                    echo $str;

            
        }else{
            echo "no data found";
        }
    }

    public function highqualitycharmview($request){

        $cartdata=DB::table('tbl_cart')->where('id', $request->cartid)->first();

        // print_r($cartdata);

        //       die;

        if(!empty($cartdata)){
            $str = "";
            $productdescription = json_decode($cartdata->productdescription, true); // Decode as an associative array
            // Filter out items where charm_type is NOT 'chain'
            $nonChainCharms = array_filter($productdescription, function ($charm) {
                return $charm['charm_type'] !== 'chain';
            });

            // Count the number of non-chain charms
            $nonChainCount = count($nonChainCharms);



            // Find the first object where charm_type is 'chain'
            $chainCharm = array_filter($productdescription, function ($charm) {
                return $charm['charm_type'] === 'chain';
            });

            // If a chain exists, proceed
            if (!empty($chainCharm)) {
                $chainCharm = reset($chainCharm); // Get the first matching chain charm

                // Fetch the chain details from the database
                $braceletcartchain = DB::table('tbl_hq_charms_chains')->where('id', $chainCharm['charm_id'])->first();

                // If chain data exists, append HTML
                if ($braceletcartchain) {
                    $str .= '
                                <div class="charmcustomise">
                                    <div class="chain-img1"></div>
                                    <div class="chain-slot">
                                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletcartchain->chain_png) . '" class="chain-img">
                                    </div>
                                    <ul class="charm-place" style="grid-template-columns: repeat('.$nonChainCount.', 1fr);">
                            ';
                }
            }




            foreach($productdescription as $pro){

            
                if($pro['charm_type']=='alphabet'){
                    $braceletproduct=DB::table('tbl_hq_charms_product')->where('charm_type',2)->where('id', $pro['charm_id'])->first();
                }else{
                    $braceletproduct=DB::table('tbl_hq_charms_product')->where('charm_type',1)->where('id',  $pro['charm_id'])->first();

                }
                
                if($pro['charm_type']!='chain'){

                    $str .= '<li>
                                <div class="charm-slot" data-index="0">
                                    <img src="' . asset('storage/app/public/uploads/charms/' . $braceletproduct->image) . '" class="placed-charm">
                                    
                                </div>
                            </li>';
                }
                           

                }

                $str .= ' </ul>
                        </div>


                        <a class="editcharms" href="' . route('edit-high-quality-bracelet', $cartdata->id) . '">Edit Charms</a>
                            
                    ';



                    echo $str;

            
        }else{
            echo "no data found";
        }

    }

    public function necklacecharmview($request){

        $cartdata=DB::table('tbl_cart')->where('id', $request->cartid)->first();

        if(!empty($cartdata)){
            $str = "";
            $productdescription = json_decode($cartdata->productdescription, true); // Decode as an associative array

            // Filter out items where charm_type is NOT 'chain'
            $nonChainCharms = array_filter($productdescription, function ($charm) {
                return $charm['charm_type'] !== 'chain';
            });

            // Count the number of non-chain charms
            $noCharmCount = count($nonChainCharms);

            // echo $nonChainCount;
            // die;


            // Find the first object where charm_type is 'chain'
            $chainCharm = array_filter($productdescription, function ($charm) {
                return $charm['charm_type'] === 'chain';
            });

            // If a chain exists, proceed
            if (!empty($chainCharm)) {
                $chainCharm = reset($chainCharm); // Get the first matching chain charm

                // Fetch the chain details from the database
                $braceletcartchain = DB::table('tbl_charm_necklace_chains')->where('id', $chainCharm['charm_id'])->first();

                // If chain data exists, append HTML
                if ($braceletcartchain) {
                    $str .= '<div class="necklacecustomise">
                        
                                    <div class="chain-slot">
                                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletcartchain->chain_png) . '" class="necklace-img">
                                    </div>
                                   
                            ';
                }
            }

         
            // $braceletImg =[];
            foreach ($productdescription as $pro) {
                if ($pro['charm_type'] == 'charms') {

                    // echo $pro['charm_id'];
                    // Fetch multiple charm images based on charm_id
                    $braceletImages = DB::table('tbl_charm_necklace_product')
                        ->where('id', $pro['charm_id'])
                      
                        ->first(); // Convert to an array
                    
                        $braceletImg[]=$braceletImages->image;
                    // Ensure we have enough images
                }
                
                
            }
            
             if ($noCharmCount == 1 && count($braceletImg) >= 1) {
                        
                $str .= '<div class="charmnecklace charm-slot charm-place1-1">
                            <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[0]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>';
            }

            if ($noCharmCount == 2 && count($braceletImg) >= 2) {
                        
                $str .= '<div class="charmnecklace charm-slot charm-place2-1">
                            <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[0]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        
                        <div class="charmnecklace charm-slot charm-place2-2">
                            <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[1]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        ';
            }
        

            if ($noCharmCount == 3 && count($braceletImg) >= 3) {
                        
                $str .= '<div class="charmnecklace charm-slot charm-place3-1">
                            <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[0]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place3-2">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[1]) . '" class="necklace-img">
                              </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place3-3">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">
                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[2]) . '" class="necklace-img">
                            </div>
                            </div>

                        </div>';
            }
            


            if($noCharmCount==9 && count($braceletImg) >= 9){
                        
                $str .= '
                    <div class="charmnecklace charm-slot charm-place1">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[0]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>
                    <div class="charmnecklace charm-slot charm-place2">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[1]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>
                    <div class="charmnecklace charm-slot charm-place3">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[2]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>
                    <div class="charmnecklace charm-slot charm-place4">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[3]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>
                    <div class="charmnecklace charm-slot charm-place5">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[4]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>
                    <div class="charmnecklace charm-slot charm-place6">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[5]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>
                    <div class="charmnecklace charm-slot charm-place7">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[6]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>
                    <div class="charmnecklace charm-slot charm-place8">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[7]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>
                    <div class="charmnecklace charm-slot charm-place9">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[8]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>';

            }
            
          

            
            
            
                if($noCharmCount==4 && count($braceletImg) >= 4){
                    
                $str .= '<div class="charmnecklace charm-slot charm-place4-1">
                 <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[0]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>
                    <div class="charmnecklace charm-slot charm-place4-2">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[1]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>
                    <div class="charmnecklace charm-slot charm-place4-3">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[2]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>
                    <div class="charmnecklace charm-slot charm-place4-4">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                        <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[3]) . '" class="necklace-img">
                        </div>
                        </div>
                    </div>';
                

            }


            if($noCharmCount==5 && count($braceletImg) >= 5){
        
                    $str .= '<div class="charmnecklace charm-slot charm-place5-1">
                                <div class="addcharmtext charm-slot filled">
                                        <div class="charm-slot-content">

                                    <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[0]) . '" class="necklace-img">
                                    </div>
                                    </div>
                                </div>
                                <div class="charmnecklace charm-slot charm-place5-2">
                                 <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                                    <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[1]) . '" class="necklace-img">
                                    </div>
                                    </div>
                                </div>
                                <div class="charmnecklace charm-slot charm-place5-3">
                                 <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                                    <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[2]) . '" class="necklace-img">
                                    </div>
                                    </div>
                                </div>
                                <div class="charmnecklace charm-slot charm-place5-4">
                                 <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                                    <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[3]) . '" class="necklace-img">
                                    </div>
                                    </div>
                                </div>
                                <div class="charmnecklace charm-slot charm-place5-5">
                                 <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                                    <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[4]) . '" class="necklace-img">
                                    </div>
                                    </div>
                                </div>';
            
                }


                if($noCharmCount==6 && count($braceletImg) >=6){
                
                    $str .= '<div class="charmnecklace charm-slot charm-place6-1">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                                <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[0]) . '" class="necklace-img">
                                </div>
                                </div>
                            </div>
                            <div class="charmnecklace charm-slot charm-place6-2">
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                                <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[1]) . '" class="necklace-img">
                                </div>
                                </div>
                            </div>
                            <div class="charmnecklace charm-slot charm-place6-3">
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                                <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[2]) . '" class="necklace-img">
                                </div>
                                </div>
                            </div>
                            <div class="charmnecklace charm-slot charm-place6-4">
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                                <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[3]) . '" class="necklace-img">
                                </div>
                                </div>
                            </div>
                            <div class="charmnecklace charm-slot charm-place6-5">
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                               <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[4]) . '" class="necklace-img">
                               </div>
                               </div>
                            </div >
                            <div class="charmnecklace charm-slot charm-place6-6">
                             <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                               <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[5]) . '" class="necklace-img">
                               </div>
                               </div>
                            </div>';
            

            }
                


            if($noCharmCount==7 && count($braceletImg) >=7){
        
                    $str .= ' <div class="charmnecklace charm-slot charm-place1">
                     <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">


                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[0]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place2">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">


                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[1]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place3">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">


                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[2]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place4">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">


                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[3]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place5">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">


                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[4]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place6">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">


                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[5]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place7">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">


                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[6]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>';

            }
    

                
        
            if($noCharmCount==8 && count($braceletImg) >=8){
        
                $str .= '<div class="charmnecklace charm-slot charm-place8-1">
                 <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[0]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place8-2">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[1]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place8-3">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[2]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place8-4">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[3]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place8-5">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[4]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div >
                        <div class="charmnecklace charm-slot charm-place8-6">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[5]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place8-7">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[6]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>
                        <div class="charmnecklace charm-slot charm-place8-8">
                         <div class="addcharmtext charm-slot filled">
                            <div class="charm-slot-content">

                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletImg[7]) . '" class="necklace-img">
                            </div>
                            </div>
                        </div>';
    
            }
            

         

                $str .= '
                        </div>

                          <a class="editcharms" href="' . route('edit-new-charm-necklace', $cartdata->id) . '">Edit Charms</a>
                          
                    ';



                    echo $str;

            
        }else{
            echo "no data found";
        }

    }

    
    public function phonecharmview($request){

        $cartdata=DB::table('tbl_cart')->where('id', $request->cartid)->first();

        if(!empty($cartdata)){
            $str = "";
            $productdescription = json_decode($cartdata->productdescription, true); // Decode as an associative array


            
            // Find the first object where charm_type is 'chain'
            $chainCharm = array_filter($productdescription, function ($charm) {
                return $charm['charm_type'] === 'phonethread';
            });

            // If a chain exists, proceed
            if (!empty($chainCharm)) {
                $chainCharm = reset($chainCharm); // Get the first matching chain charm

                // Fetch the chain details from the database
                $braceletcartchain = DB::table('tbl_phone_threads')->where('id', $chainCharm['charm_id'])->first();

                // If chain data exists, append HTML
                if ($braceletcartchain) {
                    $str .= '
                                
                                    <div class="phonecharmcustomise">
                                        <div class="chain-slot">
                                            <img src="' . asset('storage/app/public/uploads/charms/' . $braceletcartchain->image) . '" class="thread-img ">
                                        </div>
                            
                                        
                            ';
                }
            }
            
            // Find the first object where charm_type is 'chain'
            $phoneCharm = array_filter($productdescription, function ($charm) {
                return $charm['charm_type'] === 'charms';
            });

            // If a chain exists, proceed
            if (!empty($phoneCharm)) {
                $phoneCharm = reset($phoneCharm); // Get the first matching chain charm

                // Fetch the chain details from the database
                $phonecharmchain = DB::table('tbl_phone_product')->where('id', $phoneCharm['charm_id'])->first();

                // If chain data exists, append HTML
                if ($phonecharmchain) {
                    $str .= '
                                <div class="phonecharm-place charm-slot">
                                    <img src="' . asset('storage/app/public/uploads/charms/' . $phonecharmchain->image) . '" class="placed-charm">
                                </div>

                                 

                            </div>

                             <a class="editcharms" href="' . route('edit-phone-charms', $cartdata->id) . '">Edit Charms</a>
                            
                            ';
                }
            }




         



                    echo $str;

            
        }else{
            echo "no data found";
        }

    }


    public function giftboxview($request){

        
        $cartdata = DB::table('tbl_cart')->where('id', $request->cartid)->first();

        $giftbox=DB::table('tbl_giftbox')->where('id',$cartdata->product_id)->first();

        if (!empty($cartdata)) {
            $str = "";
            $productdescription = json_decode($cartdata->productdescription, true); // Decode as associative array

            $i = 1;
            $str .= "<div class='row'>";

            if (!empty($productdescription)) {
                foreach ($productdescription as $pro) {
                    // Fetch the corresponding giftbox category
                    $giftboxcat = DB::table('tbl_giftbox_category')->where('id', $pro['giftbox_id'])->first();
                  
                    if ($giftboxcat) {
                        // Decode the products column
                        $products = json_decode($giftboxcat->products, true);

                        // Find the matching product where giftbox_product_id == gid
                        $matchingProduct = array_filter($products, function ($item) use ($pro) {
                            return $item['gid'] == $pro['giftbox_product_id'];
                        });

                        // Get the first matching product (in case multiple exist)
                        $matchingProduct = reset($matchingProduct);

                        // Set product image (if found)
                        $productImage = !empty($matchingProduct) ? asset('storage/app/public/uploads/giftbox/' . $matchingProduct['product_image']) : '';

                        $str .= 
                        "<div class='col-md-4'>
                            <div class='giftbox'>
                                <h6>Gift Box" . $i . "</h6>
                                <img src='" . $productImage . "' class='img-fluid' alt='Gift Box Image'>
                            </div>
                        </div>";
                    }

                    $i++;
                }
            }

            $str .= "
            
            </div>
              <a class='editcharms' href='". route('editgiftboxdetail', ['slug' => $giftbox->slug, 'cartid' => $request->cartid]) ."'>Edit Gift Box</a>
            ";
            echo $str;
        }else{
            echo "no data found";
        }


    }

    public function watchcharmview($request){

        $cartdata=DB::table('tbl_cart')->where('id', $request->cartid)->first();

        if(!empty($cartdata)){
            $str = "";
            $productdescription = json_decode($cartdata->productdescription, true); // Decode as an associative array

            // // Find the first object where charm_type is 'chain'
            // $chainCharm = array_filter($productdescription, function ($charm) {
            //     return $charm['charm_type'] === 'phonethread';
            // });

            // // If a chain exists, proceed
            // if (!empty($chainCharm)) {
            //     $chainCharm = reset($chainCharm); // Get the first matching chain charm

            //     // Fetch the chain details from the database
            //     $braceletcartchain = DB::table('tbl_phone_threads')->where('id', $chainCharm['charm_id'])->first();

            //     // If chain data exists, append HTML
            //     if ($braceletcartchain) {
            //         $str .= '
                                
            //                         <div class="phonecharmcustomise">
            //                             <div class="chain-slot">
            //                                 <img src="' . asset('storage/app/public/uploads/charms/' . $braceletcartchain->image) . '" class="thread-img ">
            //                             </div>
                            
                                        
            //                 ';
            //     }
            // }
            
            // Find the first object where charm_type is 'chain'
            $phoneCharm = array_filter($productdescription, function ($charm) {
                return $charm['charm_type'] === 'charms';
            });

            // If a chain exists, proceed
            if (!empty($phoneCharm)) {
                $phoneCharm = reset($phoneCharm); // Get the first matching chain charm

                // Fetch the chain details from the database
                $phonecharmchain = DB::table('tbl_watch_product')->where('id', $phoneCharm['charm_id'])->first();

                // If chain data exists, append HTML
                if ($phonecharmchain) {
                    $str .= '
                                
                            <div class="WatchCharmcustomise">
                                <img class="WatchCharm-img" src="'.asset('userassets/images/product/WatchCharm.png').'" alt="chain">

                                <div class="charmWatchCharm WatchCharm-place charm-slot">
                                     <img src="' . asset('storage/app/public/uploads/charms/' . $phonecharmchain->image) . '" class="placed-charm">
                                </div>

                            </div>

                             <a class="editcharms" href="' . route('edit-watch-charm', $cartdata->id) . '">Edit Charms</a>
                            


                            ';
                }
            }




         



                    echo $str;

            
        }else{
            echo "no data found";
        }

    }
    public function beadedbraceletview($request){

        $cartdata=DB::table('tbl_cart')->where('id', $request->cartid)->first();

        if(!empty($cartdata)){
            $str = "";
            $productdescription = json_decode($cartdata->productdescription, true); // Decode as an associative array


            $productdata=DB::table('tbl_products')->where('id',$cartdata->product_id)->first();
            

            $images="";
                $images=json_decode($productdata->images, true);
                // $images=$images[0];
                if(!empty($images)){
                    
                    $images=$images[0];
                
                    
                }else{
                    $images=$productdata->images;
                }

			

            
            // Find the first object where charm_type is 'chain'
            $phoneCharm = array_filter($productdescription, function ($charm) {
                return $charm['charm_type'] === 'charms';
            });

            // If a chain exists, proceed
            if (!empty($phoneCharm)) {
                $phoneCharm = reset($phoneCharm); // Get the first matching chain charm

                // Fetch the chain details from the database
                $phonecharmchain = DB::table('tbl_beaded_product')->where('id', $phoneCharm['charm_id'])->first();

                // If chain data exists, append HTML
                if ($phonecharmchain) {
                    $str .= '
                                
                         


                             <div class="beadedbraceletcustomise">
                                <img class="beadedbracelet-img" src="'.asset('storage/app/public/uploads/products/' . $productdata->customize_bracelet).'"
                                    alt="chain">

                                <div class="charmbeadedbracelet beadedbracelet-place charm-slot filled">
                                     <img src="' . asset('storage/app/public/uploads/charms/' . $phonecharmchain->image) . '" class="placed-charm">
                                </div>

                            </div>


                            <a class="editcharms" href="' . route('edit-beaded-bracelet', $cartdata->id) . '">Edit Charms</a>
                            

                            ';
                }
            }




         



                    echo $str;

            
        }else{
            echo "no data found";
        }

    }
    
}
