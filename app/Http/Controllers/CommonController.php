<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

class CommonController extends Controller
{
    

    public function aboutus(){

        return view('aboutus');
    }
    public function shipping(){

        return view('shipping');
    }
    public function allpolicies(){

        return view('allpolicy');
    }
    
    // public function subcategory(Request $request){


    //     // echo $request->slug;
    //     // die;
    //     $data['slug'] = $request->cat_slug;
    //     // $data['subcat_slug'] = $request->subcat_slug;

    //     // print_r($subcatid);
    //     // die;
        
    //     if(!empty($request->subcat_slug)){
            
    //         // echo "in";

    //         $subcatid=Category::where('slug',$request->subcat_slug)->first();
    //         $data['products']=DB::table('tbl_products')->where('subcategory_id',$subcatid->id)->where('status','=',1)->where('hidefromfront','=',1)->get();
    //         return view('necklacecatagory',$data);
            
    //     }else{
            
    //         // echo "out";

    //         if($request->cat_slug=="giftbox"){

    //             // $this->giftboxdata($data);
                
                
    //             $data['products']=DB::table('tbl_giftbox')
    //             ->where('status','=',1)->get();
               
      
    //           return view('customisegiftbox',$data);


    //         }else{

    //             $subcatid=Category::where('slug',$request->cat_slug)->first();
    //             $data['subcategories']=Category::where('parent_id',$subcatid->id)->with('children')->orderBy('order')->get();

    //             // print_r($data['subcategories']);
    //             $data['products']=DB::table('tbl_products')->where('category_id',$subcatid->id)->where('status','=',1)->where('hidefromfront','=',1)->get();
    //             return view('necklacecatagory',$data);
    //         }
    //     }
        
    // }


    // public function subcategory(Request $request, $cat_slug, $sub_cat = null) {
    //     $data['slug'] = $cat_slug;
    
    //     if ($sub_cat) {
    //         $subcat = Category::where('slug', $sub_cat)->first();
    //         $query = DB::table('tbl_products')
    //             ->where('subcategory_id', $subcat->id)
    //             ->where('status', 1)
    //             ->where('hidefromfront', 1);
    //     } else {
    //         if ($cat_slug == "giftbox") {
    //             $query = DB::table('tbl_giftbox')->where('status', 1);
    //         } else {
    //             $cat = Category::where('slug', $cat_slug)->first();
    //             $data['subcategories'] = Category::where('parent_id', $cat->id)->orderBy('order')->get();
    //             $query = DB::table('tbl_products')
    //                 ->where('category_id', $cat->id)
    //                 ->where('status', 1)
    //                 ->where('hidefromfront', 1);
    //         }
    //     }
    
    //     // Apply filters if present
    //     if ($request->has('filters')) {
    //         $filters = $request->filters;
    
    //         if (!empty($filters['color'])) {
    //             $query->whereIn('color_id', $filters['color']);
    //         }
    
    //         if (!empty($filters['metal'])) {
    //             $query->whereIn('metal_type', $filters['metal']);
    //         }
    
    //         if (!empty($filters['price'])) {
    //             if (in_array("low", $filters['price'])) {
    //                 $query->orderBy('price', 'asc');
    //             }
    //             if (in_array("high", $filters['price'])) {
    //                 $query->orderBy('price', 'desc');
    //             }
    //         }
    //     }
    
    //     $products = $query->paginate(12);  // Pagination
    
    //     if ($request->ajax()) {
    //         return response()->json([
    //             'html' => view('partials.product-list', compact('products'))->render(),
    //             'next_page_url' => $products->nextPageUrl()
    //         ]);
    //     }
    
    //     $data['products'] = $products;
    //     return view('necklacecatagory', $data);
    // }
    

   public function subcategory(Request $request, $cat_slug)
{
    $data['slug']     = $cat_slug;
    $data['datatype'] = '';

    if ($cat_slug === 'giftbox' && !$request->has('subcat_slug')) {
        $query = DB::table('tbl_giftbox')->where('status', 1);
        $data['datatype'] = 'giftbox';
    } else {
        $query = DB::table('tbl_products')
            ->where('status', 1)
            ->where('hidefromfront', 1)
            ->where(function ($q) {
                $q->where('qty', '>', 0);
            });

        if ($request->filled('subcat_slug')) {
            if ($sub = Category::where('slug', $request->subcat_slug)->first()) {
                $query->where('subcategory_id', $sub->id);
            }
        } else if ($cat_slug !== 'giftbox') {
            if ($cat = Category::where('slug', $cat_slug)->first()) {
                $data['subcategories'] = Category::where('parent_id', $cat->id)
                    ->with('children')
                    ->orderBy('order')
                    ->get();
                $query->where('category_id', $cat->id);
            }
        }

        if ($request->filled('filters')) {
            $f = $request->filters;
            if (!empty($f['color'])) {
                $query->whereIn('color_filter', $f['color']);
            }
            if (!empty($f['metal'])) {
                $query->whereIn('subcategory_id', $f['metal']);
            }
            if (!empty($f['price'])) {
                if (in_array('low', $f['price'])) {
                    // $query->orderBy('price', 'asc');
                     $query->orderByRaw('CAST(price AS UNSIGNED) ASC');
                } elseif (in_array('high', $f['price'])) {
                    // $query->orderBy('price', 'desc');
                     $query->orderByRaw('CAST(price AS UNSIGNED) DESC');
                }
            }
        }
    }

    $data['products'] = $query->paginate(12);

    if ($request->ajax()) {
        $partial = $data['datatype'] === 'giftbox'
            ? 'giftboxproductlist'
            : 'productlist';

        return response()->json([
            'html'           => view($partial, $data)->render(),
            'is_empty'       => $data['products']->isEmpty(),
            'next_page_url'  => $data['products']->nextPageUrl(),
        ]);
    }

    return view('necklacecatagory', $data);
}




    public function wishlist(){
        
        $data['wishlistproduct']=DB::table('tbl_wishlist')
                        ->select('tbl_products.*','tbl_wishlist.product_id')
                        ->leftJoin('tbl_products','tbl_wishlist.product_id','=','tbl_products.id')
                        ->where(function ($query) {
                            $query->where('tbl_wishlist.session_id', session('custom_session_id'))
                                ->orWhere('tbl_wishlist.user_id', session('user_id'));
                        })
                        ->get();
        return view('wishlist',$data);
    }

    public function savewishlist(Request $request){
        
        if (Session::has('user_id')) {
            // If user is logged in, use their user_id
            $data['user_id'] = Session::get('user_id');
        } else {
            // Check if a custom session ID exists
            if (!Session::has('custom_session_id')) {
                // Generate and store a new session ID only if it doesn't exist
                $newSessionId = session()->getId(); // Get Laravel's session ID
                Session::put('custom_session_id', $newSessionId);
            }
        
            // Retrieve the stored custom session ID
            $data['session_id'] = Session::get('custom_session_id');
        }


        $data['wishtype'] = $request->type;
        $data['product_id'] = $request->product_id;
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        $insert= DB::table('tbl_wishlist')->insert($data);


         if($insert){
            return redirect()->back()->with('success','successfully added to wishlist');
        } else {
            return redirect()->back()->with('error','Something went wrong');
        }

    }

    public function removewishlist(Request $request){
        
        $id = $request->wishlist_id;
        $delete = DB::table('tbl_wishlist')->where('id',$id)->delete();

        if($delete){
            return redirect()->back()->with('success','successfully removed from wishlist');
        } else {
            return redirect()->back()->with('error','Something went wrong');
        }
    }
    
    


    public function giftboxdata($data){

        $data['slug'] = $data['slug'];
        // print_r($data);
        // echo "efe";

       

    }


    public function productdetail(Request $request)  {
        

        $previousUrl = url()->previous();
        $currentUrl = url()->current();
    
        // Only store if coming from another page
        if ($previousUrl !== $currentUrl && !str_contains($previousUrl, '/product/')) {

            
            session(['back_to_url' => $previousUrl]);
        }
        if( str_contains($previousUrl, '/productdetail/')) {
                // Redirect to home if coming from product detail
                // return redirect('/');

            session(['back_to_url' => '/']);
        } 

    




        // $previousUrl = url()->previous();
        // $currentUrl = url()->current();

        // // Only proceed if coming from a different page
        // if ($previousUrl !== $currentUrl) {
        //     if (str_contains($previousUrl, '/productdetail/')) {
        //         // Redirect to home if coming from product detail
        //         return redirect('/');
        //     } else {
        //         // Otherwise, store the previous URL in session
        //         session(['back_to_url' => $previousUrl]);
        //     }
        // }


        // $data['product'] = $product =DB::table('tbl_products')->where('slug',$request->slug)->where('qty', '>', 0)->first();

       $data['product'] = $product = DB::table('tbl_products')
    ->leftJoin('tbl_product_varients', 'tbl_product_varients.product_id', '=', 'tbl_products.id')
    ->where('tbl_products.slug', $request->slug)
    // ->where(function ($query) {
    //     $query->where(function ($q) {
    //         $q->whereNotIn('tbl_product_varients.varient_type', [2, 4])
    //           ->where('tbl_products.qty', '>', 0);
    //     })->orWhereIn('tbl_product_varients.varient_type', [2, 4]);
    // })
    ->select('tbl_products.*') // Add varients data if needed
    ->first();


        // print_r($product);
        // die;


        $color_variation = json_decode($product->color_varient, true);
    
    //  echo "<pre>";    print_r($product->color_varient);

        if(!empty($color_variation)){
            foreach($color_variation as $color){
                // echo $color;

                $data['color_variation'][] = DB::table('tbl_products')->where('serial_number',$color)->where('qty', '>', 0)->first();
            }
            // echo "out";
        }else{
                $data['color_variation']=[];
        }
        
        
    // echo "<pre>";    print_r($data['color_variation']);
    //     die;
               

        // $data['color_variation'] = json_decode($product->color_variation, true);
        // $data['color_variation'] = DB::table('tbl_product_varients')->where('varient_type',3)->where('product_id',$product->id)->get();
        // $data['alphabet_variation'] = DB::table('tbl_product_varients')->where('varient_type',2)->where('product_id',$product->id)->get();
        $data['alphabet_variation'] = DB::table('tbl_product_varients')->where('varient_type',2)->where('quantity', '>', 0)->where('product_id',$product->id)->get();
        $data['size_variation'] = DB::table('tbl_product_varients')->where('varient_type',1)->where('quantity', '>', 0)->where('product_id',$product->id)->get();

        $boughtTogetherSerials=json_decode($product->bought_together, true);

        $data['related_products'] = DB::table('tbl_products')->where('qty', '>', 0)->whereIn('serial_number', $boughtTogetherSerials)->get();
        // $data['relatedproducts']=DB::table('tbl_products')->where('category_id',$product->category_id)->where('status','=',1)->where('hidefromfront','=',1)->get();
        // print_r($data['bought']);
        // die;
        $data['product_slug']=1;
        return view('alphabetjewl',$data);
    }
    
    public function giftboxdetail(Request $request)  {
        
        $data['product'] = $product = DB::table('tbl_giftbox')->where('slug',$request->slug)->first();

        $data['gift_boxes'] = DB::table('tbl_giftbox_category')->where('giftbox_id',$product->id)->get();
        // $data['alphabet_variation'] = DB::table('tbl_product_varients')->where('varient_type',2)->where('product_id',$product->id)->get();
        // $data['size_variation'] = DB::table('tbl_product_varients')->where('varient_type',1)->where('product_id',$product->id)->get();
        // $data['relatedproducts']=DB::table('tbl_products')->where('category_id',$product->category_id)->where('status','=',1)->where('hidefromfront','=',1)->get();
        // print_r($data['variation']);
        // die;
        $data['product_slug']=1;
        
        return view('giftboxcustome',$data);
    }
    
    public function editgiftboxdetail(Request $request)  {
        
        $data['cartid']=$request->cartid;
        
        $data['product'] = $product = DB::table('tbl_giftbox')->where('slug',$request->slug)->first();
        
        $data['gift_boxes'] = DB::table('tbl_giftbox_category')->where('giftbox_id',$product->id)->get();
        $data['product_slug']=1;
        // $data['alphabet_variation'] = DB::table('tbl_product_varients')->where('varient_type',2)->where('product_id',$product->id)->get();
        // $data['size_variation'] = DB::table('tbl_product_varients')->where('varient_type',1)->where('product_id',$product->id)->get();
        // $data['relatedproducts']=DB::table('tbl_products')->where('category_id',$product->category_id)->where('status','=',1)->where('hidefromfront','=',1)->get();
        // print_r($data['variation']);
        // die;
        return view('giftboxcustome',$data);
    }

    public function viewgiftboxdata(Request $request){
       
        $data = DB::table('tbl_giftbox_category')->where('id','=',$request->box_id)->first();
        
        $str="";
        $str .= '<div class="giftboxdetail owl-carousel owl-theme">';
    
        if(!empty($data)){



            $product= json_decode($data->products, true) ?? '';

            
         
            // print_r($product);

            foreach($product as $p){

                if($p['qty']>0){

                    
                $str .= '<div class="item">
                             <div class="product-image">
                                 <img src="' . asset('storage/app/public/uploads/giftbox/' . $p['product_image']) . '" class="img-fluid">
                             </div>
                             <div class="product-details">
                                 <button type="button" class="editcharms" onclick="selectthis(' . $p['gid'] .','. $data->id .  ')">Select</button>
                             </div>
                         </div>';

                }
            }
            

        }
            
                
            
        $str .= ' </div>';
        
        echo $str;
    
    }


    public function getColorDetails(Request $request){
        $color_variation = DB::table('tbl_product_varients')->where('varient_type',3)->where('id',$request->color_id)->first();
        // return response()->json($data);

        if ($color_variation) {
            return response()->json([
                'success' => true,
                'color_variation' => [
                    'original_image' => asset('storage/app/public/uploads/products/' . $color_variation->original_image)
                ]
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Color not found'
            ]);
        }


    }
    
    public function getproductvarient(Request $request){

        $aplha_variation = DB::table('tbl_product_varients')->where('varient_type',2)->where('id','=',$request->varient_id)->first();
        // return response()->json($data);

        if ($aplha_variation) {
            return response()->json([
                'success' => true,
                'aplha_variation' => [
                    'original_image' => asset('storage/app/public/uploads/products/' . $aplha_variation->original_image)
                ]
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Color not found'
            ]);
        }


    }


    public function customise_bracelet(Request $request){

        
        return view('custombraceletcategory');
    }
    
    public function make_customise_bracelet(Request $request){

        $data=[];

        if($request->cart_id){

            $data['cartdata']= $cartdata = DB::table('tbl_cart')->where('id','=',$request->cart_id)->first();
            // $data['no_of_charms']=3;
            $data['price']=$cartdata->price;
         
        }
        
        if($request->no_of_charms==3){
            $data['no_of_charms']=3;
            $data['price']=200;
        }else if($request->no_of_charms==4){
            $data['no_of_charms']=4;
            $data['price']=250;
        }else if($request->no_of_charms==5){
            $data['no_of_charms']=5;
            $data['price']=300;
        }else if($request->no_of_charms==6){
            $data['no_of_charms']=6;
            $data['price']=350;
        }else if($request->no_of_charms==7){
            $data['no_of_charms']=7;
            $data['price']=400;  
        }else if($request->no_of_charms==8){
            $data['no_of_charms']=8;
            $data['price']=450;
        }else if($request->no_of_charms==9){
            $data['no_of_charms']=9;
            $data['price']=500;
        }  


        $data['charmcategory']=DB::table('tbl_charm_bracelet_category')->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
        $data['charmaplhacategory']=DB::table('tbl_charm_bracelet_alphabet')->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
        $data['chainthumbnail']=DB::table('tbl_charm_bracelet_chain')->get();
        
        

        return view('makecharmbracelate',$data);
    }


    public function high_quality_bracelet(Request $request){

        
        return view('customhqbracelet');
    }
    
    public function make_high_quality_bracelet(Request $request){

        $data=[];

        if($request->cart_id){

            $data['cartdata']= $cartdata = DB::table('tbl_cart')->where('id','=',$request->cart_id)->first();
            // $data['no_of_charms']=3;
            $data['price']=$cartdata->price;
         
        }

        
        if($request->no_of_charms==3){
            $data['no_of_charms']=3;
            $data['price']=349;
        }else if($request->no_of_charms==4){
            $data['no_of_charms']=4;
            $data['price']=449;
        }else if($request->no_of_charms==5){
            $data['no_of_charms']=5;
            $data['price']=549;
        }else if($request->no_of_charms==6){
            $data['no_of_charms']=6;
            $data['price']=649;
        }else if($request->no_of_charms==7){
            $data['no_of_charms']=7;
            $data['price']=749;  
        }else if($request->no_of_charms==8){
            $data['no_of_charms']=8;
            $data['price']=849;
        }else if($request->no_of_charms==9){
            $data['no_of_charms']=9;
            $data['price']=949;
        }  


        $data['charmcategory']=DB::table('tbl_hq_charms_category')->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
        $data['chainthumbnail']=DB::table('tbl_hq_charms_chains')->get();
        

        return view('makehqbracelet',$data);
    }



    public function new_charm_necklace(Request $request){

        
        return view('new_charm_necklace');
    }
    
    public function make_new_charm_necklace(Request $request){

        $data=[];

        if($request->cart_id){

            $data['cartdata']= $cartdata = DB::table('tbl_cart')->where('id','=',$request->cart_id)->first();
            // $data['no_of_charms']=3;
            $data['price']=$cartdata->price;
         
        }
        
        if($request->no_of_charms==1){
            $data['no_of_charms']=1;
            $data['price']=199;
            $data['linethrough']=299;
        }else if($request->no_of_charms==2){
            $data['no_of_charms']=2;
            $data['price']=299;
            $data['linethrough']=399;
        }else if($request->no_of_charms==3){
            $data['no_of_charms']=3;
            $data['price']=399;
            $data['linethrough']=499;
        }else if($request->no_of_charms==4){
            $data['no_of_charms']=4;
            $data['price']=499;
            $data['linethrough']=599;
        }else if($request->no_of_charms==5){
            $data['no_of_charms']=5;
            $data['price']=599;
            $data['linethrough']=699;
        }else if($request->no_of_charms==6){
            $data['no_of_charms']=6;
            $data['price']=699;
            $data['linethrough']=799;
        }else if($request->no_of_charms==7){
            $data['no_of_charms']=7;
            $data['price']=799;  
            $data['linethrough']=899;  
        }else if($request->no_of_charms==8){
            $data['no_of_charms']=8;
            $data['price']=899;
            $data['linethrough']=999;
        }else if($request->no_of_charms==9){
            $data['no_of_charms']=9;
            $data['price']=999;
            $data['linethrough']=1099;
        }  


        $data['charmcategory']=DB::table('tbl_charm_necklace_category')->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
        $data['chainthumbnail']=DB::table('tbl_charm_necklace_chains')->get();
        

        return view('makenewcharmnecklace',$data);
    }
  
  
    public function beaded_bracelet(Request $request){

        
        return view('beaded-bracelet');
    }
    
    public function make_beaded_bracelet(Request $request){

        $data=[];

        if($request->cart_id){

            $data['cartdata']= $cartdata = DB::table('tbl_cart')->where('id','=',$request->cart_id)->first();


            $data['product']=DB::table('tbl_products')->where('id',$cartdata->product_id)->where('qty', '>', 0)->first();
            $data['charmcategory']=DB::table('tbl_beaded_charms_category')->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
            $data['charmaplhacategory']=DB::table('tbl_beaded_alphabet_category')->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
            $data['chainthumbnail']=DB::table('tbl_charm_bracelet_chain')->get();

        

        }else{

            $data['bead_size']=$request->bead_size;


            $data['product']=DB::table('tbl_products')->where('id',$request->product_id)->where('qty', '>', 0)->first();
            $data['charmcategory']=DB::table('tbl_beaded_charms_category')->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
            $data['charmaplhacategory']=DB::table('tbl_beaded_alphabet_category')->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
            $data['chainthumbnail']=DB::table('tbl_charm_bracelet_chain')->get();
            $data['cartdata']= $cartdata = [];
        }

        return view('makebeadedbracelet',$data);
    }
    

    public function make_phone_charms(Request $request){

        // $data=[];
        if($request->cart_id){

            $data['cartdata'] = DB::table('tbl_cart')->where('id','=',$request->cart_id)->first();
            
        }

        $data['price']=99;
        


        $data['charmcategory']=DB::table('tbl_phone_charms_category')->where('status','=',1)->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
        $data['charmaplhacategory']=DB::table('tbl_phone_alphabet_category')->where('status','=',1)->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
        $data['phonethread']=DB::table('tbl_phone_threads')->get();
        
            
        if ($data['charmcategory']->isEmpty())  {
            
            return redirect()->back()->with('error','category is empty');
        }

        return view('phonecharm',$data);
    }


    public function watch_charm(Request $request){
        
         
        if($request->cart_id){

            $data['cartdata'] = DB::table('tbl_cart')->where('id','=',$request->cart_id)->first();

    
            
            
        }
            $data['price']=99;

            // $data['phonethread']=DB::table('tbl_phone_threads')->get();
    
    
        $data['charmcategory']=DB::table('tbl_watch_charms_category')->where('status','=',1)->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
        $data['charmaplhacategory']=DB::table('tbl_watch_alphabet_category')->where('status','=',1)->orderByRaw('CAST(sequence_no AS UNSIGNED)')->get();
        
          if ($data['charmcategory']->isEmpty())  {
            
            return redirect()->back()->with('error','category is empty');
        }



        //  if (!$data['charmcategory']->isEmpty() || !$data['charmaplhacategory']->isEmpty() ) {
            
        //     return redirect()->back()->with('error','category is empty');
        // }
        
        
        return view('watch_charmnew',$data);
    }


    public function search(Request $request){

        $searchInput = $request->input('query');

        if ($searchInput != "") {
            $arr = [
                'customise charms bracelets' => '<a href="' . url('customise-bracelet') . '">Customise Charms Bracelets</a>',
                'customise high quality charms bracelets' => '<a href="' . url('high-quality-bracelet') . '">Customise High Quality Charms Bracelets</a>',
                'new charms necklace' => '<a href="' . url('new-charm-necklace') . '">New Charms Necklace</a>',
                'phone charms' => '<a href="' . url('phone-charms') . '">Phone Charms</a>',
                'watch charms' => '<a href="' . url('watch-charm') . '">Watch Charms</a>'
            ];
        
            // Filter array data based on search input
            $filteredResults = array_filter($arr, function ($key) use ($searchInput) {
                return stripos($key, $searchInput) !== false;
            }, ARRAY_FILTER_USE_KEY);
        
            // Fetch data from the database
            $data = DB::table('tbl_products')
                ->where('title', 'LIKE', "%{$searchInput}%")
                ->where('qty', '>', 0)
                ->get();
        

            $str = "";

            if ($data->count() > 0) {
            // Initialize result string
            $str .= "<ul>";
        
            // Append static array results
            foreach ($filteredResults as $result) {
                $str .= "<li>{$result}</li>";
            }
        
            // Append database results
            if ($data->count() > 0) {
                foreach ($data as $d) {
                    $str .= "<li><a href='" . url('productdetail', ['slug' => $d->slug]) . "'>" . htmlspecialchars($d->title) . "</a></li>";
                }
            }
        
            $str .= "</ul>";
            
            }else{
                
            $str .= "<div class='text-center p-2'>No results found</div>";

            }
        
            echo $str;
        
        
            
       }

    }

    public function selectgiftboxdata(Request $request){


        $boxid = $request->box_id;
        $productid = $request->productid;
        
        $data=DB::table('tbl_giftbox_category')->where('id',$productid)->first();

        $arr=[];
        if(!empty($data)){

            $productdescription = json_decode($data->products, true);

            foreach($productdescription as $pro){
                
                if($pro['gid']==$boxid){

                    $arr=array(
                        "gid"=>$pro['gid'],
                        "giftboxid"=>$productid,
                        "product_image"=>$pro['product_image'],
                    );
                    
                }

            }
            
        }


        echo json_encode($arr);


    }
    

   



    public function addtocart(Request $request){
        

        
        // $data['product_id'] = $_POST['product_id'];
        
        if (Session::has('user_id')) {
            // If user is logged in, use their user_id
            $data['user_id'] = Session::get('user_id');
        } else {
            // Check if a custom session ID exists
            if (!Session::has('custom_session_id')) {
                // Generate and store a new session ID only if it doesn't exist
                $newSessionId = session()->getId(); // Get Laravel's session ID
                Session::put('custom_session_id', $newSessionId);
            }
        
            // Retrieve the stored custom session ID
            $data['session_id'] = Session::get('custom_session_id');
        }
        $price=0;

        // print_r($data['session_id'] );
        // die;

        // $checkcartproduct=DB::table('tbl_cart')->select('id','product_id')
        // ->where('product_id',$request->product_id)->first();


        $userId = Session::get('user_id');
        $sessionId = Session::get('custom_session_id');
        $product_id = $_POST['product_id'] ?? "";

    $checkcartproduct = DB::table('tbl_cart')
    ->when($product_id, function($query) use ($product_id) {
        return $query->where('product_id', $product_id);
    })
    ->where(function($query) use ($userId, $sessionId) {
        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($sessionId) {
            $query->orWhere('session_id', $sessionId);
        }
    })
    ->first();

 

    //    $checkcartproduct = DB::table('tbl_cart')
    //         ->select('id', 'product_id','session_id', 'user_id')
    //         // ->where('product_id', $request->product_id)
    //         ->where(function($query) {
    //             $query->where('user_id', Session::get('user_id'))
    //                 ->orWhere('session_id', Session::get('custom_session_id'));
    //         })
    //         ->first();

// echo  Session::get('custom_session_id');
    // print_r($checkcartproduct);
    // die;

        if($request->product_type==1){

            $product=DB::table('tbl_products')->select('qty')->where('id',$request->product_id)->first();

            // if($product->qty==0 || $request->quantity > $product->qty){
            //     return redirect()->back()->with('error','Product is out of stock');
            // }
        }
        if($request->product_type==2){

            if($request->no_of_charms==3){
               $price=200;
            }else if($request->no_of_charms==4){
               $price=250;
            }else if($request->no_of_charms==5){
               $price=300;
            }else if($request->no_of_charms==6){
               $price=350;
            }else if($request->no_of_charms==7){
               $price=400;  
            }else if($request->no_of_charms==8){
               $price=450;
            }else if($request->no_of_charms==9){
               $price=500;
            }

        }elseif($request->product_type==3){

            if($request->no_of_charms==3){
                
                $price=349;

            }else if($request->no_of_charms==4){
                
                $price=449;

            }else if($request->no_of_charms==5){
                
                $price=549;

            }else if($request->no_of_charms==6){
                
                $price=649;

            }else if($request->no_of_charms==7){
                
                $price=749;

            }else if($request->no_of_charms==8){
                
                $price=849;

            }else if($request->no_of_charms==9){
                
                $price=949;
            }  

        }elseif($request->product_type==4){

            if($request->no_of_charms==1){
               
                $price=199;
            }else if($request->no_of_charms==2){
               
                $price=299;
            }else if($request->no_of_charms==3){
               
                $price=399;
            }else if($request->no_of_charms==4){
               
                $price=499;
            }else if($request->no_of_charms==5){
               
                $price=599;
            }else if($request->no_of_charms==6){
               
                $price=699;
            }else if($request->no_of_charms==7){
               
                $price=799;  
            }else if($request->no_of_charms==8){
               
                $price=899;
            }else if($request->no_of_charms==9){
               
                $price=999;
            }  
    

        }elseif($request->product_type==6){

           // phone charm
                $price=99;
            

        }elseif($request->product_type==7){

           // watch charm
                $price=99;
            

        }
        elseif($request->product_type==8){
    
         $check_is_custom_bracelet=DB::table('tbl_products')->select('is_custom_bracelet')->where('id',$request->product_id)->first();
            if($check_is_custom_bracelet->is_custom_bracelet==1){
                 $price=50;
            }
             
 
        }
        $data['bead_size'] = $_POST['bead_size'] ?? null;

        $data['product_type'] = $_POST['product_type'];
        $data['agegroup'] = $_POST['agegroup'] ?? null;
        $data['price'] = $price;
        $data['handSize'] = $_POST['handSize'] ?? null;
        if(!empty($_POST['quantity'])){
        $data['quantity'] = $_POST['quantity'];
        }else{
        $data['quantity'] = 1;
        
        }   
        if(!empty($_POST['product_id'])){
        $data['product_id'] = $_POST['product_id'];
        }   
        if(!empty($_POST['varient_id'])){
        $data['varient_id'] = $_POST['varient_id'];
        }   
       
        $charmData = [];
    

        if($request->product_type!=5 || $request->product_type!=1){

            $charmTypes = $request->charm_type;
            $charmIds = $request->charm_id;
            
            if (!empty($charmIds) && !empty($charmTypes) && is_array($charmTypes)) {
                
                $charmCounts = array_count_values($charmIds); // count how many times each charm ID appears
                $charmData = [];
            
                foreach ($charmIds as $key => $id) {
                    $type = strtolower(trim($charmTypes[$key] ?? ''));
            
                    if ($type == 'charms') {
                        // Corrected: use charm ID for quantity check
                         $selectedQty = $charmCounts[$id] ?? 1;
            
                        if ($request->product_type==2) {
                            $beadedproduct = DB::table('tbl_charm_bracelet_product')->where('id', $id)->first();
                            
                        //   echo "<pre>";  print_r($beadedproduct);
                         
                
                            if (!$beadedproduct) {
                                return redirect()->back()->with('error', "Charm with ID {$id} not found.");
                            }
            
                            if ($beadedproduct->qty < $selectedQty) {
                                return redirect()->back()->with('error', "{$beadedproduct->name} has only {$beadedproduct->qty} available.");
                            }
                        }
                        
                           if ($request->product_type==3) {
                               
                               $beadedproduct = DB::table('tbl_hq_charms_product')->where('id', $id)->first();
                            
                        //   echo "<pre>";  print_r($beadedproduct);
                         
                
                            if (!$beadedproduct) {
                                return redirect()->back()->with('error', "Charm with ID {$id} not found.");
                            }
            
                            if ($beadedproduct->qty < $selectedQty) {
                                return redirect()->back()->with('error', "{$beadedproduct->name} has only {$beadedproduct->qty} available.");
                            }
                            
                            
                           }
                           
                           if ($request->product_type==4) {
                               
                               $beadedproduct = DB::table('tbl_charm_necklace_product')->where('id', $id)->first();
                            
                        //   echo "<pre>";  print_r($beadedproduct);
                         
                
                            if (!$beadedproduct) {
                                return redirect()->back()->with('error', "Charm with ID {$id} not found.");
                            }
            
                            if ($beadedproduct->qty < $selectedQty) {
                                return redirect()->back()->with('error', "{$beadedproduct->name} has only {$beadedproduct->qty} available.");
                            }
                            
                            
                           }
                          
                           if ($request->product_type==6) {
                               
                               $beadedproduct = DB::table('tbl_phone_product')->where('id', $id)->first();
                            
                        //   echo "<pre>";  print_r($beadedproduct);
                         
                
                            if (!$beadedproduct) {
                                return redirect()->back()->with('error', "Charm with ID {$id} not found.");
                            }
            
                            if ($beadedproduct->qty < $selectedQty) {
                                return redirect()->back()->with('error', "{$beadedproduct->name} has only {$beadedproduct->qty} available.");
                            }
                            
                            
                           }
            
                           if ($request->product_type==7) {
                               
                               $beadedproduct = DB::table('tbl_watch_product')->where('id', $id)->first();
                            
                        //   echo "<pre>";  print_r($beadedproduct);
                         
                
                            if (!$beadedproduct) {
                                return redirect()->back()->with('error', "Charm with ID {$id} not found.");
                            }
            
                            if ($beadedproduct->qty < $selectedQty) {
                                return redirect()->back()->with('error', "{$beadedproduct->name} has only {$beadedproduct->qty} available.");
                            }
                            
                            
                           }
                           if ($request->product_type==8) {
                               
                               $beadedproduct = DB::table('tbl_beaded_product')->where('id', $id)->first();
                            
                        //   echo "<pre>";  print_r($beadedproduct);
                         
                
                            if (!$beadedproduct) {
                                return redirect()->back()->with('error', "Charm with ID {$id} not found.");
                            }
            
                            if ($beadedproduct->qty < $selectedQty) {
                                return redirect()->back()->with('error', "{$beadedproduct->name} has only {$beadedproduct->qty} available.");
                            }
                            
                            
                           }
            
                       
                    }
                    
                     $charmData[] = [
                            'charm_id' => $id,
                            'charm_type' => $charmTypes[$key],
                        ];
                }
            }

            // die;



        }
        if($request->product_type==5){

            if (!empty($request->giftboxid) && !empty($request->giftboxproductid)) {
                foreach ($request->giftboxid as $key => $id) {
                    $charmData[] = [
                        'giftbox_id' => $id,
                        'giftbox_product_id' => $request->giftboxproductid[$key] ?? null, // Ensure matching index
                    ];
                }
            }else{
                return redirect()->back()->with('error','Please select giftbox');
            }

        }
    
    
    //   die;
        // Convert array to JSON
        $jsonCharmData = json_encode($charmData);
        
        $data['productdescription'] = $jsonCharmData;


        $data['addon_chain_price']=0;

        if($request->checkupgradechain==1){
            $data['addon_chain_price']=60;
            $data['addon_chain_type']=$request->checkupgradechain;
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');


        

        if(!empty($checkcartproduct)){
            
            // echo $checkcartproduct->product_id;
            // echo "<br>";
            // echo $_POST['product_id'];
            // die;

                $product = DB::table('tbl_products')
                ->select('tbl_products.qty','tbl_product_varients.varient_type','tbl_products.category_id', 'tbl_product_varients.quantity')
                ->leftJoin('tbl_product_varients', 'tbl_product_varients.product_id', '=', 'tbl_products.id')
                ->where('tbl_products.id', $checkcartproduct->product_id)->first();
        

          


            if(!empty($_POST['product_id']) && $checkcartproduct->product_id==$_POST['product_id'] ){
                
                $data['updated_at'] = date('Y-m-d H:i:s');
        


                    // echo $request->varient_id;
                    // die;

                         

                        if (isset($request->varient_id) && ($request->product_type == 2 || $request->product_type == 1 || $product->category_id == 9)) {

                           

                            $checkpvar = DB::table('tbl_cart')
                                ->where('varient_id', $request->varient_id)

                                ->where(function($query) use ($userId, $sessionId) {
                                if ($userId) {
                                    $query->where('user_id', $userId);
                                }

                                if ($sessionId) {
                                    $query->orWhere('session_id', $sessionId);
                                }
                            })->first();


                                $availableQty = DB::table('tbl_product_varients')
                                ->where('id', $request->varient_id)
                                ->value('quantity');

                               $productQty = DB::table('tbl_products')
                                    ->where('id', $request->varient_id)
                                    ->value('qty');



                            if(!empty($checkpvar)){

                                // echo $availableQty;
                                // echo "<br>";
                                // echo $checkpvar->quantity;
                                // die;


                                if($availableQty > $checkpvar->quantity || $productQty > $checkpvar->quantity){
                                    // echo $availableQty;
                                    // echo "<br>";
                                    // echo $checkpvar->quantity;
                                    // die;

                                        
                                    // echo "e";
                                    // die;
                                 

                                    $data['quantity'] = $checkpvar->quantity + $_POST['quantity'];

                        
                                    if($checkpvar->varient_id==$request->varient_id){

                                        DB::table('tbl_cart')->where('id',$checkpvar->id)->update($data);
                                        return redirect()->back()->with('success','successfully updated to cart');
                                    
                                    }else{
                                        
                                        DB::table('tbl_cart')->insert($data);
                                        return redirect()->back()->with('success','successfully added to cart');

                                    }

                                }else{
                                    return redirect()->back()->with('error','No Quantity available');
                                }
                            }else{

                                if($availableQty > 1 || $productQty > 1){
                                    // echo "in";
                                    // die;
                                    $insert = DB::table('tbl_cart')->insert($data);

                                    if($insert){
                                        return redirect()->back()->with('success','successfully added to cart');
                                    } else {
                                        return redirect()->back()->with('error','Something went wrong');
                                    }
                                }else{
                                    return redirect()->back()->with('error','No Quantity available');
                                }
                            }

                            
                        
                        }else{





























                            $checkproductcartvalue = DB::table('tbl_cart')
                                ->where('product_id', $request->product_id)

                                ->where(function($query) use ($userId, $sessionId) {
                                if ($userId) {
                                    $query->where('user_id', $userId);
                                }

                                if ($sessionId) {
                                    $query->orWhere('session_id', $sessionId);
                                }
                            })->first();

                            
                            if(!empty($checkproductcartvalue)){


                                if($checkcartproduct->product_type==5){


                                       $insert = DB::table('tbl_cart')->where('id',$checkproductcartvalue->id)->update($data);

                                        if($insert){
                                            return redirect()->back()->with('success','successfully updated to cart');
                                        } else {
                                            return redirect()->back()->with('error','Something went wrong');
                                        }

                                }
                                else if($checkcartproduct->product_type==3){
                                    
                                    
                                       $insert = DB::table('tbl_cart')->where('id',$checkproductcartvalue->id)->update($data);

                                        if($insert){
                                            return redirect()->back()->with('success','successfully updated to cart');
                                        } else {
                                            return redirect()->back()->with('error','Something went wrong');
                                        }


                                }else if($checkcartproduct->product_type==8){
                                    
                                    
                                       $insert = DB::table('tbl_cart')->where('id',$checkproductcartvalue->id)->update($data);

                                        if($insert){
                                            return redirect()->back()->with('success','successfully updated to cart');
                                        } else {
                                            return redirect()->back()->with('error','Something went wrong');
                                        }


                                }else{

                                    if($product->qty > $checkproductcartvalue->quantity){

                                        $data['quantity'] = $checkproductcartvalue->quantity + $_POST['quantity'];


                                        $insert = DB::table('tbl_cart')->where('id',$checkproductcartvalue->id)->update($data);

                                        if($insert){
                                            return redirect()->back()->with('success','successfully updated to cart');
                                        } else {
                                            return redirect()->back()->with('error','Something went wrong');
                                        }
                                    }else{
                                        return redirect()->back()->with('error','No Quantity available');
                                    }
                                }
                            }else{


                                $insert = DB::table('tbl_cart')->insert($data);

                                if($insert){
                                    return redirect()->back()->with('success','successfully added to cart');
                                } else {
                                    return redirect()->back()->with('error','Something went wrong');
                                }

                            }
                                
                        }
                
                
         
            }
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            
            elseif(!empty($request->cart_id)){

        //         echo "out";
        // die;


                $update = DB::table('tbl_cart')->where('id',$request->cart_id)->update($data);


                if($update){
                    return redirect()->back()->with('success','successfully updated to cart');
                } else {
                    return redirect()->back()->with('error','Something went wrong');
                }

            
            }else{
                  $insert = DB::table('tbl_cart')->insert($data);

                if($insert){
                    return redirect()->back()->with('success','successfully added to cart');
                } else {
                    return redirect()->back()->with('error','Something went wrong');
                }
            }
            

            }else{

                // echo "fefe";
                // die;
              
                
                // if($request->product_type==8){
                        
                //     print_r($request->charm_id);
                    
                    
                //     DB::table('tbl_beaded_product')
                    
                    
                // }
                // die;
                
                
                
                

                $product = DB::table('tbl_products')
                ->select('tbl_products.qty','tbl_product_varients.varient_type','tbl_products.category_id', 'tbl_product_varients.quantity')
                ->leftJoin('tbl_product_varients', 'tbl_product_varients.product_id', '=', 'tbl_products.id')
                ->where('tbl_products.id', $request->product_id)->first();
        
                   


                 if (!empty($product) && ($request->product_type == 2 || $request->product_type == 4 || $product->category_id == 9)) {
                    // For alphabet or size variations, return the quantity of the specific variant
                    $checkpvar = DB::table('tbl_product_varients')
                        ->where('id', $request->varient_id)->first();

                    // if($checkpvar->id!=$request->varient_id){
                    //     return redirect()->back()->with('error','Please select correct variation');
                    // }
                    $availableQty = DB::table('tbl_product_varients')
                        ->where('id', $request->varient_id)
                        ->where('varient_type', $request->product_type)
                        ->value('quantity');
        
                        // echo "in";
                        
                        if($availableQty > 0){
                            
                                               
                            $update = DB::table('tbl_cart')
                                
                            ->where(function($query) use ($userId, $sessionId) {
                                    if ($userId) {
                                        $query->where('user_id', $userId);
                                    }
                
                                    if ($sessionId) {
                                        $query->orWhere('session_id', $sessionId);
                                    }
                            })
                            ->insert($data);
                
                
                           
                            return redirect()->back()->with('success','successfully added to cart');
                             
                            
                            
                        }else{
                            return redirect()->back()->with('error','No Quantity available');
                        }
        
            
                }else{

                    $insert = DB::table('tbl_cart')->insert($data);

                    if($insert){
                        return redirect()->back()->with('success','successfully added to cart');
                    } else {
                        return redirect()->back()->with('error','Something went wrong');
                    }
                }
            }


            // print_r($data);
            // die;

        
        
    }

    public function checkQuantity(Request $request)
    {   


           $userId = Session::get('user_id');
        $sessionId = Session::get('custom_session_id');
         $product_id = $request->product_id ?? "";
        
    $checkcartproduct = DB::table('tbl_cart')
    ->when($product_id, function($query) use ($product_id) {
        return $query->where('product_id', $product_id);
    })
    ->where(function($query) use ($userId, $sessionId) {
        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($sessionId) {
            $query->orWhere('session_id', $sessionId);
        }
    })
    ->first();
    
    $checkcartproductvar = DB::table('tbl_cart')
   ->where('varient_id', $request->varient_id)
    ->where(function($query) use ($userId, $sessionId) {
        if ($userId) {
            $query->where('user_id', $userId);
        }

        if ($sessionId) {
            $query->orWhere('session_id', $sessionId);
        }
    })
    ->first();

    // print_r($checkcartproductvar);
    // die;
      
            
            $product = DB::table('tbl_products')
            ->select('tbl_products.qty','tbl_product_varients.varient_type','tbl_products.category_id', 'tbl_product_varients.quantity')
            ->leftJoin('tbl_product_varients', 'tbl_product_varients.product_id', '=', 'tbl_products.id')
            ->where('tbl_products.id', $request->product_id)->first();
        
    
        if ($product->varient_type == 2 || $product->varient_type == 4 || $product->category_id == 9) {
            // For alphabet or size variations, return the quantity of the specific variant
         
            $productvar = DB::table('tbl_product_varients')
            ->select('quantity')
            ->where('id', $request->varient_id)->first();
           
            if(!empty($checkcartproductvar)){

                //  echo $productvar->quantity;
                //  echo "<br>";
                //  echo $checkcartproductvar->quantity;
                //  die;
                if($productvar->quantity > $checkcartproductvar->quantity){


                     $availableQty = $productvar->quantity - $checkcartproductvar->quantity;
                    // echo $availableQty;
                    // die;
                }else{
                     
                    $availableQty = 0;
                }

            }
            else{
                $availableQty = DB::table('tbl_product_varients')
                ->where('id', $request->varient_id)
                ->where('varient_type', $product->varient_type)
                ->value('quantity');
            }

            // echo $availableQty;
            // die;

            return response()->json(['available_qty' => $availableQty]);

        } 
        elseif ($product->qty > 0 ) {


           

            if(!empty($checkcartproduct)){

                
                if($product->qty > $checkcartproduct->quantity){
                 
                    $pqty = $product->qty - $checkcartproduct->quantity;

                }else{
                    $pqty = 0;

                }
            }else{
 
                    $pqty =  $product->qty;

            }

            return response()->json(['available_qty' => $pqty]);
        } else {
            return response()->json(['available_qty' => 0]);
        }
    }


    public function checkCart()
    {
        $userId = Session::get('user_id');
        $sessionId = Session::get('custom_session_id');

        $cartItems = DB::table('tbl_cart')
            ->where(function ($query) use ($userId, $sessionId) {
                $query->where('user_id', $userId);
                if ($sessionId) {
                    $query->orWhere('session_id', $sessionId);
                }
            })
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Your cart is empty.'
            ]);
        }

        // Optionally check for stock availability
        foreach ($cartItems as $item) {

            if($item->product_type == 5){
                
             $productdescription = json_decode($item->productdescription);
$giftboxProductIds = [];

// Collect all giftbox product IDs from description
foreach ($productdescription as $p) {
    $giftboxProductIds[] = $p->giftbox_product_id;
}

// Get the giftbox data (JSON array of products)
$giftboxRecord = DB::table('tbl_giftbox')
    ->leftJoin('tbl_giftbox_category', 'tbl_giftbox_category.giftbox_id', '=', 'tbl_giftbox.id')
    ->where('tbl_giftbox.id', $item->product_id)
    ->select('tbl_giftbox_category.products', 'tbl_giftbox.giftbox_title')
    ->first();

$matchingProducts = [];
$allInStock = true; // Flag to check if all required items are in stock

if ($giftboxRecord && $giftboxRecord->products) {
    $allProducts = json_decode($giftboxRecord->products);

    foreach ($allProducts as $product) {
        if (in_array($product->gid, $giftboxProductIds)) {
            $matchingProducts[] = [
                'gid' => $product->gid,
                'qty' => $product->qty ?? 0,
            ];

            // Check if stock is less than required quantity
            if (($product->qty ?? 0) < $item->quantity) {
                $allInStock = false;
            }
        }
    }
}

// If any product is out of stock, return response
if (!$allInStock) {
    return response()->json([
        'status' => false,
        'message' => ($giftboxRecord->giftbox_title ?? 'This giftbox') . ' is out of stock. Please remove it from your bag.',
    ]);
}



            }
            
            
            if($item->product_type == 1){
                
                  $stockData = DB::table('tbl_products')
                    ->select('qty', 'title')
                    ->where('id', $item->product_id)
                    ->first();
                $stock = $stockData ? $stockData->qty : 0;
                $title = $stockData ? $stockData->title : '';
                
                
                
                
            if ($stock < $item->quantity) {
                return response()->json([
                    'status' => false,
                    'message' => $title . ' is out of stock. Please remove it from your bag.'
                ]);
            }
            
            
            }
                
            

        }

        return response()->json([
            'status' => true
        ]);
    }

    

}
