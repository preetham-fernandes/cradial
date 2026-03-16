<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;


class NewCharmBraceletController extends Controller
{
    

    public function newcharmbraceletlist(){


        $data['charm_category'] = DB::table('tbl_hq_charms_category')->get();
        return view('admin/charmbraclet/charmlist',$data);

    }
    
    public function newcharmbraceletadd(Request $request){

        $data['id']= $id = $request->id;
        // echo $id;
        // die;
        $data['get_charm_category'] = DB::table('tbl_hq_charms_category')->where('id', $id)->first();
        return view('admin/charmbraclet/charmadd',$data);

    }


  
    public function gethqcharmcategory(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_hq_charms_category')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'category_name' => $data->category_name,
            'sequence_no' => $data->sequence_no,
            'status' => $data->status == 1 ? true : false
        ]);

    }
   

    public function deletehqcharmcategory(Request $request){

        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_hq_charms_category')->where('id', $request->id)->delete();
        
        return redirect()->route('newcharmbraceletlist')->with('success', 'Category deleted successfully');

    }
    
    public function charmshqcategorysave(Request $request){

        

        if(!empty($request->id)){

            $request->validate([
                'category_name' => 'required',
                'sequence_no' => 'required'
            ]);
            $status = $request->has('status') ? 1 : 2;
            DB::table('tbl_hq_charms_category')->where('id', $request->id)->update([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            return redirect()->route('newcharmbraceletlist')->with('success', 'Category updated successfully');

        }else{

            $status = $request->has('status') ? 1 : 2;

            DB::table('tbl_hq_charms_category')->insert([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return redirect()->route('newcharmbraceletlist')->with('success', 'Category added successfully');
        }

    }
    
    // public function newcharmsadd(){

    //     return view('admin/charmbraclet/charmadd');

    // }


    

     
    public function hqcharmsadd(Request $request){

        $data['id']= $id = $request->id;
        // echo $id;
        // die;
        $data['get_charm_category'] = DB::table('tbl_hq_charms_category')->where('id', $id)->first();
        return view('admin/charmbraclet/charmadd',$data);

    }

    public function hqcharmaddsave(Request $request){

        

        if(!empty($request->id)){


            $catid=DB::table('tbl_hq_charms_product')->where('id', $request->id)->first();

            $request->validate([
            'name' => 'required',
            'sequence_no' => 'required',
            'qty' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ]);
            $status = $request->has('status') ? 1 : 2;

            $data = [
            'name' => $request->name,
            // 'charm_category_id' => $request->charm_category_id,
            // 'name' => $request->charm_category_id,
            'sequence_no' => $request->sequence_no,
            'qty' => $request->qty,
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
            ];

            if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('uploads/charms/', $filename, 'public');
            $data['image'] = $filename;
            }

            DB::table('tbl_hq_charms_product')->where('id', $request->id)->update($data);

            return redirect()->route('hqcharmsadd', ['id' => $catid->charm_category_id])->with('success', 'Category updated successfully');

        } else {

            $request->validate([
            'name' => 'required',
            'sequence_no' => 'required',
            'qty' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ]);
            $status = $request->has('status') ? 1 : 2;

            $data = [
                'name' => $request->name,
                'charm_category_id' => $request->charm_category_id,
            'sequence_no' => $request->sequence_no,
            'qty' => $request->qty,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s')
            ];

            if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('uploads/charms/', $filename, 'public');
            $data['image'] = $filename;
            }

            DB::table('tbl_hq_charms_product')->insert($data);
            return redirect()->route('hqcharmsadd', ['id' => $request->charm_category_id])->with('success', 'Category added successfully');
        }

    }

    public function gethqcharmproductlist(Request $request){

        $query = DB::table('tbl_hq_charms_product');

        // $sql = $query->toSql();
        // dd($sql);


        $query->where('charm_type',1);

        if($request->category_id != 1){
            // Add condition for the selected_status filter
                if ($request->has('category_id') && $request->category_id != '') {
                    $query->where('charm_category_id',$request->category_id);
                }
        }
    


        return DataTables::of($query)
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $request->input('search.value') != '') {
                    $keyword = $request->input('search.value');
                    $query->where(function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                }
            })
            // ->addColumn('checkbox', function($row) {
            // return '<div class="item-checkbox ms-1">
            //     <div class="custom-control custom-checkbox">
            //     <input type="checkbox" class="custom-control-input checkbox" id="checkBox_'.$row->id.'" value="'.$row->id.'">
            //     <label class="custom-control-label" for="checkBox_'.$row->id.'"></label>
            //     </div>
            // </div>';
            
            // })

            ->addColumn('serial_no', function($row) {
                static $serial = 1;
                return $serial++;
            })
            ->editColumn('image', function($row) {
            return '<img src="' . asset('storage/app/public/uploads/charms/' . $row->image) . '" alt="" class="img-fluid" style="width:120px" id="cat_image">';
            })
            ->addColumn('action', function($row) {
            return '<div class="hstack gap-2 justify-content-center">
                
                <button type="button" onclick="editcharmproduct('.$row->id.')" class="btn btn-info rounded-pill"><i class="bi bi-pencil-square"></i></button>
                <button type="button" onclick="deletedhqcharmproduct('.$row->id.')" class="btn btn-danger rounded-pill"><i class="bi bi-trash-fill"></i></button>
            </div>';
            })
            ->rawColumns(['serial_no' ,'image', 'action'])
            ->make(true);

        
    }   

    public function deletehqcharmproduct(Request $request){

        $catid=DB::table('tbl_hq_charms_product')->where('id', $request->id)->first();
        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_hq_charms_product')->where('id', $request->id)->delete();
        
        
        return redirect()->route('charmsadd', ['id' => $catid->charm_category_id])->with('success', 'Product Deleted successfully');
        

    }


    public function gethqcharmproduct(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_hq_charms_product')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'name' => $data->name,
            'sequence_no' => $data->sequence_no,
            'qty' => $data->qty,
            'image' => $data->image,
            'status' => $data->status == 1 ? true : false
        ]);

    }
    


    public function newchainbraceletlist(){

        return view('admin/charmbraclet/chainlist');

    }


    public function hqchainsave(Request $request){ 

        $id = $request->input('id');

        $data = [
            'chain_name' => $request->input('chain_name'), 
            'updated_at' => date('Y-m-d H:i:s'),
        ];
    
    
        // Set validation messages
        $messages = [
            'chain_circle_image.image' => 'The uploaded file must be an image.',
            'chain_circle_image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg.',
            'chain_png.image' => 'The uploaded file must be an image.',
            'chain_png.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg.',
        ];
    
        // Validate image files if they exist
        if ($request->hasFile('chain_circle_image')) {
            $request->validate([
                'chain_circle_image.*' => 'image|mimes:jpeg,png,jpg,gif,svg',
            ], $messages);
        }
        if ($request->hasFile('chain_png')) {
            $request->validate([
                'chain_png.*' => 'image|mimes:jpeg,png,jpg,gif,svg',
            ], $messages);
        }
    
    
        // Handling new image files
        if ($request->hasFile('chain_circle_image')) {
            $file = $request->file('chain_circle_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('uploads/charms/', $filename, 'public');
            $data['chain_circle_image'] = $filename;
            
        }
       
        if ($request->hasFile('chain_png')) {
            $file = $request->file('chain_png');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('uploads/charms/', $filename, 'public');
            $data['chain_png'] = $filename;
            
        }
    
        
    
        if ($id) {
            // Update existing record
            $existingRecord = DB::table('tbl_hq_charms_chains')->where('id', $id)->first();
            
            if ($existingRecord) {
                
                DB::table('tbl_hq_charms_chains')->where('id', $id)->update($data);
                return redirect()->route('newchainbraceletlist')->with('success', 'Chain updated successfully');

            } else {
                
                return redirect()->route('newchainbraceletlist')->with('success', 'Record not found');
            }
        } else {
            // Insert new record
            $data['chain_name'] = $request->input('chain_name');
            $data['created_at'] = date('Y-m-d H:i:s');
            DB::table('tbl_hq_charms_chains')->insert($data);

            return redirect()->route('newchainbraceletlist')->with('success', 'Chain added successfully');

        }


        

        
    }


    public  function gethqcharmbraceletchainlist(Request $request){




        $query = DB::table('tbl_hq_charms_chains');

//         $sql = $query->toSql();
// dd($sql);
        return DataTables::of($query)
            ->filter(function ($query) use ($request) {
                if ($request->has('search') && $request->input('search.value') != '') {
                    $keyword = $request->input('search.value');
                    $query->where(function ($q) use ($keyword) {
                        $q->where('chain_name', 'like', "%{$keyword}%");
                    });
                }
            })
            ->addColumn('checkbox', function($row) {
            return '<div class="item-checkbox ms-1">
                <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input checkbox" id="checkBox_'.$row->id.'" value="'.$row->id.'">
                <label class="custom-control-label" for="checkBox_'.$row->id.'"></label>
                </div>
            </div>';
            })
            ->editColumn('chain_circle_image', function($row) {
            return '<img src="' . asset('storage/app/public/uploads/charms/' . $row->chain_circle_image) . '" alt="" class="img-fluid" style="width:120px" id="cat_image">';
            })
            ->addColumn('action', function($row) {
            return '<div class="hstack gap-2 justify-content-center">
                
                <button type="button" onclick="editchain('.$row->id.')" class="btn btn-info rounded-pill"><i class="bi bi-pencil-square"></i></button>
                <button type="button" onclick="deletedcharmchain('.$row->id.')" class="btn btn-danger rounded-pill"><i class="bi bi-trash-fill"></i></button>
            </div>';
            })
            ->rawColumns(['checkbox', 'chain_circle_image', 'action'])
            ->make(true);




    }

    public function gethqcharmbraceletchain(Request $request){

        
        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_hq_charms_chains')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'chain_name' => $data->chain_name,
            'chain_circle_image' => $data->chain_circle_image,
            'chain_png' => $data->chain_png,
            'status' => $data->status == 1 ? true : false
        ]);

    }
    

    public function deletehqcharmbraceletchain(Request $request){

        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_hq_charms_chains')->where('id', $request->id)->delete();
        
        

        return redirect()->route('newchainbraceletlist')->with('success', 'Chain deleted successfully');
    }






    public function hqchainthumnaillist(){

        $data['thumbnail_img'] = DB::table('tbl_hq_charms_thumbnail')->get();
        return view('admin/charmbraclet/thumbnail',$data);

    }

    public function hqcharmthumbnailsave(Request $request){

        $currentTime = now(); // Use Laravel's helper for timestamps
        $messages = [
            'thumbnail.*.image' => 'The uploaded file must be an image.',
            'thumbnail.*.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg.',
        ];
    
        // Validate image files if they exist
        if ($request->hasFile('thumbnail')) {
            $request->validate([
                'thumbnail.*' => 'image|mimes:jpeg,png,jpg,gif,svg',
            ], $messages);
        }
    
        $thumbnailData = $request->all(); // Capture all input data
        $updatedRecords = 0;
    
        if (!empty($thumbnailData['thumbnail'])) {
            foreach ($thumbnailData['thumbnail'] as $key => $thumbnail) {
                if ($thumbnailData['id' . ($key + 1)]) {
                    $recordId = $thumbnailData['id' . ($key + 1)];
    
                    // Handle file upload
                    $file = $thumbnail;
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->storeAs('uploads/charms/', $filename, 'public');
    
                    // Prepare data for update
                    $data = [
                        'chain_bracelet_thumbnail' => $filename,
                        'updated_at' => $currentTime,
                    ];
    
                    // Update record
                    DB::table('tbl_hq_charms_thumbnail')
                        ->where('id', $recordId)
                        ->update($data);
    
                    $updatedRecords++;
                }
            }
        }
    
        if ($updatedRecords > 0) {
            return redirect()->route('hqchainthumnaillist')->with('success', "$updatedRecords thumbnails updated successfully.");
        } else {
            return redirect()->route('hqchainthumnaillist')->with('error', 'No valid records were found to update.');
        }
    }
   
    


}
