<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Discount;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DiscountController extends Controller
{
    public function index()
    {   
        
        // $data['categories']=Category::where('parent_id',null)->with('children')->orderBy('order')->get();
        // $data['categories']=Category::where('parent_id',null)->with('children')->orderBy('order')->get();

        return view('admin/discount/discountlist');

    }

    public function getData(Request $request)
    {
        $query = Discount::query();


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
                

                        <a href="discountedit/'.$row->id.'" class="btn btn-info rounded-pill"><i class="bi bi-pencil-square"></i></a>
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
            ->editColumn('discount_type', function($row) {
             

                    if ($row->discount_type == 1) {
                        return '<span class="badge bg-success">Percentage</span>';
                    }else if($row->discount_type == 2) {
                        return '<span class="badge bg-danger">Amount</span>';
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
            ->rawColumns(['checkbox', 'action', 'status', 'discount_type'])
            ->make(true);

        
    }


    public function add()
    {   

        $data['category']=Category::where('parent_id',null)->where('status',1)->with('children')->orderBy('order')->get();
        return view('admin/discount/discountadd',$data);
    }
    
    public function edit(Request $request)
    {   

        $data['category'] = Category::where('parent_id',null)->where('status',1)->with('children')->orderBy('order')->get();
        $data['fetched'] = Discount::where('id',$request->id)->first();

        return view('admin/discount/discountadd',$data);
    }
    
    public function discountsave(Request $request){


        // $request->validate([
        //     'discount_name' => 'required|string|max:255',
        //     'discount_code' => 'required|string|max:255|unique:discounts,discount_code',
        //     'discount_type' => 'required|string',
        //     'discount_value' => 'required|numeric',
        //     'discount_start_date' => 'required|date',
        //     'discount_end_date' => 'required|date|after_or_equal:discount_start_date',
        //     'status' => 'required|integer',
        // ]);

        if($request->id != ''){

            $discount = Discount::find($request->id);
            $discount->discount_code = $request->discount_code;
            $discount->discount_type = $request->discount_type;
            $discount->discount_value = $request->discount_value;
            $discount->category_id = $request->category_id;
            $discount->subcategory_id = $request->subcategory_id;
            $discount->description = $request->description;
            $discount->start_on = $request->start_on;
            $discount->end_on = $request->end_on;
            $discount->status = $request->status;
            $discount->save();
            
            session()->flash('success', 'Discount updated successfully.');
            return redirect('getdiscountlist');

        }else{

            $discount = new Discount();
            
            $discount->discount_code = $request->discount_code;
            $discount->discount_type = $request->discount_type;
            $discount->discount_value = $request->discount_value;
            $discount->category_id = $request->category_id;
            $discount->subcategory_id = $request->subcategory_id;
            $discount->description = $request->description;
            $discount->start_on = $request->start_on;
            $discount->end_on = $request->end_on;
            $discount->status = $request->status;
            $discount->save();

        
            session()->flash('success', 'Discount created successfully.');
            return redirect('getdiscountlist');
        
        }

        
    }
    
    public function destroy(Request $request){
        
        //  $request->validate([
        //     'id' => 'required'
        // ]);
        // DB::table('tbl_discount')->where('id', $request->id)->delete();
        
        
             $id = $request->post('id');
        $category = Discount::find($id);
        $category->delete();
        
        // return redirect()->route('giftboxlist')->with('success', 'Gift box deleted successfully');
        return;
        
    }
    
}
