<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {   
        $data['categories']=Category::where('parent_id',null)->with('children')->orderBy('order')->get();
        return view('admin/category/categorylist',$data);
    }

    public function save(Request $request)
    {   
        // echo "efef";
        // die;
        $validatedData = $request->validate([
            // 'id' => 'nullable|string|max:255',
            'category_name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'old_cat_image' => 'nullable|string|max:255',
            // 'image' => 'required|string|max:1000',
            'cat_image' => 'nullable|file|image|mimes:jpg,jpeg,png,gif|max:2048',
            'status' => 'required|in:1,2',
            
        ]);
        if ($validatedData === false) {
            return redirect()->back()->withErrors($validatedData)->withInput();
        }


        if(!empty($request->post('id'))){
            // echo "efef";
            // die;

            // $imagePath = null;
            if ($request->hasFile('cat_image')) {
                $imagePath = $request->file('cat_image')->store('uploads/products', 'public');
            }else{
                $imagePath = $validatedData['old_cat_image'];
            }
            // echo $imagePath;
            // die;


            $category = Category::find($request->post('id'));
            $category->category_name = $validatedData['category_name'];
            // $category->slug = $validatedData['slug'];
            $category->description = $validatedData['description'];
            $category->status = $validatedData['status'];
            $category->cat_image = $imagePath;
            $category->parent_id = $request->post('parent_id');
            $category->save();
            return redirect()->back()->with('success', 'Category updated successfully!');
        }
        else{


            $slug = Str::slug($validatedData['category_name']); 
            // Handle file upload
            $imagePath = null;
            if ($request->hasFile('cat_image')) {
                $imagePath = $request->file('cat_image')->store('uploads/products', 'public');
            }

            // Save data to the database or process further
            $category = new Category();
            $category->category_name = $validatedData['category_name'];
            $category->slug = $slug;
            $category->description = $validatedData['description'];
            $category->cat_image = $imagePath;
            $category->status = $validatedData['status'];
            $category->parent_id = $request->post('parent_id');
            $category->save();

            // Print saved data
// dd($category);
// die;

            return redirect()->back()->with('success', 'Category created successfully!');
        }
        
    }

    public function deletecategories(Request $request){

        $id = $request->post('id');
        $category = Category::find($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully!');
    }


     // Save the order of categories and subcategories
     public function reorder(Request $request)
     {
         $data = $request->input('categories'); // Hierarchical JSON structure of categories
 
         // Recursive function to save the order
         function saveOrder($categories, $parentId = null)
         {
             foreach ($categories as $index => $category) {
                 Category::where('id', $category['id'])->update([
                     'order' => $index,
                     'parent_id' => $parentId,
                 ]);
 
                 if (isset($category['children'])) {
                     saveOrder($category['children'], $category['id']);
                 }
             }
         }
 
         saveOrder($data);
 
         return response()->json(['success' => true, 'message' => 'Order updated successfully!']);
     }


     public function categoryfetchedit(Request $request)
     {
        //  $categories = Category::where('parent_id', null)->with('children')->orderBy('order')->get();
        
        //  return response()->json(['categories' => $categories]);
        
        
         $categories = Category::where('id', $request->input('id'))->first();

        //  print_r($categories);
        // $status="";
        // if($categories->status==1){
        //     $status = "selected";
 
        // }else{
        //     $status = "";
          
        // }

        $statusActive = $categories->status == 1 ? "selected" : "";
        $statusInactive = $categories->status == 2 ? "selected" : "";

         $str = '
                <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Name" name="category_name" value="'.$categories->category_name.'" fdprocessedid="lbsda">
                    <input type="hidden" class="form-control" name="id" value="'.$categories->id.'" fdprocessedid="lbsda">
                    <input type="hidden" class="form-control" name="parent_id" value="'.$categories->parent_id.'" fdprocessedid="lbsda">
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" placeholder="Description" name="description" value="'.$categories->description.'" fdprocessedid="lbsda">
                </div>
                <div class="mb-3">
                    <img src=" ' . url('storage/app/public/' . $categories->cat_image) . '" alt="" class="img-fluid" style="width:120px" id="cat_image" >
                    <br>
                    <label>Image</label>
                    <input type="file" class="form-control" name="cat_image" fdprocessedid="lbsda">
                    <input type="hidden" class="form-control" name="old_cat_image" value="'.$categories->cat_image.'" fdprocessedid="lbsda">
                </div>
                <div class="mb-3">
                    <select class="form-select" name="status" aria-label="Default select example" fdprocessedid="yol6l5">
                          <option selected="">Select status</option>
                          <option value="1" ' . $statusActive . '>Active</option>
                          <option value="2" ' . $statusInactive . '>Inactive</option>
                    </select>
                </div>';
        return $str;

         
     }

     public function getsubcategory(Request $request)
     {  

        $old_subcategory_id = $request->input('old_subcategory_id');


        $categories = Category::where('parent_id', $request->input('category_id'))->where('status',1)->get();

        $str="";
        if(!empty($categories)){
            $str .= '<option value="">Select Subcategory</option>';
            foreach($categories as $category){

                if($old_subcategory_id == $category->id){
                    $str .= '<option value="'.$category->id.'" selected>'.$category->category_name.'</option>';
                }else{
                    $str .= '<option value="'.$category->id.'">'.$category->category_name.'</option>';
                }
            }
        }else{
            $str .= '<option value="">No Subcategory</option>';
        }
        return $str;
     }
 
    
}
