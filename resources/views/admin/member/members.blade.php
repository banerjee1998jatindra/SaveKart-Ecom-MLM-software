@extends('layouts.app')

@section('title') All Members @endsection

@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">Web User</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('mlm.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Web User</li>
                </ol>
            </div>
            <ul class="nav nav-tabs page-header-tab">
                <li class="nav-item"><a class="btn btn-info" href="{{ route('admin.member.create') }}"><i class="fa fa-plus"></i>Create Member</a></li>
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
                                        <th>Name</th>
                                        <th>Referel ID</th>
                                        <th>Email</th>
                                        <th>Password</th>
                                        <th>Phone</th>
                                        <th>Role</th>
                                        <th>Registred Date</th>
                                        <th>Wallet 1</th>
                                        <th>Wallet 2</th>
                                        <th>Recharge Permission</th>
                                        <th>Status</th>
                                        @canany(['Web User Edit','Web User Delete'])
                                        <th>Action</th>
                                        @endcanany
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><span class="font-16">{{ $user->name }}</span></td>
                                        <td><span class="font-16">{{ $user->sponsor_id }}</span></td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->decode_password }}</td>
                                        <td>{{ $user->phone }}</td>
                                        <td>{{ $user->getRoleNames()->first() }}</td>
                                        <td>{{ format_datetime($user->created_at) }}</td>
                                        <td>
                                            <a href="{{ route('admin.user.wallet1.toggle', $user->id) }}"
                                            class="tag tag-success {{ $user->wallet_1_status ? 'bg-success' : 'bg-danger' }}">
                                                {{ $user->wallet_1_status ? 'Active' : 'Block' }}
                                            </a>
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.user.wallet2.toggle', $user->id) }}"
                                            class="tag tag-success {{ $user->wallet_2_status ? 'bg-success' : 'bg-danger' }}">
                                                {{ $user->wallet_2_status ? 'Active' : 'Block' }}
                                            </a>
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.user.recharge.toggle', $user->id) }}"
                                            class="tag tag-success {{ $user->recharge_permission ? 'bg-success' : 'bg-danger' }}">
                                                {{ $user->recharge_permission ? 'Active' : 'Block' }}
                                            </a>
                                        </td>
                                        <td>{!! check_visibility($user->status) !!}</td>
                                        <td>
                                            @can('Web User Edit')
                                                <a class="btn btn-icon btn-sm" href="{{ route('admin.member.edit',$user->id) }}" alt="edit"><i class="fa fa-edit"></i></a>
                                            @endcan
                                            @can('Web User Delete')
                                            <form action="{{ route('admin.member.members.destroy',$user->id) }}" id="deleteForm" class="deleteForm" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-icon btn-sm confirm" type="submit"><i class="fa fa-trash-o text-danger"></i></button>
                                            </form>
                                            @endcan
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

@section('script')
<script>
    $(document).ready(function(){
        $(document).on('click', '.confirm', function (e) {
            e.preventDefault();

            const form = $(this).closest('form');
            const message = $(this).data('message') || 'Are you sure you want to delete this item?';

            Swal.fire({
                title: 'Are you sure?',
                html: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                   form.submit();
                }
            });
        });
    });
</script>
@endsection

@endsection