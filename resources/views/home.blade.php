@extends('master')
@section('title','Cradial')
@section('descriptionmeta','Through Cradial, we continues to blend quality with creativity, designing jewelry that resonates with individuality and style...')

@section('content')



<section class="categorysec">
       


        <div class="catgeoryowl owl-carousel owl-theme">

                @if (!empty($categories))
                @foreach ($categories as $cat)
        
                    <div class="item">
                        <a href="{{ route('subcategory', ['cat_slug' => $cat->slug], ['sub_cat' => $subCat->slug ?? null]) }}" class="caticon">

                            <!-- <img src="{{ asset('userassets/images/category/necklaceicon.png') }}" > -->

                            <img src="{{ asset('storage/app/public/') }}/{{$cat->cat_image}}" class="img-fluid" >
                            <span>{{$cat->category_name}}</span>
                        </a>
                    </div>
                    
                    @endforeach
                @endif

        </div>



    </section>

    @if(!empty($homedata->home_slides))
    <section class="bannersec">

    <div class="bannerslider owl-carousel owl-theme">
                @php
                    $slides = json_decode($homedata->home_slides, true) ?? [];
                @endphp

                
                @for ($i = 1; $i <= 4; $i++)
                <div class="item">
                    <a href="{{  $slides["slideslink{$i}"] }}">

                        <img src="{{ asset('storage/app/public/' . $slides["slides{$i}"]) }}" class="img-fluid bannerimg"/>
                    </a>
                </div>
                @endfor

            
    </div>
    </section>
    @endif


    <section class="necklacesec neckowlsec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="sectiontitlediv">
                        <h2 class="sectiontitle">Stainless Steel Necklaces</h2>
                        <a href="{{ route('subcategory', ['cat_slug' => 'necklace']) }}?subcat_slug=stainless-steel"><span>Shop Necklaces</span></a>
                       
                    </div>
                </div>
            </div>


            <div class="stainnecklaceowl necklaceowl commonowl owl-carousel owl-theme">


            <div class="item">
                    <div class="neckimg">
                       
                       
                        <a href="{{ route('new-charm-necklace') }}">  
                            <img src="{{ asset('userassets/images/charmnecklace.gif') }}" alt="Necklace">
                        </a>
                    </div>
                    <div class="neckicon">
                        <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="Bracelet Icon">
                    </div>
                    <div class="neckdescription">
                        <div class="necklacename">Charm Necklace</div>
                        <div class="necklacedesc">Customised</div>
                        <div class="necklaceprice">
                            Rs.399 - <span class="linethrough">Rs. 999</span>
                        </div>
                    </div>
                </div>



                @if(!empty($ssneck))
                @foreach($ssneck as $product)
                @php
                    $productimage = json_decode($product->thumbnail, true)[0] ?? '';
                    $wishlistData = getwhishlistdata($product->id); // Fetch wishlist data for this product
                    
                    print_r($wishlistData);
                    
                @endphp
            
                <div class="item">
                    <div class="neckimg">
                        
            
                        @if($wishlistData !== null && isset($wishlistData->product_id) && $wishlistData->product_id == $product->id && $wishlistData->wishtype==1)
                            <a href="{{ route('removewishlist', ['wishlist_id' => $wishlistData->id,'type'=>1]) }}" class="btn-hearticon">
                                
                                <img src="{{ asset('userassets/images/wishlistadded.webp') }}" alt="Heart Icon">
                            </a>
                            @else
                            <a href="{{ route('addwishlist', ['product_id' => $product->id,'type'=>1]) }}" class="btn-hearticon">
                                
                                <img src="{{ asset('userassets/images/wishlist.webp') }}" alt="Heart Icon">
                            </a>
                        @endif
                        <a href="{{ route('detail', ['slug' => $product->slug]) }}">
                            <img src="{{ asset('storage/app/public/uploads/products/'.$productimage) }}" alt="Necklace">
                        </a>
                    </div>
                    <div class="neckicon">
                        <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="Bracelet Icon">
                    </div>
                    <div class="neckdescription">
                        <div class="necklacename">{{ $product->title }}</div>
                        <div class="necklacedesc">{{ $product->subtitle }}</div>
                        <div class="necklaceprice">
                            Rs.{{ $product->price }} - <span class="linethrough">Rs.{{ $product->mrp }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
            
            


                    <div class="item">
                        <a href="{{ route('subcategory', ['cat_slug' => 'necklace']) }}?subcat_slug=stainless-steel" class="circle-button">
                            <!-- See <br> More -->

                            <img src="{{ asset('userassets/images/see_more.png') }}" alt="See More">
                        </a>
                        
                    </div>

        
                @endif


                
            

        
        </div>
    </section>


    @if(!empty($homedata->necklace_varient_icons))
    <section class="charmspendantsec">
        <div class="d-flex justify-content-center">

        @php    
                    $neckvaricons = json_decode($homedata->necklace_varient_icons, true) ?? [];
                @endphp

                
                @for ($i = 1; $i <= 4; $i++)
               

                <a href="{{ $neckvaricons["nvilink{$i}"] }}" class="cbox">
                    
                        <img src="{{ asset('storage/app/public/' . $neckvaricons["nvimage{$i}"]) }}" class="img-fluid" alt="Charm Icon">
                        <span>{{ $neckvaricons["nvipname{$i}"] }}</span>
                    
                </a>
        
                
                @endfor

            
        </div>
    </section>
    @endif

    <!-- Gift box -->
    <section class="necklacesec giftboxsec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="sectiontitlediv">
                        <h2 class="sectiontitle">Gift Box</h2>
                        <a href="{{ route('subcategory',['cat_slug'=>"giftbox"]) }}"><span>Shop Gift Box</span></a>
                    </div>
                </div>
            </div>


            <div class="giftboxowl necklaceowl commonowl owl-carousel owl-theme">


                @if(!empty($giftbox))
                    @foreach ($giftbox as $gift)

                    @php
                    $wishlistData = getwhishlistdata($gift->id);
                    @endphp
                        <div class="item">
                            
                            <div class="neckimg">
                                @if($wishlistData !== null && isset($wishlistData->product_id) && $wishlistData->product_id == $gift->id && $wishlistData->wishtype==2)
                            <a href="{{ route('removewishlist', ['wishlist_id'=>getwhishlistdata($gift->id)->id,'type'=>2]) }}" class="btn-hearticon ">
                            <img src="{{ asset('userassets/images/wishlistadded.webp') }}" alt="Heart Icon">
                            </a>
                            @else
                            <a href="{{ route('addwishlist', ['product_id'=>$gift->id,'type'=>2]) }}" class="btn-hearticon">
                            <img src="{{ asset('userassets/images/wishlist.webp') }}" alt="Heart Icon">
                            </a>
                            @endif
                            <a href="{{ route('giftdetail', ['slug' => $gift->slug]) }}">
                                <img src="{{ asset('storage/app/public/uploads/giftbox/') }}/{{$gift->thumbnail}}" class="img-fluid" >
                            </a>
                                </div>
                                <div class="neckicon">
                                    <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="Bracelet Icon">
                                </div>
                                <div class="neckdescription">
                                    <div class="necklacename">{{$gift->giftbox_title}}</div>
                                    <div class="necklacedesc">{{$gift->giftbox_subtitle}}</div>
                                    <div class="necklaceprice">Rs.{{$gift->final_price}} - <span class=linethrough>Rs.{{$gift->mrp}} </div>
                                </div>
                                
                            </a>
                        </div>
                    @endforeach


                    <div class="item">
                        <a href="{{ route('subcategory', ['cat_slug' => 'giftbox']) }}" class="circle-button">
                            <!-- See <br> More -->
                            <img src="{{ asset('userassets/images/see_more.png') }}" alt="See More">
                        </a>
                        
                    </div>

                @endif
                
             
            </div>

        
        </div>
    </section>
    

    @if(!empty($homedata->hd_charms_braclet_banner))
    <section class="bannersec mt-5">
      
        <a href="{{route('watch-charm')}}">
    <img src="{{ asset('storage/app/public/'.$homedata->hd_charms_braclet_banner) }}" class="img-fluid bannerimg"/>
        </a>
         
  </section>
  @endif


  @if(!empty($homedata->shop_via_insta_banner))
  <section class="newdesignsec mt-5">
    <div class="row g-3 justify-content-center mx-0">
        @php    
            $shop_via_insta_banner = json_decode($homedata->shop_via_insta_banner, true) ?? [];
        @endphp

        @for ($i = 1; $i <= 4; $i++)
            @php
                switch ($i) {
                    case 1:
                        $link = route('subcategory', ['cat_slug' => 'necklace']) . '?subcat_slug=alphabet-necklace';
                        break;
                    case 2:
                        $link = route('phone-charms');
                        break;
                    case 3:
                        $link = route('subcategory', ['cat_slug' => 'bracelet']) . '?subcat_slug=adjustable-bracelet';
                        break;
                    case 4:
                        $link = route('subcategory', ['cat_slug' => 'accessories']) . '?subcat_slug=phone-charm';;
                        break;
                    default:
                        $link = '#';
                }

                $image = $shop_via_insta_banner["svib{$i}"] ?? '';
            @endphp

            <div class="col-md-3 col-6">
                <div class="newdesignbox">
                    <a href="{{ $link }}" class="cbox">
                        <img src="{{ asset('storage/app/public/' . $image) }}" class="img-fluid" alt="Banner Image {{ $i }}" />
                    </a>
                </div>
            </div>
        @endfor
    </div>
</section>

  @endif



    @if(!empty($homedata->beaded_braclet_banner))
    <section class="bannersec mt-5">
        <a href="{{ route('subcategory', ['cat_slug' => 'bracelet', 'subcat_slug' => 'beaded-bracelet']) }}">

        <img src="{{ asset('storage/app/public/'.$homedata->beaded_braclet_banner) }}" class="img-fluid bannerimg"/>
        </a>
    </section>
    @endif


    @if(!empty($bracelet) && count($bracelet) > 0)
  <section class="necklacesec steelbraceletsec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="sectiontitlediv">
                        <h2 class="sectiontitle">Stainless Steel Bracelets</h2>
                        <a href="{{ route('subcategory',['cat_slug'=>"bracelet"]) }}?subcat_slug=stainless-steel-bracelets"> <span>Shop Bracelet</span> </a>
                    </div>
                </div>
            </div>


              
          

            <div class="steelbraceletowl necklaceowl commonowl owl-carousel owl-theme">

                    @foreach ($bracelet as $brac)

                    @php
                     $productimage = json_decode($brac->thumbnail, true)[0] ?? '';
                     $wishlistData = getwhishlistdata($brac->id);
                    @endphp
                    
                    <div class="item">
                        <div class="neckimg">
                            @if($wishlistData !== null && isset($wishlistData->product_id) && $wishlistData->product_id == $brac->id && $wishlistData->wishtype==1)
                            <a href="{{ route('removewishlist', ['wishlist_id'=>getwhishlistdata($brac->id)->id,'type'=>1]) }}" class="btn-hearticon ">
                                <img src="{{ asset('userassets/images/wishlistadded.webp') }}" alt="Heart Icon">
                            </a>
                            @else
                            <a href="{{ route('addwishlist', ['product_id'=>$brac->id,'type'=>1]) }}" class="btn-hearticon">
                            <img src="{{ asset('userassets/images/wishlist.webp') }}" alt="Heart Icon">
                            </a>
                            @endif
                            <a href="{{ route('detail', ['slug' => $brac->slug]) }}"> <img src="{{ asset('storage/app/public/uploads/products/'.$productimage) }}" alt="Necklace 1"></a>
                        </div>
                        <div class="neckicon">
                            <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="Bracelet Icon">
                        </div>
                        <div class="neckdescription">
                            <div class="necklacename">{{$brac->title}}</div>
                            <div class="necklacedesc">{{$brac->subtitle}}</div>
                            <div class="necklaceprice">Rs.{{$brac->price}} - <span class=linethrough>Rs.{{$brac->mrp}} </div>
                        </div>
                    </div>

                    @endforeach


                    <div class="item">
                        <a href="{{ route('subcategory', ['cat_slug' => 'bracelet']) }}?subcat_slug=stainless-steel-bracelets" class="circle-button">
                            <!-- See More -->
                            <img src="{{ asset('userassets/images/see_more.png') }}" alt="See More">
                        </a>
                        
                    </div>
                    

                    
                    
                    
                </div>
                
                
            
           

        
        </div>
    </section>
    @endif

    @if(!empty($homedata->four_way_banner))
    <section class="categoryimagesec mt-5">
        <div class="container-fluid">
            <div class="row">

                @php    
                    $fourwaybanner = json_decode($homedata->four_way_banner, true) ?? [];
                @endphp

                
                @for ($i = 1; $i <= 4; $i++)

                @php
                $variable = "";
                switch ($i) {
                    case 1:
                        $variable = "necklace";
                        break;
                    case 2:
                        $variable = "ring";
                        break;
                    case 3:
                        $variable = "bracelet";
                        break;
                    case 4:
                        $variable = "earrings";
                        break;
                    default:
                        $variable = "";
                        break;
                }
                @endphp
            



                <div class="col-md-3 col-6">
                   <a href="{{ route('subcategory', ['cat_slug'=>$variable]) }}">
                    <div class="categoryimagebox">
                        <img src="{{ asset('storage/app/public/'.$fourwaybanner["fwb{$i}"]) }}" class="bannerimg"/>
                        <!-- <span>Alphabet jewellery</span> -->
                    </div>
                    </a>
                </div>

                @endfor

            </div>
        </div>
    </section>
    @endif


    @if(!empty($rings) && count($rings) > 0)
    <section class="necklacesec ringssec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="sectiontitlediv">
                        <h2 class="sectiontitle">Rings</h2>
                        <a href="{{ route('subcategory',['cat_slug'=>"ring"]) }}"><span>Shop Rings</span></a>
                    </div>
                </div>
            </div>


          
            <div class="ringsowl necklaceowl commonowl owl-carousel owl-theme">

                    @foreach($rings as $ring)

                    @php
                        $productimage = json_decode($ring->thumbnail, true)[0] ?? '';
                        $wishlistData = getwhishlistdata($ring->id);
                    @endphp
                    
                    <div class="item">
                        <div class="neckimg">
                            @if($wishlistData !== null && isset($wishlistData->product_id) && $wishlistData->product_id == $ring->id && $wishlistData->wishtype==1)
                                <a href="{{ route('removewishlist', ['wishlist_id'=>getwhishlistdata($ring->id)->id,'type'=>1]) }}" class="btn-hearticon">
                                    <img src="{{ asset('userassets/images/wishlistadded.webp') }}" alt="Heart Icon">
                                </a>
                            @else
                                <a href="{{ route('addwishlist', ['product_id'=>$ring->id,'type'=>1]) }}" class="btn-hearticon">
                                    <img src="{{ asset('userassets/images/wishlist.webp') }}" alt="Heart Icon">
                                </a>
                            @endif
                            <a href="{{ route('detail', ['slug' => $ring->slug]) }}"><img src="{{ asset('storage/app/public/uploads/products/'.$productimage) }}" alt="Necklace 1"></a>
                        </div>
                        <div class="neckicon">
                            <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="Bracelet Icon">
                        </div>
                        <div class="neckdescription">
                            <div class="necklacename">{{$ring->title}}</div>
                            <div class="necklacedesc">{{$ring->subtitle}}</div>
                            <div class="necklaceprice">Rs.{{$ring->price}} - <span class=linethrough>Rs.{{$ring->mrp}} </div>
                        </div>
                    </div>

                    @endforeach
             
                    <div class="item">
                        <a href="{{ route('subcategory', ['cat_slug' => 'ring']) }}" class="circle-button">
                            <!-- See More -->
                            <img src="{{ asset('userassets/images/see_more.png') }}" alt="See More">
                        </a>
                        
                    </div>
        
                    
                </div>
                
                
            </div>
        </section>
        @endif


    @if(!empty($homedata->ending_banner))
    <section class="bannersec mt-5">
      
        <a href="{{route('aboutus')}}">
      <img src="{{ asset('storage/app/public/'.$homedata->ending_banner) }}" class="img-fluid bannerimg"/>
        </a>
  </section>
  @endif



  @if(!empty($steelearning) && count($steelearning) > 0)
    <section class="necklacesec steelearringsec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="sectiontitlediv">
                        <h2 class="sectiontitle">Stainless Steel Earrings</h2>
                        <a href="{{ route('subcategory', ['cat_slug' => 'earrings']) }}?subcat_slug=stainless-steel-earrings">  <span>Shop Stainless Steel Earrings</span> </a>
                    </div>
                </div>
            </div>


           
            <div class="steelearringowl necklaceowl commonowl  owl-carousel owl-theme">

                    @foreach ($steelearning as $product)

                    @php
                        $productimage = json_decode($product->thumbnail, true)[0] ?? '';
                        $wishlistData = getwhishlistdata($product->id);
                    @endphp
                    
                    <div class="item">
                        <div class="neckimg">
                            @if($wishlistData !== null && isset($wishlistData->product_id) && $wishlistData->product_id == $product->id && $wishlistData->wishtype==1)
                            <a href="{{ route('removewishlist', ['wishlist_id'=>getwhishlistdata($product->id)->id,'type'=>1]) }}" class="btn-hearticon ">
                                <img src="{{ asset('userassets/images/wishlistadded.webp') }}" alt="Heart Icon">
                            </a>
                            @else
                            <a href="{{ route('addwishlist', ['product_id'=>$product->id,'type'=>1]) }}" class="btn-hearticon">
                                <img src="{{ asset('userassets/images/wishlist.webp') }}" alt="Heart Icon">
                            </a>
                            @endif
                            <a href="{{ route('detail', ['slug' => $product->slug]) }}"><img src="{{ asset('storage/app/public/uploads/products/'.$productimage) }}" alt="Necklace 1"></a>
                        </div>
                        <div class="neckicon">
                            <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="Bracelet Icon">
                        </div>
                        <div class="neckdescription">
                            <div class="necklacename">{{$product->title}}</div>
                            <div class="necklacedesc">{{$product->subtitle}}</div>
                            <div class="necklaceprice">Rs.{{$product->price}} - <span class=linethrough>Rs.{{$product->mrp}} </div>
                        </div>
                    </div>

                    @endforeach
       
                    <div class="item">
                        <a href="{{ route('subcategory', ['cat_slug' => 'earrings']) }}?subcat_slug=stainless-steel-earrings" class="circle-button">
                            <!-- See More -->
                            <img src="{{ asset('userassets/images/see_more.png') }}" alt="See More">
                        </a>
                        
                    </div>
             
                    
                </div>
             

        
        </div>
    </section>
    @endif


  
  @if(!empty($charmnecklace) && count($charmnecklace) > 0)
  <section class="necklacesec charmnecksec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="sectiontitlediv">
                        <h2 class="sectiontitle">Charm Necklace</h2>
                        <a href="{{ route('subcategory',['cat_slug'=>"necklace"]) }}?subcat_slug=charm-necklace"><span>Shop Charm Necklace</span></a>
                    </div>
                </div>
            </div>


            <div class="charmneckowl necklaceowl commonowl owl-carousel owl-theme">

                    @foreach ($charmnecklace as $product)

                    @php
                     $productimage = json_decode($product->thumbnail, true)[0] ?? '';
                     $wishlistData = getwhishlistdata($product->id);
                    @endphp
                    
                    <div class="item">
                        <div class="neckimg">
                            @if($wishlistData !== null && isset($wishlistData->product_id) && $wishlistData->product_id == $product->id && $wishlistData->wishtype==1)
                            <a href="{{ route('removewishlist', ['wishlist_id'=>getwhishlistdata($product->id)->id,'type'=>1]) }}" class="btn-hearticon">
                                <img src="{{ asset('userassets/images/wishlistadded.webp') }}" alt="Heart Icon">
                            </a>
                            @else
                            <a href="{{ route('addwishlist', ['product_id'=>$product->id,'type'=>1]) }}" class="btn-hearticon">
                                <img src="{{ asset('userassets/images/wishlist.webp') }}" alt="Heart Icon">
                            </a>
                            @endif
                            <a href="{{ route('detail', ['slug' => $product->slug]) }}"><img src="{{ asset('storage/app/public/uploads/products/'.$productimage) }}" alt="Necklace 1"></a>
                        </div>
                        <div class="neckicon">
                            <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="Bracelet Icon">
                        </div>
                        <div class="neckdescription">
                            <div class="necklacename">{{$product->title}}</div>
                            <div class="necklacedesc">{{$product->subtitle}}</div>
                            <div class="necklaceprice">Rs.{{$product->price}} - <span class=linethrough>Rs.{{$product->mrp}} </div>
                        </div>
                    </div>

                    @endforeach
                    @if(!empty($charmnecklace))
                    <div class="item">
                        <a href="{{ route('subcategory', ['cat_slug' => 'necklace']) }}??subcat_slug=charm-necklace" class="circle-button">
                            <!-- See More -->
                            <img src="{{ asset('userassets/images/see_more.png') }}" alt="See More">
                             
                        </a>
                        
                    </div>
                    @endif
                    
                </div>
               

        
        </div>
    </section>
    
    @endif

    @if(!empty($charmearning) && count($charmearning) > 0)
    <section class="necklacesec charmearringsec">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="sectiontitlediv">
                        <h2 class="sectiontitle">Charm Earrings</h2>
                        <a href="{{ route('subcategory', ['cat_slug' => 'earrings']) }}?subcat_slug=charm-earrings">  <span>Shop Charm Earrings</span> </a>
                    </div>
                </div>
            </div>


           
            <div class="charmearringowl necklaceowl commonowl owl-carousel owl-theme">

                    @foreach ($charmearning as $product)

                    @php
                    $productimage = json_decode($product->thumbnail, true)[0] ?? '';
                    $wishlistData = getwhishlistdata($product->id);
                    @endphp
                    
                    <div class="item">
                        <div class="neckimg">
                            @if($wishlistData !== null && isset($wishlistData->product_id) && $wishlistData->product_id == $product->id && $wishlistData->wishtype==1)
                            <a href="{{ route('removewishlist', ['wishlist_id'=>getwhishlistdata($product->id)->id,'type'=>1]) }}" class="btn-hearticon ">
                                <img src="{{ asset('userassets/images/wishlistadded.webp') }}" alt="Heart Icon">
                            </a>
                            @else
                            <a href="{{ route('addwishlist', ['product_id'=>$product->id,'type'=>1]) }}" class="btn-hearticon">
                                <img src="{{ asset('userassets/images/wishlist.webp') }}" alt="Heart Icon">
                            </a>
                            @endif
                            <a href="{{ route('detail', ['slug' => $product->slug]) }}"><img src="{{ asset('storage/app/public/uploads/products/'.$productimage) }}" alt="Necklace 1"></a>
                        </div>
                        <div class="neckicon">
                            <img src="{{ asset('userassets/images/bracelet_icon.png') }}" alt="Bracelet Icon">
                        </div>
                        <div class="neckdescription">
                            <div class="necklacename">{{$product->title}}</div>
                            <div class="necklacedesc">{{$product->subtitle}}</div>
                            <div class="necklaceprice">Rs.{{$product->price}} - <span class=linethrough>Rs.{{$product->mrp}} </div>
                        </div>
                    </div>

                    @endforeach
       
                    <div class="item">
                        <a href="{{ route('subcategory', ['cat_slug' => 'earrings']) }}?subcat_slug=charm-earrings" class="circle-button">
                            <!-- See More -->
                            <img src="{{ asset('userassets/images/see_more.png') }}" alt="See More">
                        </a>
                        
                    </div>
             
                    
                </div>
             

        
        </div>
    </section>
    @endif

  @endsection