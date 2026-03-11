@extends('layouts.user-dashboard-app')
@section('title','Dashboard')
@section('style')

<style>
    .dt-buttons .dt-button {
        background-color: #007bff !important;
        color: white !important;
        border: 1px solid #007bff !important;
        border-radius: 6px !important;
        padding: 6px 12px !important;
        margin-right: 6px !important;
        font-weight: 500;
    }

    .dt-buttons .dt-button:hover {
        background-color: #0056b3 !important;
    }

    .dataTables_filter input {
        border: 1px solid #007bff !important;
        border-radius: 5px !important;
        padding: 5px 10px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border: 1px solid #007bff !important;
        border-radius: 5px !important;
        padding: 5px 10px !important;
        margin: 2px;
        color: #007bff !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background-color: #007bff !important;
        color: white !important;
        border: 1px solid #007bff !important;
    }
    .text-small{
        font-size: 14px;
    }
    .text-bold{
        font-weight: 700;
    }
</style>
@endsection
@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">Direct Wallet Transaction Report</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('user.dashboard')}}"> Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">View Reports</li>
                </ol>
            </div>
            <ul class="nav nav-tabs page-header-tab">
                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="{{route('user.dashboard')}}"> Dashboard</a></li>
            </ul>
        </div>
    </div>
</div>

<div class="section-body mt-4">
    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label><b>Start Date</b></label>
                        <input type="date" id="start_date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label><b>End Date</b></label>
                        <input type="date" id="end_date" class="form-control">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button id="filterBtn" class="btn btn-primary ">Filter</button>
                        <button id="resetBtn" class="btn btn-secondary ml-2">Reset</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="datatable-buttons" class="table table-striped table-bordered nowrap" style="width: 100%;">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>Transactions For</th>
                                <th>Amount</th>
                                <th>Transaction Type</th>
                                <th>Payment Type</th>
                                <th>Payment Details</th>
                                <th>Created By</th>
                                <th>Date & Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @forelse($data as $row)
                                @php 
                                    if ($row->amount_type == 'credit') {
                                        $total += $row->amount;
                                    } elseif ($row->amount_type == 'debit') {
                                        $total -= $row->amount;
                                    }

                                @endphp
                                <tr>
                                    <td>{{$row->user->name}}</td>
                                    <td><span class="text-bold">{{$row->amount}}</span> <span class="text-small">({{$row->amount_type}})</span></td>
                                    <td>{{ $row->transaction_type }}</td>
                                    <td>{{ $row->payment_type }}</td>
                                    <td>{{ $row->payment_details }}</td>
                                    <td>{{$row->createdBy->name ?? ''}}</td>
                                    <td>{{$row->created_at}}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No records found</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td></td>
                                <td><b>Total Amount - {{$total}}</b></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@section('script')
<link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css" rel="stylesheet">

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>


<script>
    $(document).ready(function() {
        var table = $('#datatable-buttons').DataTable({
            dom: '<"top d-flex justify-content-between align-items-center"lfB>rtip',
            buttons: ['copy', 'excel', 'pdf'],
            order: [],
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search records..."
            }
        });

        $('#filterBtn').on('click', function() {
            let start = $('#start_date').val();
            let end = $('#end_date').val();

            if (start && end) {
                table.rows().every(function() {
                    let date = new Date(this.data()[2]);
                    if (date >= new Date(start) && date <= new Date(end)) {
                        $(this.node()).show();
                    } else {
                        $(this.node()).hide();
                    }
                });
            } else {
                alert('Please select both start and end dates.');
            }
        });

        $('#resetBtn').on('click', function() {
            $('#start_date').val('');
            $('#end_date').val('');
            table.rows().every(function() {
                $(this.node()).show();
            });
        });
    });
</script>
@endsection
@endsection