@extends('layouts.app')
@section('title','mlm Dashboard')
@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">MLM Dashboard</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="#">{{ config('app.name', 'Laravel') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">MLM Dashboard</li>
                </ol>
            </div>
            <ul class="nav nav-tabs page-header-tab">
                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#admin-Dashboard">MLM Dashboard</a></li>
            </ul>
        </div>
    </div>
</div>

<div class="section-body mt-4">
    <div class="container-fluid">
        <div class="row clearfix row-deck">
            <div class="col-6 col-md-4 col-xl-3">
                <div class="card">
                    <div class="card-body ribbon">
                        <a href="{{ route('order.index') }}" class="my_sort_cut text-muted">
                            <i class="fa fa-users"></i>
                            <span class="text-primary">Total Members</span>
                            <span>{{$data['total_members']}}</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="card">
                    <div class="card-body ribbon">
                        <a href="{{ route('order.index') }}" class="my_sort_cut text-muted">
                            <i class="fa fa-users"></i>
                            <span class="text-warning">Active Members</span>
                            <span>{{$data['active_members']}}</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="card">
                    <div class="card-body ribbon">
                        <a href="{{ route('order.index') }}" class="my_sort_cut text-muted">
                            <i class="fa fa-money"></i>
                            <span class="text-danger">Today Business</span>
                            <span>₹ {{$data['today_business']}}</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="card">
                    <div class="card-body ribbon">
                        <a href="{{ route('order.index') }}" class="my_sort_cut text-muted">
                            <i class="fa fa-money"></i>
                            <span class="text-primary">Total Business</span>
                            <span>₹ {{$data['total_business']}}</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="card">
                    <div class="card-body ribbon">
                        <a href="{{ route('order.index') }}" class="my_sort_cut text-muted">
                            <i class="fa fa-money"></i>
                            <span>Payouts — Current Month</span>
                            <span>₹ {{$data['total_payouts_current_month']}}</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="card">
                    <div class="card-body ribbon">
                        <a href="{{ route('order.index') }}" class="my_sort_cut text-muted">
                            <i class="fa fa-money"></i>
                            <span>Total Payouts</span>
                            <span>₹ {{$data['total_payouts']}}</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl-3">
                <div class="card">
                    <div class="card-body ribbon">
                        <a href="{{ route('order.index') }}" class="my_sort_cut text-muted">
                            <i class="fa fa-money"></i>
                            <span>Total Derect Bonus</span>
                            <span>₹ {{$data['total_direct_bonus']}}</span>
                        </a>
                    </div>
                </div>
            </div>

             <div class="col-6 col-md-4 col-xl-3">
                <div class="card">
                    <div class="card-body ribbon">
                        <a href="{{ route('order.index') }}" class="my_sort_cut text-muted">
                            <i class="fa fa-money"></i>
                            <span>Today Derect Bonus</span>
                            <span>₹ {{$data['total_today_direct_bonus']}}</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-4 col-xl-3">
                <div class="card">
                    <div class="card-body ribbon">
                        <a href="{{ route('order.index') }}" class="my_sort_cut text-muted">
                            <i class="fa fa-money"></i>
                            <span>Total Repurchase Bonus</span>
                            <span>₹ {{$data['total_repurchase_bonus']}}</span>
                        </a>
                    </div>
                </div>
            </div>

             <div class="col-6 col-md-4 col-xl-3">
                <div class="card">
                    <div class="card-body ribbon">
                        <a href="{{ route('order.index') }}" class="my_sort_cut text-muted">
                            <i class="fa fa-money"></i>
                            <span>Today Repurchase Bonus</span>
                            <span>₹ {{$data['total_today_repurchase_bonus']}}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="admin-Dashboard" role="tabpanel">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Today Assign Members List</h3>
                                <div class="card-options">
                                    <a href="#" class="card-options-collapse" data-toggle="card-collapse"><i class="fe fe-chevron-up"></i></a>
                                    <a href="#" class="card-options-fullscreen" data-toggle="card-fullscreen"><i class="fe fe-maximize"></i></a>
                                    <a href="#" class="card-options-remove" data-toggle="card-remove"><i class="fe fe-x"></i></a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0 text-nowrap">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Order Number</th>
                                                <th>Total Amount</th>
                                                <th>Order Status</th>
                                                <th>Payment</th>
                                                <th>Updated</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            
                                        </tbody>
                                    </table>
                                </div>  
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
