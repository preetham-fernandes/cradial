<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Orders;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class OrderController extends Controller
{
    
    public function index()
    {   

        
        return view('admin/orders');
    }

    public function getData(Request $request)
    {
        $query = Orders::query();
        
        // if($request->selected_status != 1){
            // Add condition for the selected_status filter
            if ($request->has('selected_status') && $request->selected_status != '') {
                $query->where('status', $request->selected_status);
            }else{
                
                $query->where('status', 1);
            }
        // }
        
        $query->orderBy('id', 'Desc');

        return DataTables::of($query)
            // Add checkbox column
            ->addColumn('checkbox', function($row) {
                return '<div class="item-checkbox ms-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input checkbox" name="orderid[]" id="checkBox_'.$row->id.'" value="'.$row->id.'">
                                <label class="custom-control-label" for="checkBox_'.$row->id.'"></label>
                            </div>
                        </div>';
            })
            // Add action column
            ->addColumn('action', function($row) {
                return '<div class="hstack gap-2">
                

                        <a href="getorderdetailbyid/'.$row->id.'" class="btn btn-info rounded-pill"><i class="bi bi-eye"></i></a>
                        <button type="button" onclick="deleted('.$row->id.')" class="btn btn-danger rounded-pill"><i class="bi bi-trash-fill"></i></button>

                    </div>';
            })
            // Customize status column
            ->editColumn('status', function($row) {
             

                if ($row->status == 1) {
                    
                    return '<span class="badge bg-primary">Placed</span>';
                
                }else if($row->status == 2) {
                    
                    return '<span class="badge bg-warning">Packed</span>';

                }
                else if($row->status == 3) {
                    
                    return '<span class="badge bg-warning">Picked</span>';

                }
                else if($row->status == 4) {
                    
                    return '<span class="badge bg-success">Delivered</span>';

                }
                else if($row->status == 5) {
                    
                    return '<span class="badge bg-danger">Cancelled</span>';

                }


            })
            ->editColumn('productitems', function($row) {

             $orderdetail = DB::table('tbl_order_details')
									->leftJoin('tbl_products', 'tbl_order_details.product_id', '=', 'tbl_products.id')
									->leftJoin('tbl_giftbox', 'tbl_order_details.product_id', '=', 'tbl_giftbox.id')
									->leftJoin('tbl_product_varients', 'tbl_order_details.varient_id', '=', 'tbl_product_varients.id')
									->select(
										'tbl_order_details.*',
										'tbl_products.thumbnail',
										'tbl_products.images',
										'tbl_products.subtitle',
										'tbl_products.slug',
										'tbl_product_varients.original_image',
										'tbl_giftbox.giftbox_title',
										DB::raw('
											CASE 
												WHEN tbl_order_details.product_type = 5 THEN tbl_giftbox.final_price
												ELSE tbl_products.price 
											END as product_price
										'),
										DB::raw('
											CASE 
												WHEN tbl_order_details.product_type = 5 THEN tbl_giftbox.giftbox_title
												ELSE tbl_products.title 
											END as title
										'),
										DB::raw('
											CASE 
												WHEN tbl_order_details.product_type = 5 THEN tbl_giftbox.thumbnail
												ELSE tbl_products.images 
											END as images
										')
									)
									->where('tbl_order_details.order_id', $row->id)
									->get();


             

            $str="";
            if($orderdetail->isEmpty()){
                return 'No Items';
            }else{
                foreach($orderdetail as $od){

                    if ($od->product_type == 1) {
                        $images = "";
                        $imagesArr = json_decode($od->images, true);

                        if (!empty($od->thumbnail)) {
                            $thumbnail = json_decode($od->thumbnail, true);
                            $images = $thumbnail[0];
                        } else {
                            $images = is_array($imagesArr) && isset($imagesArr[0]) ? $imagesArr[0] : '';
                        }
                    }
                   $str  = "<div class='d-flex'>

                   
                            <div class=''>";
                            if ($od->product_type == 1) {
                                if ($od->original_image) {
                                    $str .= '<img src="' . asset('storage/app/public/uploads/products/' . $od->original_image) . '" style="width:50px" alt="Necklace 1">';
                                } else {
                                    $str .= '<img src="' . asset('storage/app/public/uploads/products/' . $images) . '"  style="width:50px" alt="Necklace 1">';
                                }
                                $str .= "</div>";

                                $str .= "<div class=''><h6>".$od->title."</h6></div>";
                            }

                            if ($od->product_type == 2) {

                                $str .= '<img src="' . asset('userassets/images/product/charm-bracelet-gif.gif') . '" style="width:50px" alt="Necklace 1">';
                                
                                $str .= "</div>";

                                $str .= "<div class=''><h6>Charm Bracelet</h6></div>";
                            }
                            
                            if ($od->product_type == 3) {

                                $str .= '<img src="' . asset('userassets/images/product/charm-bracelet-hq-gif.gif') . '" style="width:50px" alt="Necklace 1">';
                                
                                $str .= "</div>";

                                $str .= "<div class=''><h6>High Quality Charm Bracelet</h6></div>";
                            }
                            
                            if ($od->product_type == 4) {

                                $str .= '<img src="' . asset('userassets/images/product/charm-necklace-cart.gif') . '" style="width:50px" alt="Necklace 1">';
                                
                                $str .= "</div>";

                                $str .= "<div class=''><h6>Charm Necklace</h6></div>";
                            }
                            if ($od->product_type == 5) {

                                $str .= '<img src="' . asset('storage/app/public/uploads/giftbox/' . $od->images) . '" style="width:50px" alt="Necklace 1">';
                                
                                $str .= "</div>";

                                $str .= "<div class=''><h6>".$od->title."</h6></div>";
                            }
                            
                            if ($od->product_type == 6) {

                                $str .= '<img src="' . asset('userassets/images/product/phone-charm-gif.gif') . '" style="width:50px" alt="Necklace 1">';
                                
                                $str .= "</div>";

                                $str .= "<div class=''><h6>Phone Charm</h6></div>";
                            }

                            if ($od->product_type == 7) {

                                $str .= '<img src="' . asset('userassets/images/product/watch-charm-gif.gif') . '" style="width:50px" alt="Necklace 1">';
                                
                                $str .= "</div>";

                                $str .= "<div class=''><h6>Watch Charm</h6></div>";
                            }
                            
                            if ($od->product_type == 8) {

                                $str .= '<img src="' . asset('userassets/images/product/beaded-bracelet-gif.gif') . '" style="width:50px" alt="Necklace 1">';
                                
                                $str .= "</div>";

                                 $str .= "<div class=''><h6>".$od->title."</h6></div>";
                          
                            }
                            

                        $str .= "</div>";

                }
            }

            return $str;


            })

            ->editColumn('user_id', function ($row) {
                $user = User::where('id', $row->user_id)
                            ->where('status', 1)
                            ->orderBy('id')
                            ->first(); // ✅ Use `first()` instead of `get()`
                
                return $user ? $user->first_name . ' ' . $user->last_name : 'N/A'; // ✅ Return first and last name
            })            
            
            
            ->rawColumns(['checkbox', 'status','productitems', 'user_id', 'action'])
            ->make(true);

        
    }


    public function getcountorderstatus(Request $request)
    {
        $query = Orders::query();
        
        // if($request->selected_status != 1){
            // Add condition for the selected_status filter
            if ($request->has('selected_status') && $request->selected_status != '') {
                $query->where('status', $request->selected_status);
            }
        // }
        
        $count = $query->count();

        return response()->json(['count' => $count]);

    }
    
    public function orderstatuschanged(Request $request)
    {
        

    //   $request->orderids;


        foreach ($request->orderids as $orderid) {
      

            DB::table('tbl_orders')
                ->where('id', $orderid)
                ->update(['status' => $request->statusValue]);
        }

   
        return response()->json(['success' => true, 'message' => 'Order status updated successfully.']);

    }


    public function getorderdetailbyid($order_id){



        $data['orderdetail'] = DB::table('tbl_order_details')
									->leftJoin('tbl_products', 'tbl_order_details.product_id', '=', 'tbl_products.id')
									->leftJoin('tbl_giftbox', 'tbl_order_details.product_id', '=', 'tbl_giftbox.id')
									->leftJoin('tbl_product_varients', 'tbl_order_details.varient_id', '=', 'tbl_product_varients.id')
									->select(
										'tbl_order_details.*',
										'tbl_products.thumbnail',
										'tbl_products.images',
										'tbl_products.color_code',
										'tbl_products.subtitle',
										'tbl_products.slug',
										'tbl_product_varients.original_image',
										'tbl_product_varients.varient_title',
										'tbl_giftbox.giftbox_title',
										DB::raw('
											CASE 
												WHEN tbl_order_details.product_type = 5 THEN tbl_giftbox.final_price
												ELSE tbl_products.price 
											END as product_price
										'),
										DB::raw('
											CASE 
												WHEN tbl_order_details.product_type = 5 THEN tbl_giftbox.giftbox_title
												ELSE tbl_products.title 
											END as title
										'),
										DB::raw('
											CASE 
												WHEN tbl_order_details.product_type = 5 THEN tbl_giftbox.thumbnail
												ELSE tbl_products.images 
											END as images
										')
									)
									->where('tbl_order_details.order_id', $order_id)
									->get();

        $data['orders'] =$orders= DB::table('tbl_orders')
        ->select('tbl_orders.*', 'tbl_users.first_name', 'tbl_users.last_name')
        ->leftjoin('tbl_users', 'tbl_orders.user_id', '=', 'tbl_users.id')
        ->where('tbl_orders.id', $order_id)
        ->orderBy('tbl_orders.id', 'desc')
        ->first();


        $data['users']= DB::table('tbl_users')
        ->select('tbl_users.*')
        ->where('tbl_users.id', $orders->user_id)
        ->first();

         return view( 'admin/orders/orderdetail', $data);
    }




     public function viewadminorderproductdata(Request $request){
              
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


            // print_r($productdescription);
            // die;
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
        
        // print_r($orderdata);
        // die;

        if (!empty($orderdata)) {
            $str = "";
            $productdescription = json_decode($orderdata->productdescription, true); // Decode as associative array
            
            // print_r($productdescription);
            // die;
            
            $i = 1;
            $str .= "<div class='row'>";

            if (!empty($productdescription)) {
                foreach ($productdescription as $pro) {
                    // print_r($pro);
                    
                    // echo $pro['giftbox_id'];
                    
                    // die;
                    // Fetch the corresponding giftbox category
                    $giftboxcat = DB::table('tbl_giftbox_category')->where('id', $pro['giftbox_id'])->first();

// print_r($giftboxcat);
//             die;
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

                                <div class="charmbeadedbracelet beadedbracelet-place charm-slot">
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


    public function cancelledorder($order_id)
    {
        $order = DB::table('tbl_orders')->where('id', $order_id)->first();
        if ($order) {
            DB::table('tbl_orders')->where('id', $order_id)->update(['status' => 5]);
            return redirect()->back()->with('success', 'Order cancelled successfully.');
        } else {
            return redirect()->back()->with('error', 'Order not found.');
        }
    }


    public function deleteorder(Request $request)
    {

        $request->validate([
            'id' => 'required'
        ]);

        DB::table('tbl_orders')->where('id', $request->id)->delete();
        DB::table('tbl_order_details')->where('order_id', $request->id)->delete();
        return;
    }


}
