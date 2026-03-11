@extends('layouts.app')

@section('title') System User @endsection

@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">All Member List</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Member</li>
                </ol>
            </div>
            <ul class="nav nav-tabs page-header-tab">
                <li class="nav-item"><a class="btn btn-info" href="{{ route('admin.member.create.plan') }}"><i class="fa fa-plus"></i>Assign Plan to User</a></li>
            </ul>
        </div>
    </div>
</div>

<div class="section-body mt-4">
    <div class="container-fluid">
        <div class="tab-content">
            <div class="tab-pane active" id="Student-all">
                <div class="card mt-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover js-basic-example dataTable table-striped table_custom border-style spacing5">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sl No.</th>
                                        <th>Member Name.</th>
                                        <th>Member ID.</th>
                                        <th>Plan NAME</th>
                                        <th>INVEST AMOUNT</th>
                                        <th>RETURN AMOUNT</th>
                                        <th>Payment Method</th>
                                        <th>Payment Status</th>
                                        <th>Plan STATUS</th>
                                        <th>DATE</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i=1; @endphp
                                    @foreach($data as $row)
                                    <tr>
                                        <td>{{$i++}}</td>
                                        <td><span class="font-16">{{$row->user->first_name.' '.$row->user->last_name}}</span></td>
                                        <td>{{$row->user->sponsor_id}}</td>
                                        <td>{{$row->membership->plan_name}}</td>
                                        <td>{{$row->invest_amount}}</td>
                                        <td>{{$row->return_amount}}</td>
                                        <td>{{$row->payment_method}}</td>
                                        <td>{{$row->payment_status}}</td>
                                        <td>{{$row->plan_status}}</td>
                                        <td>{{$row->purchase_date}}</td>
                                        <td>
                                            <a href="{{route('admin.member.plan.detail',$row->id)}}" class="btn btn-icon btn-sm" title="Edit"><i class="fa fa-eye"></i></a>

                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection