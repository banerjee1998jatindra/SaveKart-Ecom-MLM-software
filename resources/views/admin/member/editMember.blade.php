@extends('layouts.app')

@section('title','Edit Member')

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/admin-assets/plugins/dropify/css/dropify.min.css') }}">
@endsection

@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">Edit Member</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('mlm.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.member.members') }}">Members</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Member</li>
                </ol>
            </div>
            <ul class="nav nav-tabs page-header-tab">
                <li class="nav-item"><a class="btn btn-info" href="{{ route('admin.member.members') }}"><i class="fa fa-arrow-left me-2"></i>Back</a></li>
            </ul>
        </div>
    </div>
</div>
<div id="error_alert"></div>
<form action="#" method="post" id="submitForm" enctype="multipart/form-data">
    @csrf
    <div class="section-body mt-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Member Information</h3>
                            <div class="card-options ">
                            </div>
                        </div>
                        <input type="hidden" name="id" value="{{$data->id}}">
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Sponsor ID <span class="text-danger">*</span></label>
                                <div class="col-md-9 d-flex">
                                    <input type="number" 
                                        class="form-control me-2" 
                                        style="width: 40%;" 
                                        placeholder="Enter Referral ID" 
                                        name="sponsor_id" 
                                        id="sponsor_id" 
                                        value="{{$data->parent->sponsor_id ?? ''}}"
                                        required>

                                    <input type="text" 
                                        class="form-control" 
                                        style="width: 60%;" 
                                        placeholder="Referral Name" 
                                        id="sponsor_name" 
                                        name="sponsor_name" 
                                        value="{{ ($data->parent->first_name ?? '') . ' ' . ($data->parent->last_name ?? '') }}"
                                        readonly>
                                </div>
                                <input type="hidden" name="sponsor_user_id" id="sponsor_user_id" value="{{$data->parent->id ?? ''}}">
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Name <span class="text-danger">*</span></label>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" value="{{$data->first_name.' '.$data->last_name}}" placeholder="Enter Member Full name" name="name" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Email <span class="text-danger">*</span></label>
                                <div class="col-md-9">
                                    <input type="email" class="form-control" value="{{$data->email}}" placeholder="Enter email" name="email" required readonly>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Phone <span class="text-danger"></span></label>
                                <div class="col-md-9">
                                    <input type="phone" class="form-control" value="{{$data->phone}}" placeholder="Enter mobile number" name="phone" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Password <span class="text-danger"></span></label>
                                <div class="col-md-9">
                                    <input type="password" class="form-control" value="{{$data->decode_password}}" placeholder="Enter password" name="password" >
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label">Confirm Password <span class="text-danger"></span></label>
                                <div class="col-md-9">
                                    <input type="password" class="form-control" value="{{$data->decode_password}}" placeholder="Enter password" name="password_confirmation" >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Member Image</h3>
                            <div class="card-options ">
                                <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                <a href="#" class="card-options-remove" data-toggle="card-remove"><i class="fe fe-x"></i></a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="clearfix">
                                <div class="form-group">
                                    <input type="file" class="dropify" name="image">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Save & Publish</h3>
                            <div class="card-options ">
                                <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                <a href="#" class="card-options-remove" data-toggle="card-remove"><i class="fe fe-x"></i></a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row clearfix">
                                <div class="col-sm-12 mb-3">
                                    <label class="form-label mb-3 d-flex">Status</label>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" id="is_visible1" name="is_visible" class="form-check-input" value="1" {{$data->status == 1 ? 'checked' : '' }} >
                                        <label class="form-check-label" for="is_visible1">Active</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input type="radio" id="is_visible2" name="is_visible" class="form-check-input" value="0" {{$data->status == 0 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_visible2">Inactive</label>
                                    </div>
                                </div>

                                <div class="col-sm-12">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                                </div>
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

        $('#sponsor_id').on('keyup', function() {
            $('#error_alert').text('');
            $('#sponsor_name').val('');
            let sponsor_id = $(this).val();

            if (sponsor_id.length <= 4){
                return;
            }

            $.ajax({
                url: "{{ route('admin.member.update') }}",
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
                },
                error: function(err) {
                    console.log(err);
                }
            });
        });

        $('#submitForm').on('submit',function(e){
            e.preventDefault();
            let formData = new FormData(this); 
            $.ajax({
                url:"{{route('admin.member.update')}}",
                type:"POST",
                data: formData,
                cache:false,
                contentType: false,
                processData: false,
                success:function(response){
                    if (response.status ) {
                        $('#error_alert').text('');
                        Swal.fire({
                            icon: 'success', // 'success', 'error', 'warning', 'info', 'question'
                            title: 'Successfully',
                            html: response.message,
                            showCloseButton: true,
                            confirmButtonText: 'OK'
                        })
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
    });
</script>
@endsection