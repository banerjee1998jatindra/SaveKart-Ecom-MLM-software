@extends('layouts.user-dashboard-app')
<style>
    .product-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        max-width: 1200px;
        width: 90%;
    }

    .product-card {
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
    }

    .product-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .product-details {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-title {
        font-size: 18px;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }

    .product-description {
        font-size: 14px;
        color: #777;
        margin-bottom: 15px;
        flex: 1;
    }

    .product-price {
        font-size: 16px;
        color: #1abc9c;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .buy-btn {
        text-align: center;
        padding: 12px;
        background-color: #1abc9c;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s;
        text-decoration: none;
    }

    .buy-btn:hover {
        background-color: #16a085;
    }

    /* Responsive */
    @media(max-width: 600px) {
        .product-image {
            height: 180px;
        }
    }
</style>
@section('content')


<div class="container-fluid">
    <div class="product-container">
        @foreach($products as $product)
        <div class="product-card">
            <img src="{{ getProductMainImage($product->id) }}" alt="Product 1" class="product-image">
            <div class="product-details">
                <h3 class="product-title">{{ $product->name }}</h3>
                <ul class="social-icon">
                    <!-- <li><a href="javascript:void(0);" class="add-to-wishlist"
                            data-product-id="{{ $product->id }}"><i class="far fa-heart" aria-hidden="true"></i></a></li> -->
                    <li><a href="{{ route('product.details',$product->slug) }}"><i class="fa fa-eye" aria-hidden="true"></i></a></li>
                </ul>
                <div class="price d-inline-block">
                    <span>₹ {{ $product->total_price }}</span>
                    @if($product->discount_price != 0)
                    <del>₹ {{ $product->price }}</del>
                    @endif
                </div>
                <a href="javascript:void(0);" class="buy-btn add-to-cart-btn" data-product-id="{{ $product->id }}" data-product-type="{{ $product->product_type }}">Add To Cart</a>
            </div>
        </div>
        @endforeach

    </div>
</div>
@section('script')
<script>
    $(document).ready(function() {

        $('.add-to-wishlist').on('click', function() {
            let productId = $(this).data('product-id');
            $.ajax({
                url: "{{ route('wishlist.add') }}",
                type: "POST",
                data: {
                    product_id: productId,
                    _token: '{{ csrf_token() }}',
                },
                success: function(response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success', // 'success', 'error', 'warning', 'info', 'question'
                            title: 'Successfully',
                            html: response.message,
                            showCloseButton: true,
                            confirmButtonText: 'OK'
                        });
                    } else if (response.status === 'exists') {
                        Swal.fire({
                            icon: 'warning', // 'success', 'error', 'warning', 'info', 'question'
                            title: 'Successfully',
                            html: response.message,
                            showCloseButton: true,
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 401) {
                        console.log('error', 'Error', "You need to log in to add items to your wishlist!");
                    } else {
                        console.log('error', 'Error', "Something went wrong. Please try again!");
                    }
                }
            });
        });


        $('.add-to-cart-btn').on('click', function() {
            var productId = $(this).data('product-id');
            let isAttributeProduct = $(this).data('product-type') == 'attribute' ? true : false;
            var quantity = $('#quantity_6041ce9eca5d6').val();

            if (isAttributeProduct && !selectedVariationId) {
                alert("Please select a variation before adding to cart.");
                return;
            }

            if (!quantity || quantity === '') {
                quantity = 1;
            }

            // Send AJAX request
            $.ajax({
                url: "{{ route('add-to-cart') }}",
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId,
                    variation_id: isAttributeProduct ? selectedVariationId : null,
                    quantity: quantity
                },
                success: function(response) {
                    if (response.status === "true") {
                        Swal.fire({
                            icon: 'success', // 'success', 'error', 'warning', 'info', 'question'
                            title: 'Successfully',
                            html: response.massage,
                            showCloseButton: true,
                            confirmButtonText: 'OK'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error', // 'success', 'error', 'warning', 'info', 'question'
                            title: 'Successfully',
                            html: response.massage,
                            showCloseButton: true,
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';

                        // Loop through errors and append to the message
                        $.each(errors, function(key, value) {
                            errorMessages += value[0] + '<br>';
                        });

                        // Show all error messages
                        console.log('error', 'Error', errorMessages);
                    } else {
                        // Show generic error message
                        console.log('error', 'Error', "Something went wrong. Please try again.");
                    }
                }
            });
        });
    })
</script>
@endsection
@endsection