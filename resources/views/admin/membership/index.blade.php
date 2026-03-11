@extends('layouts.app')

@section('title') System User @endsection

@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">Membership Plan List</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Membership</li>
                </ol>
            </div>
            <ul class="nav nav-tabs page-header-tab">
                <li class="nav-item"><a class="btn btn-info" href="{{ route('admin.membership.add') }}"><i class="fa fa-plus"></i>Create Membership Plan</a></li>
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
                                        <th>Plan ID</th>
                                        <th>Plan NAME</th>
                                        <th>INVEST AMOUNT</th>
                                        <th>RETURN AMOUNT</th>
                                        <th>DIRECT REGISTER</th>
                                        <th>CREATED BY</th>
                                        <th>STATUS</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i=1; @endphp
                                    @foreach($data as $row)
                                    <tr>
                                        <td>{{$i++}}</td>
                                        <td><span class="font-16">{{$row->plan_id}}</span></td>
                                        <td>{{$row->plan_name}}</td>
                                        <td>{{$row->invest_amount}}</td>
                                        <td>{{$row->return_amonut}}</td>
                                        <td>{{$row->direct_register}}</td>
                                        <td>{{$row->createdBy->first_name.' '.$row->createdBy->last_name}}</td>
                                        <td>{{$row->status}}</td>
                                        <td>
                                            <!-- <a href="#" class="btn btn-icon btn-sm" title="View"><i class="fa fa-eye"></i></a> -->
                                            <a href="{{route('admin.membership.edit',$row->id)}}" class="btn btn-icon btn-sm" title="Edit"><i class="fa fa-edit"></i></a>
                                            <form action="{{route('admin.membership.delete')}}" method="POST" style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="id" value="{{$row->id}}">
                                                <button class="btn btn-icon btn-sm" onclick="return confirm('Are you sure?')" type="submit"><i class="fa fa-trash-o text-danger"></i></button>
                                            </form>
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