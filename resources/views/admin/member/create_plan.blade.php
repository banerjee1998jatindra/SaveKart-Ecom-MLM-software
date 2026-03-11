@extends('layouts.app')

    @section('title') Create Membership @endsection
    
    @section('style')
    <link rel="stylesheet" href="{{ asset('assets/admin-assets/plugins/dropify/css/dropify.min.css') }}">
<style>
    .description-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .description-group textarea {
        flex: 1;
        resize: none;
    }

    .description-group .remove-desc {
        height: 38px;
        white-space: nowrap;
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

    .variation-option.active {
    border: 2px solid #007bff;
    background-color: #007bff;
    color: white;
    box-shadow: 0 0 5px rgba(0,123,255,0.5);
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
        padding: 6px 10px;
        min-width: 36px;
        min-height: 36px;
        font-size: 14px;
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
</style>    
    @endsection

    @section('content')

    <div class="section-body">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div class="header-action">
                    <h1 class="page-title">Create Members Plan</h1>
                    <ol class="breadcrumb page-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.member.index') }}">Members</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create Member Plan</li>
                    </ol>
                </div>
                <ul class="nav nav-tabs page-header-tab">
                    <li class="nav-item"><a class="btn btn-info" href="{{ route('admin.member.index') }}"><i class="fa fa-arrow-left me-2"></i>Back</a></li>
                </ul>
            </div>
        </div>
    </div>

    <form id="submitForm" enctype="multipart/form-data">
    @csrf
    <div class="section-body mt-4">
        <div class="container-fluid">
            <div class="row">
                <!-- Left Card -->
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Membership Information</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <div class="col-md-6">

                                    <label class=" col-form-label">Select User</label>
                                    <select class="form-control input-height" name="user_id" id="user_id"  required>
                                        <option value="" selected>---select---</option>
                                        @foreach($users as $row)
                                            <option value="{{$row->id}}">{{$row->first_name.' '.$row->last_name}}</option>
                                        @endforeach
                                    </select>

                                    <label class=" col-form-label">Enter Billing Address</label>
                                    <input type="text" name="billing_address" id="billing_address" class="form-control" placeholder="Enter Invest Amount" required>
                                   
                                </div>
                                <div class="col-md-6">
                                    <label class=" col-form-label">Select Plan</label>
                                    <select class="form-control input-height" name="plan_id" id="plan_id" required>
                                        <option value="" selected>---select plan---</option>
                                        @foreach($memberships as $row)
                                            <option value="{{$row->id}}">{{$row->plan_name}}</option>
                                        @endforeach
                                    </select>
                                    <label class=" col-form-label">Choose Payments Method</label>
                                    <select class="form-control input-height" name="payment_method" id="payment_method" required>
                                        <option value="" selected disabled>---select---</option>
                                        <option value="cash">Cash</option>
                                        <option value="online">Online</option>
                                    </select>
                                </div>

                                <div class="col-md-6 payment_details d-none">
                                    <label class=" col-form-label">Enetr Payment Details</label>
                                    <input type="text" name="payment_detail" id="payment_detail" class="form-control" placeholder="Enter Payment Details">

                                </div>
                                <div class="col-md-6">
                                    <label class=" col-form-label">Payment Date</label>
                                    <input type="date" name="payment_date" id="payment_date" class="form-control" require>

                                </div>

                                <div class="col-md-6">
                                    <label class=" col-form-label">Select Products</label>
                                    <select class="form-control input-height" name="product_id" id="product_id" required>
                                        <option value="" selected disabled>---select---</option>
                                    </select>
                                </div>
                                <input type="hidden" name="option_id" id="option_id">
                                <input type="hidden" name="variation_id" id="variation_id">
                                <div class="col-md-6">
                                    <label class="col-form-label">Descriptions</label>
                                    <div id="description-wrapper" class="col-md-12">
                                        <div class="description-group mb-2 ">
                                            <textarea name="description" id="description" class="form-control" placeholder="Enter description..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Card -->
                <div class="col-lg-4 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Membership Detetails</h3>
                        </div>
                        <div class="card-body">
                            <div id="user_name"></div>
                            <div id="plan_details"></div>
                            <div id="shipping_address"></div>
                            <div id="product_details"></div>
                            <div id="payment_method_container"></div>
                            <div id="payment_details_container"></div>
                            <div id="payment_date_container"></div>


                            <div class="col-sm-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </form>

    <div class="modal fade" id="addressModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-4">
                <form id="addressForm">
                    <h5 class="mb-3 text-danger">Please make sure to enter your correct shipping address. Your plan purchase and free product will be delivered to this address.</h5>
                    <div id="error_alert"></div>
                    <div id="existing-addresses">
                            
                        <div id="old_address"></div>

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

    <!-- Product Variation Modal -->
    <div class="modal fade" id="ProductVariationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content p-4">
                <div class="modal-header">
                    <h5 class="modal-title">Choose Product Variation</h5>
                </div>
                <div id="productVariation"></div>
                <span class="availabillity-text text-danger"></span>
            </div>
        </div>
    </div>

    @endsection
    @section('script')
    
    <script src="{{ asset('assets/admin-assets/plugins/dropify/js/dropify.min.js') }}"></script>
    <script src="{{ asset('assets/admin-assets/page-assets/js/form/dropify.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    
    @include('layouts.scripts.locations')
    <script>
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
        $(document).ready(function(){

            const memberships = @json($memberships);

            $('#user_id').select2({
                placeholder: 'Select one or more products',
                allowClear: true
            });

            $('#plan_id').select2({
                placeholder: 'Select one or more products',
                allowClear: true
            });

            // Get User Name
            $('#user_id').on('change',function(){
                let name = $(this).find('option:selected').text();
                $('#user_name').html(`
                    <h6>Member Name: <spna>${name}</span></h6>
                `)
            });

            // Get Plan Details
            $('#plan_id').on('change',function(){
                let id = $(this).val();
                let matchedMemberships = memberships.filter(function(membership) {
                    return membership.id == id;
                });
                $('#product_id').empty();
                if (matchedMemberships.length > 0) {

                    let investAmount = matchedMemberships[0].invest_amount;
                    let returnAmount = matchedMemberships[0].return_amonut;
                    let planName = matchedMemberships[0].plan_name;
                    $('#plan_details').html(`
                        <h6>Plan Name: <spna>${planName}</span></h6>
                        <h6>Invest Amount: <spna>${investAmount}</span></h6>
                        <h6>Return Amount: <spna>${returnAmount}</span></h6>
                    `)

                    let membership = matchedMemberships[0];
                    $('#product_id').append('<option value="">Select Product</option>');
                    membership.membership_products.forEach(function(item) {
                        if (item.product && item.product.id && item.product.name) {
                            $('#product_id').append(
                                `<option value="${item.product.id}">${item.product.name}</option>`
                            );
                        }
                    });
                }
            });

            $('#billing_address').on('keyup',function(){
                let user_id = $('#user_id').val();
                if(!user_id){
                    Swal.fire({
                        icon: 'error', // 'success', 'error', 'warning', 'info', 'question'
                        title: 'Error',
                        html: "User Not Found Please Choose User.",
                        showCloseButton: true,
                        confirmButtonText: 'OK'
                    });
                    return false;
                }
                $.ajax({
                    url:"{{route('admin.member.get.user.address')}}",
                    type:"POST",
                    data: {user_id:user_id,"_token": "{{ csrf_token() }}"},
                    cache:false,
                    success:function(response){
                        if (response.status) {
                            let html = '';
                            response.address.forEach(function(addr) {
                                html += `
                                    <div class="form-check mb-2">
                                        <input class="form-check-input address-radio" id="address_${addr.id}" type="radio" name="address_id" value="${addr.id}" ${addr.is_default ? 'checked' : ''}>
                                        <label class="form-check-label" for="address_${addr.id}">
                                            <strong>${addr.billing_first_name} ${addr.billing_last_name ?? ''}</strong><br>
                                            ${addr.full_address}<br>
                                            ${addr.billing_phone_number}
                                        </label>
                                    </div>
                                `;
                            });
                            $('#old_address').html(html);
                        }
                    },
                    error:function(err){
                        console.log(err)
                    }
                });
                $('#addressModal').modal('show');
            });

            $(document).on('change', '.address-radio', function() {
                if($(this).val() == 'new') {
                    $('#new-address-fields').slideDown();
                } else {
                    $('#new-address-fields').slideUp();
                }
            });

            $('#addressForm').submit(function(e) {
                e.preventDefault();
                $('#error_alert').text('');
                let checkedRadio = $('.address-radio:checked');

                // Get its value and id
                let value = checkedRadio.val();
                let id = checkedRadio.attr('id');

                if(value == 'new'){
                    let formData = $(this).serialize() + '&user_id=' + encodeURIComponent($('#user_id').val());
                    
                    $.ajax({
                        url: "{{ route('admin.member.store.user.address') }}",
                        type: "POST",
                        data: formData,
                        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                        success: function(res){
                            if(res.status){
                                $('#addressModal').modal('hide');
                                let data = {};
                                formData.split('&').forEach(function(pair) {
                                    let [key, value] = pair.split('=');
                                    data[key] = decodeURIComponent(value.replace(/\+/g, ' '));
                                });

                                let country = $('#country_id').find('option:selected').text();
                                let state = $('#state_id').find('option:selected').text();
                                let city = $('#city_id').find('option:selected').text();

                                let fullName = `${data.first_name || ''} ${data.last_name || ''}`.trim();
                                let address = `${data.address?.replace(/\r?\n|\r/g, ' ') || ''}, ${data.pincode || ''}, ${country || ''}, ${state || ''}, ${city || ''}`;
                                let phone = data.phone || '';
                                let formatted = `${fullName}${address}${phone}`;
                                $('#shipping_address').html(`
                                    <h6>Shipping Address: <spna>${formatted}</span></h6>
                                `);
                                // var trimmedString = $.trim(formatted);
                                formatted = formatted.replace(/\s+/g, ' ').trim();

                                $('#billing_address').val(formatted);
                            }
                            if(res.status == false){
                                $.each(res.msg, function(index, message) {
                                    errorAlert(message);
                                });
                            }
                        }
                    });
                }else{
                    let text = $('label[for="' + id + '"]').text();
                    $('#shipping_address').html(`
                        <h6>Shipping Address: <spna>${text}</span></h6>
                    `);
                    text = text.replace(/\s+/g, ' ').trim();
                    $('#billing_address').val(text);
                    $('#addressModal').modal('hide');
                }
            });

            $('#product_id').on('change',function(){
                let product_id = $(this).val();
                $.ajax({
                    url: "{{ route('admin.member.get.product.variation') }}",
                    type: "POST",
                    data: {product_id:product_id},
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    success: function(res){
                         if (res.status) {

                            $('#productVariation').html(''); // clear old data

                            if (res.product_type === 'attribute') {

                                $('#ProductVariationModal').modal('show');

                                let html = '';
                                res.variations.forEach(function (variation) {
                                    html += `<div class="pd_clr">
                                                <h4>${variation.name}:</h4>
                                                <div class="d-flex">`;

                                    variation.options.forEach(function (option) {

                                        if (option.variation_type === 'color') {
                                            html += `
                                                <a href="#" class="color-option variation-option"
                                                    data-option-id="${option.id}"
                                                    data-price="${option.price}"
                                                    data-variation-id="${variation.id}"
                                                    data-variation-name="${variation.name}"
                                                    data-option-value="${option.value}"
                                                    data-option-stock="${option.stock}"
                                                    style="background:${option.value};
                                                        width:30px;
                                                        height:30px;
                                                        border-radius:50%;
                                                        display:inline-block;">
                                                </a>
                                            `;
                                        } else if (option.variation_type === 'image') {
                                            html += `
                                                <a href="#" class="image-option variation-option"
                                                    data-option-id="${option.id}"
                                                    data-price="${option.price}"
                                                    data-variation-id="${variation.id}"
                                                    data-variation-name="${variation.name}"
                                                    data-option-value="${option.value}"
                                                    data-option-stock="${option.stock}">
                                                    
                                                    <img src="/storage/${option.value}" 
                                                        alt="${option.value}"
                                                        width="40"
                                                        height="40"
                                                        style="border-radius:6px; border:1px solid #ddd;">
                                                </a>
                                            `;
                                        } else {

                                            html += `
                                                <a href="#" class="text-option variation-option"
                                                    data-option-id="${option.id}"
                                                    data-price="${option.price}"
                                                    data-variation-id="${variation.id}"
                                                    data-variation-name="${variation.name}"
                                                    data-option-value="${option.value}"
                                                    data-option-stock="${option.stock}"
                                                    style="padding:5px 10px; border:1px solid #ddd; border-radius:6px;">
                                                    ${option.value}
                                                </a>
                                            `;
                                        }
                                    });
                                    html += `</div></div>`;
                                });
                                $('#productVariation').append(html);
                            } else {
                                $('#product_details').html(`
                                    <h6>Selected Product: <span>${res.product_name}</span></h6>
                                `);
                            }
                        }
                    }
                });
            });

            $(document).on('click', '.variation-option', function (e) {
                e.preventDefault();
                console.log('ok');
                
                if ($(this).hasClass('disabled')) return;
                
                $('.variation-option').removeClass('active');
                $(this).addClass('active');
        

                variationOptionStock =  $(this).data("option-stock");
                if(0 < variationOptionStock){
                    // $('.availabillity-text').text('IN STOCK')
                }else{
                    $('.availabillity-text').text('OUT OF STOCK')
                    return false;
                }
                $('#variation_id').val($(this).data('option-id'));
                $('#option_id').val($(this).data('variation-id'));
                $('#ProductVariationModal').modal('hide');

            });

            $('#payment_method').on('change',function(){
                let value = $(this).val();
                $('#payment_method_container').html(`
                    <h6>Paymet Method: <spna>${value}</span></h6>
                `);
                $('#payment_details_container').empty();
                $('#payment_date_container').empty();
                $('#payment_detail').val('');

                if(value == 'online'){
                    $('.payment_details').removeClass('d-none');
                    $('#payment_detail').attr('require',true);
                }else{
                    $('.payment_details').addClass('d-none');
                }

            });

            $('#payment_detail').on('keyup',function(){
                let value = $(this).val();
                $('#payment_details_container').html(`
                    <h6>Paymet Details: <spna>${value}</span></h6>
                `);

            });

            $('#payment_date').on('keyup change',function(){
                let value = $(this).val();
                $('#payment_date_container').html(`
                    <h6>Paymet Method: <spna>${value}</span></h6>
                `);
            });

          
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            function errorAlert(text){
                $('#error_alert').append(`
                    <div class="alert alert-danger alert-dismissible fade show"  role="alert">
                        <span > ${text}</span>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                `);
            }


            $('#submitForm').on('submit',function(e){
                e.preventDefault();
                let formData = new FormData(this); 
                $.ajax({
                    url:"{{route('admin.member.store.plan')}}",
                    type:"POST",
                    data: formData,
                    cache:false,
                    contentType: false,
                    processData: false,
                    success:function(response){
                        if (response.status ) {
                            $('#error_alert').text('');
                            $('#submitForm').find('input, textarea, select').val('');
                            Swal.fire({
                                icon: 'success', // 'success', 'error', 'warning', 'info', 'question'
                                title: 'Successfully',
                                html: response.message,
                                showCloseButton: true,
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    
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
                                    // window.location.href = response.redirect;
                                }
                            });
                        }
                        
                        if(response.status == false){
                            $.each(response.msg, function(index, message) {
                                errorAlert(message);
                            });
                        }
                    },
                    error:function(err){
                    }
                });
            });
        })

        $('#country_id').trigger('change');
    </script>
    @endsection