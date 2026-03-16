<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    

    public function index()
    {   

       
        return view('admin/users/userslist');
    }



    public function getData(Request $request)
    {
        $query = User::query();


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
                if($row->status == 1){

                 $btn=   '<div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="toggleSwitch'.$row->id.'" value="1" onchange="statusChange('.$row->id.',2)" checked>
                            <label class="form-check-label" for="toggleSwitch'.$row->id.'" id="toggleLabel">Active</label>
                        </div>';
                }else{
                    $btn=       '<div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="toggleSwitch'.$row->id.'" value="2" onchange="statusChange('.$row->id.',1)" checked>
                            <label class="form-check-label" for="toggleSwitch'.$row->id.'" id="toggleLabel">Inactive</label>
                        </div>';
                }  

                return '<div class="hstack gap-2">
                            
                        '.$btn.'

                        <button type="button" onclick="deleted('.$row->id.')" class="btn btn-danger rounded-pill"><i class="bi bi-trash-fill"></i></button>
                    </div>';
            })
            // Customize status column
            ->editColumn('status', function($row) {
             

                    if ($row->status == 1) {
                        
                        return '<span class="badge bg-success">Active</span>';
                    
                    }else if($row->status == 2) {
                        
                        return '<span class="badge bg-danger">Inactive</span>';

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
            ->addIndexColumn()
            ->rawColumns([ 'action', 'status'])
            ->make(true);

        
    }


    public function destroy(Request $request)
    {   

        $id=$request->input('id');
        User::destroy(array('id',$id));
        // return redirect('userlist');
        return;
    }

    public function userstatuschange(Request $request)
    {
        $id=$request->input('id');
        $status=$request->input('status');
        $user=User::find($id);
        $user->status=$status;
        $user->save();
        return response()->json(['success'=>'Status change successfully.']);
    }

   

}
