<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;




class UserloginController extends Controller
{
    
    public function loginsignup(){
        
        // $data['categories']=DB::table('tbl_categories')->where('status','=',1)->where('parent_id','=',NULL)->orderBy('order','asc')->get();
        return view('loginsignup');
    }

    public function login(){
    
        return view('login');
    }

    public function userlogin(Request $request){

        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        $email=$request->email;
        $password=$request->password;
        $data=DB::table('tbl_users')->where('email','=',$email)->first();

        if($data){
            
            if (password_verify($password, $data->password)) {
                
                $request->session()->put('user_id',$data->id);
                $request->session()->put('user_name',$data->first_name);
                $request->session()->put('user_email',$data->email);
                $request->session()->put('user_mobile',$data->mobile);


                getwhislistcartconvert();


                

                
                
            }else{
                return redirect('login')->with('error','Invalid Password');
            }

        }else{
                return redirect('login')->with('error','Invalid Email');
        }

        
    }
    
    public function userlogout(Request $request){
        $request->session()->forget('user_id');
        $request->session()->forget('user_name');
        // $request->session()->forget('user_email');
        $request->session()->forget('user_mobile');
        $request->session()->forget('checkout_redirect');
        return redirect('loginsignup');
    }



    
    public function signup(){

        return view('signup');
    }

    public function userregister(Request $request){

        

         
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|unique:tbl_users,email',
            'password' => 'required|min:6',
            
        ]);

    
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

    
        $data = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash the password
            'created_at' => now(),
        ];

        DB::table('tbl_users')->where('mobile','=',$request->session()->get('mobile'))->update($data);

        
        return redirect('login')->with('success', 'Registered Successfully!');
            
    }

    public function sendotp(){

        return view('sendotp');
    }

    public function checkphoneexists(Request $request){
        
        $phone = $request->phone;
        $request->session()->forget('mobile');
   
        if (!$request->has('agree')) {
            return redirect()->route('sendotp')->with('error', 'Please agree to the terms and conditions.');
        }
    

        $user = DB::table('tbl_users')->where('mobile', $phone)->first();
        
    
        $otp = 1111;
        // $otp = rand(1000, 9999);

        // Http::get('https://wa.iconicsolution.co.in/wapp/api/send/otptemplate', [
        //     'apikey'       => '8d10a05235e84d23888b652d953d941f',
        //     'templatename' => 'login',
        //     'mobile'       => $phone,
        //     'otp'          => $otp,
        // ]);

        Http::get('https://wa.iconicsolution.co.in/wapp/api/generate/otp', [
            'apikey'       => '8d10a05235e84d23888b652d953d941f',
            'templatename' => 'new',
            'mobile'       => $phone,
            'otplength'    => 4,
            'expirein'     => 300,
        ]);

        // $data = $response->json();

        // print_r($data);
        // die;


    
        if ($user) {

            // echo "user";
            // die;
       
            DB::table('tbl_users')->where('mobile', $phone)->update(['otp' => $otp]);

            $request->session()->put('mobile', $phone);

        } elseif ($request->session()->has('mobile')) {
            
            // echo "session";
            // die;

            $sessionMobile = $request->session()->get('mobile');
            DB::table('tbl_users')->where('mobile', $sessionMobile)->update(['otp' => $otp]);
        } else {

            // echo "else";
            // die;
            DB::table('tbl_users')->insert([
                'mobile' => $phone,
                'otp' => $otp
            ]);
            // Store in session
            $request->session()->put('mobile', $phone);
            // $request->session()->put('otp', $otp);
        }
    
       
        return redirect()->route('enterotp');
        

    }
    
    public function enterotp(){

        return view('enterotp');
    }

    public function verifyotp(Request $request){

        $otp1=$request->otp1;
        $otp2=$request->otp2;
        $otp3=$request->otp3;
        $otp4=$request->otp4;

        $cotp=$otp1.$otp2.$otp3.$otp4;

        $mobile=$request->session()->get('mobile');
        // die;



        $user = DB::table('tbl_users')->where('mobile', $mobile)->first(); 
        
        $verifyotp=Http::get('https://wa.iconicsolution.co.in/wapp/api/validate/otp', [
            'apikey'       => '8d10a05235e84d23888b652d953d941f',
            'mobile'       => $mobile,
            'otp'    => $cotp,
        ]);

        $response = $verifyotp->json(); // $response is now an array

        // print_r($verifyotp->json());
        // die;

        if (!empty($user) && isset($response['status']) && $response['status'] == "success") {

            // return redirect()->route('signup');


            $request->session()->put('user_id',$user->id);
            // $request->session()->put('user_name',$user->first_name);
            // $request->session()->put('user_email',$user->email);
            $request->session()->put('user_mobile',$user->mobile);


            getwhislistcartconvert();

            // return redirect('/');
            
              if(session('checkout_redirect')){
                    
                    return redirect('checkoutredirect');
                }else{
                    return redirect('/');
                    
                }
            


        }else{
            return redirect()->route('enterotp')->with('error', 'Mobile number or OTP is wrong');
        }
        
    }

    public function customerprofileupdate(Request $request){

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



        $data['first_name']=$request->first_name;
        $data['last_name']=$request->last_name;
        $data['email']=$request->email;
        $data['mobile']=$request->mobile;
        $data['address']=$request->address;
        $data['pincode']=$request->pincode;

        DB::table('tbl_users')->where('id', $user_id)->update($data);


        redirect()->action([UserloginController::class, 'customerdetail']);
        return redirect()->back()->with('success', 'Profile updated successfully!');



    }
    
    public function customerdetail(){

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

        return view('customerdetail',$data);
    }
    public function orderstatus(){


        $data['orders'] = DB::table('tbl_orders')
        ->select('tbl_orders.*', 'tbl_users.first_name', 'tbl_users.last_name')
        ->leftjoin('tbl_users', 'tbl_orders.user_id', '=', 'tbl_users.id')
        ->where('tbl_orders.user_id', Session::get('user_id'))
        ->orderBy('tbl_orders.id', 'desc')
        ->get();
        // dd($data['orderstatus']);

        return view('orderstatus',$data);
    }

    public function vieworderproductdata(Request $request){
              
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

        
        $orderdata=DB::table('tbl_order_details')->where('id', $request->orderid)->first();

        if(!empty($orderdata)){
            $str = "";
            $productdescription = json_decode($orderdata->productdescription, true); // Decode as an associative array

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

                    
                    ';



                    echo $str;

            
        }else{
            echo "no data found";
        }
    }

    public function highqualitycharmview($request){

        $orderdata=DB::table('tbl_order_details')->where('id', $request->orderid)->first();

        // print_r($orderdata);

        //       die;

        if(!empty($orderdata)){
            $str = "";
            $productdescription = json_decode($orderdata->productdescription, true); // Decode as an associative array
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


                    
                            
                    ';



                    echo $str;

            
        }else{
            echo "no data found";
        }

    }
    public function necklacecharmview($request){

        $orderdata=DB::table('tbl_order_details')->where('id', $request->orderid)->first();

        if(!empty($orderdata)){
            $str = "";
            $productdescription = json_decode($orderdata->productdescription, true); // Decode as an associative array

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
                                <div class="charmnecklace charm-slot charm-place6-4">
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

                          
                          
                    ';



                    echo $str;

            
        }else{
            echo "no data found";
        }

    }

    
    public function phonecharmview($request){

        $orderdata=DB::table('tbl_order_details')->where('id', $request->orderid)->first();

        if(!empty($orderdata)){
            $str = "";
            $productdescription = json_decode($orderdata->productdescription, true); // Decode as an associative array


            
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

                             
                            
                            ';
                }
            }




         



                    echo $str;

            
        }else{
            echo "no data found";
        }

    }


    public function giftboxview($request){

        
        $orderdata=DB::table('tbl_order_details')->where('id', $request->orderid)->first();

        if (!empty($orderdata)) {
            $str = "";
            $productdescription = json_decode($orderdata->productdescription, true); // Decode as associative array

            $i = 1;
            $str .= "<div class='row'>";

            if (!empty($productdescription)) {
                foreach ($productdescription as $pro) {
                    // Fetch the corresponding giftbox category
                    
                    // echo $pro['giftbox_id'];
                    // die;
                    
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
             
            ";
            echo $str;
        }else{
            echo "no data found";
        }


    }

    public function watchcharmview($request){

        $orderdata=DB::table('tbl_order_details')->where('id', $request->orderid)->first();

        if(!empty($orderdata)){
            $str = "";
            $productdescription = json_decode($orderdata->productdescription, true); // Decode as an associative array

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
                            ';
                }
            }




         



                    echo $str;

            
        }else{
            echo "no data found";
        }

    }
    public function beadedbraceletview($request){

        $orderdata=DB::table('tbl_order_details')->where('id', $request->orderid)->first();

        if(!empty($orderdata)){
            $str = "";
            $productdescription = json_decode($orderdata->productdescription, true); // Decode as an associative array


            $productdata=DB::table('tbl_products')->where('id',$orderdata->product_id)->first();
            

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

                                <div class="charmbeadedbracelet beadedbracelet-place beadbrdrem charm-slot">
                                     <img src="' . asset('storage/app/public/uploads/charms/' . $phonecharmchain->image) . '" class="placed-charm">
                                </div>

                            </div>


                          

                            ';
                }
            }




         



                    echo $str;

            
        }else{
            echo "no data found";
        }

    }



    public function profile(){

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

        $data['userdata']= DB::table('tbl_users')
        ->where('id', $user_id)->first();

        // print_r($data['userdata']);
        // die;

        return view('profile',$data);
    }

    

}
