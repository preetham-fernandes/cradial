@extends('master')
@section('title', 'Category')

@section('customstyle')

<style>
      /* Set the offcanvas to be on the right for large screens (offcanvas-end) */
  @media (min-width: 992px) {
    .offcanvas-responsive {
      position: absolute !important;
      right: 0;
      left: auto;
    }
  }

  /* Default behavior for smaller screens (offcanvas-start) */
  @media (max-width: 991px) {
    .offcanvas-responsive {
      position: absolute !important;
      left: 0;
      right: auto;
    }
  }
  .btn-loadmore{
      background: #000;
      color: #fff;
      font-family: 'Calibri bold';
      font-weight:bold;
  }
  .btn-loadmore:hover{
      background: #000;
      color: #fff;
  }
</style>
@endsection
@section('content')

<section class="category-section">
    <div class="container">
        <div class="category-section-heading mt-3 mb-3">
            
            @if($slug=="giftbox")
            <!-- <div class="text-center cat-heading">
                <h4>Customise Gift Boxes Gif</h4>
            </div> -->
            @endif
            
            @if(!empty($subcategories))
            <img src="{{ asset('userassets/images/design.png') }}" alt="">
            
            <h2>SHOP BY SUB CATEGORY</h2>

           
          
            <div class="col-sm-12 col-lg-12 col-12">
                <div class="necklace-cat owl-carousel owl-theme">

                @foreach ($subcategories as $subcategory)


                

                    <div class="item">
                        @if($subcategory->slug=="charm-bracelet")
                            <a href="{{ route('customise-bracelet') }}">
                        @else
                            <a href="{{ route('subcategory', ['cat_slug' => $slug, 'subcat_slug' => $subcategory->slug ?? '']) }}">
                        @endif
                        <div>
                        <img src="{{ asset('storage/app/public/') }}/{{$subcategory->cat_image}}" class="img-fluid" >
                        <p class="mt-2">{{ $subcategory->category_name}}</p>
                        </div>
                        </a>
                    </div>
                @endforeach

                </div>
            </div>
            @endif
        </div>


        @if($slug!="giftbox")
        
        <div class="text-center mt-3">
            <button class="m-3 filterSort" data-bs-toggle="offcanvas"
                data-bs-target="#filterSortOffcanvas">
                <i class="fa-solid fa-sliders"></i> Filter/Sort
            </button>
        </div>
        @endif





        <div class="product-section">
            <input type="hidden" id="category-slug" value="{{ $slug }}">
            <input type="hidden" id="subcategory-slug" value="{{ request('subcat_slug') }}">


            <!-- Product List -->
            <div class="row" id="product-list">
                
                

                @if ($datatype=="giftbox")

                    @include('giftboxproductlist')
                @else
                    @include('productlist')
                @endif
                
            
            </div>

            
            
               @if($products->hasMorePages())
        <button id="load-more" class="btn btn-loadmore w-100 mt-3" data-page="2">Load More</button>
    @else
        <button id="load-more" class="btn btn-loadmore w-100 mt-3" data-page="2" style="display: none;">Load More</button>
    @endif

        </div>

    </div>
</section>


<div class="offcanvas  offcanvas-start" tabindex="-1" id="filterSortOffcanvas">
    <div class="offcanvas-header filter-haeder">
        <h5 class="offcanvas-title">FILTER</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body filter-body">
        <div class="accordion accordion-flush" id="accordionfilter">
            <div class="accordion-item">
                <h2 class="accordion-header filtersortdropdown" id="colort-filter">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#filter-detailcollapseOne" aria-expanded="true"
                        aria-controls="filter-detailcollapseOne">
                        <h6>Colour</h6>
                    </button>
                </h2>
                <div id="filter-detailcollapseOne" class="accordion-collapse collapse show"
                    aria-labelledby="colort-filter" data-bs-parent="#accordionfilter">
                    <div class="accordion-body">

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="color[]" id="gold" value="1">
                            <label class="form-check-label" for="gold">Gold </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="color[]" id="roseGold" value="2">
                            <label class="form-check-label" for="roseGold">Rose Gold </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="color[]" id="silver" value="3">
                            <label class="form-check-label" for="silver">Silver </label>
                        </div>
                        
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="color[]" id="blackMetal" value="4">
                            <label class="form-check-label" for="blackMetal">Black Metal </label>
                        </div>
                        
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="color[]" id="copper" value="5">
                            <label class="form-check-label" for="copper">Copper </label>
                        </div>
                        
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="color[]" id="Oxidised" value="6">
                            <label class="form-check-label" for="Oxidised">Oxidised </label>
                        </div>
                        
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="color[]" id="Multicolor" value="7">
                            <label class="form-check-label" for="Multicolor">Multicolor </label>
                        </div>
                

                    </div>

                </div>
            </div>

            @if(!empty($subcategories))
            <div class="accordion-item">
                <h2 cl="accordion-header filtersortdropdown" id="flush-headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#filter-detailcollapseTwo" aria-expanded="false"
                        aria-controls="filter-detailcollapseTwo">
                        Sub Categories
                    </button>
                </h2>
                <div id="filter-detailcollapseTwo" class="accordion-collapse collapse"
                    aria-labelledby="flush-headingTwo" data-bs-parent="#accordionfilter">
                    <div class="accordion-body">

                        
                  

                            @foreach($subcategories as $subcat)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="metal[]" id="m{{$subcat->id}}" value="{{$subcat->id}}">
                                    <label class="form-check-label" for="m{{$subcat->id}}">{{$subcat->category_name}}</label>
                                </div>
                            @endforeach
                     
                      

                   
                    </div>
                </div>
            </div>

            @endif
            <div class="accordion-item">
                <h2 class="accordion-header filtersortdropdown" id="flush-headingthree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#filter-detailcollapsethree" aria-expanded="false"
                        aria-controls="filter-detailcollapsethree">
                        Sort (Price)
                    </button>
                </h2>
                <div id="filter-detailcollapsethree" class="accordion-collapse collapse"
                    aria-labelledby="flush-headingthree" data-bs-parent="#accordionfilter">
                    <div class="accordion-body">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="price[]" id="Lowest-to-Highest" value="low">
                            <label class="form-check-label" for="Lowest-to-Highest">Lowest to Highest</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="price[]" id="Highest-to-Lowest" value="high">
                            <label class="form-check-label" for="Highest-to-Lowest">Highest to Lowest</label>
                        </div>

                        
                    </div>
                </div>
            </div>

        </div>

        <div class="d-flex justify-content-around">
        <!-- Save and Done Buttons -->
        <button class="btn btn-light w-100 mt-2 filterdone resetfilterbtn" id="reset-button" data-bs-dismiss="offcanvas">RESET</button>
        <!-- Save and Done Buttons -->
        <button class="btn btn-light w-100 mt-2 filterdone giftboxbtn" id="filter-button" data-bs-dismiss="offcanvas">DONE</button>

        </div>
    </div>
</div>


@endsection



@section('customscript')

<script>
$(document).ready(function () {
    function getFilters() {
        let filters = { color: [], metal: [], price: [] };

        $('input[name="color[]"]:checked').each(function () {
            filters.color.push($(this).val());
        });
        $('input[name="metal[]"]:checked').each(function () {
            filters.metal.push($(this).val());
        });
        $('input[name="price[]"]:checked').each(function () {
            filters.price.push($(this).val());
        });

        return filters;
    }

    function loadFilteredData(page = 1, append = false) {
        let filters = getFilters();
        let catSlug = $('#category-slug').val();
        let subCatSlug = $('#subcategory-slug').val();

        let ajaxUrl = "/subcategory/" + encodeURIComponent(catSlug);
        if (subCatSlug) {
            ajaxUrl += "?subcat_slug=" + encodeURIComponent(subCatSlug);
        }

        $.ajax({
            url: ajaxUrl,
            type: 'GET',
            data: {
                filters: filters,
                page: page
            },
            beforeSend: function () {
                if (!append) {
                    $('#product-list').html('<p>Loading...</p>');
                }
            },
            success: function (response) {
                if (response.is_empty && !append) {
                    $('#product-list').html('<p class="text-center mt-4">No products available.</p>');
                    $('#load-more').hide();
                    return;
                }

                if (append) {
                    const newContent = $(response.html);
                    $('#product-list').append(newContent);

                    // Smooth scroll to newly added items
                } else {
                    $('#product-list').html(response.html);
                }

                if (response.next_page_url) {
                    $('#load-more').show().attr('data-page', parseInt(page) + 1);
                } else {
                    $('#load-more').hide();
                }

                if (filters.color.length > 0 || filters.metal.length > 0 || filters.price.length > 0) {
                    $('#reset-button').show();
                } else {
                    $('#reset-button').hide();
                }
            }
        });

        if (!append) {
            let queryString = $.param(filters);
            let newUrl = window.location.pathname + (queryString ? '?' + queryString : '');
            window.history.pushState({ path: newUrl }, '', newUrl);
        }
    }

    // Button bindings
    $('#filter-button').on('click', function () {
        loadFilteredData(1, false);
    });

    $('#reset-button').on('click', function () {
        $('input[type="checkbox"]').prop('checked', false);
        window.history.pushState({}, '', window.location.pathname);
        loadFilteredData(1, false);
    });

    $('#load-more').on('click', function () {
        let nextPage = $(this).attr('data-page');
        loadFilteredData(nextPage, true); // append
    });

    // Retain checkbox state from URL (optional)
    function retainCheckboxState() {
        let urlParams = new URLSearchParams(window.location.search);
        urlParams.forEach((value, key) => {
            let values = value.split(',');
            values.forEach(v => {
                $(`input[name='${key}[]'][value='${v}']`).prop('checked', true);
            });
        });
    }

    retainCheckboxState();

    // Initial load — hide Load More if no products
    if ($('#product-list').children().length === 0) {
        $('#load-more').hide();
    } else {
        $('#load-more').show();
    }
});
</script>


@endsection