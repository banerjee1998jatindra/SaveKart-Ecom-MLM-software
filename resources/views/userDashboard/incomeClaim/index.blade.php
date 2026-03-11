@extends('layouts.user-dashboard-app')

@section('style')
@endsection

@section('content')
<!-- Outer Row -->
<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 shadow-lg">
            <div class="card-body p-0">
                <div class="col-lg-12">
                    <div class="p-5">
                        <div class="text-center mb-4">
                            <h1 class="h4 text-gray-900">Claim My Income</h1>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success!</strong> {{ session('success') }}
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Error!</strong> {{ session('error') }}
                            </div>
                        @endif

                        <!-- Wallet Info -->
                        <div class="card mb-4 shadow-sm border-left-success">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="font-weight-bold text-success mb-1">Wallet Balance</h6>
                                    <h3 class="mb-0">₹{{ number_format($user->wallet, 2) }}</h3>
                                </div>
                                <div>
                                    <button id="claimBtn" class="btn btn-success btn-sm">Claim Your Amount</button>
                                </div>
                            </div>
                        </div>

                        <!-- Bank Details -->
                        <div class="card mb-4 shadow-sm border-left-primary">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-primary mb-3">Bank Account Details</h6>
                                <ul class="list-unstyled mb-0">
                                    <li><strong>Account Holder:</strong> {{ $user->bank_acc_holder_name ?? 'N/A' }}</li>
                                    <li><strong>Account No:</strong> {{ $user->bank_account_number ?? 'N/A' }}</li>
                                    <li><strong>IFSC Code:</strong> {{ $user->bank_ifsc_code ?? 'N/A' }}</li>
                                    <li><strong>Bank Name:</strong> {{ $user->bank_name ?? 'N/A' }}</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Claim Form (hidden initially) -->
                        <div id="claimForm" class="card shadow-sm border-left-warning d-none">
                            <div class="card-body">
                                <h6 class="font-weight-bold text-warning mb-3">Enter Amount to Claim</h6>
                                <form action="{{ route('user.income.claim.submit') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <input type="number" name="amount" class="form-control" placeholder="Enter amount" min="1" max="{{ $user->wallet_balance }}" required>
                                    </div>
                                    <button type="submit" class="btn btn-warning w-100">Submit Claim</button>
                                </form>
                            </div>
                        </div>

                    </div> 
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script -->
<script>
    document.getElementById('claimBtn').addEventListener('click', function() {
        document.getElementById('claimForm').classList.remove('d-none');
        this.disabled = true;
    });
</script>



@endsection

@section('script')

@endsection