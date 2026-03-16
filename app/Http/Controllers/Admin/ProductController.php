<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    

    public function index()
    {   
        $data['category']=DB::table('tbl_categories')->where('parent_id','=',NULL)->where('status','=',1)->get();
        return view('admin/product/productlist',$data);
    }

    public function add(){

        $data['category']=DB::table('tbl_categories')->where('parent_id','=',NULL)->where('status','=',1)->get();
        return view('admin/product/productadd',$data);
    }
  
    public function productedit(Request $request){

        $data['category']=DB::table('tbl_categories')->where('parent_id','=',NULL)->where('status','=',1)->get();
        $data['products']=$product=DB::table('tbl_products')->where('id','=',$request->id)->first();

        $data['color_varient'] = json_decode($product->color_varient, true);
        $data['bought_together'] = json_decode($product->bought_together, true);

        // $data['color_varient']=DB::table('tbl_product_varients')->where('product_id','=',$request->id)->where('varient_type','=',3)->get();
        $data['alpha_varient'] = DB::table('tbl_product_varients')->where('product_id','=',$request->id)->where('varient_type','=',2)->get();
        
        
        $data['size_varient'] = DB::table('tbl_product_varients')->where('product_id','=',$request->id)->where('varient_type','=',1)->get();
        
        return view('admin/product/productedit',$data);
    }

    public function getsubcategory(Request $request){
        $data['subcategory']=DB::table('tbl_categories')->where('parent_id','=',$request->category_id)->where('status','=',1)->get();
        return response()->json($data);
    }

    public function getproductlist(Request $request){



        $query = DB::table('tbl_products');

        // if($request->selected_status != 1){
        //     // Add condition for the selected_status filter
        //     if ($request->has('selected_status') && $request->selected_status != '') {
        //         $query->where('status', $request->selected_status);
        //     }
        // }

        
        if(!empty($request->catid)){
            // Add condition for the selected_status filter
            if ($request->has('catid') && $request->catid != '') {
                $query->where('category_id', $request->catid);
            }
        }
        if(!empty($request->subcatid)){
            // Add condition for the selected_status filter
            if ($request->has('subcatid') && $request->subcatid != '') {
                $query->where('subcategory_id', $request->subcatid);
            }
        }
        
        $query->orderBy('tbl_products.id', 'DESC');

        return DataTables::of($query)
            // Add checkbox column
            ->filter(function ($query) use ($request) {
                // Check if the search term is present
                if ($request->has('search') && $request->input('search.value') != '') {
                    $keyword = $request->input('search.value');
                    
                    // Add conditions to search across multiple columns
                    $query->where(function ($q) use ($keyword) {
                        $q->where('title', 'like', "%{$keyword}%");
                        //   ->orWhere('tbl_news_category.categoryName', 'like', "%{$keyword}%");
                          
                    });
                }
            })
            ->editColumn('productimage', function($row) {
                
                $images="";
                $images=json_decode($row->images, true);
                // $images=$images[0];
                if(!empty($images)){
                    
                    $images=$images[0];
                
                    
                }else{
                    $images=$row->images;
                }

                return '<img src="' . asset('storage/app/public/uploads/products/' . $images) . '" alt="" class="img-fluid" style="width:100px" id="cat_image">';
            })
            ->editColumn('producttitle', function($row) {
                return '<div class="item-checkbox ms-1">
                            <label class="custom-control-label">Title</label><br>
                            <input type="text" value="'.$row->title.'" readonly>
                            <br><br>
                            <label class="custom-control-label">Subtitle</label><br>
                            <input type="text" value="'.$row->subtitle.'" readonly>
                        </div>';
            })
            ->editColumn('productstatus', function($row) {


                $statusswitch = "";

                   if($row->status == 1){

                        $statusswitch=  '<div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="toggleSwitch'.$row->id.'" value="1" onchange="statusChange('.$row->id.',2)" checked>
                                <label class="form-check-label" for="toggleSwitch'.$row->id.'" id="toggleLabel">Active</label>
                            </div>';
                   }else{
                    
                        $statusswitch=      '<div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="toggleSwitch'.$row->id.'" value="2" onchange="statusChange('.$row->id.',1)" >
                                <label class="form-check-label" for="toggleSwitch'.$row->id.'" id="toggleLabel">Inactive</label>
                            </div>';
                   }  
                   
                   if($row->hidefromfront == 1){

                        $statusswitch .=  '<br> <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="toggleSwitch'.$row->id.'" value="1" onchange="frontstatusChange('.$row->id.',2)" checked>
                                <label class="form-check-label" for="toggleSwitch'.$row->id.'" id="toggleLabel">Hide from front Page Active</label>
                            </div>';
                   }else{
                    
                        $statusswitch .=      '<br> <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="toggleSwitch'.$row->id.'" value="2" onchange="frontstatusChange('.$row->id.',1)" >
                                <label class="form-check-label" for="toggleSwitch'.$row->id.'" id="toggleLabel">Hide from front Page Inactive</label>
                            </div>';
                   }  

                   return  $statusswitch;


                
            })
            ->editColumn('productprice', function($row) {

                
                return '<div class="item-checkbox ms-1">
                            <label class="custom-control-label">MRP</label><br>
                            <input type="text" value="'.$row->mrp.'" readonly>
                            <br><br>
                            <label class="custom-control-label">Price</label><br>
                            <input type="text" value="'.$row->price.'" readonly>
                        </div>';


            })
            ->editColumn('quantity', function($row) {

                if(!empty($row->qty)){
                    $qty=$row->qty;

                }else{
                    $qty=0;
                }
                
                return '<div class="item-checkbox ms-1">
                            <div class="custom-control custom-checkbox">
                                <label class="custom-control-label" for="">'.$qty.'</label>
                            </div>
                        </div>';
            })
            // Add action column
            ->addColumn('action', function($row) {
                return '<div class="hstack gap-2">

                        <a href="productedit/'.$row->id.'" class="btn btn-info rounded-pill"><i class="bi bi-pencil-square"></i></a>
                        <button type="button" onclick="deleted('.$row->id.')" class="btn btn-danger rounded-pill"><i class="bi bi-trash-fill"></i></button>

                    </div>';
            })
            ->rawColumns(['productimage', 'action', 'producttitle', 'productstatus', 'productprice', 'quantity'])
            ->make(true);


    }


    public function destroy(Request $request)
    {   

        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_products')->where('id', $request->id)->delete();
        DB::table('tbl_product_varients')->where('product_id', $request->id)->delete();
        
        

        // return redirect()->route('giftboxlist')->with('success', 'Gift box deleted successfully');
        return;
    }

    public function productstatuschange(Request $request)
    {
        
        $request->validate([
            'id' => 'required|integer',
            'status' => 'required|integer',
        ]);

        $data = array(
            'status' => $request->status,
        );
        DB::table('tbl_products')->where('id', $request->id)->update($data);

        // // Print the query for debugging
        // DB::enableQueryLog();
        // DB::table('tbl_giftbox')->where('id', $request->id)->update($data);
        // $queries = DB::getQueryLog();
        // dd($queries);
    
        return response()->json(['success'=>'Status change successfully.']);
    }
   
    public function productfrontstatuschange(Request $request)
    {
        
        $request->validate([
            'id' => 'required|integer',
            'hidefromfront' => 'required|integer',
        ]);

        $data = array(
            'hidefromfront' => $request->hidefromfront,
        );
        DB::table('tbl_products')->where('id', $request->id)->update($data);

        // // Print the query for debugging
        // DB::enableQueryLog();
        // DB::table('tbl_giftbox')->where('id', $request->id)->update($data);
        // $queries = DB::getQueryLog();
        // dd($queries);
    
        return response()->json(['success'=>'Front Status change successfully.']);
    }

    public function productsave(Request $request){

       

        $otherdesc_title=$request->input('otherdesc_title');
        $otherdesc_description=$request->input('otherdesc_description');

        $arr=array(
            "otherdesc_title"=>$otherdesc_title,
            "otherdesc_description"=>$otherdesc_description,
        );


        if ($request->hasFile('product_thumbnail')) {
            $thumbnails = [];
            foreach ($request->file('product_thumbnail') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('uploads/products/', $filename, 'public');
                $thumbnails[] = $filename;
            }
            $data['thumbnail'] = json_encode($thumbnails);
        }
        
        if ($request->hasFile('original_product')) {
            $originalImages = [];
            foreach ($request->file('original_product') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('uploads/products/', $filename, 'public');
                $originalImages[] = $filename;
            }
            $data['images'] = json_encode($originalImages);
        }

        if($request->has('how_to_wear')==1){

            
                if ($request->hasFile('how_to_wear_file')) {
                    $file = $request->file('how_to_wear_file');
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('uploads/products/', $filename, 'public');
                    $data['how_to_wear_file'] = $filename;
                }

                $data['how_to_wear_title'] = $request->input('how_to_wear_title');

        }

       
        

        if($request->has('bracelet_customised')==1){

            if ($request->has('bracelet_customised')) {

                if ($request->hasFile('bracelet_customised')) {
                    $file = $request->file('bracelet_customised');
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('uploads/products/', $filename, 'public');
                    $data['bracelet_customised'] = $filename;
                }

            }
        }

        // echo "<pre>"; print_r($data);
        // die;
        $slug = Str::slug($request->input('headingtitle').$request->input('subheadingtitle')); 
        
        DB::table('tbl_products')->insert([
            'title' => $request->input('headingtitle'),
            'subtitle' => $request->input('subheadingtitle'),
            'slug' => $slug,
            'description' => $request->input('description'),
            'category_id' => $request->input('category_id'),
            'subcategory_id' => $request->input('subcategory_id'),
            'tags'=> $request->input('tags'),
            'mrp'=> $request->input('mrp'),
            'price'=> $request->input('price'),
            'qty'=> $request->input('quantity'),
            'color_code'=> $request->input('color_code'),
            'color_filter'=> $request->input('color_filter'),
            'size_other_title'=> $request->input('size_other_title'),
            'alpha_zo_main_title'=> $request->input('alpha_zo_main_title'),
            'serial_number'=> 'sn'.time(),
            'other_description'=> json_encode($arr),
            'bought_together'=> json_encode($request->input('bought_together')),
            'color_varient' => json_encode($request->input('color_varient')),
            // 'customize_bracelet' => $request->has('bracelet_customised') ? 1 : 2,
            'thumbnail'=> $data['thumbnail'] ?? null,
            'images'=> $data['images'] ?? null,
            'customize_bracelet'=> $data['bracelet_customised'] ?? null,
            'is_anti_tarnish_hook' => $request->has('anti_tarnish_hook') ? 1 : 2,
            'is_anti_tarnish_chain' => $request->has('anti_tarnish_chain') ? 1 : 2,
            'is_custom_bracelet' => $request->has('is_custom_bracelet') ? 1 : 2,
            'is_how_to_wear' => $request->has('is_how_to_wear') ? 1 : 2,
            // 'how_to_wear' => $request->has('how_to_wear') ? 1 : 2,
            'how_to_wear' => $data['how_to_wear_file'] ?? null,
            'is_charm_bracelet' => $request->has('is_charm_bracelet') ? 1 : 2,
            'is_regular_polish' => $request->has('is_regular_polish') ? 1 : 2,
            'is_stainless_steel' => $request->has('is_stainless_steel') ? 1 : 2,
            'is_high_quality' => $request->has('is_high_quality') ? 1 : 2,
            // 'delivery_time' => $request->has('delivery_time') ? 1 : 2,
            'status' => $request->has('status') ? 1 : 2,
            'hidefromfront' => $request->has('hidefromfront') ? 1 : 2,
            'hidefromhome' => $request->has('hidefromhome') ? 1 : 2,
            'created_at' => date('Y-m-d H:i:s')
        ]);
        
        $product_id = DB::getPdo()->lastInsertId();
            
       
     


        if (!empty($request->input('alpha_zo_main_title'))) {

            // echo "rfr";
            $alphabet_titles = array_map('trim', (array) $request->input('alphabet_title')); // Trim values
            // print_r($alphabet_titles);
            // die;
            foreach ($alphabet_titles as $key => $value) {
                if (!empty($value)) { // Ignore empty titles
                    $alphabet_thumbnail = null;
                    $alphabet_image = null;
                    $alphabet_quantity = $request->input('alphabet_quantity')[$key] ?? null; 
        
                    // Handling thumbnail upload
                    if ($request->hasFile("alphabet_thumbnail.$key")) {
                        $file = $request->file("alphabet_thumbnail.$key");
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('uploads/products/', $filename, 'public');
                        $alphabet_thumbnail = $filename;
                    }
        
                    // Handling original image upload
                    if ($request->hasFile("alphabet_image.$key")) {
                        $file = $request->file("alphabet_image.$key");
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('uploads/products/', $filename, 'public');
                        $alphabet_image = $filename;
                    }
        
                    // Prepare data for insertion
                    $data = [
                        'product_id'       => $product_id,
                        'varient_type'     => 2,
                        'varient_title'    => $value,
                        'thumbnail_image'  => $alphabet_thumbnail,
                        'original_image'   => $alphabet_image,
                        'quantity'=> $alphabet_quantity,
                        'created_at'       => now(),
                    ];
        
                    DB::table('tbl_product_varients')->insert($data);
                }
            }
        }
        // die;
       
        if (!empty($request->input(key: 'color_title'))) {
            $color_titles = array_map('trim', (array) $request->input('color_title')); // Trim values
            $color_codes = (array) $request->input('color_code'); // Ensure it's an array
        
            $insertData = [];
        
            foreach ($color_titles as $key => $value) {
                if (!empty($value)) { // Ignore empty values
                    $color_thumbnail = null;
                    $color_img = null;
        
                    // Handling color thumbnail image upload
                    if ($request->hasFile("color_thumbnail_img.$key")) {
                        $file = $request->file("color_thumbnail_img.$key");
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('uploads/products/', $filename, 'public');
                        $color_thumbnail = $filename;
                    }
        
                    // Handling color original image upload
                    if ($request->hasFile("color_original_img.$key")) {
                        $file = $request->file("color_original_img.$key");
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('uploads/products/', $filename, 'public');
                        $color_img = $filename;
                    }
        
                    // Prepare data for batch insert
                    $insertData[] = [
                        'product_id'       => $product_id,
                        'varient_type'     => 3,
                        'varient_title'    => $value,
                        'varient_color'    => $color_codes[$key] ?? null,
                        'thumbnail_image'  => $color_thumbnail,
                        'original_image'   => $color_img,
                        'created_at'       => now(),
                    ];
                }
            }
        
            if (!empty($insertData)) {
                DB::table('tbl_product_varients')->insert($insertData); // Batch insert for efficiency
            }
        }
       
       
        // if (!empty($request->input(key: 'color_varient'))) {
        //     $color_titles = array_map('trim', (array) $request->input('color_varient')); // Trim values
        //     // Ensure it's an array
        
        //     $insertData = [];
        
        //     foreach ($color_titles as $key => $value) {
        //         if (!empty($value)) { // Ignore empty values
                    
                    
        //            $products= DB::table('tbl_products')->where('id','=',$value)->first();
                   
        
        //             // Prepare data for batch insert
        //             $insertData[] = [
        //                 'product_id'       => $products->id,
        //                 'varient_type'     => 3,
        //                 'varient_title'    => $value,
        //                 'created_at'       => now(),
        //             ];
        //         }
        //     }
        
        //     if (!empty($insertData)) {
        //         DB::table('tbl_product_varients')->insert($insertData); // Batch insert for efficiency
        //     }
        // }
        

        if(!empty($request->input('size_other_title'))){
     
            if (!empty($request->input('size_title'))) {
                $size_titles = array_map('trim', (array) $request->input('size_title')); // Trim values
                $size_quantities = (array) $request->input('size_quantity'); // Ensure it’s an array
            
                $insertData = [];
            
                foreach ($size_titles as $key => $value) {
                    if (!empty($value)) { // Ignore empty titles
                        $insertData[] = [
                            'product_id'    => $product_id,
                            'varient_type'  => 1,
                            'varient_title' => $value,
                            'quantity'      => $size_quantities[$key] ?? null,
                            'created_at'    => now(),
                        ];
                    }
                }
            
                if (!empty($insertData)) {
                    DB::table('tbl_product_varients')->insert($insertData); // Batch insert for performance
                }
            }
        
            
        }
       
      
        return redirect('productadd')->with('success','Product Added Successfully');



       
            
       
    }


    public function producteditsave(Request $request) {
        $id=$request->input('id');
        $product = DB::table('tbl_products')->where('id', $id)->first();
        

        //     if ($request->has('how_to_wear')==1 && $request->hasFile('how_to_wear_file')) {
        //     $file = $request->file('how_to_wear_file');
        //     $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        //     $file->storeAs('uploads/products/', $filename, 'public');
        //     $data['how_to_wear'] = $filename;

        //     echo $filename;
        //     die;
            
        // } else {
        //     $data['how_to_wear'] = $product->how_to_wear; // Keep existing
            
        // }
        //     echo "<pre>"; print_r($_FILES);
        //     die;

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found.');
        }
    
        $otherdesc_title = $request->input('otherdesc_title');
        $otherdesc_description = $request->input('otherdesc_description');
        $arr = [
            "otherdesc_title" => $otherdesc_title,
            "otherdesc_description" => $otherdesc_description,
        ];
    
        $data = [];
    
        // Handle Thumbnail Upload
        // if ($request->hasFile('product_thumbnail')) {
        //     $file = $request->file('product_thumbnail');
        //     $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        //     $file->storeAs('uploads/products/', $filename, 'public');
        //     $data['thumbnail'] = $filename;
        // } else {
        //     $data['thumbnail'] = $product->thumbnail; // Keep existing
        // }



        // Decode existing thumbnails if available
        $existingThumbnails = $request->input('old_prothum', []);
        if (!is_array($existingThumbnails)) {
            $existingThumbnails = json_decode($existingThumbnails, true) ?? [];
        }

        // Upload new thumbnails if available
        if ($request->hasFile('product_thumbnail')) {
            foreach ($request->file('product_thumbnail') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('uploads/products/', $filename, 'public');
                $existingThumbnails[] = $filename; // Merge new and old thumbnails
            }
        }

        // Save the merged data as JSON
        $data['thumbnail'] = json_encode($existingThumbnails);




        $existingProducts = $request->input('old_prodata', []);
        if (!is_array($existingProducts)) {
            $existingProducts = json_decode($existingProducts, true) ?? [];
        }

        // Upload new thumbnails if available
        if ($request->hasFile('original_product')) {
            foreach ($request->file('original_product') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('uploads/products/', $filename, 'public');
                $existingProducts[] = $filename; // Merge new and old thumbnails
            }
        }

        // Save the merged data as JSON
        $data['images'] = json_encode($existingProducts);


    
        // Handle Original Product Image Upload
        // if ($request->hasFile('original_product')) {
        //     $file = $request->file('original_product');
        //     $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        //     $file->storeAs('uploads/products/', $filename, 'public');
        //     $data['images'] = $filename;
        // } else {
        //     $data['images'] = $product->images; // Keep existing
        // }
        

        // Handle "How to Wear" File
        if ($request->has('is_how_to_wear')==1 && $request->hasFile('how_to_wear_file')) {
            $file = $request->file('how_to_wear_file');
            $how_to_wear = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('uploads/products/', $how_to_wear, 'public');
            $data['how_to_wear'] = $how_to_wear;

            // echo $filename;
            // die;
        } else {
            $data['how_to_wear'] = $product->how_to_wear; // Keep existing
            
        }

    
        // Handle Bracelet Customization File
        if ($request->has('bracelet_customised') && $request->hasFile('bracelet_customised')) {
            $file = $request->file('bracelet_customised');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('uploads/products/', $filename, 'public');
            $data['bracelet_customised'] = $filename;
        } else {
            $data['bracelet_customised'] = $product->customize_bracelet; // Keep existing
        }

        // print_r($data);
        // die;
    
        // Update the Product in Database
        DB::table('tbl_products')->where('id', $id)->update([
            'title' => $request->input('headingtitle'),
            'subtitle' => $request->input('subheadingtitle'),
            // 'handle' => $request->input('handle'),
            'description' => $request->input('description'),
            'category_id' => $request->input('category_id'),
            'subcategory_id' => $request->input('subcategory_id'),
            'tags' => $request->input('tags'),
            'mrp' => $request->input('mrp'),
            'price' => $request->input('price'),
            'qty' => $request->input('quantity'),
            'color_code'=> $request->input('color_code'),
            'color_filter'=> $request->input('color_filter'),
            'size_other_title' => $request->input('size_other_title'),
            'alpha_zo_main_title' => $request->input('alpha_zo_main_title'),
            'other_description' => json_encode($arr),
            'bought_together' => json_encode($request->input('bought_together')),
            'color_varient' => json_encode($request->input('color_varient')),
            'thumbnail' => $data['thumbnail'],
            'images' => $data['images'],
            'customize_bracelet' => $data['bracelet_customised'],
            'is_custom_bracelet' => $request->has('is_custom_bracelet') ? 1 : 2,
            'is_how_to_wear' => $request->has('is_how_to_wear') ? 1 : 2,
            'how_to_wear_title' => $request->input('how_to_wear_title'),
            'is_anti_tarnish_hook' => $request->has('anti_tarnish_hook') ? 1 : 2,
            'is_anti_tarnish_chain' => $request->has('anti_tarnish_chain') ? 1 : 2,
            'how_to_wear' => $data['how_to_wear'],
            'is_charm_bracelet' => $request->has('is_charm_bracelet') ? 1 : 2,
            'is_regular_polish' => $request->has('is_regular_polish') ? 1 : 2,
            'is_stainless_steel' => $request->has('is_stainless_steel') ? 1 : 2,
            'is_high_quality' => $request->has('is_high_quality') ? 1 : 2,
            'status' => $request->has('status') ? 1 : 2,
            'hidefromfront' => $request->has('hidefromfront') ? 1 : 2,
            'hidefromhome' => $request->has('hidefromhome') ? 1 : 2,
            'updated_at' => now(),
        ]);
    
        // Handle Alphabet Variants
        if (!empty($request->input('alpha_zo_main_title'))) {
            DB::table('tbl_product_varients')->where('product_id', $id)->where('varient_type', 2)->delete();
        
            // $old_alphabet_thumbnails = (array) $request->input('old_alphabet_thumbnail');
            $old_alphabet_images = (array) $request->input('old_alphabet_image');
        
            foreach ((array) $request->input('alphabet_title') as $key => $value) {
                if (!empty($value)) {
                    $filename = $old_alphabet_thumbnails[$key] ?? null; // Keep old thumbnail if no new one
                    $alphabet_image_filename = $old_alphabet_images[$key] ?? null; // Keep old original image if no new one

                    $alphabet_quantity = $request->input('alphabet_quantity')[$key] ?? null;
        
                    // Handle new thumbnail upload
                    if ($request->hasFile("alphabet_thumbnail.$key")) {
                        $file = $request->file("alphabet_thumbnail.$key");
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('uploads/products/', $filename, 'public');
                    }
        
                    // Handle new original image upload
                    if ($request->hasFile("alphabet_image.$key")) {
                        $file = $request->file("alphabet_image.$key");
                        $alphabet_image_filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('uploads/products/', $alphabet_image_filename, 'public');
                    }
        
                    // Insert alphabet variant
                    DB::table('tbl_product_varients')->insert([
                        'product_id' => $id,
                        'varient_type' => 2,
                        'varient_title' => $value,
                        'thumbnail_image' => $filename,
                        'original_image' => $alphabet_image_filename,
                        'quantity' => $alphabet_quantity,
                        'created_at' => now(),
                    ]);
                }
            }
        }
        
    
        // Handle Color Variants
        if (!empty($request->input('color_title'))) {
            DB::table('tbl_product_varients')->where('product_id', $id)->where('varient_type', 3)->delete();
            
            $color_codes = (array) $request->input('color_code'); 
            $old_color_thumbnails = (array) $request->input('old_color_thumbnail_img');
            $old_color_originals = (array) $request->input('old_color_original_img');
        
            foreach ((array) $request->input('color_title') as $key => $value) {
                if (!empty($value)) {
                    $filename = $old_color_thumbnails[$key] ?? null; // Default to old thumbnail if no new one is uploaded
                    $color_img = $old_color_originals[$key] ?? null; // Default to old original image
        
                    // Handle new thumbnail upload
                    if ($request->hasFile("color_thumbnail_img.$key")) {
                        $file = $request->file("color_thumbnail_img.$key");
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('uploads/products/', $filename, 'public');
                    }
        
                    // Handle new original image upload
                    if ($request->hasFile("color_original_img.$key")) {
                        $file = $request->file("color_original_img.$key");
                        $color_img = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('uploads/products/', $color_img, 'public');
                    }
        
                    // Insert color variant
                    DB::table('tbl_product_varients')->insert([
                        'product_id' => $id,
                        'varient_type' => 3,
                        'varient_title' => $value,
                        'varient_color' => $color_codes[$key] ?? null,
                        'thumbnail_image' => $filename,
                        'original_image' => $color_img,
                        'created_at' => now(),
                    ]);
                }
            }
        }
        
        // if (!empty($request->input(key: 'color_varient'))) {
        //     $color_titles = array_map('trim', (array) $request->input('color_varient')); // Trim values
        //     // Ensure it's an array
        
        //     $insertData = [];
        
        //     foreach ($color_titles as $key => $value) {
        //         if (!empty($value)) { // Ignore empty values
                    
        //         // echo $value;
        //         //    $products= DB::table('tbl_products')->where('serial_number','=',$value)->first();
                    
        //         //    print_r($products);
        //         //    die;
        
        //             // Prepare data for batch insert
        //             $insertData[] = [
        //                 'product_id'       => $product->id,
        //                 'varient_type'     => 3,
        //                 'varient_title'    => $value,
        //                 'created_at'       => now(),
        //             ];
        //         }
        //     }
        
        //     if (!empty($insertData)) {
        //         DB::table('tbl_product_varients')->insert($insertData); // Batch insert for efficiency
        //     }
        // }
    
        // Handle Size Variants
        if (!empty($request->input('size_title'))) {
            DB::table('tbl_product_varients')->where('product_id', $id)->where('varient_type', 1)->delete();
            
            $size_quantities = (array) $request->input('size_quantity'); // Ensure it’s an array

            foreach ((array) $request->input('size_title') as $key => $value) {
                if (!empty($value)) {
                    DB::table('tbl_product_varients')->insert([
                        'product_id' => $id,
                        'varient_type' => 1,
                        'varient_title' => $value,
                        'quantity' => $size_quantities[$key] ?? null,
                        'created_at' => now(),
                    ]);
                }
            }
        }
    
        return redirect('productlist')->with('success', 'Product Updated Successfully');
    }
    

}
