<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class CharmController extends Controller
{
    
    public function charmlist(){

        $data['charm_category'] = DB::table('tbl_charm_bracelet_category')->get();
        return view('admin/charm/charmlist',$data);
    }
    
    
    public function charmsadd(Request $request){

        $data['id']= $id = $request->id;
        // echo $id;
        // die;
        $data['get_charm_category'] = DB::table('tbl_charm_bracelet_category')->where('id', $id)->first();
        return view('admin/charm/charmadd',$data);

    }
    
    
    public function charmaddsave(Request $request){

        

        if(!empty($request->id)){


            $catid=DB::table('tbl_charm_bracelet_product')->where('id', $request->id)->first();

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

            DB::table('tbl_charm_bracelet_product')->where('id', $request->id)->update($data);

            return redirect()->route('charmsadd', ['id' => $catid->charm_category_id])->with('success', 'Category updated successfully');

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

            DB::table('tbl_charm_bracelet_product')->insert($data);
            return redirect()->route('charmsadd', ['id' => $request->charm_category_id])->with('success', 'Category added successfully');
        }

    }

    public function getcharmproductlist(Request $request){

        $query = DB::table('tbl_charm_bracelet_product');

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
                <button type="button" onclick="deletedcharmproduct('.$row->id.')" class="btn btn-danger rounded-pill"><i class="bi bi-trash-fill"></i></button>
            </div>';
            })
            ->rawColumns(['serial_no' ,'image', 'action'])
            ->make(true);

        
    }   

    public function deletecharmproduct(Request $request){

        $catid=DB::table('tbl_charm_bracelet_product')->where('id', $request->id)->first();
        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_charm_bracelet_product')->where('id', $request->id)->delete();
        
        
        return redirect()->route('charmsadd', ['id' => $catid->charm_category_id])->with('success', 'Product Deleted successfully');
        

    }


    public function getcharmproduct(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_charm_bracelet_product')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'name' => $data->name,
            'sequence_no' => $data->sequence_no,
            'qty' => $data->qty,
            'image' => $data->image,
            'status' => $data->status == 1 ? true : false
        ]);

    }



    public function getcharmcategory(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_charm_bracelet_category')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'category_name' => $data->category_name,
            'sequence_no' => $data->sequence_no,
            'status' => $data->status == 1 ? true : false
        ]);

    }
   

    public function deletecharmcategory(Request $request){

        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_charm_bracelet_category')->where('id', $request->id)->delete();
        
        return redirect()->route('charmslist')->with('success', 'Category deleted successfully');

    }
    
    public function charmscategorysave(Request $request){

        

        if(!empty($request->id)){

            $request->validate([
                'category_name' => 'required',
                'sequence_no' => 'required'
            ]);
            $status = $request->has('status') ? 1 : 2;
            DB::table('tbl_charm_bracelet_category')->where('id', $request->id)->update([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            return redirect()->route('charmslist')->with('success', 'Category updated successfully');

        }else{

            $status = $request->has('status') ? 1 : 2;

            DB::table('tbl_charm_bracelet_category')->insert([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return redirect()->route('charmslist')->with('success', 'Category added successfully');
        }

    }




    public function alphabetcategorysave(Request $request){

        if(!empty($request->id)){

            $request->validate([
                'category_name' => 'required',
                'sequence_no' => 'required'
            ]);
            $status = $request->has('status') ? 1 : 2;
            DB::table('tbl_charm_bracelet_alphabet')->where('id', $request->id)->update([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            return redirect()->route('alphabetlist')->with('success', 'Category updated successfully');

        }else{

            $status = $request->has('status') ? 1 : 2;

            DB::table('tbl_charm_bracelet_alphabet')->insert([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return redirect()->route('alphabetlist')->with('success', 'Category added successfully');
        }

    }

    public function getalphabetcategory(Request $request){
        
        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_charm_bracelet_alphabet')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'category_name' => $data->category_name,
            'sequence_no' => $data->sequence_no,
            'status' => $data->status == 1 ? true : false
        ]);

    }

    public function deletealphabetcategory(Request $request){

        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_charm_bracelet_alphabet')->where('id', $request->id)->delete();
        
        return redirect()->route('alphabetlist')->with('success', 'Category deleted successfully');

    }


    
    public function alphabetlist(){
        
        

        $data['alphabet_category'] = DB::table('tbl_charm_bracelet_alphabet')->get();
        return view('admin/charm/alphabetlist',$data);
        
    }
   
    public function alphabetadd(Request $request){


        $data['id']= $id = $request->id;
        // echo $id;
        // die;
        $data['get_charm_category'] = DB::table('tbl_charm_bracelet_alphabet')->where('id', $id)->first();

        return view('admin/charm/alphabetadd',$data);

    }


    public function alphabetaddsave(Request $request){

        

        if(!empty($request->id)){


            $catid=DB::table('tbl_charm_bracelet_product')->where('id', $request->id)->first();

            $request->validate([
                'name' => 'required',
                'sequence_no' => 'required',
                'qty' => 'required',
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ]);
            $status = $request->has('status') ? 1 : 2;

            $data = [
                'name' => $request->name,
                'sequence_no' => $request->sequence_no,
                'charm_type' => 2,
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

            DB::table('tbl_charm_bracelet_product')->where('id', $request->id)->update($data);

            return redirect()->route('alphabetadd', ['id' => $catid->charm_category_id])->with('success', 'Category updated successfully');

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
                'charm_type' => 2,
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

            DB::table('tbl_charm_bracelet_product')->insert($data);
            return redirect()->route('alphabetadd', ['id' => $request->charm_category_id])->with('success', 'Category added successfully');
        }

    }

    public function getalphabetproductlist(Request $request){

        $query = DB::table('tbl_charm_bracelet_product');

        // $sql = $query->toSql();
        // dd($sql);

        $query->where('charm_type',2);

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
                
                <button type="button" onclick="editaphabetproduct('.$row->id.')" class="btn btn-info rounded-pill"><i class="bi bi-pencil-square"></i></button>
                <button type="button" onclick="deletedalphabetproduct('.$row->id.')" class="btn btn-danger rounded-pill"><i class="bi bi-trash-fill"></i></button>
            </div>';
            })
            ->rawColumns(['serial_no' ,'image', 'action'])
            ->make(true);

        
    }   

    public function deletealphabetproduct(Request $request){

        $catid=DB::table('tbl_charm_bracelet_product')->where('id', $request->id)->first();
        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_charm_bracelet_product')->where('id', $request->id)->delete();
        
        
        return redirect()->route('charmsadd', ['id' => $catid->charm_category_id])->with('success', 'Product Deleted successfully');
        

    }


    public function getalphabetproduct(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_charm_bracelet_product')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'name' => $data->name,
            'sequence_no' => $data->sequence_no,
            'qty' => $data->qty,
            'image' => $data->image,
            'status' => $data->status == 1 ? true : false
        ]);

    }

    
    public function chainlist(){

        return view('admin/charm/chainlist');

    }

    public function chainsave(Request $request){ 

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
            $existingRecord = DB::table('tbl_charm_bracelet_chain')->where('id', $id)->first();
            
            if ($existingRecord) {
                
                DB::table('tbl_charm_bracelet_chain')->where('id', $id)->update($data);
                return redirect()->route('chainlist')->with('success', 'Chain updated successfully');

            } else {
                
                return redirect()->route('chainlist')->with('success', 'Record not found');
            }
        } else {
            // Insert new record
            $data['chain_name'] = $request->input('chain_name');
            $data['created_at'] = date('Y-m-d H:i:s');
            DB::table('tbl_charm_bracelet_chain')->insert($data);

            return redirect()->route('chainlist')->with('success', 'Chain added successfully');

        }


        

        
    }


    public  function getcharmbraceletchainlist(Request $request){




        $query = DB::table('tbl_charm_bracelet_chain');

        // $sql = $query->toSql();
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

    public function getcharmbraceletchain(Request $request){

        
        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_charm_bracelet_chain')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'chain_name' => $data->chain_name,
            'chain_circle_image' => $data->chain_circle_image,
            'chain_png' => $data->chain_png,
            'status' => $data->status == 1 ? true : false
        ]);

    }
    

    public function deletecharmbraceletchain(Request $request){

        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_charm_bracelet_chain')->where('id', $request->id)->delete();
        
        

        return redirect()->route('chainlist')->with('success', 'Chain deleted successfully');
    }
    
    public function thumbnaillist(){

        $data['thumbnail_img'] = DB::table('tbl_charm_bracelet_thumbnail')->get();
        return view('admin/charm/thumbnail',$data);

    }

    public function charmthumbnailsave(Request $request){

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
                    DB::table('tbl_charm_bracelet_thumbnail')
                        ->where('id', $recordId)
                        ->update($data);
    
                    $updatedRecords++;
                }
            }
        }
    
        if ($updatedRecords > 0) {
            return redirect()->route('thumbnaillist')->with('success', "$updatedRecords thumbnails updated successfully.");
        } else {
            return redirect()->route('thumbnaillist')->with('error', 'No valid records were found to update.');
        }
    }
}
