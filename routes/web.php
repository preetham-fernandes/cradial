<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CharmController;
use App\Http\Controllers\Admin\DiscountController;
use App\Http\Controllers\Admin\GiftController;
use App\Http\Controllers\Admin\NewCharmBraceletController;
use App\Http\Controllers\Admin\NewCharmNecklaceController;
use App\Http\Controllers\Admin\PhoneCharmController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WatchCharmController;
use App\Http\Controllers\Admin\BeadedBraceletController;

use App\Http\Controllers\HomesController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\UserloginController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\GiftboxController;
use App\Http\Controllers\RazorpayController; // Ensure this line is present

// Verify that the RazorpayController class exists in the specified namespace
use Illuminate\Support\Facades\Route;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/env-check', function () {
    return [
        'env' => app()->environment(),
        'key' => env('RAZORPAY_KEY'),
        'secret' => env('RAZORPAY_SECRET'),
        'env_path' => base_path('.env'),
        'exists' => file_exists(base_path('.env')),
    ];
});




Route::get('/razorpay', [RazorpayController::class, 'createOrder']);
// Route::post('/payment-success', [RazorpayController::class, 'paymentSuccess']);



Route::get('checkfun', function () {
    getwhislistcartconvert();
});
Route::get('/',[HomesController::class, 'index'])->name('home');
Route::get('loginsignup',[UserloginController::class, 'loginsignup'])->name('loginsignup');
Route::get('login',[UserloginController::class, 'login'])->name('login');
Route::post('userlogin',[UserloginController::class, 'userlogin'])->name('userlogin');
Route::get('userlogout',[UserloginController::class, 'userlogout'])->name('userlogout');
Route::get('sendotp',[UserloginController::class, 'sendotp'])->name('sendotp');
Route::post('checkphoneexists',[UserloginController::class, 'checkphoneexists'])->name('checkphoneexists');
Route::post('verifyotp',[UserloginController::class, 'verifyotp'])->name('verifyotp');
Route::get('signup',[UserloginController::class, 'signup'])->name('signup');
Route::get('enterotp',[UserloginController::class, 'enterotp'])->name('enterotp');
Route::get('resendotp',[UserloginController::class, 'checkphoneexists'])->name('resendotp');
Route::post('userregister',[UserloginController::class, 'userregister'])->name('userregister');

Route::middleware(['userguard'])->group(function () {

    Route::get('customerdetail',[UserloginController::class, 'customerdetail'])->name('customerdetail');
    Route::post('customerprofileupdate',[UserloginController::class, 'customerprofileupdate'])->name('customerprofileupdate');
    Route::get('orderstatus',[UserloginController::class, 'orderstatus'])->name('orderstatus');

    Route::post('vieworderproductdata',[UserloginController::class, 'vieworderproductdata'])->name('vieworderproductdata');
    
});
Route::get('profile',[UserloginController::class, 'profile'])->name('profile');

// about discription final
Route::get('aboutus',[CommonController::class, 'aboutus'])->name('aboutus');

// charm bracelet
Route::get('customise-bracelet',[CommonController::class, 'customise_bracelet'])->name('customise-bracelet');
Route::get('make-customise-bracelet/{no_of_charms}',[CommonController::class, 'make_customise_bracelet'])->name('make-customise-bracelet');
Route::get('edit-customise-bracelet/{cart_id}',[CommonController::class, 'make_customise_bracelet'])->name('edit-customise-bracelet');

// make high quality bracelet
Route::get('high-quality-bracelet',[CommonController::class, 'high_quality_bracelet'])->name('high-quality-bracelet');
Route::get('make-high-quality-bracelet/{no_of_charms}',[CommonController::class, 'make_high_quality_bracelet'])->name('make-high-quality-bracelet');
Route::get('edit-high-quality-bracelet/{cart_id}',[CommonController::class, 'make_high_quality_bracelet'])->name('edit-high-quality-bracelet');

// make Necklace charms
Route::get('new-charm-necklace',[CommonController::class, 'new_charm_necklace'])->name('new-charm-necklace');
Route::get('make-new-charm-necklace/{no_of_charms}',[CommonController::class, 'make_new_charm_necklace'])->name('make-new-charm-necklace');
Route::get('edit-new-charm-necklace/{cart_id}',[CommonController::class, 'make_new_charm_necklace'])->name('edit-new-charm-necklace');

// make phone charms
Route::get('phone-charms',[CommonController::class, 'make_phone_charms'])->name('phone-charms');
Route::get('edit-phone-charms/{cart_id}',[CommonController::class, 'make_phone_charms'])->name('edit-phone-charms');

// make wacth charms
Route::get('watch-charm',[CommonController::class, 'watch_charm'])->name('watch-charm');
Route::get('edit-watch-charm/{cart_id}',[CommonController::class, 'watch_charm'])->name('edit-watch-charm');
// Route::get('make-watch-charm/{no_of_charms}',[CommonController::class, 'make_watch_charm'])->name('make-watch-charm');


// make beaded bracelet

// Route::get('beaded-bracelet',[CommonController::class, 'beaded_bracelet'])->name('beaded-bracelet');
Route::get('make-beaded-bracelet/{product_id}/{bead_size}',[CommonController::class, 'make_beaded_bracelet'])->name('make-beaded-bracelet');
Route::get('edit-beaded-bracelet/{cart_id}',[CommonController::class, 'make_beaded_bracelet'])->name('edit-beaded-bracelet');



// cart and checkout
Route::get('cart',[CartController::class, 'index'])->name('cart');
Route::get('checkout',[CheckoutController::class, 'checkout'])->name('checkout');
Route::post('checkoutlogin',[CheckoutController::class, 'checkoutlogin'])->name('checkoutlogin');
Route::get('checkoutredirect',[CheckoutController::class, 'checkoutredirect'])->name('checkoutredirect');
Route::post('checkforaddress',[CheckoutController::class, 'checkforaddress'])->name('checkforaddress');

Route::post('create-razorpay-order',[CheckoutController::class, 'createOrder'])->name('create-razorpay-order');
Route::post('payment-success',[CheckoutController::class, 'paymentSuccess'])->name('payment-success');
Route::get('ordersuccess',[CheckoutController::class, 'ordersuccess'])->name('ordersuccess');
Route::get('orderfailed',[CheckoutController::class, 'orderfailed'])->name('orderfailed');



Route::get('wishlist',[CommonController::class, 'wishlist'])->name('wishlist');
Route::get('addwishlist/{product_id}/{type}',[CommonController::class, 'savewishlist'])->name('addwishlist');
Route::get('removewishlist/{wishlist_id}/{type}',[CommonController::class, 'removewishlist'])->name('removewishlist');

Route::post('update-quantity', [CartController::class, 'updateQuantity'])->name('update-quantity');
Route::post('apply-discount', [CartController::class, 'applyDiscount']);
Route::post('remove-discount', [CartController::class, 'removeDiscount']);

Route::get('customisegiftbox',[GiftboxController::class, 'customisegiftbox'])->name('customisegiftbox');
Route::get('giftboxcustome',[GiftboxController::class, 'giftboxcustome'])->name('giftboxcustome');

// Route::get('subcategory/{cat_slug}/{sub_cat?}',[CommonController::class, 'subcategory'])->name('subcategory');
Route::get('subcategory/{cat_slug}', [CommonController::class, 'subcategory'])->name('subcategory');

Route::post('check-quantity',[CommonController::class, 'checkQuantity'])->name('check-quantity');
Route::post('check-cart',[CommonController::class, 'checkCart'])->name('check-cart');

Route::get('productdetail/{slug}',[CommonController::class, 'productdetail'])->name('detail');
Route::get('giftboxdetail/{slug}',[CommonController::class, 'giftboxdetail'])->name('giftdetail');
Route::post('getColorDetails',[CommonController::class, 'getColorDetails'])->name('getColorDetails');
Route::post('getproductvarient',[CommonController::class, 'getproductvarient'])->name('getproductvarient');

Route::get('search', [CommonController::class, 'search'])->name('search');


Route::post('addtocart',[CommonController::class, 'addtocart'])->name('addtocart');
Route::get('removecart/{id}',[CartController::class, 'removecart'])->name('removecart');
Route::post('cardoptionupdate',[CartController::class, 'cardoptionupdate'])->name('cardoptionupdate');
Route::get('removecardboxandcart/{id}',[CartController::class, 'removecardboxandcart'])->name('removecardboxandcart');

Route::post('viewcartproductdata',[CartController::class, 'viewcartproductdata'])->name('viewcartproductdata');
Route::post('viewgiftboxdata',[CommonController::class, 'viewgiftboxdata'])->name('viewgiftboxdata');
Route::post('selectgiftboxdata',[CommonController::class, 'selectgiftboxdata'])->name('selectgiftboxdata');
Route::get('editgiftboxdetail/{slug}/{cartid}',[CommonController::class, 'editgiftboxdetail'])->name('editgiftboxdetail');

Route::get('shipping',[CommonController::class, 'shipping'])->name('shipping');
Route::get('allpolicies',[CommonController::class, 'allpolicies'])->name('allpolicies');

Route::get('/go-back', function () {
    $url = session('back_to_url', '/');
    session()->forget('back_to_url');
    return redirect($url);
})->name('go.back');



// product details
//catagory and product page
Route::get('/alphabetjewl', function () {
    return view('alphabetjewl');
});

// Bracelate catagory and product page 
Route::get('/charmbracelate', function () {
    return view('charmbracelate');
});

// Bracelate main catagory 
Route::get('/bracelatcatagory', function () {
    return view('bracelatcatagory');
});

// Necklace main catagory 
// Route::get('/necklacecatagory', function () {
//     return view('necklacecatagory');
// });


// Customise Catagory Page
// Route::get('/customisegiftbox', function () {
//     return view('customisegiftbox');
// });

//Phone Charm custome page
// Route::get('/giftboxcustome', function () {
//     return view('giftboxcustome');
// });



//Charm bracelate
Route::get('/twocharmbracelate', function () {
    return view('twocharmbracelate');
});

//Charm necklace custome page
Route::get('/charmnecklace', function () {
    return view('charmnecklace');
});

//HQ Charm bracelate custome page
Route::get('/customecharmbracelate', function () {
    return view('customecharmbracelate');
});

//Phone Charm custome page
Route::get('/phonecharm', function () {
    return view('phonecharm');
});


// product discription final
Route::get('/productdiscription', function () {
    return view('productdiscription');
});

// beaded bracelet
Route::get('/beadedbracelet', function () {
    return view('beadedbracelet');
});

// Watch charm
Route::get('/watch_charmnew', function () {
    return view('watch_charmnew');
});



// Route::get('/profile', function () {
//     return view('profile');
// });




Route::get('/admin', [AuthController::class, 'index']);
Route::post('login', [AuthController::class, 'login']);


Route::middleware(['guard'])->group(function () {


    Route::get('logout',[AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard',[DashboardController::class, 'index'])->name('dashboard');
    Route::get('homeedit',[HomeController::class, 'index'])->name('homeedit');
    Route::post('home-save/{id}', [HomeController::class, 'save'])->name('home-save');
    Route::post('homeslidebanner/{id}', [HomeController::class, 'homeslidebanner'])->name('homeslidebanner');
    Route::post('necklacevarienticons/{id}', [HomeController::class, 'necklacevarienticons'])->name('necklacevarienticons');
    Route::post('hdcharmsimagesave/{id}', [HomeController::class, 'hdcharmsimagesave'])->name('hdcharmsimagesave');
    Route::post('bbbimagesave/{id}', [HomeController::class, 'bbbimagesave'])->name('bbbimagesave');
    Route::post('fourwaybannersave/{id}', [HomeController::class, 'fourwaybannersave'])->name('fourwaybannersave');
    Route::post('shopviainstasave/{id}', [HomeController::class, 'shopviainstasave'])->name('shopviainstasave');
    
    Route::post('aboutimagesave/{id}', [HomeController::class, 'aboutimagesave'])->name('aboutimagesave');
    Route::post('endbannerimagesave/{id}', [HomeController::class, 'endbannerimagesave'])->name('endbannerimagesave');
    Route::post('sidepanelbannersave/{id}', [HomeController::class, 'sidepanelbannersave'])->name('sidepanelbannersave');
    
    Route::get('orderlist',[OrderController::class, 'index'])->name('orderlist');
    Route::get('getorderlist',[OrderController::class, 'getorderlist'])->name('getorderlist');
    Route::post('deleteorder',[OrderController::class, 'deleteorder'])->name('deleteorder');
    Route::post('getcountorderstatus',[OrderController::class, 'getcountorderstatus'])->name('getcountorderstatus');
    
    Route::get('getorderdetailbyid/{order_id}',[OrderController::class, 'getorderdetailbyid'])->name('getorderdetailbyid');
    
    Route::get('productlist',[ProductController::class, 'index'])->name('productlist');
    Route::get('getproductlist',[ProductController::class, 'getproductlist'])->name('getproductlist');
    Route::get('productadd',[ProductController::class, 'add'])->name('productadd');
    Route::get('getsubcategory/{category_id}',[ProductController::class, 'getsubcategory'])->name('getsubcategory');
    // Route::post('productsaves',[ProductController::class, 'productsaves'])->name('productsaves');
    Route::post('productsave',[ProductController::class, 'productsave'])->name('productsave');
    Route::post('producteditsave',[ProductController::class, 'producteditsave'])->name('producteditsave');
    Route::post('productstatuschange',[ProductController::class, 'productstatuschange'])->name('productstatuschange');
    Route::post('productfrontstatuschange',[ProductController::class, 'productfrontstatuschange'])->name('productfrontstatuschange');
    Route::get('productedit/{id}',[ProductController::class, 'productedit'])->name('productedit');

    Route::post('deleteproduct', [ProductController::class, 'destroy'])->name('deleteproduct');
    
    

    // charm section
    
    Route::get('charmslist',[CharmController::class, 'charmlist'])->name('charmslist');
    Route::get('alphabetlist',[CharmController::class, 'alphabetlist'])->name('alphabetlist');
    Route::get('chainlist',[CharmController::class, 'chainlist'])->name('chainlist');
    Route::get('thumbnaillist',[CharmController::class, 'thumbnaillist'])->name('thumbnaillist');


    // Route::get('getcharmbraceletchainlist',[CharmController::class, 'getcharmbraceletchainlist'])->name('getcharmbraceletchainlist');
    Route::post('charmthumbnailsave',[CharmController::class, 'charmthumbnailsave'])->name('charmthumbnailsave');


    Route::get('getcharmbraceletchainlist',[CharmController::class, 'getcharmbraceletchainlist'])->name('getcharmbraceletchainlist');
    Route::get('getcharmbraceletchain',[CharmController::class, 'getcharmbraceletchain'])->name('getcharmbraceletchain');
    Route::post('deletecharmbraceletchain',[CharmController::class, 'deletecharmbraceletchain'])->name('deletecharmbraceletchain');
    
    Route::post('charmscategorysave',[CharmController::class, 'charmscategorysave'])->name('charmscategorysave');
    Route::get('getcharmcategory',[CharmController::class, 'getcharmcategory'])->name('getcharmcategory');
    Route::post('deletecharmcategory',[CharmController::class, 'deletecharmcategory'])->name('deletecharmcategory');
    
    
    Route::post('alphabetcategorysave',[CharmController::class, 'alphabetcategorysave'])->name('alphabetcategorysave');
    Route::get('getalphabetcategory',[CharmController::class, 'getalphabetcategory'])->name('getalphabetcategory');
    Route::post('deletealphabetcategory',[CharmController::class, 'deletealphabetcategory'])->name('deletealphabetcategory');
    
    Route::post('chainsave',[CharmController::class, 'chainsave'])->name('chainsave');


    
    Route::get('charmsadd/{id}',[CharmController::class, 'charmsadd'])->name('charmsadd');
    Route::post('charmaddsave',[CharmController::class, 'charmaddsave'])->name('charmaddsave');
    Route::get('getcharmproductlist',[CharmController::class, 'getcharmproductlist'])->name('getcharmproductlist');
    Route::get('getcharmproduct',[CharmController::class, 'getcharmproduct'])->name('getcharmproduct');
    Route::post('deletecharmproduct',[CharmController::class, 'deletecharmproduct'])->name('deletecharmproduct');


    Route::get('alphabetadd/{id}',[CharmController::class, 'alphabetadd'])->name('alphabetadd');

    Route::post('alphabetaddsave',[CharmController::class, 'alphabetaddsave'])->name('alphabetaddsave');
    Route::get('getalphabetproductlist',[CharmController::class, 'getalphabetproductlist'])->name('getalphabetproductlist');
    Route::get('getalphabetproduct',[CharmController::class, 'getalphabetproduct'])->name('getalphabetproduct');
    Route::post('deletealphabetproduct',[CharmController::class, 'deletealphabetproduct'])->name('deletealphabetproduct');
    
    
    
    Route::get('newcharmbraceletlist',[NewCharmBraceletController::class, 'newcharmbraceletlist'])->name('newcharmbraceletlist');
    Route::get('newcharmbraceletadd',[NewCharmBraceletController::class, 'newcharmbraceletadd'])->name('newcharmbraceletadd');
    Route::get('newchainbraceletlist',[NewCharmBraceletController::class, 'newchainbraceletlist'])->name('newchainbraceletlist');
    Route::get('chainthumnaillist',[NewCharmBraceletController::class, 'chainthumnaillist'])->name('chainthumnaillist');
    
     // High quality charms section
    
    Route::get('hqcharmsadd/{id}',[NewCharmBraceletController::class, 'hqcharmsadd'])->name('hqcharmsadd');
    Route::post('hqcharmaddsave',[NewCharmBraceletController::class, 'hqcharmaddsave'])->name('hqcharmaddsave');
    Route::get('gethqcharmproductlist',[NewCharmBraceletController::class, 'gethqcharmproductlist'])->name('gethqcharmproductlist');
    Route::get('gethqcharmproduct',[NewCharmBraceletController::class, 'gethqcharmproduct'])->name('gethqcharmproduct');
    Route::post('deletehqcharmproduct',[NewCharmBraceletController::class, 'deletehqcharmproduct'])->name('deletehqcharmproduct');

   

    Route::get('gethqcharmbraceletchainlist',[NewCharmBraceletController::class, 'gethqcharmbraceletchainlist'])->name('gethqcharmbraceletchainlist');
    Route::get('gethqcharmbraceletchain',[NewCharmBraceletController::class, 'gethqcharmbraceletchain'])->name('gethqcharmbraceletchain');
    Route::post('deletehqcharmbraceletchain',[NewCharmBraceletController::class, 'deletehqcharmbraceletchain'])->name('deletehqcharmbraceletchain');
    Route::post('hqchainsave',[NewCharmBraceletController::class, 'hqchainsave'])->name('hqchainsave');


    Route::post('charmshqcategorysave',[NewCharmBraceletController::class, 'charmshqcategorysave'])->name('charmshqcategorysave');
    Route::get('gethqcharmcategory',[NewCharmBraceletController::class, 'gethqcharmcategory'])->name('gethqcharmcategory');
    Route::post('deletehqcharmcategory',[NewCharmBraceletController::class, 'deletehqcharmcategory'])->name('deletehqcharmcategory');



    Route::get('hqchainthumnaillist',[NewCharmBraceletController::class, 'hqchainthumnaillist'])->name('hqchainthumnaillist');
    Route::post('hqcharmthumbnailsave',[NewCharmBraceletController::class, 'hqcharmthumbnailsave'])->name('hqcharmthumbnailsave');
    
    // necklace charms section
    

    Route::get('newcharmnecklacelist',[NewCharmNecklaceController::class, 'newcharmnecklacelist'])->name('newcharmnecklacelist');
    // Route::get('necklacethumnaillist',[NewCharmNecklaceController::class, 'necklacethumnaillist'])->name('necklacethumnaillist');
    Route::get('getcharmnecklacecategory',[NewCharmNecklaceController::class, 'getcharmnecklacecategory'])->name('getcharmnecklacecategory');
    Route::post('charmsnecklacecategorysave',[NewCharmNecklaceController::class, 'charmsnecklacecategorysave'])->name('charmsnecklacecategorysave');
    Route::post('deletecharmnecklacecategory',[NewCharmNecklaceController::class, 'deletecharmnecklacecategory'])->name('deletecharmnecklacecategory');
    
    
    
    Route::get('newcharmnecklaceadd/{id}',[NewCharmNecklaceController::class, 'newcharmnecklaceadd'])->name('newcharmnecklaceadd');
    
    Route::post('charmnecklaceaddsave',[NewCharmNecklaceController::class, 'charmnecklaceaddsave'])->name('charmnecklaceaddsave');
    Route::get('getcharmnecklaceproductlist',[NewCharmNecklaceController::class, 'getcharmnecklaceproductlist'])->name('getcharmnecklaceproductlist');
    Route::get('getcharmnecklaceproduct',[NewCharmNecklaceController::class, 'getcharmnecklaceproduct'])->name('getcharmnecklaceproduct');
    Route::post('deletecharmnecklaceproduct',[NewCharmNecklaceController::class, 'deletecharmnecklaceproduct'])->name('deletecharmnecklaceproduct');
    
    Route::get('newchainnecklacelist',[NewCharmNecklaceController::class, 'newchainnecklacelist'])->name('newchainnecklacelist');
    Route::get('getcharmnecklacechainlist',[NewCharmNecklaceController::class, 'getcharmnecklacechainlist'])->name('getcharmnecklacechainlist');
    Route::get('getcharmnecklacechain',[NewCharmNecklaceController::class, 'getcharmnecklacechain'])->name('getcharmnecklacechain');
    Route::post('deletecharmnecklacechain',[NewCharmNecklaceController::class, 'deletecharmnecklacechain'])->name('deletecharmnecklacechain');
    Route::post(  'chainnecklacesave',[NewCharmNecklaceController::class, 'chainnecklacesave'])->name('chainnecklacesave');

    Route::get('charmneckthumbnaillist',[NewCharmNecklaceController::class, 'charmneckthumbnaillist'])->name('charmneckthumbnaillist');
    Route::post('charmneckthumbnailsave',[NewCharmNecklaceController::class, 'charmneckthumbnailsave'])->name('charmneckthumbnailsave');
    
    // Route::get('newcharmnecklacelist',[NewCharmBraceletController::class, 'newcharmnecklacelist'])->name('newcharmnecklacelist');
    
    // phone charms
    Route::get('phonecharmlist',[PhoneCharmController::class, 'phonecharmlist'])->name('phonecharmlist');
    Route::get('getphonecharmcategory',[PhoneCharmController::class, 'getphonecharmcategory'])->name('getphonecharmcategory');
    Route::post('phonecharmcategorysave',[PhoneCharmController::class, 'phonecharmcategorysave'])->name('phonecharmcategorysave');
    Route::post('deletephonecharmcategory',[PhoneCharmController::class, 'deletephonecharmcategory'])->name('deletephonecharmcategory');
    Route::get('phonecharmsadd/{id}',[PhoneCharmController::class, 'phonecharmsadd'])->name('phonecharmsadd');
    
    


    
    Route::get('phonecharmadd/{id}',[PhoneCharmController::class, 'phonecharmadd'])->name('phonecharmadd');
    
    Route::post('phonecharmaddsave',[PhoneCharmController::class, 'phonecharmaddsave'])->name('phonecharmaddsave');
    Route::get('phonecharmproductlist',[PhoneCharmController::class, 'phonecharmproductlist'])->name('phonecharmproductlist');
    Route::get('getphonecharmproduct',[PhoneCharmController::class, 'getphonecharmproduct'])->name('getphonecharmproduct');
    Route::post('deletephonecharmproduct',[PhoneCharmController::class, 'deletephonecharmproduct'])->name('deletephonecharmproduct');




    

    Route::post('phonealphabetcatgeorysave',[PhoneCharmController::class, 'phonealphabetcatgeorysave'])->name('phonealphabetcatgeorysave');
    Route::get('phonealphabetcategorylist',[PhoneCharmController::class, 'phonealphabetcategorylist'])->name('phonealphabetcategorylist');
    Route::get('getphonealphabetcategory',[PhoneCharmController::class, 'getphonealphabetcategory'])->name('getphonealphabetcategory');
    Route::post('deletephonealphabetcatgeory',[PhoneCharmController::class, 'deletephonealphabetcatgeory'])->name('deletephonealphabetcatgeory');
    


    Route::get('phonealphaaddproduct/{id}',[PhoneCharmController::class, 'phonealphaaddproduct'])->name('phonealphaaddproduct');
    
    Route::post('phonealphabetproductaddsave',[PhoneCharmController::class, 'phonealphabetproductaddsave'])->name('phonealphabetproductaddsave');
    Route::get('getphonealphabetproductlist',[PhoneCharmController::class, 'getphonealphabetproductlist'])->name('getphonealphabetproductlist');
    Route::get('getphonealphabetproductdata',[PhoneCharmController::class, 'getphonealphabetproductdata'])->name('getphonealphabetproductdata');
    Route::post('deletephonealphaproduct',[PhoneCharmController::class, 'deletephonealphaproduct'])->name('deletephonealphaproduct');




    Route::get('threadlist',[PhoneCharmController::class, 'threadlist'])->name('threadlist');
    Route::get('getphonethreadlist',[PhoneCharmController::class, 'getphonethreadlist'])->name('getphonethreadlist');
    Route::post('phonethreadsave',[PhoneCharmController::class, 'phonethreadsave'])->name('phonethreadsave');
    Route::get('getphonethreaddata',[PhoneCharmController::class, 'getphonethreaddata'])->name('getphonethreaddata');
    Route::post('deletephonethread',[PhoneCharmController::class, 'deletephonethread'])->name('deletephonethread');




    // Route::get('getphonecharmcategory',[PhoneCharmController::class, 'getphonecharmcategory'])->name('getphonecharmcategory');
    // Route::post('phonecharmcategorysave',[PhoneCharmController::class, 'phonecharmcategorysave'])->name('phonecharmcategorysave');
    // Route::post('deletephonecharmcategory',[PhoneCharmController::class, 'deletephonecharmcategory'])->name('deletephonecharmcategory');

    // Route::get('charmneckthumbnaillist',[NewCharmNecklaceController::class, 'charmneckthumbnaillist'])->name('charmneckthumbnaillist');
    // Route::post('charmneckthumbnailsave',[NewCharmNecklaceController::class, 'charmneckthumbnailsave'])->name('charmneckthumbnailsave');
    

    // watch charms

    Route::get('watchcharmlist',[WatchCharmController::class, 'watchcharmlist'])->name('watchcharmlist');
    Route::get('getwatchcharmcategory',[WatchCharmController::class, 'getwatchcharmcategory'])->name('getwatchcharmcategory');
    Route::post('watchcharmcategorysave',[WatchCharmController::class, 'watchcharmcategorysave'])->name('watchcharmcategorysave');
    Route::post('deletewatchcharmcategory',[WatchCharmController::class, 'deletewatchcharmcategory'])->name('deletewatchcharmcategory');
    Route::get('watchcharmsadd/{id}',[WatchCharmController::class, 'watchcharmsadd'])->name('watchcharmsadd');
    
    


    
    Route::get('watchcharmadd/{id}',[WatchCharmController::class, 'watchcharmadd'])->name('watchcharmadd');
    

    Route::post('watchcharmaddsave',[WatchCharmController::class, 'watchcharmaddsave'])->name('watchcharmaddsave');
    Route::get('watchcharmproductlist',[WatchCharmController::class, 'watchcharmproductlist'])->name('watchcharmproductlist');
    Route::get('getwatchcharmproduct',[WatchCharmController::class, 'getwatchcharmproduct'])->name('getwatchcharmproduct');
    Route::post('deletewatchcharmproduct',[WatchCharmController::class, 'deletewatchcharmproduct'])->name('deletewatchcharmproduct');




    

    Route::post('watchalphabetcatgeorysave',[WatchCharmController::class, 'watchalphabetcatgeorysave'])->name('watchalphabetcatgeorysave');
    Route::get('watchalphabetcategorylist',[WatchCharmController::class, 'watchalphabetcategorylist'])->name('watchalphabetcategorylist');
    Route::get('getwatchalphabetcategory',[WatchCharmController::class, 'getwatchalphabetcategory'])->name('getwatchalphabetcategory');
    Route::post('deletewatchalphabetcatgeory',[WatchCharmController::class, 'deletewatchalphabetcatgeory'])->name('deletewatchalphabetcatgeory');
    


    Route::get('watchalphaaddproduct/{id}',[WatchCharmController::class, 'watchalphaaddproduct'])->name('watchalphaaddproduct');
    
    Route::post('watchalphabetproductaddsave',[WatchCharmController::class, 'watchalphabetproductaddsave'])->name('watchalphabetproductaddsave');
    Route::get('getwatchalphabetproductlist',[WatchCharmController::class, 'getwatchalphabetproductlist'])->name('getwatchalphabetproductlist');
    Route::get('getwatchalphabetproductdata',[WatchCharmController::class, 'getwatchalphabetproductdata'])->name('getwatchalphabetproductdata');
    Route::post('deletewatchalphaproduct',[WatchCharmController::class, 'deletewatchalphaproduct'])->name('deletewatchalphaproduct');




    // Route::get('charmchainlist',[WatchCharmController::class, 'charmchainlist'])->name('threadlist');
    // Route::get('getphonethreadlist',[WatchCharmController::class, 'getphonethreadlist'])->name('getphonethreadlist');
    // Route::post('phonethreadsave',[WatchCharmController::class, 'phonethreadsave'])->name('phonethreadsave');
    // Route::get('getphonethreaddata',[WatchCharmController::class, 'getphonethreaddata'])->name('getphonethreaddata');
    // Route::post('deletephonethread',[WatchCharmController::class, 'deletephonethread'])->name('deletephonethread');

    Route::get('watchchainlist',[WatchCharmController::class, 'watchchainlist'])->name('watchchainlist');
    

    Route::post('watchchainsave',[WatchCharmController::class, 'watchchainsave'])->name('watchchainsave');
    Route::get('getwatchchainlist',[WatchCharmController::class, 'getwatchchainlist'])->name('getwatchchainlist');
    Route::get('getwatchchain',[WatchCharmController::class, 'getwatchchain'])->name('getwatchchain');
    Route::post('deletewatchchain',[WatchCharmController::class, 'deletewatchchain'])->name('deletewatchchain');
    

    // beaded bracelet

    
    Route::get('beadedbraceletlist',[BeadedBraceletController::class, 'beadedbraceletlist'])->name('beadedbraceletlist');
    Route::get('getbeadedbraceletcategory',[BeadedBraceletController::class, 'getbeadedbraceletcategory'])->name('getbeadedbraceletcategory');
    Route::post('beadedbraceletcategorysave',[BeadedBraceletController::class, 'beadedbraceletcategorysave'])->name('beadedbraceletcategorysave');
    Route::post('deletebeadedbraceletcategory',[BeadedBraceletController::class, 'deletebeadedbraceletcategory'])->name('deletebeadedbraceletcategory');
    Route::get('beadedbraceletsadd/{id}',[BeadedBraceletController::class, 'beadedbraceletsadd'])->name('beadedbraceletsadd');
    
    


    
    Route::get('beadedbraceletadd/{id}',[BeadedBraceletController::class, 'beadedbraceletadd'])->name('beadedbraceletadd');
    

    Route::post('beadedbraceletaddsave',[BeadedBraceletController::class, 'beadedbraceletaddsave'])->name('beadedbraceletaddsave');
    Route::get('beadedbraceletproductlist',[BeadedBraceletController::class, 'beadedbraceletproductlist'])->name('beadedbraceletproductlist');
    Route::get('getbeadedbraceletproduct',[BeadedBraceletController::class, 'getbeadedbraceletproduct'])->name('getbeadedbraceletproduct');
    Route::post('deletebeadedbraceletproduct',[BeadedBraceletController::class, 'deletebeadedbraceletproduct'])->name('deletebeadedbraceletproduct');




    

    Route::post('beadedalphabetcatgeorysave',[BeadedBraceletController::class, 'beadedalphabetcatgeorysave'])->name('beadedalphabetcatgeorysave');
    Route::get('beadedalphabetcategorylist',[BeadedBraceletController::class, 'beadedalphabetcategorylist'])->name('beadedalphabetcategorylist');
    Route::get('getbeadedalphabetcategory',[BeadedBraceletController::class, 'getbeadedalphabetcategory'])->name('getbeadedalphabetcategory');
    Route::post('deletebeadedalphabetcatgeory',[BeadedBraceletController::class, 'deletebeadedalphabetcatgeory'])->name('deletebeadedalphabetcatgeory');
    


    Route::get('beadedalphaaddproduct/{id}',[BeadedBraceletController::class, 'beadedalphaaddproduct'])->name('beadedalphaaddproduct');
    
    Route::post('beadedalphabetproductaddsave',[BeadedBraceletController::class, 'beadedalphabetproductaddsave'])->name('beadedalphabetproductaddsave');
    Route::get('getbeadedalphabetproductlist',[BeadedBraceletController::class, 'getbeadedalphabetproductlist'])->name('getbeadedalphabetproductlist');
    Route::get('getbeadedalphabetproductdata',[BeadedBraceletController::class, 'getbeadedalphabetproductdata'])->name('getbeadedalphabetproductdata');
    Route::post('deletebeadedalphaproduct',[BeadedBraceletController::class, 'deletebeadedalphaproduct'])->name('deletebeadedalphaproduct');

    Route::get('beadedthumbnaillist',[CharmController::class, 'beadedthumbnaillist'])->name('beadedthumbnaillist');

    Route::post('beadedthumbnailsave',[CharmController::class, 'beadedthumbnailsave'])->name('beadedthumbnailsave');





    Route::get('categorylist',[CategoryController::class, 'index'])->name('categorylist');
    Route::post('addcategory',[CategoryController::class, 'save'])->name('addcategory');
    Route::post('reorder', [CategoryController::class, 'reorder'])->name('reorder');
    Route::post('store', [CategoryController::class, 'store'])->name('store');
    Route::post('reorder', [CategoryController::class, 'reorder'])->name('reorder');
    Route::post('deletecategories', [CategoryController::class, 'deletecategories'])->name('deletecategories');
    Route::post('categoryfetchedit',[CategoryController::class, 'categoryfetchedit'])->name('categoryfetchedit');
    
    
    Route::post('getsubcategory',[CategoryController::class, 'getsubcategory'])->name('getsubcategory');

    
    Route::get('userlist',[UserController::class, 'index'])->name('userlist');
    Route::post('userstatuschange',[UserController::class, 'userstatuschange'])->name('userstatuschange');
    Route::post('deleteuser',[UserController::class, 'destroy'])->name('deleteuser');
    
    Route::get('getData',[UserController::class, 'getData'])->name('getData');
    
    
    Route::get('giftboxlist',[GiftController::class, 'index'])->name('giftboxlist');
    Route::get('giftboxadd',[GiftController::class, 'add'])->name('giftboxadd');
    Route::get('giftboxedit/{id}',[GiftController::class, 'edit']);
    Route::get('giftboxlistdata',[GiftController::class, 'getdata'])->name('giftboxlistdata');
    Route::post('giftboxsave',[GiftController::class, 'save'])->name('giftboxsave');
    Route::post('statuschange',[GiftController::class, 'statuschange'])->name('statuschange');
    Route::post('deletegiftbox',[GiftController::class, 'destroy'])->name('deletegiftbox');
    
    Route::get('getdiscountlist',[DiscountController::class, 'index'])->name('getdiscountlist');
    Route::get('getdiscountdata',[DiscountController::class, 'getData'])->name('getdiscountdata');
    Route::get('discountadd',[DiscountController::class, 'add'])->name('discountadd');
    Route::get('discountedit/{id}',[DiscountController::class, 'edit']);
    Route::post('discountsave',[DiscountController::class, 'discountsave'])->name('discountsave');
    Route::post('deletediscount',[DiscountController::class, 'destroy'])->name('deletediscount');


 //product details regalue polish popup

   
    Route::get('getorderslist',[OrderController::class, 'index'])->name('getorderslist');
    Route::get('getordersdata',[OrderController::class, 'getData'])->name('getordersdata');
    Route::get('ordersadd',[OrderController::class, 'add'])->name('ordersadd');
    Route::get('ordersedit/{id}',[OrderController::class, 'edit']);
    Route::post('orderssave',[OrderController::class, 'discountsave'])->name('orderssave');
    Route::post('orderstatuschanged',[OrderController::class, 'orderstatuschanged'])->name('orderstatuschanged');
    
    Route::post('viewadminorderproductdata',[OrderController::class, 'viewadminorderproductdata'])->name('viewadminorderproductdata');
    
    
    Route::get('cancelledorder/{order_id}',[OrderController::class, 'cancelledorder'])->name('cancelledorder');



});