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
                                <th>Sl No.</th>
                                <th>Member Name</th>
                                <th>Referral ID</th>
                                <th>Currect Balance</th>
                                <th>request Amount</th>
                                <th>request Date Time</th>
                                <th>Transaction Details</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $row)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $row->User->name }}</td>
                                    <td>{{ $row->User->sponsor_id }}</td>
                                    <td>₹{{ number_format($row->User->wallet, 2) }}</td>
                                    <td>{{ $row->amount }}</td>
                                    <td>{{ $row->claim_date_time }}</td>
                                    @php 
                                        $details = json_decode($row->transaction_details);
                                    @endphp
                                    <td>
                                        @if($details)
                                           <div class="border rounded p-2 bg-light text-dark small" style="line-height: 1.4; max-width: 280px;">
                                                <div><strong>Bank:</strong> {{ $details->bank_name ?? 'N/A' }}</div>
                                                <div><strong>Holder:</strong> {{ $details->bank_acc_holder_name ?? 'N/A' }}</div>
                                                <div><strong>Acc No:</strong> {{ $details->bank_account_number ?? 'N/A' }}</div>
                                                <div><strong>IFSC:</strong> {{ $details->bank_ifsc_code ?? 'N/A' }}</div>
                                            </div>
                                        @else
                                            <span class="text-muted">No details found</span>
                                        @endif
                                    </td>
                                    <td>{{ $row->status }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-primary singlePayBtn" 
                                            data-id="{{ $row->id }}" 
                                            data-amount="{{ $row->amount }}"
                                            data-user="{{$row->User->id}}">
                                            Accepted
                                        </button>

                                        <button class="btn btn-sm btn-danger rejected" 
                                            data-id="{{ $row->id }}" 
                                            data-amount="{{ $row->amount }}"
                                            data-user="{{$row->User->id}}">
                                            Rejected
                                        </button>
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

@section('script')
<script>
$(document).ready(function() {

    // ---- Handle Payment ----
    $('.singlePayBtn').on('click', function() {
        const id = $(this).data('id');
        const amount = $(this).data('amount');
        const user_id = $(this).data('user');
        const currentWallet = $(this).closest('tr').find('td:nth-child(4)').text().trim();

        Swal.fire({
            title: 'Process Payment',
            html: `
                <div class="text-start">
                    <p><b>Current Wallet:</b> ${currentWallet}</p>
                    <p><b>Requested Amount:</b> ₹${amount}</p>
                    <label><b>Transaction Date:</b></label>
                    <input type="date" id="transaction_date" class="swal2-input" style="width: 80%;">
                    <label><b>Transaction Note:</b></label>
                    <textarea id="transaction_note" class="swal2-textarea" placeholder="Enter transaction note" style="width: 80%; height: 80px;"></textarea>
                </div>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Submit Payment',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                const date = $('#transaction_date').val();
                const note = $('#transaction_note').val();
                if (!date || !note) {
                    Swal.showValidationMessage('Please enter both transaction date and note');
                    return false;
                }
                return { date, note };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const { date, note } = result.value;
                $.ajax({
                    url: "{{ route('admin.payout.claim.request.submit') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        amount: amount,
                        transaction_date: date,
                        transaction_note: note,
                        user_id: user_id
                    },
                    success: function(res) {
                        Swal.fire('Success', res.message, 'success').then(() => location.reload());
                    },
                    error: function(xhr) {
                        Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong', 'error');
                    }
                });
            }
        });
    });


    // ---- Handle Rejection ----
    $('.rejected').on('click', function() {
        const id = $(this).data('id');
        const amount = $(this).data('amount');
        const user_id = $(this).data('user');

        Swal.fire({
            title: 'Reject Claim Request',
            html: `
                <div class="text-start">
                    <p><b>Requested Amount:</b> ₹${amount}</p>
                    <label><b>Rejection Date:</b></label>
                    <input type="date" id="rejection_date" class="swal2-input" style="width: 80%;">
                    <label><b>Rejection Note:</b></label>
                    <textarea id="rejection_note" class="swal2-textarea" placeholder="Enter reason for rejection" style="width: 80%; height: 80px;"></textarea>
                </div>
            `,
            focusConfirm: false,
            showCancelButton: true,
            confirmButtonText: 'Submit Rejection',
            cancelButtonText: 'Cancel',
            preConfirm: () => {
                const date = $('#rejection_date').val();
                const note = $('#rejection_note').val();
                if (!date || !note) {
                    Swal.showValidationMessage('Please fill both date and note');
                    return false;
                }
                return { date, note };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const { date, note } = result.value;
                $.ajax({
                    url: "{{ route('admin.payout.claim.request.rejected') }}", // or create a separate reject route
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id,
                        amount: amount,
                        rejection_date: date,
                        rejection_note: note,
                        status: 'rejected',
                        user_id: user_id
                    },
                    success: function(res) {
                        Swal.fire('Rejected', res.message, 'success').then(() => location.reload());
                    },
                    error: function(xhr) {
                        Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong', 'error');
                    }
                });
            }
        });
    });

});
</script>
@endsection


@endsection