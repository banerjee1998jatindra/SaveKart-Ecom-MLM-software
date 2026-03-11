@extends('layouts.app')

@section('title', 'Update Hsn Code')

@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">Hsn Code</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item" aria-current="page">Product Management</li>
                    <li class="breadcrumb-item" aria-current="page">Hsn Code</li>
                    <li class="breadcrumb-item active" aria-current="page">Update Hsn Code</li>
                </ol>
            </div>
            <ul class="nav nav-tabs page-header-tab">
                <li class="nav-item">
                    <a class="btn btn-info" href="{{ route('products.hsn.code') }}">
                        <i class="fa fa-arrow-left fa-sm"></i> Back</a>
                    </li>
            </ul>
        </div>
    </div> 
</div>    

<form action="{{ route('products.hsn.code.create.update') }}" method="post" >
    @csrf
    <div class="section-body mt-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">HSN code Details</h3>
                        </div>
                        <input type="hidden"  name="id"  value="{{ $hsnCode->id }}">
                        <div class="card-body">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="hsn_code">HSN Code *</label>
                                    <input type="text" class="form-control @error('hsn_code') is-invalid @enderror" 
                                        id="hsn_code" name="hsn_code" value="{{ $hsnCode->hsn_code }}" required>
                                    @error('hsn_code')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="percentage">Percentage *</label>
                                    <input type="text" class="form-control @error('percentage') is-invalid @enderror" 
                                        id="percentage" name="percentage" value="{{ $hsnCode->percentage }}" required>
                                    @error('percentage')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row clearfix">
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

@endsection