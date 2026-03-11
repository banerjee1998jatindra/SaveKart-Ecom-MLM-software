@extends('layouts.web-app')

@section('title')
    Home
@endsection

@section('content')
<style>
    .hero {
        background: radial-gradient(circle at right, #1e90ff33, #0b0f1a 60%);
        border-radius: 16px;
        padding: 40px;
        height: 100%;
        position: relative;
        overflow: hidden;
        margin-top: 110px;
        
    }

    .hero img {
        max-width: 100%;
        animation: float 4s ease-in-out infinite;
    }

    @keyframes float {
        0% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-12px);
        }

        100% {
            transform: translateY(0px);
        }
    }

    .btn-shop {
        background: #fff;
        color: #000;
        font-weight: 600;
        padding: 10px 22px;
        border-radius: 8px;
    }

    /* SIDE DEALS */
    .deal-box {
        border-radius: 14px;
        padding: 20px;
        height: 98%;
        transition: all .3s ease;
        margin-top: 110px;
    }

    .deal-box:hover {
        transform: translateY(-6px);
    }

    .purple {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
    }

    .pink {
        background: linear-gradient(135deg, #ff0080, #ff8c00);
    }

    /* Category */
    * {
        box-sizing: border-box;
    }

    .category-section {
        padding: 40px;
    }

    .section-title {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    /* Slider */
    .slider-wrapper {
        position: relative;
    }

    .slider {
        display: flex;
        justify-content: center;   
        gap: 16px;
        overflow-x: auto;
        scroll-behavior: smooth;
        padding-bottom: 10px;
        scroll-snap-type: x mandatory;
    }

    .slider::-webkit-scrollbar {
        display: none;
    }

    /* Card */
    .category-card {
        min-width: 200px;
        text-decoration: none;
        color: #000;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transition: 0.3s ease;
        flex-shrink: 0;
        scroll-snap-align: center;
    }

    .category-card img {
        width: 100%;
        height: 140px;
        object-fit: cover;
    }

    .category-card span {
        display: block;
        padding: 10px;
        font-size: 14px;
        font-weight: 600;
        text-align: center;
    }

    .category-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.18);
    }

    /* Navigation Buttons */
    .nav-btn {
        position: absolute;
        top: 45%;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 50%;
        background: #fff;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        z-index: 5;
    }

    .nav-btn.left {
        left: -15px;
    }

    .nav-btn.right {
        right: -15px;
    }

    /* Mobile */
    @media (max-width: 768px) {
        .category-card {
            min-width: 150px;
        }

        .nav-btn {
            display: none;
        }
    }
</style>

    <!-- =================Slider Area Starts================= -->
    @if ($sliders->isNotEmpty())
    <div class="slider-area  slider-area-4  owl-carousel position-relative">
        @foreach ($sliders as $slider)
        <div class="single-slide " style="background-image: url('{{ $slider->getFirstMediaUrl('slider') }}');">
            <div class="slider-content slider-height">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-6 col-lg-7 col-md-8 col-sm-10 offset-xl-0 offset-lg-1 offset-md-1">
                            <div class="hero-text pt-15 ">    
                                <h1>
                                    {{ $slider->title }}
                                </h1>
                                <p class="pt-15 ">{{ strip_tags($slider->description) }}.</p>
                                <a href="{{ route('product.all') }}"><i class="fa fa-plus" aria-hidden="true"></i>Discover More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- <div class="row p-4">
        <div class="col-lg-8">
            @if ($sliders->isNotEmpty())
                <div class="hero-slider owl-carousel">

                    @foreach ($sliders as $slider)
                        <div class="hero-slide">
                            <div class="hero d-flex align-items-center">
                                <div class="row align-items-center w-100">

                                    <div class="col-md-6">
                                        <h2 class="fw-bold">{{ $slider->title }}</h2>
                                        <p class="text-muted">
                                            {{ strip_tags($slider->description) }}
                                        </p>
                                        <a href="{{ route('product.all') }}" class="btn btn-shop">
                                            Shop Now →
                                        </a>
                                    </div>

                                    <div class="col-md-6 text-center">
                                        <img 
                                            src="{{ $slider->getFirstMediaUrl('slider') }}" 
                                            alt="{{ $slider->title }}"
                                            class="img-fluid"
                                        >
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="row g-4 h-100">
                <div class="col-12">
                    <div class="deal-box purple d-flex justify-content-between align-items-center">
                        <div>
                            <h6>Special Discount</h6>
                            <h5 class="fw-bold">UP TO 50% OFF</h5>
                            <a href="#" class="text-white text-decoration-underline">Shop Now</a>
                        </div>
                        <img src="assets/images/controller.png" width="90">
                    </div>
                </div>

                <div class="col-12">
                    <div class="deal-box pink d-flex justify-content-between align-items-center">
                        <div>
                            <h6>Hot Deals</h6>
                            <h5 class="fw-bold">UP TO 30% OFF</h5>
                            <a href="#" class="text-white text-decoration-underline">Shop Now</a>
                        </div>
                        <img src="assets/images/headphone.png" width="90">
                    </div>
                </div>
            </div>
        </div>
    </div> -->

    <div class="category-section">
        <h3 class="section-title">Shop by Category</h3>

        <div class="slider-wrapper">
            <button class="nav-btn left" onclick="slideLeft()">❮</button>

            <div class="slider" id="categorySlider">
                @foreach($categorys as $cat)
                <a href="{{route('categories.products',$cat->slug)}}" class="category-card">
                    <img src="{{ $cat->getFirstMediaUrl('category') }}">
                    <span>{{ $cat->name }}</span>
                </a>
                @endforeach
            </div>

            <button class="nav-btn right" onclick="slideRight()">❯</button>
        </div>
    </div>

    <!-- =================Slider Area Ends================= -->

    <!-- =================Women-product Area Starts================= -->

    <div class="women-produt-area pb-45 pt-50">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-5 col-sm-5 col-8 offset-xl-1 offset-lg-1 ">
                    <div class="product-img">
                        <img src="{{ asset('assets/site-assets/img/blog/blog-2.jpg') }}" alt="women">
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6 col-md-7 col-sm-7 col-12 offset-xl-1 offset-lg-1 ">
                    <div class="hero-text pt-180">
                        <h1>
                            Women Smart Shirt
                        </h1>
                        <span>Limited Offer 25% Off!</span>
                        <p>Phasellus vel elit efficitur, gravida libero sit amet, scelerisque mauris.</p>
                        <a href="{{ route('product.all') }}"><i class="fa fa-plus" aria-hidden="true"></i> Discover More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- =================Women-product Area Ends================= -->

    <!-- =================Product Area Starts================= -->

    <div class="product-area product-area-3 ">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="section-title">
                        <h3>
                            Our Products
                        </h3>
                    </div>
                </div>
            </div>
            <hr>

        </div>
        <div class="container pl-0 pr-0">
            <div class="custom-row ">
                <div class="product-active pt-30">
                    @foreach ($all_products as $product)
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 ">
                        <div class="product-wrapper mb-30">
                            <div class="product-img ">
                                <img src="{{ getProductMainImage($product->id) }}" alt="product">
                                <ul class="social-icon">
                                    <li><a href="javascript:void(0);" class="add-to-wishlist"
                                                data-product-id="{{ $product->id }}"><i class="far fa-heart" aria-hidden="true"></i></a></li>
                                    <li><a href="{{ route('product.details',$product->slug) }}"><i class="fa fa-eye" aria-hidden="true"></i></a></li>
                                </ul>
                            </div>
                            <div class="flip-box">
                                <div class="product-detalis pt-15 pl-20 pr-20 pb-25">
                                    <h6><a href="{{ route('product.details',$product->slug) }}">{{ $product->name }}</a></h6>
                                    <div class="price-color ">
                                        <div class="price d-inline-block">
                                            <span>₹ {{ $product->total_price }}</span>
                                            @if($product->discount_price != 0)
                                            <del>₹ {{ $product->price }}</del>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="product-detalis product-detalis-2 pt-15 pl-20 pr-20 pb-25">
                                    <h6><a href="{{ route('product.details',$product->slug) }}">{{ $product->name }}</a></h6>
                                    <div class="buy-info ">
                                        <div class="cart float-left">
                                            <a href="javascript:void(0);" class="add-to-cart-btn" data-product-id="{{ $product->id }}"
                                    data-product-type="{{ $product->product_type }}"><img src="{{ asset('assets/site-assets/img/icon/cart-red.png') }}" alt=""> Add To Cart</a>
                                        </div>
                                        <ul class="rating d-flex">
                                            <li><i class="far fa-star" aria-hidden="true"></i></li>
                                            <li><i class="far fa-star" aria-hidden="true"></i></li>
                                            <li><i class="far fa-star" aria-hidden="true"></i></li>
                                            <li><i class="far fa-star" aria-hidden="true"></i></li>
                                            <li><i class="far fa-star" aria-hidden="true"></i></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
    
    <!-- =================Product Area Ends================= -->

    <!-- =================Deal Area Starts================= -->

    <div class="deal-area deal-area-4 deal-responsive-4 deal-height position-relative pb-50" style="background-image: url('{{ asset('assets/site-assets/img/product/product-bg-8.jpg') }}');">
        <div class="container">
            <div class="deal-area-top">
                <p>Now Only $299</p>
                <a href="https://vimeo.com/staff/player" class="mfp-iframe"><i class="fa fa-play" aria-hidden="true"></i> Play This Video ----------------</a>
            </div>
            <div class="row">
                <div class="col-xl-7 col-lg-8 col-md-9 col-sm-12 offset-xl-2 offset-lg-4 offset-md-3 margin-resposive">
                    <div class="time-area">
                        
                        <h2>Men T-Shirt Fashion <span>- 2019</span></h2>
                        <span>Phasellus vel elit efficitur, gravida libero sit amet, scelerisque mauris.</span>
                        <div id="countdown">
                            <div class="cd-box">
                                <span class="numbers days">08</span>
                                <span class="strings timeRefDays">Days</span>
                            </div>
                            <div class="cd-box">
                                <span class="numbers hours">05</span>
                                <span class="strings timeRefHours">Hours</span>
                            </div>
                            <div class="cd-box">
                                <span class="numbers minutes">04</span>
                                <span class="strings timeRefMinutes">Mins</span>
                            </div>
                            <div class="cd-box">
                                <span class="numbers seconds">05</span>
                                <span class="strings timeRefSeconds">Secs</span>
                            </div>
                        </div>
                        <a href="{{ route('product.all') }}"> <i class="fa fa-plus" aria-hidden="true"></i> Discover Now________</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =================Deal Area Ends================= -->
    <!-- =================Blog Area Starts================= -->

        {{-- <div class="blog-area blog-area-4 pt-50">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="section-title  ">
                            <h3 class="pb-5">
                                Letest Blog
                            </h3>
                            <hr>
                        </div>
                    </div>
                </div>

            </div>
            <div class="container pl-0 pr-0">
                <div class="custom-row">
                    <div class=" blog-active-4 pt-30">
                        <div class="col-xl-4">
                            <div class="blog-wrapper">
                                <div class="blog-img">
                                    <img src="{{ asset('assets/site-assets/img/blog/blog-7.png') }}" alt="product">
                                </div>
                                <div class="blog-detalis">
                                    <span>Admin By <span>- Alamgir Joy</span></span>
                                    <a href="shop-detalis-page.html">Nulla in consectetur ligula. In in cursus sapien Nulla .</a>
                                    <a href="shop-detalis-page.html">Red More <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="blog-wrapper">
                                <div class="blog-img">
                                    <img src="{{ asset('assets/site-assets/img/blog/blog-8.png') }}" alt="product">
                                </div>
                                <div class="blog-detalis">
                                    <span>Admin By <span>- Alamgir Joy</span></span>
                                   <a href="shop-detalis-page.html">Nulla in consectetur ligula. In in cursus sapien Nulla .</a>
                                    <a href="shop-detalis-page.html">Red More <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="blog-wrapper">
                                <div class="blog-img">
                                    <img src="{{ asset('assets/site-assets/img/blog/blog-9.png') }}" alt="product">
                                </div>
                                <div class="blog-detalis">
                                    <span>Admin By <span>- Alamgir Joy</span></span>
                                   <a href="shop-detalis-page.html">Nulla in consectetur ligula. In in cursus sapien Nulla .</a>
                                    <a href="shop-detalis-page.html">Red More <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4">
                            <div class="blog-wrapper">
                                <div class="blog-img">
                                    <img src="{{ asset('assets/site-assets/img/blog/blog-8.png') }}" alt="product">
                                </div>
                                <div class="blog-detalis">
                                    <span>Admin By <span>- Alamgir Joy</span></span>
                                   <a href="shop-detalis-page.html">Nulla in consectetur ligula. In in cursus sapien Nulla .</a>
                                    <a href="shop-detalis-page.html">Red More <i class="fa fa-angle-right" aria-hidden="true"></i></a>
                                </div>
                            </div>
                        </div>
        
                    </div>
                </div>
            </div>
        </div> --}}
    <!-- =================Blog Area Ends================= -->

    <!-- =================Brand Area Starts================= -->

    @if ($brands->isNotEmpty())
    <div class="brand-area pt-50">
        <div class="container">
            <div class="brand-active">
                @foreach ($brands as $brand)
                <div class="single-brand">
                    <div class="brand-img">
                        <a href="{{ route('brands.products', $brand->slug) }}">
                            <img src="{{ $brand->getFirstMediaUrl('brand') }}" alt="{{ $brand->name }}">
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- =================Brand Area Starts================= -->

    <!-- =================Subscribe Area Starts================= -->

    <div class="subscribe-area pt-50 pb-35">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 col-12 offset-xl-3 offset-lg-2 offset-md-1">
                    <div class="mess-icon text-center pb-30">
                        <img src="{{ asset('assets/site-assets/img/icon/email-red.png') }}" alt="messages">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-6 col-lg-8 col-md-10 col-sm-12 col-12 offset-xl-3 offset-lg-2 offset-md-1">
                    <form action="#">
                        <input type="email" placeholder="Enter Your Email...">
                        <button>Subscribe</button>
                    </form>
                    <div class="discount-text text-center pt-50">
                        <p>Get Discount 30% Off !</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =================Subscribe Area Ends================= -->

    <!-- =================Product-collection Area Starts================= -->

    <div class="product-collection-area product-collection-area-2 pt-50 pb-50">
        <div class="container-fluid">
            <div class="row ">
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                    <div class="collection-wrapper first-collection pl-100 pt-75 " style="background-image: url({{ asset('assets/site-assets/img/product/product-bg-9.png') }})">
                        <span>Up To 75%</span>
                        <p>Get Discount Info
                            Men's T-shirt Summer
                            Fashion - 2019
                        </p>
                        <a href="{{ route('product.all') }}">Buy Now <i class="fa fa-angle-right" aria-hidden="true"></i> </a>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                    <div class="collection-wrapper second-collection pl-50 pt-50 " style="background-image: url({{ asset('assets/site-assets/img/product/product-bg-10.png') }})">
                        <span>New in Store</span>
                        <h4>Save 30%</h4>
                        <p>Nulla iaculis erat vitae erat elementum, eu interdum sem bibendum.
                        </p>
                        <a href="{{ route('product.all') }}">Buy Now <i class="fa fa-angle-right" aria-hidden="true"></i> </a>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-12">
                    <div class="collection-wrapper third-collection  pt-60 pl-40" style="background-image: url({{ asset('assets/site-assets/img/product/product-bg-13.png') }})">
                        
                        <h4>Men Blazer
                            Collection <span>2019</span></h4>
                    <ul>
                        <li>New in Store</li>
                    </ul>
                        
                        <a href="{{ route('product.all') }}">view all collections <i class="fa fa-angle-right" aria-hidden="true"></i> </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =================Product-collection Area Ends================= -->
<script>
const slider = document.getElementById('categorySlider');

function slideLeft() {
    slider.scrollLeft -= 300;
}

function slideRight() {
    slider.scrollLeft += 300;
}

</script>




@endsection
