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
</style>    
    @endsection

    @section('content')

    <div class="section-body">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div class="header-action">
                    <h1 class="page-title">Create Membership Plan</h1>
                    <ol class="breadcrumb page-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.membership.index') }}">Membership</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Add Membership</li>
                    </ol>
                </div>
                <ul class="nav nav-tabs page-header-tab">
                    <li class="nav-item"><a class="btn btn-info" href="{{ route('admin.membership.index') }}"><i class="fa fa-arrow-left me-2"></i>Back</a></li>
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
                            <div id="error_alert"></div>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <div class="col-md-6">
                                    <label class="col-form-label">Plan ID</label>
                                    <input 
                                        type="text" 
                                        name="plan_id" 
                                        id="plan_id" 
                                        class="form-control" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                        placeholder="Enter Plan ID"  
                                        required
                                        
                                    >
                                </div>
                                <div class="col-md-6">
                                    <label class="col-form-label">Plan Name</label>
                                    <input 
                                        type="text" 
                                        name="plan_name" 
                                        id="plan_name" 
                                        class="form-control"
                                        placeholder="Enter Plan Name"  
                                        required
                                    >
                                </div>
                                <div class="col-md-6">
                                    <label class=" col-form-label">Invest Amount</label>
                                    <input 
                                        type="text" 
                                        name="invest_amount"  
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                        class="form-control" 
                                        placeholder="Enter Invest Amount" 
                                        required
                                        
                                    >
                                </div>
                                <div class="col-md-6">
                                    <label class="col-form-label">MAX RETURN AMOUNT</label>
                                    <input 
                                        type="text  " 
                                        name="return_amonut" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                        id="return_amonut" 
                                        placeholder="Return Amount"
                                        class="form-control" 
                                        required
                                    >
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-6">
                                    <label class=" col-form-label">Direct Register</label>
                                    <input 
                                    type="text" 
                                        name="direct_register" 
                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                        id="direct_register" 
                                        class="form-control" 
                                        placeholder="Enter number of direct register"
                                        required
                                    >
                                </div>
                                <div class="col-md-6">
                                    <label class=" col-form-label">Select Product</label>
                                    <select class="form-control input-height" name="product_ids[]" id="product_ids" multiple  required>
                                        @foreach($products as $row)
                                        <option value="{{$row->id}}">{{$row->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-form-label">Descriptions</label>
                                <div id="description-wrapper" class="col-md-12">
                                    <div class="description-group mb-2 ">
                                        <textarea name="description[]" class="form-control" placeholder="Enter description..."></textarea>
                                    </div>
                                </div>

                            </div>
                            <button type="button" id="add_more_description" class="btn btn-sm btn-success mt-2">+ Add More</button>
                        </div>
                    </div>
                </div>
                <!-- Right Card -->
                <div class="col-lg-4 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Image</h3>
                            <div id="error_alert"></div>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <div class="clearfix">
                                    <div class="form-group">
                                        <input type="file" class="dropify" name="image">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-6">
                                    <div class="col-sm-12 mb-3">
                                        <label class="form-label mb-3 d-flex">Visibility</label>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="is_visible1" name="is_visible" class="form-check-input" value="active" checked>
                                            <label class="form-check-label" for="is_visible1">Show</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" id="is_visible2" name="is_visible" class="form-check-input" value="inactive">
                                            <label class="form-check-label" for="is_visible2">Hide</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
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

    @endsection

    @section('script')
    
<script src="{{ asset('assets/admin-assets/plugins/dropify/js/dropify.min.js') }}"></script>
<script src="{{ asset('assets/admin-assets/page-assets/js/form/dropify.js') }}"></script>
    <script>
        $(document).ready(function(){
            $('#product_ids').select2({
                placeholder: 'Select one or more products',
                allowClear: true
            });

            $('#add_more_description').on('click', function() {
                let newField = `
                    <div class="description-group mb-2">
                        <textarea name="description[]" class="form-control" placeholder="Enter description..."></textarea>
                        <button type="button" class="btn btn-sm btn-danger mt-1 remove-desc">Remove</button>
                    </div>
                `;
                $('#description-wrapper').append(newField);
            });

            // Remove description field
            $(document).on('click', '.remove-desc', function(){
                $(this).closest('.description-group').remove();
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
                    url:"{{route('admin.membership.submit')}}",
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
                                html: response.msg,
                                showCloseButton: true,
                                confirmButtonText: 'OK'
                            });
                        }
                        
                        if(response.status == false){
                            $.each(response.msg, function(index, message) {
                                errorAlert(message);
                            });
                        }
                    },
                    error:function(err){
                        console.log(err)
                    }
                });
            });
        })
    </script>
    @endsection