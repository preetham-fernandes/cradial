<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Home;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
  
    public function index()
    {   
        $data['homeedits']=Home::first();
        return view('admin/homeedit',$data);
    }


    public function save(Request $request)
    {   

      
        $homeedit=Home::find($request->id);
        $homeedit->headingtitle=$request->headingtitle;
        // $homeedit->home_slides=$request->home_slides;
        // $homeedit->necklace_varient_icons=$request->necklace_varient_icons;
        // $homeedit->hd_charms_braclet_banner=$request->hd_charms_braclet_banner;
        // $homeedit->beaded_braclet_banner=$request->beaded_braclet_banner;
        // $homeedit->four_way_banner=$request->four_way_banner;
        // $homeedit->about_founder_banner=$request->about_founder_banner;
        // $homeedit->shop_via_insta_banner=$request->shop_via_insta_banner;
        // $homeedit->ending_banner=$request->ending_banner;
        // $homeedit->side_panel_banner=$request->side_panel_banner;
        $homeedit->save();
        return redirect()->back()->with('success','Home Page Updated Successfully');
    }

    public function homeslidebanner(Request $request,$id)
    {   


    

        //  $request->validate([
        //     'slides1' => 'nullable|file|mimes:jpg,jpeg,png,gif',
        //     'slideslink1' => 'nullable|url',
        //     'slides2' => 'nullable|file|mimes:jpg,jpeg,png,gif',
        //     'slideslink2' => 'nullable|url',
        //     'slides3' => 'nullable|file|mimes:jpg,jpeg,png,gif',
        //     'slideslink3' => 'nullable|url',
        //     'slides4' => 'nullable|file|mimes:jpg,jpeg,png,gif',
        //     'slideslink4' => 'nullable|url',
        // ]);

        // $data = [];

        // for ($i = 1; $i <= 4; $i++) {
        //     $imageKey = "slides{$i}";
        //     $oldslides4 = "oldslides{$i}";
        //     $linkKey = "slideslink{$i}";

            

        //     if ($request->hasFile($imageKey)) {
        //         $filePath = $request->file($imageKey)->store('uploads/slides', 'public'); // Save to storage/app/public/uploads/slides
        //         $data[$imageKey] = $filePath;
        //     }else{
        //         $data[$imageKey] = $request->input($oldslides4);
        //     }

        //     if ($request->filled($linkKey)) {
        //         $data[$linkKey] = $request->input($linkKey);
        //     }

    
        // }
        

      
        // // echo "<pre>";print_r($data);die;
        // // exit;
        // $homeedit=Home::find($id);
        // $homeedit->home_slides=json_encode($data);
        // $homeedit->save();
        // if ($request->hasFile('slides1')) {
        //     echo "efef";
        // }
        // // echo $id;
        // die;
    
                    $homeEdit = Home::findOrFail($id);
                
                    $slides = json_decode($homeEdit->home_slides, true) ?? [];
                    
                    for ($i = 1; $i <= 4; $i++) {
                        if ($request->hasFile("slides{$i}")) {
                            // Store the new image
                            $path = $request->file("slides{$i}")->store('public/slides');
                            
                            // Delete old image if exists
                            if (!empty($slides["slides{$i}"])) {
                                Storage::delete($slides["slides{$i}"]);
                            }
                            
                            // Update slides array
                            $slides["slides{$i}"] = str_replace('public/', '', $path);
                        } else {
                            // Retain old image
                            $slides["slides{$i}"] = $request->input("oldslides{$i}");
                        }
                        
                        // Update links
                        $slides["slideslink{$i}"] = $request->input("slideslink{$i}");
                    }
                    
                    // Save updated JSON
                    $homeEdit->home_slides = json_encode($slides);
                    $homeEdit->save();
                    
                    return redirect()->back()->with('success', 'Slides updated successfully!');
        }

        
        
       

    public function necklacevarienticons(Request $request,$id)
    {   
        $homeEdit = Home::findOrFail($id);
    
        $nvi = json_decode($homeEdit->necklace_varient_icons, true) ?? [];
        
        for ($i = 1; $i <= 4; $i++) {
            if ($request->hasFile("nvimage{$i}")) {
                // Store the new image
                $path = $request->file("nvimage{$i}")->store('public/necklace_varients');
                
                // Delete old image if exists
                if (!empty($nvi["nvimage{$i}"])) {
                    Storage::delete($nvi["nvimage{$i}"]);
                }
                
                // Update nvi array
                $nvi["nvimage{$i}"] = str_replace('public/', '', $path);
            } else {
                // Retain old image
                $nvi["nvimage{$i}"] = $request->input("oldnvi{$i}");
            }
            
            // Update links
            $nvi["nvipname{$i}"] = $request->input("nvipname{$i}");
            $nvi["nvilink{$i}"] = $request->input("nvilink{$i}");
        }
        
        // Save updated JSON
        $homeEdit->necklace_varient_icons = json_encode($nvi);
        $homeEdit->save();
        
        return redirect()->back()->with('success', 'Necklace Variant Icons updated successfully!');
    }
   
    public function hdcharmsimagesave(Request $request,$id)
    {   
        $validatedData = $request->validate([
            'hd_charm_image' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            
        ]);

        $data = [];

      
            if ($request->hasFile('hd_charm_image')) {
                $filePath = $request->file('hd_charm_image')->store('uploads', 'public'); // Save to storage/app/public/uploads/slides
                $hd_charm_image= $filePath;
            }else{
                $hd_charm_image = $request->input('oldhd_charm_image');
            }

          


      
        // echo "<pre>";print_r($data);die;
        // exit;
        $homeedit=Home::find($id);
        $homeedit->hd_charms_braclet_banner=$hd_charm_image;
        $homeedit->save();
        
        
        return redirect()->back()->with('success', 'Data saved successfully!');
    }
   
   
    public function bbbimagesave(Request $request,$id)
    {   
        // $validatedData = $request->validate([
        //     'beaded_braclet_banner' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            
        // ]);


        // echo $id;die;
        $data = [];

      
            if ($request->hasFile('beaded_braclet_banner')) {
                $filePath = $request->file('beaded_braclet_banner')->store('uploads', 'public'); // Save to storage/app/public/uploads/slides
                $hd_charm_image= $filePath;
            }else{
                $hd_charm_image = $request->input('oldbeaded_braclet_banner');
            }

          


      
        // echo "<pre>";print_r($hd_charm_image);die;
        // exit;
        $homeedit=Home::find($id);
        $homeedit->beaded_braclet_banner=$hd_charm_image;
        $homeedit->save();
        
        
        return redirect()->back()->with('success', 'Data saved successfully!');
    }


    public function fourwaybannersave(Request $request,$id)
    {   
        $validatedData = $request->validate([
            'fwb1' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            'fwb2' => 'nullable|file|mimes:jpg,jpeg,png,gif',   
            'fwb3' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            'fwb4' => 'nullable|file|mimes:jpg,jpeg,png,gif',
       
        ]);

        $data = [];

        for ($i = 1; $i <= 4; $i++) {
            $imageKey = "fwb{$i}";
            $oldfwb = "oldfwb{$i}";
    

            

            if ($request->hasFile($imageKey)) {
                $filePath = $request->file($imageKey)->store('uploads/slides', 'public'); // Save to storage/app/public/uploads/slides
                $data[$imageKey] = $filePath;
            }else{
                $data[$imageKey] = $request->input($oldfwb);
            }

          

    
        }

      
        // echo "<pre>";print_r($data);die;
        // exit;
        $homeedit=Home::find($id);
        $homeedit->four_way_banner=json_encode($data);
        $homeedit->save();
        
        
        return redirect()->back()->with('success', 'Data saved successfully!');
    }
  
  
    public function aboutimagesave(Request $request,$id)
    {   
        // $validatedData = $request->validate([
        //     'beaded_braclet_banner' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            
        // ]);


        // echo $id;die;
        $data = [];

      
            if ($request->hasFile('about_founder_banner')) {
                $filePath = $request->file('about_founder_banner')->store('uploads', 'public'); // Save to storage/app/public/uploads/slides
                $hd_charm_image= $filePath;
            }else{
                $hd_charm_image = $request->input('oldabout_founder_banner');
            }

          


      
        // echo "<pre>";print_r($hd_charm_image);die;
        // exit;
        $homeedit=Home::find($id);
        $homeedit->about_founder_banner=$hd_charm_image;
        $homeedit->save();
        
        
        return redirect()->back()->with('success', 'Data saved successfully!');
    }


    public function shopviainstasave(Request $request,$id)
    {   
        $validatedData = $request->validate([
            'svib1' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            'svib2' => 'nullable|file|mimes:jpg,jpeg,png,gif',   
            'svib3' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            'svib4' => 'nullable|file|mimes:jpg,jpeg,png,gif',
       
        ]);

        $data = [];

        for ($i = 1; $i <= 4; $i++) {
            $imageKey = "svib{$i}";
            $oldsvib = "oldsvib{$i}";
    

            

            if ($request->hasFile($imageKey)) {
                $filePath = $request->file($imageKey)->store('uploads/slides', 'public'); // Save to storage/app/public/uploads/slides
                $data[$imageKey] = $filePath;
            }else{
                $data[$imageKey] = $request->input($oldsvib);
            }

          

    
        }

      
        // echo "<pre>";print_r($data);die;
        // exit;
        $homeedit=Home::find($id);
        $homeedit->shop_via_insta_banner=json_encode($data);
        $homeedit->save();
        
        
        return redirect()->back()->with('success', 'Data saved successfully!');
    }
   
   
   
    public function endbannerimagesave(Request $request,$id)
    {   
        // $validatedData = $request->validate([
        //     'beaded_braclet_banner' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            
        // ]);


        // echo $id;die;
        $data = [];

      
            if ($request->hasFile('ending_banner')) {
                $filePath = $request->file('ending_banner')->store('uploads', 'public'); // Save to storage/app/public/uploads/slides
                $hd_charm_image= $filePath;
            }else{
                $hd_charm_image = $request->input('oldending_banner');
            }

          


      
        // echo "<pre>";print_r($hd_charm_image);die;
        // exit;
        $homeedit=Home::find($id);
        $homeedit->ending_banner=$hd_charm_image;
        $homeedit->save();
        
        
        return redirect()->back()->with('success', 'Data saved successfully!');
    }


    public function sidepanelbannersave(Request $request, $id)
    {   
        $validatedData = $request->validate([
            'spb1' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            'spb2' => 'nullable|file|mimes:jpg,jpeg,png,gif',   
            'spb3' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            'spb4' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            'spb5' => 'nullable|file|mimes:jpg,jpeg,png,gif',
            'spb6' => 'nullable|file|mimes:jpg,jpeg,png,gif',
    
            'spblink1' => 'nullable|string',
            'spblink2' => 'nullable|string',
            'spblink3' => 'nullable|string',
            'spblink4' => 'nullable|string',
            'spblink5' => 'nullable|string',
            'spblink6' => 'nullable|string',
    
            'sptitle1' => 'nullable|string',
            'sptitle2' => 'nullable|string',
            'sptitle3' => 'nullable|string',
            'sptitle4' => 'nullable|string',
            'sptitle5' => 'nullable|string',
            'sptitle6' => 'nullable|string',
        ]);
    
        $data = [];
    
        for ($i = 1; $i <= 6; $i++) {
            $imageKey = "spb{$i}";
            $oldspb = "oldspb{$i}";
            $linkKey = "spblink{$i}";
            $titleKey = "sptitle{$i}";
    
            // Handle image
            if ($request->hasFile($imageKey)) {
                $filePath = $request->file($imageKey)->store('uploads/slides', 'public');
                $data[$imageKey] = $filePath;
            } else {
                $data[$imageKey] = $request->input($oldspb);
            }
    
            // Add title and link
            $data[$linkKey] = $request->input($linkKey);
            $data[$titleKey] = $request->input($titleKey);
        }
    
        $homeedit = Home::find($id);
        $homeedit->side_panel_banner = json_encode($data);
        $homeedit->save();
    
        return redirect()->back()->with('success', 'Data saved successfully!');
    }
    
   

   
}
