@extends('layouts.web-app')

@section('title') Order Tracking @endsection

@section('content')
<div class="page-title-area pt-130 pb-120 " style="background-image: url('{{ asset('assets/site-assets/img/bg/chechout-page-bg.jpg') }}');">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="page-titel-detalis  ">
                        <div class="page-title position-relative">
                            <h2>Track Your Order</h2>
                        </div>
                        <div class="page-bc">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('home') }}"> <i
                                                class="fas fa-home "></i>Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page"><a
                                            href="javascript:void(0);">Track Order</a></li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white text-center">
                    <h4 class="mb-0">Track Your Order</h4>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('order.track') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Enter Tracking Number</label>
                            <input type="text" name="order_id" class="form-control"
                                   placeholder="Enter your Order Tracking Number" required>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">
                            Track Order
                        </button>
                    </form>

                    @if(isset($trackingData))
                        <hr>

                        <div class="mt-4">
                            <h5 class="mb-3">Tracking Details</h5>

                            <div class="alert alert-info">
                                <strong>Status:</strong> {{ $trackingData['current_status'] ?? 'N/A' }}
                            </div>

                            @if(isset($trackingData['tracking_history']))
                                <ul class="list-group">
                                    @foreach($trackingData['tracking_history'] as $history)
                                        <li class="list-group-item">
                                            <strong>{{ $history['status'] }}</strong><br>
                                            <small>{{ $history['location'] ?? '' }}</small><br>
                                            <small class="text-muted">{{ $history['date'] ?? '' }}</small>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
