@extends('layouts.app')
@section('title','mlm Dashboard')

@section('style')
@endsection

@section('content')

<div class="section-body mt-4">
    <div class="container-fluid">
        <div class="card mt-4">
            <div class="card-body">
                <div class="table-responsive">
                    {{-- Top "Pay Selected" button (hidden by default) --}}
                    <div id="bulkPayContainer" class="mb-3" style="display: none;">
                        <button id="bulkPayBtn" class="btn btn-success">
                            <i class="fa fa-money"></i> Pay Selected
                        </button>
                    </div>

                    <table class="table table-hover table-striped table_custom border-style spacing5">
                        <thead class="table-light">
                            <tr>
                                <th><input type="checkbox" id="selectAll"></th>
                                <th>Sl No.</th>
                                <th>Member Name</th>
                                <th>Referral ID</th>
                                <th>Payout Amount</th>
                                <th>Purchase Date</th>
                                <th>Cycle Date</th>
                                <th>No. of Payouts</th>
                                <th>Total Paid</th>
                                <th>Pending Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthly_disbursements as $row)
                                @foreach($row['plans'] as $data)
                                    <tr>
                                        <td><input type="checkbox" class="rowCheckbox" 
                                            data-amount="{{ $data['disburse_amount'] }}" 
                                            data-id="{{ $data['id'] }}" 
                                            data-cycle_start="{{$data['cycle_start']}}"
                                            data-cycle_cycle_end="{{$data['cycle_end']}}">
                                        </td>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data['member_name'] }}</td>
                                        <td>{{ $data['referral_id'] }}</td>
                                        <td>₹{{ number_format($data['disburse_amount'], 2) }}</td>
                                        <td>{{ $data['purchase_date'] }}</td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($data['cycle_start'])->format('Y-m-d') }}
                                            To
                                            {{ \Carbon\Carbon::parse($data['cycle_end'])->format('Y-m-d') }}
                                        </td>
                                        <td>{{ $data['no_of_payouts'] }}</td>
                                        <td>{{ number_format($data['total_return'], 2) }}</td>
                                        <td>₹{{ number_format($data['pending_amount'], 2) }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary singlePayBtn" 
                                                data-id="{{ $data['id'] }}" 
                                                data-amount="{{ $data['disburse_amount'] }}">
                                                Pay
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@section('script')
<script>
$(document).ready(function() {

    $('#selectAll').on('change', function() {
        $('.rowCheckbox').prop('checked', $(this).prop('checked')).trigger('change');
    });

    $('.rowCheckbox').on('change', function() {
        const selectedCount = $('.rowCheckbox:checked').length;

        if (selectedCount > 0) {
            $('.singlePayBtn').hide();
            $('#bulkPayContainer').show();
        } else {
            $('.singlePayBtn').show();
            $('#bulkPayContainer').hide();
        }
    });

    $('#bulkPayBtn').on('click', function() {
        const selectedRows = $('.rowCheckbox:checked');
        let selectedData = [];
        let totalAmount = 0;

        selectedRows.each(function() {
            const id = $(this).data('id');
            const amount = parseFloat($(this).data('amount'));
            const cycle_start = $(this).data('cycle_start');
            const cycle_end = $(this).data('cycle_end');
            selectedData.push({ id, amount, cycle_start, cycle_end });
            totalAmount += amount;
        });

        Swal.fire({
            title: 'Confirm Bulk Payment',
            html: `<p>You have selected <b>${selectedData.length}</b> users.</p>
                   <p>Total payout amount: <b>₹${totalAmount.toFixed(2)}</b></p>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Pay Now',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('admin.payout.bulkPay') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        payouts: selectedData,
                        totalAmount: totalAmount
                    },
                    success: function(res) {
                        Swal.fire('Success', res.message, 'success').then(() => location.reload());
                    }
                });
            }
        });
    });

    $('.singlePayBtn').on('click', function() {
        const id = $(this).data('id');
        const amount = $(this).data('amount');
        const cycle_start = $(this).data('cycle_start');
        const cycle_end = $(this).data('cycle_end');

        Swal.fire({
            title: 'Confirm Payment',
            html: `<p>Are you sure you want to pay <b>₹${amount}</b> to this user?</p>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Pay Now',
            cancelButtonText: 'Cancel',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('admin.payout.singlePay') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        amount: amount,
                        cycle_start: cycle_start,
                        cycle_end: cycle_end,
                    },
                    success: function(res) {
                        Swal.fire('Success', res.message, 'success').then(() => location.reload());
                    }
                });
            }
        });
    });

});
</script>
@endsection

@endsection