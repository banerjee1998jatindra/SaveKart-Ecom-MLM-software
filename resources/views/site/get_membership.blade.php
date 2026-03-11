@extends('layouts.web-app')

@section('title') Get Membership @endsection
<style>
    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 40px;
    }

    .plans {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 25px;
    }

    .plan-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        width: 300px;
        min-height: 420px;
        padding: 25px 20px;
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .plan-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    }

    .product-img {
        width: 100%;
        height: 180px;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        border-radius: 12px;
        margin-bottom: 15px;
    }

    .product-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 12px;
    }

    .plan-card h2 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #222;
    }

    .plan-price {
        font-size: 26px;
        font-weight: bold;
        color: #ff6b6b;
        margin-bottom: 15px;
    }

    .plan-details {
        list-style: none;
        padding: 0;
        margin: 0 0 20px 0;
        width: 100%;
    }

    .plan-details li {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
        color: #555;
        font-size: 14px;
    }

    .plan-details li:last-child {
        border-bottom: none;
    }

    /* Button Styling */
    .btn-select {
        background-color: #ff6b6b;
        color: #fff;
        border: none;
        border-radius: 25px;
        padding: 10px 25px;
        cursor: pointer;
        font-size: 15px;
        font-weight: 600;
        transition: background-color 0.3s, transform 0.2s;
    }

    .btn-select:hover:not(.disabled) {
        background-color: #ff3b3b;
        transform: translateY(-2px);
    }

    .btn-select.disabled {
        background-color: #ccc;
        cursor: not-allowed;
        transform: none;
    }

    /* Disabled Card Styling */
    .disabled-card {
        opacity: 0.6;
        pointer-events: none;
        transform: none !important;
    }


    /* Products & Descriptions Boxes */
    .product-box,
    .description-box {
        background: #f9f9f9;
        border-radius: 8px;
        padding: 10px;
        margin-bottom: 12px;
        max-height: 100px;
        overflow-y: auto;
    }

    .product-box h4,
    .description-box h4 {
        font-size: 14px;
        margin-bottom: 6px;
        color: #333;
    }

    .product-box ul,
    .description-box ul {
        list-style: disc inside;
        padding-left: 0;
        margin: 0;
        font-size: 13px;
        color: #555;
    }

    /* Button */
    .btn-select {
        display: block;
        width: 100%;
        text-align: center;
        padding: 12px 0;
        border-radius: 8px;
        background: #ff6b6b;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.3s;
    }

    .btn-select:hover {
        background: #ff4757;
    }

    /* Responsive */
    @media(max-width: 768px) {
        .plans {
            flex-direction: column;
            align-items: center;
        }
    }

    .disabled-card {
        pointer-events: none;
        /* filter: blur(2px) brightness(0.8);    */
        opacity: 0.6;
        background: #f5f5f5 !important;
        cursor: not-allowed;
        border: 1px solid #ddd;
    }
    /* Variation css */
    .color-option {
        width: 27px !important;
        height: 24px !important;
    }

    .variation-option {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid transparent;
        border-radius: 10px;
        background: #fff;
        cursor: pointer;
        transition: all 0.25s ease-in-out;
        min-width: 23px !important;
        min-height: 25px !important;
        padding: 1px 8px !important;
        font-size: 12px !important;
        font-weight: 500;
        color: #333;
        position: relative;
    }

    /* For color options */
    .color-option {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        padding: 0;
        border: 2px solid #ddd;
    }

    /* For image options */
    .image-option img {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        object-fit: cover;
        transition: transform 0.2s ease-in-out;
    }

    /* Hover effect */
    .variation-option:hover {
        transform: translateY(-2px);
        border-color: #007bff;
        box-shadow: 0 4px 10px rgba(0, 123, 255, 0.15);
    }

    /* Selected state */
    .variation-option.selected {
        border-color: #007bff;
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
        background: rgba(0, 123, 255, 0.05);
        transform: scale(1.05);
    }

    /* Selected color option ring */
    .color-option.selected::after {
        content: "";
        position: absolute;
        top: -4px;
        left: -4px;
        right: -4px;
        bottom: -4px;
        border: 2px solid #007bff;
        border-radius: 50%;
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.4);
    }

    /* Text option specific */
    .text-option {
        border-radius: 6px;
        background-color: #f8f9fa;
    }
    .text-option:hover {
        background-color: #e9ecef;
    }
    .text-option.selected {
        background-color: #007bff;
        color: #fff;
    }

    /* Invoice  */
    .invoice-container {
        max-width: 800px;
        margin: 0 auto;
        border: 1px solid #000;
        padding: 20px;
        /* max-height: 100vh; 
        overflow-y: auto; */
    }
    h1, h2, h3, h4 {
        margin: 0;
        padding: 0;
    }
    .section-title {
        background-color: #000;
        color: #fff;
        padding: 5px 10px;
        margin-bottom: 10px;
        font-size: 16px;
    }
    .order-number {
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        margin: 10px 0 20px 0;
    }
    .details, .addresses, .products {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .details td, .addresses td, .products th, .products td {
        padding: 5px 10px;
        border: 1px solid #000;
    }
    .addresses td {
        vertical-align: top;
    }
    .addresses th {
        text-align: left;
        background-color: #f0f0f0;
    }
    .products th {
        background-color: #000;
        color: #fff;
        text-align: left;
    }
    .products td img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        margin-right: 10px;
        vertical-align: middle;
    }
    .total-table {
        width: 100%;
        border-collapse: collapse;
    }
    .total-table td {
        padding: 5px 10px;
    }
    .total-table tr td:last-child {
        text-align: right;
    }
    @media print {
        body {
            margin: 0;
        }
        .invoice-container {
            border: none;
            padding: 0;
        }
    }
</style>
@section('content')
<!-- =================Page Title Area Starts================= -->

<div class="page-title-area pt-130 ">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="page-titel-detalis  ">
                    <div class="page-title position-relative">
                        <h2>Get Membershp</h2>
                    </div>
                    <div class="page-bc">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}"> <i
                                            class="fas fa-home "></i>Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><a
                                        href="javascript:void(0);">Get Membership</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container">
    <h1>Choose Your Product</h1>
    <div class="plans">
        @foreach($membershipProduct as $plan)
            @php
                $isDisabled = $plan->membership->direct_register > $direct_register;
            @endphp

            <div class="plan-card {{ $isDisabled ? 'disabled-card' : '' }} {{ in_array($plan->membership_id, $user_memberships) ? 'disabled-card' : '' }}">
                <div class="product-img">
                    <a href="#">
                        <img src="{{ getProductMainImage($plan->product->id) }}" alt="product">
                    </a>
                </div>
                <h2>{{ $plan->product->name }}</h2>
                <div class="plan-price">
                    ₹{{ number_format($plan->membership->invest_amount) }}
                </div>
                <ul class="plan-details">
                    <li><strong>Direct Register:</strong> {{ $plan->membership->direct_register }}</li>
                </ul>

                @if ($plan->product->product_type == 'attribute')
                    <div class="d-flex mb-2">
                        @foreach ($plan->product->variations as $variation)
                            <div class="pd_clr">
                                <h6>{{ $variation->name }}:</h6>
                                <div class="d-flex">
                                @foreach ($variation->options as $option)
                                    @if ($option->variation_type == 'color')
                                        <a href="#" class="color-option variation-option"
                                            data-option-id="{{ $option->id }}" 
                                            data-price="{{ $option->price }}"
                                            data-variation-id="{{ $variation->id }}"
                                            data-variation-name="{{ $variation->name }}"
                                            data-option-value="{{ $option->value }}"
                                            data-image-url="{{ $plan->product->media->firstWhere('custom_properties.option_id', $option->id)?->getUrl() }}"
                                            data-option-stock="{{ $option->stock }}"
                                            style="background: {{ $option->value }};">
                                        </a>
                                    @elseif($option->variation_type == 'image')
                                        <a href="#" class="image-option variation-option"
                                            data-option-id="{{ $option->id }}"
                                            data-price="{{ $option->price }}"
                                            data-variation-id="{{ $variation->id }}"
                                            data-variation-name="{{ $variation->name }}"
                                            data-option-value="{{ $option->value }}"
                                            data-image-url="{{ $plan->product->media->firstWhere('custom_properties.option_id', $option->id)?->getUrl() }}">
                                            <img src="{{ asset('storage/' . $option->value) }}"
                                                alt="{{ $option->value }}" width="30" height="30"
                                            data-option-stock="{{ $option->stock }}">
                                        </a>
                                    @else
                                        <a href="#" class="text-option variation-option"
                                            data-option-id="{{ $option->id }}"
                                            data-price="{{ $option->price }}"
                                            data-variation-id="{{ $variation->id }}"
                                            data-variation-name="{{ $variation->name }}"
                                            data-option-value="{{ $option->value }}"
                                            data-image-url="{{ $plan->product->media->firstWhere('custom_properties.option_id', $option->id)?->getUrl() }}"
                                            data-option-stock="{{ $option->stock }}">
                                            {{ $option->value }}
                                        </a>
                                    @endif
                                @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
                <button 
                    class="btn-select {{ !$isDisabled ? 'choose-plan' : 'disabled' }}" 
                    data-plan-id="{{ $plan->membership->id }}"
                    data-product-id="{{ $plan->product->id }}"
                    data-variation-id=""
                    data-option-id=""
                    {{ $isDisabled ? 'disabled' : '' }}
                >
                    Purchase
                </button>
            </div>
        @endforeach
    </div>

    <!-- Address Modal -->
    <div class="modal fade" id="addressModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-4">
                <form id="addressForm">
                    <h5 class="mb-3 text-danger">Please make sure to enter your correct shipping address. Your plan purchase and product will be delivered to this address.</h5>
                    <div id="error_alert"></div>
                    <div id="existing-addresses">
                        @if($address->isNotEmpty())
                        @foreach($address as $addr)
                        <div class="form-check mb-2">
                            <input class="form-check-input address-radio" id="old_address" type="radio" name="address_id" value="{{ $addr->id }}" {{ $addr->is_default ? 'checked' : '' }}>
                            <label class="form-check-label" for="old_address">
                                <strong>{{ $addr->billing_first_name }} {{ $addr->billing_last_name ?? '' }}</strong><br>
                                {{ get_address_by_id($addr->id) }}<br>
                                {{ $addr->billing_phone_number }}
                            </label>
                        </div>
                        @endforeach
                        @endif

                        <div class="form-check mb-2">
                            <input class="form-check-input address-radio" id="new_address" type="radio" name="address_id" value="new">
                            <label class="form-check-label" for="new_address"><strong>Add New Address</strong></label>
                        </div>
                    </div>

                    <div id="new-address-fields" style="display: none;">
                        <div class="row">
                            <div class="col-md-6"><input name="first_name" class="form-control mb-2" placeholder="First Name"></div>
                            <div class="col-md-6"><input name="last_name" class="form-control mb-2" placeholder="Last Name"></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"><input name="email" class="form-control mb-2" placeholder="Email"></div>
                            <div class="col-md-6"><input name="phone" class="form-control mb-2" placeholder="Enter WhatsApp Number"></div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label for="country">Country:</label>
                                <div class="custom-select-wrapper">
                                    <select id="country_id" name="country" class="custom-select">
                                        @foreach($countrys as $country)
                                        <option value="{{ $country->id }}" {{$country->id == '101' ? 'selected' : ''}}>{{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="states_id">State:</label>
                                <div class="custom-select-wrapper">
                                    <select id="states_id" name="state" class="custom-select">
                                        <option value="">Select Country</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="citys_id">City:</label>
                                <div class="custom-select-wrapper">
                                    <select id="citys_id" name="city" class="custom-select">
                                        <option value="">Select State</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group"><textarea name="address" class="form-control mb-2" placeholder="Address"></textarea></div>
                        <div class="form-group"><input name="pincode" class="form-control mb-2" placeholder="Zip Code"></div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-2">Next</button>
                </form>

                @if(Auth::user()->parent_id == null)
                <!-- sponsor Options (hidden initially) -->
                <div id="set-sponsor" style="display: none;">
                    <h5 class="mt-3"> Referal</h5>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="payment_method_cod">Enter Referal ID</label>
                            <input type="Input" name="sponsor_id" id="sponsor_id" class="form-control" require>

                        </div>
                        <div class="form-group col-md-4">
                            <label for="sponsor_name">Referal Name</label>
                            <input type="input" name="sponsor_name" id="sponsor_name" class="form-control" require readonly>
                        </div>
                    </div>
                    <input type="hidden" name="sponsor_user_id" id="sponsor_user_id">
                    <button id="submit-sponsor" class="btn btn-success mt-3">Submit</button>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Kyc -->
    <div class="modal fade" id="kycModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-4">
                <form id="kycForm">
                    <h5 class="mb-3 text-danger">Please complete your KYC verification to continue.</h5>

                    <!-- AADHAAR VERIFICATION -->
                    <div class="kyc-section mb-4">
                        <h6><i class="fas fa-id-card"></i> Aadhaar Verification</h6>
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <input type="text" id="aadhaar_number" name="aadhaar_number" class="form-control mb-2" placeholder="Enter Aadhaar Number" maxlength="12">
                            </div>
                            <div class="col-md-3">
                                <button type="button" id="verify_aadhaar" class="btn btn-primary w-100">Verify</button>
                            </div>
                            <div class="col-md-3 text-center" id="aadhaar_status"></div>
                        </div>

                        <!-- OTP FIELD (hidden initially) -->
                        <div id="aadhaar_otp_field" class="row align-items-center mt-2" style="display: none;">
                            <div class="col-md-6">
                                <input type="text" id="aadhaar_otp" class="form-control" placeholder="Enter OTP" maxlength="6">
                            </div>
                            <div class="col-md-3">
                                <button type="button" id="submit_aadhaar_otp" class="btn btn-success w-100">Submit OTP</button>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- PAN VERIFICATION -->
                    <div class="kyc-section mb-4">
                        <h6><i class="fas fa-id-badge"></i> PAN Verification</h6>
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <input type="text" id="pan_number" name="pan_number" class="form-control mb-2" placeholder="Enter PAN Number" maxlength="10">
                            </div>
                            <div class="col-md-3">
                                <button type="button" id="verify_pan" class="btn btn-primary w-100">Verify</button>
                            </div>
                            <div class="col-md-3 text-center" id="pan_status"></div>
                        </div>
                    </div>

                    <hr>

                    <!-- BANK VERIFICATION -->
                    <div class="kyc-section mb-3">
                        <h6><i class="fas fa-university"></i> Bank Verification</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" id="account_number" name="account_number" class="form-control mb-2" placeholder="Enter Account Number">
                            </div>
                            <div class="col-md-6">
                                <input type="text" id="ifsc_code" name="ifsc_code" class="form-control mb-2" placeholder="Enter IFSC Code">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <button type="button" id="verify_bank" class="btn btn-primary w-100">Verify Bank</button>
                            </div>
                            <div class="col-md-6 text-center" id="bank_status"></div>
                        </div>

                        <div id="bank_details" class="mt-3" style="display: none;">
                            <div class="alert alert-info mb-0">
                                <strong>Bank Name:</strong> <span id="bank_name"></span><br>
                                <strong>Account Holder Name:</strong> <span id="customer_id"></span>
                                <input type="hidden" name="bank_name" class="bank_name">
                                <input type="hidden" name="customer_id" class="customer_id">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success mt-3">Submit KYC</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Invoice Modal -->
    <div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-4">
                <div class="modal-header">
                    <h5 class="modal-title">Your Product Invoice</h5>
                    <button type="button" id="downloadInvoice">Download</button>
                </div>
                <div id="invoice" class="product-container"></div>
            </div>
        </div>
    </div>



</div>

@section('script')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    $(document).ready(function() {

        document.getElementById('downloadInvoice').addEventListener('click', function() {
            const button = this;
            button.disabled = true;
            const originalText = button.innerHTML;
            button.innerHTML = 'Generating PDF...';

            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('p', 'pt', 'a4');
            const div = document.getElementById('invoice');

            html2canvas(div).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const imgProps = doc.getImageProperties(imgData);
                const pdfWidth = doc.internal.pageSize.getWidth();
                const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

                doc.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
                doc.save('invoice.pdf');

                button.disabled = false;
                button.innerHTML = originalText;
            });
        });

        $('.variation-option').on('click',function(){

            $('.variation-option').removeClass('selected');
            $(this).addClass('selected').css('border', '2px solid #000');
            
            let variation_id = $(this).data('variation-id');
            let option_id = $(this).data('option-id');

            let planCard = $(this).closest('.plan-card');

            planCard.find('.btn-select.choose-plan')
                .attr('data-variation-id', variation_id)
                .attr('data-option-id', option_id);
        });

        const parent_id = "{{Auth::user()->parent_id}}";
        const user_id = "{{Auth::user()->id}}";
        const kyc_status = "{{Auth::user()->kyc_status}}";
        const user_plan = @json(Auth::user()->user_membership);
        const user_wallet_amount = "{{Auth::user()->wallet}}";

        function errorAlert(text) {
            $('#error_alert').append(`
            <div class="alert alert-danger alert-dismissible fade show"  role="alert">
                <span > ${text}</span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `);
        }

        // Submit product
        $('.choose-plan').click(function() {

            let planId = $(this).attr('data-plan-id');
            let productId = $(this).attr('data-product-id');
            let variation_id = $(this).attr('data-variation-id');
            let option_id = $(this).attr('data-option-id');

            $.ajax({
                url: "{{ route('get.membership.select_product') }}",
                type: "POST",
                data: {
                    membership_id: planId,
                    productId: productId,
                    variation_id:variation_id,
                    option_id:option_id
                },
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(res) {

                    if(res.status == false){
                        toastr.error(res.msg);
                    }
                    if (res.status) {
                        $('#productModal').modal('hide');
                        $('#addressModal').modal('show');
                    }
                }
            });
        });

        // Submit address
        $(document).on('change', '.address-radio', function() {
            if ($(this).val() == 'new') {
                $('#new-address-fields').slideDown();
            } else {
                $('#new-address-fields').slideUp();
            }
        });

        // Submit address form
        $('#addressForm').submit(function(e) {
            e.preventDefault();
            $('#error_alert').text('');
            let value = $(".address-radio").val();

            if (value == 'new') {
                let formData = $(this).serialize();
                $.ajax({
                    url: "{{ route('get.membership.shipping_address') }}",
                    type: "POST",
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(res) {
                        if (res.status) {
                            if(parent_id == '' || parent_id == null){
                                $('#addressForm').hide();
                                $('#set-sponsor').slideDown();

                            }else{

                                if(kyc_status == 'pending'){
                                    $('#addressModal').modal('hide');
                                    // $('#kycModal').modal('show');
                                    processPayment();
                                    
                                }else{

                                    if(user_plan.length > 0){
                                        $('#addressModal').modal('hide');
                                        planStoreWallet();
                                    }else{

                                        $('#addressModal').modal('hide');
                                        processPayment();
                                    }
                                }
                            }

                            
                        }
                        if (res.status == false) {
                            $.each(res.msg, function(index, message) {
                                errorAlert(message);
                            });
                        }
                    }
                });
            } else {

                if(parent_id == '' || parent_id == null){
                    $('#addressForm').hide();
                    $('#set-sponsor').slideDown();

                }else{

                    if(kyc_status == 'pending'){
                        $('#addressModal').modal('hide');
                        // $('#kycModal').modal('show');
                        processPayment();
                        
                    }else{
                        if(user_plan.length > 0){
                            $('#addressModal').modal('hide');
                            planStoreWallet();
                            
                        }else{
                            $('#addressModal').modal('hide');
                            processPayment();
                        }
                    }
                }
            }
        });

        // Process payment
        function processPayment() {
            // let paymentMethod = $('input[name="payment_method"]:checked').val();
            let paymentMethod = 'razorpay';

            $.ajax({
                url: "{{ route('get.membership.payment') }}",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    payment_method: paymentMethod
                },
                success: function(response) {
                    if (response.razorpay) {
                        let options = {
                            key: response.key,
                            amount: response.amount,
                            currency: 'INR',
                            name: 'BUY MEMBERSHIP',
                            description: 'Complete your order payment',
                            image: "{{ asset('assets/site-assets/img/fab.png') }}",
                            order_id: response.order_id,
                            prefill: {
                                name: response.user.name,
                                email: response.user.email,
                                contact: response.user.phone,
                            },
                            handler: function(paymentResponse) {
                                $.ajax({
                                    url: '{{ route("get.membership.razorpay.callback") }}',
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    data: {
                                        razorpay_payment_id: paymentResponse.razorpay_payment_id
                                    },
                                    success: function(response) {
                                        if (response.status == true) {
                                            showToast('success', 'Success', response.message);
                                            // setTimeout(function() {
                                            //     window.location.href = response.redirect;
                                            // }, 3000);
                                            // let products = response.products;
                                            $('#products').empty();
                                            $('#productModal').modal('hide');

                                            $('#invoiceModal').modal('show');
                                            $('#invoice').html(`
                                                <div class="invoice-container">
                                                    <div class="section-title">Order Details</div>
                                                    <div class="order-number">Order Number: #${response.invoice.order_number}</div>

                                                    <table class="details">
                                                        <tr>
                                                            <td><strong>Status</strong></td>
                                                            <td>${response.invoice.status}</td>
                                                            <td><strong>Payment Method</strong></td>
                                                            <td>${response.invoice.payment_method}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Payment Status</strong></td>
                                                            <td>${response.invoice.payment_status}</td>
                                                            <td><strong>Date</strong></td>
                                                            <td>${response.invoice.payment_date}</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Updated</strong></td>
                                                            <td colspan="3">1 minute ago</td>
                                                        </tr>
                                                    </table>

                                                    <table class="addresses">
                                                        <tr>
                                                            <th>Shipping Address</th>
                                                            <th>Billing Address</th>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <strong>First Name:</strong> ${response.invoice.product_shipping_address.product_shipping_first_name}<br>
                                                                <strong>Last Name:</strong>  ${response.invoice.product_shipping_address.product_shipping_last_name}<br>
                                                                <strong>Email:</strong>  ${response.invoice.product_shipping_address.product_shipping_email}<br>
                                                                <strong>Phone Number:</strong>  ${response.invoice.product_shipping_address.product_shipping_phone_number}<br>
                                                                <strong>Address:</strong> ${response.invoice.product_shipping_address.product_shipping_address}<br>
                                                                <strong>Country:</strong> ${response.invoice.shipping_country}<br>
                                                                <strong>State:</strong> ${response.invoice.shipping_state}<br>
                                                                <strong>City:</strong> ${response.invoice.shipping_city}<br>
                                                                <strong>Pincode:</strong>  ${response.invoice.product_shipping_address.product_shipping_zip_code}
                                                            </td>
                                                            <td>
                                                                <strong>First Name:</strong> ${response.invoice.product_billing_address.billing_first_name}<br>
                                                                <strong>Last Name:</strong> ${response.invoice.product_billing_address.billing_last_name}<br>
                                                                <strong>Email:</strong> ${response.invoice.product_billing_address.billing_email}<br>
                                                                <strong>Phone Number:</strong> ${response.invoice.product_billing_address.billing_phone_number}<br>
                                                                <strong>Address:</strong> ${response.invoice.product_billing_address.billing_address}<br>
                                                                <strong>Country:</strong> ${response.invoice.billing_country}<br>
                                                                <strong>State:</strong> ${response.invoice.billing_state}<br>
                                                                <strong>City:</strong> ${response.invoice.billing_city}<br>
                                                                <strong>Pincode:</strong> ${response.invoice.product_billing_address.billing_zip_code}
                                                            </td>
                                                        </tr>
                                                    </table>

                                                    <div class="section-title">Products</div>
                                                    <table class="products">
                                                        <tr>
                                                            <th>Product</th>
                                                            <th>Unit Price</th>
                                                            <th>Quantity</th>
                                                            <th>GST</th>
                                                            <th>Total</th>
                                                        </tr>
                                                        <tr>
                                                            <td><img src="https://via.placeholder.com/50" alt="Product"> ${response.invoice.product_name}</td>
                                                            <td>${response.invoice.amount}</td>
                                                            <td>1</td>
                                                            <td>${response.invoice.gst}</td>
                                                            <td>${response.invoice.amount}</td>
                                                        </tr>
                                                    </table>

                                                    <table class="total-table">
                                                        <tr>
                                                            <td>Subtotal</td>
                                                            <td>${response.invoice.amount}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>GST</td>
                                                            <td>0</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Shipping</td>
                                                            <td>0</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Coupon Discount</td>
                                                            <td>0.00</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Total Discount</td>
                                                            <td>0.00</td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Total</strong></td>
                                                            <td><strong>${response.invoice.amount}</strong></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            `)
                                            
                                        } else {
                                            alert(response.message);
                                            // placeOrderBtn.prop('disabled', false);
                                        }
                                    },
                                    error: function() {
                                        alert('An error occurred while verifying the payment.');
                                        // placeOrderBtn.prop('disabled', false);
                                    }
                                });
                            },
                            theme: {
                                color: '#93c84a'
                            },
                            modal: {
                                ondismiss: function() {
                                    // placeOrderBtn.prop('disabled', false);
                                }
                            }
                        };
                        let rzp = new Razorpay(options);
                        rzp.open();
                    } else {
                        showToast('success', 'Success', response.message);
                        // window.location.href = response.redirect;
                        $('#productModal').modal('show');
                        $('#products').append(`
                    `);
                    }
                },
                error: function(err) {
                    console.log(err)
                }
            });
        }

        $('#country_id').trigger('change');

        $('#sponsor_id').on('keyup', function() {

            let sponsor_id = $('#sponsor_id').val();
            $('#sponsor_name').val('');
            $('#sponsor_user_id').val('');

            if (sponsor_id.length <= 4) {
                return;
            }
            $.ajax({
                url: "{{ route('get.sponsor') }}",
                type: "POST",
                cache: false,
                data: {
                    _token: "{{ csrf_token() }}",
                    sponsor_id: sponsor_id
                },
                success: function(response) {
                    if (response.status == true) {
                        $('#sponsor_name').val(response.sponsor_name);
                        $('#sponsor_user_id').val(response.user_id);
                    }
                    if (response.status == false) {
                        $.each(response.msg, function(index, message) {
                            errorAlert(message);
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });

        });

        $('#submit-sponsor').on('click',function(){

            let sponsor_id = $('#sponsor_id').val();
            let sponsor_name = $('#sponsor_name').val();

            if (sponsor_id == null  || sponsor_id == '') {
                Swal.fire({
                    icon: 'error', // 'success', 'error', 'warning', 'info', 'question'
                    title: 'error',
                    html: 'Referral ID is require',
                    showCloseButton: true,
                    confirmButtonText: 'OK'
                });
                return false;
            }
            $.ajax({
                url: "{{ route('get.membership.sponsor.store') }}",
                type: "POST",
                cache: false,
                data: {
                    _token: "{{ csrf_token() }}",
                    sponsor_id: sponsor_id,
                    sponsor_name : sponsor_name
                },
                success: function(response) {
                    if (response.status == true) {
                        $('#addressModal').modal('hide');
                        $('#kycModal').modal('show');
                    }
                    if (response.status == false) {
                        Swal.fire({
                            icon: 'error', // 'success', 'error', 'warning', 'info', 'question'
                            title: 'error',
                            html: 'Something Went wrong',
                            showCloseButton: true,
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });

        // KYC
        // Aadhaar verify button
        $('#verify_aadhaar').click(function() {
            const aadhaar = $('#aadhaar_number').val();
            if (aadhaar.length !== 12) {
                alert('Please enter a valid 12-digit Aadhaar number.');
                return;
            }

            // Example AJAX request to verify Aadhaar
            $.ajax({
                url: "{{route('verify.aadhaar')}}",
                method: 'POST',
                data: {
                    aadhaar_number: aadhaar,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status === true) {
                        $('#aadhaar_otp_field').show();
                        $('#aadhaar_status').html('<i class="fas fa-spinner fa-spin text-warning"></i> OTP sent');
                    } else {
                        $('#aadhaar_status').html('<span class="text-danger">Verification failed</span>');
                    }
                }
            });
        });

        // Aadhaar OTP submission
        $('#submit_aadhaar_otp').click(function() {
            const otp = $('#aadhaar_otp').val();

            $.ajax({
                url: "{{route('verify.aadhaar.otp')}}",
                method: 'POST',
                data: {
                    otp: otp,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status == true) {
                        $('#aadhaar_status').html('<i class="fas fa-check-circle text-success fa-2x"></i>');
                        $('#aadhaar_otp_field').hide();
                    } else {
                        $('#aadhaar_status').html('<span class="text-danger">Invalid OTP</span>');
                    }
                }
            });
        });

        // PAN verification
        $('#verify_pan').click(function() {
            const pan = $('#pan_number').val();
            if (pan.length !== 10) {
                alert('Please enter a valid PAN number.');
                return;
            }

            $.ajax({
                url: "{{route('verify.pan')}}",
                method: 'POST',
                data: {
                    pan_number: pan,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status == true) {
                        $('#pan_status').html('<i class="fas fa-check-circle text-success fa-2x"></i>');
                    } else {
                        $('#pan_status').html('<span class="text-danger">Invalid PAN</span>');
                    }
                }
            });
        });

        // Bank verification
        $('#verify_bank').click(function() {
            const acc = $('#account_number').val();
            const ifsc = $('#ifsc_code').val();
            if (!acc || !ifsc) {
                alert('Please enter both Account Number and IFSC Code.');
                return;
            }

            $.ajax({
                url: "{{route('verify.bank')}}",
                method: 'POST',
                data: {
                    account_number: acc,
                    ifsc_code: ifsc,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.status == true) {
                        $('#bank_status').html('<i class="fas fa-check-circle text-success fa-2x"></i>');
                        $('#bank_name').text(response.bank_name);
                        $('#customer_id').text(response.customer_id);
                        $('.bank_name').val(response.bank_name);
                        $('.customer_id').val(response.customer_id);
                        $('#bank_details').show();
                    } else {
                        $('#bank_status').html('<span class="text-danger">Bank verification failed</span>');
                    }
                }
            });
        });

        // KYC Submit
        $('#kycForm').on('submit',function(e){
            e.preventDefault();

            let formData = $(this).serialize();
            formData += '&user_id=' + encodeURIComponent(user_id);
            $.ajax({
                url: "{{ route('kyc.store') }}",
                type: "POST",
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(res) {
                    if (res.status == true) {

                        if(user_plan.length > 0){
                            $('#kycModal').modal('hide');
                            planStoreWallet();
                        }else{
                            $('#kycModal').modal('hide');
                            processPayment();
                        }
                    }
                    if (res.status == false) {
                        $.each(res.msg, function(index, message) {
                            errorAlert(message);
                        });
                    }
                }
            });
        });

        function planStoreWallet(){

            let planId = 0;

            Swal.fire({
                icon: 'question',
                title: 'Confirm Purchase',
                html: `
                    Are you sure you want to purchase this plan?<br>
                    <strong>Note:</strong> The plan amount will be deducted from your wallet after confirmation.
                `,
                showCancelButton: true,
                confirmButtonText: 'Yes, Purchase',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("get.membership.store.wallet") }}',
                        type: 'POST',
                        data: {
                            plan_id: planId,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {

                            if(response.status == true){
                                showToast('success', 'Success', response.message);

                                // let products = response.products;
                                $('#products').empty();
                                $('#productModal').modal('hide');
                                // setTimeout(function() {
                                //     window.location.href = response.redirect;
                                // }, 3000);

                                $('#invoiceModal').modal('show');
                                $('#invoice').html(`
                                    <div class="invoice-container">
                                        <div class="section-title">Order Details</div>
                                        <div class="order-number">Order Number: #${response.invoice.order_number}</div>

                                        <table class="details">
                                            <tr>
                                                <td><strong>Status</strong></td>
                                                <td>${response.invoice.status}</td>
                                                <td><strong>Payment Method</strong></td>
                                                <td>${response.invoice.payment_method}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Payment Status</strong></td>
                                                <td>${response.invoice.payment_status}</td>
                                                <td><strong>Date</strong></td>
                                                <td>${response.invoice.payment_date}</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Updated</strong></td>
                                                <td colspan="3">1 minute ago</td>
                                            </tr>
                                        </table>

                                        <table class="addresses">
                                            <tr>
                                                <th>Shipping Address</th>
                                                <th>Billing Address</th>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <strong>First Name:</strong> ${response.invoice.product_shipping_address.product_shipping_first_name}<br>
                                                    <strong>Last Name:</strong>  ${response.invoice.product_shipping_address.product_shipping_last_name}<br>
                                                    <strong>Email:</strong>  ${response.invoice.product_shipping_address.product_shipping_email}<br>
                                                    <strong>Phone Number:</strong>  ${response.invoice.product_shipping_address.product_shipping_phone_number}<br>
                                                    <strong>Address:</strong> ${response.invoice.product_shipping_address.product_shipping_address}<br>
                                                    <strong>Country:</strong> ${response.invoice.shipping_country}<br>
                                                    <strong>State:</strong> ${response.invoice.shipping_state}<br>
                                                    <strong>City:</strong> ${response.invoice.shipping_city}<br>
                                                    <strong>Pincode:</strong>  ${response.invoice.product_shipping_address.product_shipping_zip_code}
                                                </td>
                                                <td>
                                                    <strong>First Name:</strong> ${response.invoice.product_billing_address.billing_first_name}<br>
                                                    <strong>Last Name:</strong> ${response.invoice.product_billing_address.billing_last_name}<br>
                                                    <strong>Email:</strong> ${response.invoice.product_billing_address.billing_email}<br>
                                                    <strong>Phone Number:</strong> ${response.invoice.product_billing_address.billing_phone_number}<br>
                                                    <strong>Address:</strong> ${response.invoice.product_billing_address.billing_address}<br>
                                                    <strong>Country:</strong> ${response.invoice.billing_country}<br>
                                                    <strong>State:</strong> ${response.invoice.billing_state}<br>
                                                    <strong>City:</strong> ${response.invoice.billing_city}<br>
                                                    <strong>Pincode:</strong> ${response.invoice.product_billing_address.billing_zip_code}
                                                </td>
                                            </tr>
                                        </table>

                                        <div class="section-title">Products</div>
                                        <table class="products">
                                            <tr>
                                                <th>Product</th>
                                                <th>Unit Price</th>
                                                <th>Quantity</th>
                                                <th>GST</th>
                                                <th>Total</th>
                                            </tr>
                                            <tr>
                                                <td><img src="https://via.placeholder.com/50" alt="Product"> ${response.invoice.product_name}</td>
                                                <td>${response.invoice.amount}</td>
                                                <td>1</td>
                                                <td>${response.invoice.gst}</td>
                                                <td>${response.invoice.amount}</td>
                                            </tr>
                                        </table>

                                        <table class="total-table">
                                            <tr>
                                                <td>Subtotal</td>
                                                <td>${response.invoice.amount}</td>
                                            </tr>
                                            <tr>
                                                <td>GST</td>
                                                <td>0</td>
                                            </tr>
                                            <tr>
                                                <td>Shipping</td>
                                                <td>0</td>
                                            </tr>
                                            <tr>
                                                <td>Coupon Discount</td>
                                                <td>0.00</td>
                                            </tr>
                                            <tr>
                                                <td>Total Discount</td>
                                                <td>0.00</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total</strong></td>
                                                <td><strong>${response.invoice.amount}</strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                `)
                            }

                            if(response.success == false){
                                Swal.fire({
                                icon: 'error',
                                title: 'Purchase Failed',
                                    text: response.message
                                });
                            }
                            
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Purchase Failed',
                                text: xhr.responseJSON?.message || 'Something went wrong. Please try again later.'
                            });
                        }
                    });
                }
            });
        }

    });
</script>
@endsection
@endsection