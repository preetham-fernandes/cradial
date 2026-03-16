<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GiftController extends Controller
{
    
    public function index(){

        return view('admin/gift/giftlist');
    }
    
    public function add(){

        return view('admin/gift/giftadd');
    }
    public function edit($id){

        $data['fetched'] = DB::table('tbl_giftbox')->where('id', $id)->first();
        $data['giftbox_category'] = DB::table('tbl_giftbox_category')->where('giftbox_id', $id)->get();
        return view('admin/gift/giftedit',$data);
    }

    public function save(Request $request){
        

        if(!empty($request->input('id'))){

            if(empty($request->input('category_title'))) {
                return redirect()->back()->with('error', 'Please add catgeory.');
            }


            $multiple_description=[];
            if(!empty($request->input('title'))){
                foreach($request->input('title') as $key => $value){
                    

                    $multiple_description = array(
                        "title"=>$request->input('title'),
                        "description"=>$request->input('description'),
                    );
            
                }
            }
   

            $thumbnail = null;
            $customizeFile = null;
            $giftbox_images = null;

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('uploads/giftbox/', $filename, 'public');
                $thumbnail = $filename;
            }else{
                $thumbnail = $request->input('thumbnail_old');
            }

            if ($request->hasFile('customize_file')) {
                $file = $request->file('customize_file');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('uploads/giftbox/', $filename, 'public');
                $customizeFile= $filename;
            }else{
                $customizeFile = $request->input('customize_file_old');
            }

            $giftbox_images = $request->input('old_prodata', []);
            if (!is_array($giftbox_images)) {
                $giftbox_images = json_decode($giftbox_images, true) ?? [];
            }
            
            if ($request->hasFile('giftbox_images')) {
                // $giftbox_images = [];
                foreach ($request->file('giftbox_images') as $file) {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('uploads/giftbox/', $filename, 'public');
                    $giftbox_images[] = $filename;
                }
            }
            $giftbox_images = json_encode($giftbox_images);

            $slug = Str::slug($request->input('giftbox_title').$request->input('giftbox_subtitle')); 
        

            $data=[
                'giftbox_title' => $request->input('giftbox_title'),
                'slug' => $slug,
                'giftbox_subtitle' => $request->input('giftbox_subtitle'),
                'mrp' => $request->input('mrp'),
                'final_price' => $request->input('final_price'),
                'short_description' => $request->input('short_description'),
                'thumbnail' => $thumbnail,
                'giftbox_images' => $giftbox_images,
                'multiple_description' => json_encode($multiple_description),
                'customize_file' => $customizeFile,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            DB::table('tbl_giftbox')->where('id','=',$request->input('id'))->update($data);

        
            // $giftbox_id = DB::getPdo()->lastInsertId();
            
            // $deleteproductfirst=DB::table('tbl_giftbox_category')->where('giftbox_id', $request->input('id'))->get();

            // foreach($deleteproductfirst as $idd){
            //     DB::table('tbl_giftbox_products')->where('giftbox_catgeory_id', '=',$idd->id)->delete();
            // }


            DB::table('tbl_giftbox_category')->where('giftbox_id', $request->input('id'))->delete();
            
    

            foreach ($request->input('category_title') as $giftKey => $title) {
              

                // echo $giftboxCategoryId;

            
                // Check if this gift has products
                // if (isset($request->file('old_product_image')[$giftKey])) {

                //     $arr[$giftKey] = [];

                //     // Process old product images
                //     foreach ($request->file('old_product_image')[$giftKey] as $productKey => $files) {
                //         foreach ($files as $file) {
                //             $arr[$giftKey][] = array(
                //                 'product_image' => $file,
                //                 'qty' => $request->input('qty')[$giftKey][$productKey] ?? 1,
                //             );
                //         }
                //     }

                //     // Process new product images
                //     if (isset($request->file('product_image')[$giftKey])) {
                //         foreach ($request->file('product_image')[$giftKey] as $productKey => $files) {
                //             foreach ($files as $file) {
                //                 $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                //                 $file->storeAs('uploads/giftbox/', $filename, 'public');

                //                 $arr[$giftKey][] = array(
                //                     'product_image' => $filename,
                //                     'qty' => $request->input('qty')[$giftKey][$productKey] ?? 1,
                //                 );
                //             }
                //         }
                //     }


                // }else{


                            // if (!isset($arr[$giftKey])) {
                                $arr[$giftKey] = [];
                            // }
                            
                        // Process old product images (Ensure old images are stored as filenames)
                        if (isset($request->input('old_product_image')[$giftKey])) {
                            foreach ($request->input('old_product_image')[$giftKey] as $productKey => $oldImage) {
                                $arr[$giftKey][] = [
                                    'gid'=>$request->input('gid')[$giftKey][$productKey],
                                    'product_image' => $oldImage, // Old image stored as filename
                                    'qty' => $request->input('qty')[$giftKey][$productKey] ?? 1,
                                ];
                            }
                        }
                

                        // Process new product images and merge with old ones if they exist
                        if (isset($request->file('product_image')[$giftKey])) {
                        
                            foreach ($request->file('product_image')[$giftKey] as $productKey => $file) {
                                // echo "rfrr";
                                 $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                                $file->storeAs('uploads/giftbox/', $filename, 'public');

                                $arr[$giftKey][] = array(
                                    'gid'=>$request->input('gid')[$giftKey][$productKey],
                                    'product_image' => $filename,
                                    'qty' => $request->input('qty')[$giftKey][$productKey] ?? 1,
                                );

                          
                            }

                        }




                    // if (isset($request->file('product_image')[$giftKey])) {
                    //     foreach ($request->file('product_image')[$giftKey] as $productKey => $files) {
                    //         foreach ($files as $file) {
                    //             $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    //             $file->storeAs('uploads/giftbox/', $filename, 'public');
                                

                    //             $arr[$giftKey][] = array(
                    //                 'product_image' => $filename,
                    //                 'qty' => $request->input('qty')[$giftKey][$productKey] ?? 1,
                    //             );



                                // DB::table('tbl_giftbox_products')->insert([
                                //     // 'giftbox_catgeory_id' => $giftboxCategoryId,
                                //     'product_image' => $filename,
                                //     'qty' => $request->input('qty')[$giftKey][$productKey] ?? 1,
                                //     'created_at' => now(),
                                //     'updated_at' => now(),
                                // ]);



                    //         }
                    //     }
                    // }

                // }

                // echo "<pre>";
                // print_r($arr[$giftKey]);
                

                $giftboxCategoryId = DB::table('tbl_giftbox_category')->insertGetId([
                    'giftbox_id' => $request->input('id'),
                    'title' => $title,
                    'sub_title' => $request->input('category_subtitle')[$giftKey],
                    'products' => json_encode($arr[$giftKey]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);


            }

        
            

        

        }else{
            
            if(empty($request->input('category_title'))) {
                return redirect()->back()->with('error', 'Please add catgeory.');
            }


            $multiple_description=[];
            if(!empty($request->input('title'))){
                foreach($request->input('title') as $key => $value){
                    

                    $multiple_description = array(
                        "title"=>$request->input('title'),
                        "description"=>$request->input('description'),
                    );
            
                }
            }

        
            $thumbnail = null;
            $customizeFile = null;
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('uploads/giftbox/', $filename, 'public');
                $thumbnail = $filename;
            }

            if ($request->hasFile('customize_file')) {
                $file = $request->file('customize_file');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('uploads/giftbox/', $filename, 'public');
                $customizeFile= $filename;
            }
            
            if ($request->hasFile('giftbox_images')) {
                // $giftbox_images = [];
                foreach ($request->file('giftbox_images') as $file) {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('uploads/giftbox/', $filename, 'public');
                    $giftbox_images[] = $filename;
                }
            }
            $giftbox_images = json_encode($giftbox_images);

          $slug = Str::slug($request->input('giftbox_title').$request->input('giftbox_subtitle')); 
        

            DB::table('tbl_giftbox')->insert([
                'giftbox_title' => $request->input('giftbox_title'),
                'slug' => $slug,
                'giftbox_subtitle' => $request->input('giftbox_subtitle'),
                 'giftbox_images' => $giftbox_images,
                'mrp' => $request->input('mrp'),
                'final_price' => $request->input('final_price'),
                'short_description' => $request->input('short_description'),
                'thumbnail' => $thumbnail,
                'multiple_description' => json_encode($multiple_description),
                'customize_file' => $customizeFile,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        
            $giftbox_id = DB::getPdo()->lastInsertId();
            
            
            foreach ($request->input('category_title') as $giftKey => $title) {
                $arr[$giftKey] = [];
                
                
                if (isset($request->file('product_image')[$giftKey])) {
                    $id=1;
                    foreach ($request->file('product_image')[$giftKey] as $productKey => $file) {
                        // echo "rfrr";
                         $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->storeAs('uploads/giftbox/', $filename, 'public');

                        $arr[$giftKey][] = array(
                            'gid'=>$request->input('gid')[$giftKey][$productKey],
                            'product_image' => $filename,
                            'qty' => $request->input('qty')[$giftKey][$productKey] ?? 1,
                        );

                        $id++;
                    }
                }


                // $giftboxCategoryId = DB::table('tbl_giftbox_category')->insertGetId([
                 DB::table('tbl_giftbox_category')->insertGetId([
                    'giftbox_id' => $giftbox_id,
                    'title' => $title,
                    'sub_title' => $request->input('category_subtitle')[$giftKey],
                    'products' => json_encode($arr[$giftKey]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            
          
                // exit;
                // Check if this gift has products
                // if (isset($request->file('product_image')[$giftKey])) {
                //     foreach ($request->file('product_image')[$giftKey] as $productKey => $files) {
                //         foreach ($files as $file) {
                //             $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                //             $file->storeAs('uploads/giftbox/', $filename, 'public');
            
                //             DB::table('tbl_giftbox_products')->insert([
                //                 'giftbox_catgeory_id' => $giftboxCategoryId,
                //                 'product_image' => $filename,
                //                 'qty' => $request->input('qty')[$giftKey][$productKey] ?? 1,
                //                 'created_at' => now(),
                //                 'updated_at' => now(),
                //             ]);
                //         }
                //     }
                // }
            }
            
            


        
            

        }


        return redirect()->route('giftboxlist')->with('success', 'Gift box category added successfully.');
       
    }


    public function getdata(Request $request)
    {
      
        $query = DB::table('tbl_giftbox');

        if($request->selected_status != 1){
            // Add condition for the selected_status filter
            if ($request->has('selected_status') && $request->selected_status != '') {
                $query->where('status', $request->selected_status);
            }
        }
        
        $query->orderBy('id', 'Desc');

        return DataTables::of($query)
            // Add checkbox column
            ->addColumn('checkbox', function($row) {
                return '<div class="item-checkbox ms-1">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input checkbox" id="checkBox_'.$row->id.'" value="'.$row->id.'">
                                <label class="custom-control-label" for="checkBox_'.$row->id.'"></label>
                            </div>
                        </div>';
            })
            // Add action column
            ->addColumn('action', function($row) {
                return '<div class="hstack gap-2">

                        <a href="giftboxedit/'.$row->id.'" class="btn btn-info rounded-pill"><i class="bi bi-pencil-square"></i></a>
                        <button type="button" onclick="deleted('.$row->id.')" class="btn btn-danger rounded-pill"><i class="bi bi-trash-fill"></i></button>

                    </div>';
            })
            // Customize status column
            ->editColumn('status', function($row) {
             

                if($row->status == 1){

                    return  '<div class="form-check form-switch">
                               <input class="form-check-input" type="checkbox" id="toggleSwitch'.$row->id.'" value="1" onchange="statusChange('.$row->id.',2)" checked>
                               <label class="form-check-label" for="toggleSwitch'.$row->id.'" id="toggleLabel">Active</label>
                           </div>';
                   }else{
                      return      '<div class="form-check form-switch">
                               <input class="form-check-input" type="checkbox" id="toggleSwitch'.$row->id.'" value="2" onchange="statusChange('.$row->id.',1)" >
                               <label class="form-check-label" for="toggleSwitch'.$row->id.'" id="toggleLabel">Inactive</label>
                           </div>';
                   }  


            })
            // ->editColumn('image', function($row) {
                
            //     // $images=json_decode($row->images,true);
            //     return '<img src="public/uploads/'.$row->image.'" style="width:100px"/>';
                
            // })
            // ->setRowAttr([
            //     'data-url' => function($row) {
    
            //             return  url('banner_edit/' . $row->id);
    
            //     }
            // ])
            ->rawColumns(['checkbox', 'action', 'status'])
            ->make(true);

        
    }

    public function statuschange(Request $request)
    {
        
        $request->validate([
            'id' => 'required|integer',
            'status' => 'required|integer',
        ]);

        $data = array(
            'status' => $request->status,
        );
        DB::table('tbl_giftbox')->where('id', $request->id)->update($data);

        // // Print the query for debugging
        // DB::enableQueryLog();
        // DB::table('tbl_giftbox')->where('id', $request->id)->update($data);
        // $queries = DB::getQueryLog();
        // dd($queries);
    
        return response()->json(['success'=>'Status change successfully.']);
    }


    public function destroy(Request $request){
        
        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_giftbox')->where('id', $request->id)->delete();
        
        

        return redirect()->route('giftboxlist')->with('success', 'Gift box deleted successfully');
    }
  

}   