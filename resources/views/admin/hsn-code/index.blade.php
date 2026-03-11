@extends('layouts.app')

@section('title', 'hsn Code')

@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">Hsn Code</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item" aria-current="page">Product Management</li>
                    <li class="breadcrumb-item active" aria-current="page">Hsn Code</li>
                </ol>
            </div>
            <ul class="nav nav-tabs page-header-tab">
                <li class="nav-item"><a class="btn btn-info" href="{{ route('products.hsn.code.create') }}"><i class="fa fa-plus"></i>Add New</a></li>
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
                                        <th width="5%">#</th>
                                        <th>Code</th>
                                        <th>Percentage</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($hsnCodes as $row)
                                    <tr>
                                        <td>{{ $loop->iteration + ($hsnCodes->currentPage() - 1) * $hsnCodes->perPage() }}</td>
                                        <td>{{ $row->hsn_code }}</td>
                                        <td><code>{{ $row->percentage }}</code></td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="{{ route('products.hsn.code.edit', $row->id) }}" 
                                                class="btn btn-sm btn-primary mr-2" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <form action="{{ route('products.hsn.code.delete', $row->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger" 
                                                            title="Delete" onclick="return confirm('Are you sure?')">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No Hsn Code found</td>
                                    </tr>
                                    @endforelse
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