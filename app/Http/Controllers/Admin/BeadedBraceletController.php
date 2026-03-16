<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class BeadedBraceletController extends Controller
{
    
    public function beadedbraceletlist(){
        
        $data['phone_category'] = DB::table('tbl_beaded_charms_category')->get();
        return view('admin/beaded/charmlist',$data);

    }


    public function getbeadedbraceletcategory(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_beaded_charms_category')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'category_name' => $data->category_name,
            'sequence_no' => $data->sequence_no,
            'status' => $data->status == 1 ? true : false
        ]);

    }



    public function deletebeadedbraceletcategory(Request $request){

        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_beaded_charms_category')->where('id', $request->id)->delete();
        
        return redirect()->route('beadedbraceletlist')->with('success', 'Category deleted successfully');

    }
    
    public function beadedbraceletcategorysave(Request $request){

        

        if(!empty($request->id)){

            $request->validate([
                'category_name' => 'required',
                'sequence_no' => 'required'
            ]);
            $status = $request->has('status') ? 1 : 2;
            DB::table('tbl_beaded_charms_category')->where('id', $request->id)->update([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            return redirect()->route('beadedbraceletlist')->with('success', 'Category updated successfully');

        }else{

            $status = $request->has('status') ? 1 : 2;

            DB::table('tbl_beaded_charms_category')->insert([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return redirect()->route('beadedbraceletlist')->with('success', 'Category added successfully');
        }

    }








    
    public function beadedbraceletsadd(Request $request){


        $data['id']= $id = $request->id;
        // echo $id;
        // die;
        $data['get_charm_category'] =    $get_charm_category =DB::table('tbl_beaded_charms_category')->where('id', $id)->first();

        return view('admin/beaded/charmadd',$data);

    }



    public function beadedbraceletaddsave(Request $request){

        

        if(!empty($request->id)){


            $catid=DB::table('tbl_beaded_product')->where('id', $request->id)->first();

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

            DB::table('tbl_beaded_product')->where('id', $request->id)->update($data);

            return redirect()->route('beadedbraceletsadd', ['id' => $catid->charm_category_id])->with('success', 'Category updated successfully');

        } else {

            // echo "Efe";
            // echo $request->charm_category_id;
            // die;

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

            DB::table('tbl_beaded_product')->insert($data);
            return redirect()->route('beadedbraceletsadd', ['id' => $request->charm_category_id])->with('success', 'Category added successfully');
        }

    }

    public function beadedbraceletproductlist(Request $request){

        $query = DB::table('tbl_beaded_product');

        // $sql = $query->toSql();
        // dd($sql);


        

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

    public function deletebeadedbraceletproduct(Request $request){

        $catid=DB::table('tbl_beaded_product')->where('id', $request->id)->first();
        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_beaded_product')->where('id', $request->id)->delete();
        
        
        return redirect()->route('beadedbraceletadd', ['id' => $catid->charm_category_id])->with('success', 'Product Deleted successfully');
        

    }


    public function getbeadedbraceletproduct(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_beaded_product')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'name' => $data->name,
            'sequence_no' => $data->sequence_no,
            'qty' => $data->qty,
            'image' => $data->image,
            'status' => $data->status == 1 ? true : false
        ]);

    }
    





    public function beadedalphabetcategorylist(){
        
        $data['phone_category'] = DB::table('tbl_beaded_alphabet_category')->get();
        return view('admin/beaded/alphabetlist',$data);

    }


    public function getbeadedalphabetcategory(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_beaded_alphabet_category')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'category_name' => $data->category_name,
            'sequence_no' => $data->sequence_no,
            'status' => $data->status == 1 ? true : false
        ]);

    }



    public function deletebeadedalphabetcatgeory(Request $request){

        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_beaded_alphabet_category')->where('id', $request->id)->delete();
        
        return redirect()->route('phonealphabetcategorylist')->with('success', 'Category deleted successfully');

    }
    
    public function beadedalphabetcatgeorysave(Request $request){

        

        if(!empty($request->id)){

            $request->validate([
                'category_name' => 'required',
                'sequence_no' => 'required'
            ]);
            $status = $request->has('status') ? 1 : 2;
            DB::table('tbl_beaded_alphabet_category')->where('id', $request->id)->update([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            return redirect()->route('beadedalphabetcategorylist')->with('success', 'Category updated successfully');

        }else{

            $status = $request->has('status') ? 1 : 2;

            DB::table('tbl_beaded_alphabet_category')->insert([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return redirect()->route('beadedalphabetcategorylist')->with('success', 'Category added successfully');
        }

    }







    public function beadedalphaaddproduct(Request $request){


        $data['id']= $id = $request->id;
        // echo $id;
        // die;
        $data['get_alphabet_category'] =    $get_charm_category = DB::table('tbl_beaded_alphabet_category')->where('id', $id)->first();

        return view('admin/beaded/alphabetadd',$data);

    }



    public function beadedalphabetproductaddsave(Request $request){

        

        if(!empty($request->id)){


            $catid=DB::table('tbl_beaded_product')->where('id', $request->id)->first();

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

            DB::table('tbl_beaded_product')->where('id', $request->id)->update($data);

            return redirect()->route('beadedalphaaddproduct', ['id' => $catid->charm_category_id])->with('success', 'Category updated successfully');

        } else {

            // echo "Efe";
            // echo $request->charm_category_id;
            // die;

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

            DB::table('tbl_beaded_product')->insert($data);
            return redirect()->route('beadedalphaaddproduct', ['id' => $request->charm_category_id])->with('success', 'Category added successfully');
        }

    }

    public function getbeadedalphabetproductlist(Request $request){

        $query = DB::table('tbl_beaded_product');

        // $sql = $query->toSql();
        // dd($sql);

        $query->where('charm_type',2);
        

        // if($request->category_id != 1){
            // Add condition for the selected_status filter
                if ($request->has('category_id') && $request->category_id != '') {
                    $query->where('charm_category_id',$request->category_id);
                }
        // }
    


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

    public function deletebeadedalphaproduct(Request $request){

        $catid=DB::table('tbl_beaded_product')->where('id', $request->id)->first();
        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_beaded_product')->where('id', $request->id)->delete();
        
        
        return redirect()->route('beadedalphaaddproduct', ['id' => $catid->charm_category_id])->with('success', 'Product Deleted successfully');
        

    }


    public function getbeadedalphabetproductdata(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_beaded_product')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'name' => $data->name,
            'sequence_no' => $data->sequence_no,
            'qty' => $data->qty,
            'image' => $data->image,
            'status' => $data->status == 1 ? true : false
        ]);

    }
    


    

}
