<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class PhoneCharmController extends Controller
{
    

    public function phonecharmlist(){
        
        $data['phone_category'] = DB::table('tbl_phone_charms_category')->get();
        return view('admin/phonecharm/charmlist',$data);

    }


    public function getphonecharmcategory(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_phone_charms_category')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'category_name' => $data->category_name,
            'sequence_no' => $data->sequence_no,
            'status' => $data->status == 1 ? true : false
        ]);

    }



    public function deletephonecharmcategory(Request $request){

        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_phone_charms_category')->where('id', $request->id)->delete();
        
        return redirect()->route('newcharmbraceletlist')->with('success', 'Category deleted successfully');

    }
    
    public function phonecharmcategorysave(Request $request){

        

        if(!empty($request->id)){

            $request->validate([
                'category_name' => 'required',
                'sequence_no' => 'required'
            ]);
            $status = $request->has('status') ? 1 : 2;
            DB::table('tbl_phone_charms_category')->where('id', $request->id)->update([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            return redirect()->route('phonecharmlist')->with('success', 'Category updated successfully');

        }else{

            $status = $request->has('status') ? 1 : 2;

            DB::table('tbl_phone_charms_category')->insert([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return redirect()->route('phonecharmlist')->with('success', 'Category added successfully');
        }

    }








    
    public function phonecharmadd(Request $request){


        $data['id']= $id = $request->id;
        // echo $id;
        // die;
        $data['get_charm_category'] =    $get_charm_category =DB::table('tbl_phone_charms_category')->where('id', $id)->first();

        return view('admin/phonecharm/charmadd',$data);

    }



    public function phonecharmaddsave(Request $request){

        

        if(!empty($request->id)){


            $catid=DB::table('tbl_phone_product')->where('id', $request->id)->first();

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

            DB::table('tbl_phone_product')->where('id', $request->id)->update($data);

            return redirect()->route('phonecharmadd', ['id' => $catid->charm_category_id])->with('success', 'Category updated successfully');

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

            DB::table('tbl_phone_product')->insert($data);
            return redirect()->route('phonecharmadd', ['id' => $request->charm_category_id])->with('success', 'Category added successfully');
        }

    }

    public function phonecharmproductlist(Request $request){

        $query = DB::table('tbl_phone_product');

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

    public function deletephonecharmproduct(Request $request){

        $catid=DB::table('tbl_phone_product')->where('id', $request->id)->first();
        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_phone_product')->where('id', $request->id)->delete();
        
        
        return redirect()->route('phonealphaaddproduct', ['id' => $catid->charm_category_id])->with('success', 'Product Deleted successfully');
        

    }


    public function getphonecharmproduct(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_phone_product')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'name' => $data->name,
            'sequence_no' => $data->sequence_no,
            'qty' => $data->qty,
            'image' => $data->image,
            'status' => $data->status == 1 ? true : false
        ]);

    }
    





    public function phonealphabetcategorylist(){
        
        $data['phone_category'] = DB::table('tbl_phone_alphabet_category')->get();
        return view('admin/phonecharm/alphabetlist',$data);

    }


    public function getphonealphabetcategory(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_phone_alphabet_category')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'category_name' => $data->category_name,
            'sequence_no' => $data->sequence_no,
            'status' => $data->status == 1 ? true : false
        ]);

    }



    public function deletephonealphabetcatgeory(Request $request){

        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_phone_alphabet_category')->where('id', $request->id)->delete();
        
        return redirect()->route('phonealphabetcategorylist')->with('success', 'Category deleted successfully');

    }
    
    public function phonealphabetcatgeorysave(Request $request){

        

        if(!empty($request->id)){

            $request->validate([
                'category_name' => 'required',
                'sequence_no' => 'required'
            ]);
            $status = $request->has('status') ? 1 : 2;
            DB::table('tbl_phone_alphabet_category')->where('id', $request->id)->update([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            return redirect()->route('phonealphabetcategorylist')->with('success', 'Category updated successfully');

        }else{

            $status = $request->has('status') ? 1 : 2;

            DB::table('tbl_phone_alphabet_category')->insert([
                'category_name' => $request->category_name,
                'sequence_no' => $request->sequence_no,
                'status' => $status,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return redirect()->route('phonealphabetcategorylist')->with('success', 'Category added successfully');
        }

    }







    public function phonealphaaddproduct(Request $request){


        $data['id']= $id = $request->id;
        // echo $id;
        // die;
        $data['get_alphabet_category'] =    $get_charm_category = DB::table('tbl_phone_alphabet_category')->where('id', $id)->first();

        return view('admin/phonecharm/alphabetadd',$data);

    }



    public function phonealphabetproductaddsave(Request $request){

        

        if(!empty($request->id)){


            $catid=DB::table('tbl_phone_product')->where('id', $request->id)->first();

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

            DB::table('tbl_phone_product')->where('id', $request->id)->update($data);

            return redirect()->route('phonealphaaddproduct', ['id' => $catid->charm_category_id])->with('success', 'Category updated successfully');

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

            DB::table('tbl_phone_product')->insert($data);
            return redirect()->route('phonealphaaddproduct', ['id' => $request->charm_category_id])->with('success', 'Category added successfully');
        }

    }

    public function getphonealphabetproductlist(Request $request){

        $query = DB::table('tbl_phone_product');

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

    public function deletephonealphaproduct(Request $request){

        $catid=DB::table('tbl_phone_product')->where('id', $request->id)->first();
        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_phone_product')->where('id', $request->id)->delete();
        
        
        return redirect()->route('phonealphaaddproduct', ['id' => $catid->charm_category_id])->with('success', 'Product Deleted successfully');
        

    }


    public function getphonealphabetproductdata(Request $request){


        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_phone_product')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'name' => $data->name,
            'sequence_no' => $data->sequence_no,
            'qty' => $data->qty,
            'image' => $data->image,
            'status' => $data->status == 1 ? true : false
        ]);

    }
    


    public function threadlist(Request $request){
        $data['phone_category'] = DB::table('tbl_phone_threads')->get();
        return view('admin/phonecharm/threadlist',$data);
    }


    public function getphonethreadlist(Request $request){

        $query = DB::table('tbl_phone_threads');

        // $sql = $query->toSql();
        // dd($sql);

       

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
                
                <button type="button" onclick="editphonethread('.$row->id.')" class="btn btn-info rounded-pill"><i class="bi bi-pencil-square"></i></button>
                <button type="button" onclick="deletedphone('.$row->id.')" class="btn btn-danger rounded-pill"><i class="bi bi-trash-fill"></i></button>
            </div>';
            })
            ->rawColumns(['serial_no' ,'image', 'action'])
            ->make(true);

    }

    public function getphonethreaddata(Request $request){
        $request->validate([
            'id' => 'required'
        ]);
        $data = DB::table('tbl_phone_threads')->where('id', $request->id)->first();
        return response()->json([
            'id' => $data->id,
            'name' => $data->name,
            'color_code' => $data->color_code,
            'qty' => $data->qty,
            'sequence_no' => $data->sequence_no,
            'image' => $data->image,
            'status' => $data->status == 1 ? true : false
        ]);
    }

    public function deletephonethread(Request $request){
        $request->validate([
            'id' => 'required'
        ]);
        DB::table('tbl_phone_threads')->where('id', $request->id)->delete();
        return redirect()->route('threadlist')->with('success', 'Category deleted successfully');
    }

    // public function getphonethreadsave(Request $request){
    //     if(!empty($request->id)){
    //         $request->validate([
    //             'category_name' => 'required',
    //             'sequence_no' => 'required'
    //         ]);
    //         $status = $request->has('status') ? 1 : 2;
    //         DB::table('tbl_phone_charms_category')->where('id', $request->id)->update([
    //             'category_name' => $request->category_name,
    //             'sequence_no' => $request->sequence_no,
    //             'status' => $status,
    //             'updated_at' => date('Y-m-d H:i:s')
    //         ]);
    //         return redirect()->route('phonecharmlist')->with('success', 'Category updated successfully');
    //     }else{
    //         $status = $request->has('status') ? 1 : 2;
    //         DB::table('tbl_phone_charms_category')->insert([
    //             'category_name' => $request->category_name,
    //             'sequence_no' => $request->sequence_no,
    //             'status' => $status,
    //             'created_at' => date('Y-m-d H:i:s')
    //         ]);
    //         return redirect()->route('phonecharmlist')->with('success', 'Category added successfully');
    //     }
    // }


    public function phonethreadsave(Request $request){

       

        if(!empty($request->id)){



            $catid=DB::table('tbl_phone_threads')->where('id', $request->id)->first();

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
            'color_code' => $request->color_code,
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

            DB::table('tbl_phone_threads')->where('id', $request->id)->update($data);

            
            return redirect()->route('threadlist')->with('success', 'Thread updated successfully');

        } else {

            // echo "OUT";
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
                'sequence_no' => $request->sequence_no,
                'color_code' => $request->color_code,
                'qty' => $request->qty,
                'status' => $status,
                'created_at' => date('Y-m-d H:i:s')
            ];

            // print_r($data);
            // die;

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('uploads/charms/', $filename, 'public');
                $data['image'] = $filename;
            }

            DB::table('tbl_phone_threads')->insert($data);
            
            return redirect()->route('threadlist')->with('success', 'Thread added successfully');
        }

    }

   

}
