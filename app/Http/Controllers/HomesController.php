<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomesController extends Controller
{
    public function index(){
           
        $data['categories']=DB::table('tbl_categories')->where('status','=',1)->where('parent_id','=',NULL)->orderBy('order','asc')->get();
        $data['homedata']=DB::table('tbl_home_edit')->where('id','=',1)->first();

        $necklace=1;    //category id for necklace
        $necklace=2;    // category id for earring
        $necklace=9;    // category id for ring
        $necklace=8;    // category id for bracelet
        $necklace=10;    // category id for gift box
        $necklace=11;    // category id for accessories
        $necklace=12;    // category id for other box
        
        $data['ssneck']=DB::table('tbl_products')->where('subcategory_id','=',16)->where('status','=',1)->where('hidefromfront','=',1)->where('hidefromhome','=',1)->where('qty', '>', 0)->orderBy('id','asc')->get();
        $data['earring']=DB::table('tbl_products')->where('subcategory_id','=',19)->where('status','=',1)->where('hidefromfront','=',1)->where('hidefromhome','=',1)->where('qty', '>', 0)->orderBy('id','asc')->get();
        $data['bracelet']=DB::table('tbl_products')->where('subcategory_id','=',31)->where('status','=',1)->where('hidefromfront','=',1)->where('hidefromhome','=',1)->where('qty', '>', 0)->orderBy('id','asc')->get();
        $data['rings']=DB::table('tbl_products')->where('subcategory_id','=',25)->where('status','=',1)->where('hidefromfront','=',1)->where('hidefromhome','=',1)->where('qty', '>', 0)->orderBy('id','asc')->get();
        $data['charmnecklace']=DB::table('tbl_products')->where('subcategory_id','=',5)->where('status','=',1)->where('hidefromfront','=',1)->where('hidefromhome','=',1)->where('qty', '>', 0)->orderBy('id','asc')->get();
        $data['charmearning']=DB::table('tbl_products')->where('subcategory_id','=',18)->where('status','=',1)->where('hidefromfront','=',1)->where('hidefromhome','=',1)->where('qty', '>', 0)->orderBy('id','asc')->get();
        $data['steelearning']=DB::table('tbl_products')->where('subcategory_id','=',19)->where('status','=',1)->where('hidefromfront','=',1)->where('hidefromhome','=',1)->where('qty', '>', 0)->orderBy('id','asc')->get();
        $data['accessories']=DB::table('tbl_products')->where('category_id',11)->where('status','=',1)->where('hidefromfront','=',1)->where('hidefromhome','=',1)->where('qty', '>', 0)->orderBy('id','asc')->get();
        $data['otherbox']=DB::table('tbl_products')->where('category_id',12)->where('status','=',1)->where('hidefromfront','=',1)->where('hidefromhome','=',1)->where('qty', '>', 0)->orderBy('id','asc')->get();
        
        $data['giftbox']=DB::table('tbl_giftbox')->where('status','=',1)->orderBy('id','asc')->get();
        
        // $data['categories']=DB::table('tbl_categories')->where('status','=',1)->where('parent_id','=',NULL)->orderBy('order','asc')->get();
        return view('home',$data);
    }
}
