@extends('layouts.app')

@section('title','Plan Details')

@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">Order Details</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('mlm.dashboard') }}">MLM Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.member.index') }}">Assign Member</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Assign Plan Details</li>
                </ol>
            </div>
            @if($data->payment_status == 'completed')
                <div class="col-md-4">
                    <div class="float-end d-none d-md-block">
                        <div class="dropdown">
                            @php $invoice_url = route('admin.member.plan.invoice',$data->id) @endphp
                            <a href="javascript:void(0)" onclick="javascript:popupCenter({url: '{{$invoice_url}}', title: 'Invoise', w: 1000, h: 600});" class="btn btn-info" aria-expanded="false">
                                <i class="mdi mdi-cloud-download me-2"></i> Download Invoice
                            </a>
                        </div>
                    </div>
                </div>
            @endif
            <ul class="nav nav-tabs page-header-tab">
                <li class="nav-item"><a class="btn btn-info" href="{{ route('admin.member.index') }}"><i class="fa fa-arrow-left me-2"></i>Back</a></li>
            </ul>
        </div>
    </div>
</div>

<div class="section-body mt-4">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-light">Order Details</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Status</label>
                                    <div class="col-sm-4">
                                    @if($data->plan_status == 'active')
                                        <label class="btn btn-success btn-sm waves-effect">{{ ucfirst($data->plan_status) }}</label>
                                    @elseif($data->plan_status == 'cancelled')
                                        <label class="btn btn-danger btn-sm waves-effect">{{ ucfirst($data->plan_status) }}</label>
                                    @else
                                        <label class="btn btn-secondary btn-sm waves-effect">{{ ucfirst($data->plan_status) }}</label>
                                        @if($data->plan_status != 'delivered' || $data->plan_status != 'cancelled')
                                        @can('Order Edit')
                                        <a href="#" class="btn btn-primary" data-bs-placement="top"  title="Edit this Item" data-toggle="modal" data-target="#updateStatusModal_<?= $order->id; ?>"><i class="fa fa-edit option-icon"></i>Update order Status</a>
                                        @endcan
                                        @endif
                                    @endif
                                    </div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Order Number</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">{{ $data->id }}</strong>
                                    </div>
                                </div>

                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Invest Amount</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">{{ $data->invest_amount }}</strong>
                                    </div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Return Amount</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">{{ $data->return_amount }}</strong>
                                    </div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Payment Method</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">
                                            {{ ucfirst($data->payment_method) }}
                                        </strong>
                                    </div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Payment Status</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">{{ ucfirst($data->payment_status) }}</strong><br>
                                        @if($data->payment_status == 'pending' && $data->plan_status != 'cancelled' && $data->plan_status != 'cancelled' && $data->payment_method == 'COD')
                                        @can('Order Edit')
                                        <a href="#" class="btn btn-primary" data-bs-placement="top"  title="Edit this Item" data-toggle="modal" data-target="#updatePaymentStatusModal_<?= $order->id; ?>"><i class="fa fa-edit option-icon"></i>Update Payment Status</a>
                                        @endcan
                                        @endif
                                    </div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Payment Date</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">{{ $data->Transaction ? format_datetime($data->Transaction->transaction_date) : '' }}</strong>
                                    </div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Membership Plan</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">{{ $plan_details['plan_name']}}</strong>
                                    </div>
                                </div>
                                
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Membership ID</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">{{ $plan_details['plan_id']}}</strong>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-lg-6">
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Purchaser Name</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">{{ $data->User->name }}</strong>
                                    </div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Purchase Date</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">{{ $data->purchase_date }}</strong>
                                    </div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Phone Number</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">{{ $data->User->phone }}</strong>
                                    </div>
                                </div>

                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Email</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">{{ $data->User->email }}</strong>
                                    </div>
                                </div>

                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Billing Address</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">
                                            <b><?= $address['billing_first_name'].' '.$address['billing_last_name'] ?></b><br>
                                            <b>Address : <?= $address['billing_address'] ?></b><br>
                                            <b>Country : <?= $address['billing_country_name'] ?>, State : <?= $address['billing_state_name'] ?>, City : <?= $address['billing_city_name'] ?>, Pin : <?= $address['billing_zip_code'] ?></b><br>
                                            <b>Phone : <?= $address['billing_phone_number'] ?></b><br>
                                            <b>Email : <?= $address['billing_email'] ?></b><br>
                                        </strong>
                                    </div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label">Shipping Address</label>
                                    <div class="col-sm-8">
                                        <strong class="font-right">
                                            Same as Billing Address
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section-body mt-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-light">Product Items</div>
                    <div class="card-body">
                        <table class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                            <thead>
                                <tr>
                                    {{-- <th>Product Id</th> --}}
                                    <th>Product</th>
                                    <th>Unit Price</th>
                                    <th>Quantity</th>
                                    <th>Gst</th>
                                    <th>Total</th>
                                    <!-- <th class="max-width-120">Options</th> -->
                                </tr>
                            </thead>

                            <tbody>
                                @php $subtotal = 0; @endphp
                                @php $gst = 0; @endphp
                                @php $shipping = 0; @endphp
                                <tr>
                                    <td>
                                        
                                        {{ $product_details['name'] }}
                                    </td>
                                    <td>{{ $data->invest_amount }}</td>
                                    <td>{{ '1' }}</td>
                                    <td>{{ 0.00 }}</td>
                                    <td>{{ $data->invest_amount }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-end mt-4">
                            <div class="col-lg-4">
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label float-end">Subtotal</label>
                                    <div class="col-sm-8"><strong class="float-end">{{ $data->invest_amount }}</strong></div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label float-end">GST</label>
                                    <div class="col-sm-8"><strong class="float-end">{{ $gst }}</strong></div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label float-end">Shipping</label>
                                    <div class="col-sm-8"><strong class="float-end">{{ $shipping }}</strong></div>
                                </div>
                                <div class="row mb-0">
                                    <label for="example-text-input" class="col-sm-4 col-form-label float-end">Total</label>
                                    <div class="col-sm-8"><strong class="float-end">{{ $data->invest_amount }}</strong></div>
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

@section('script')
<script>
	const popupCenter = ({url, title, w, h}) => {
        // Fixes dual-screen position                             Most browsers      Firefox
        const dualScreenLeft = window.screenLeft !==  undefined ? window.screenLeft : window.screenX;
        const dualScreenTop = window.screenTop !==  undefined   ? window.screenTop  : window.screenY;
        const width = window.innerWidth ? window.innerWidth : document.documentElement.clientWidth ? document.documentElement.clientWidth : screen.width;
        const height = window.innerHeight ? window.innerHeight : document.documentElement.clientHeight ? document.documentElement.clientHeight : screen.height;
        const systemZoom = width / window.screen.availWidth;
        const left = (width - w) / 2 / systemZoom + dualScreenLeft
        const top = (height - h) / 2 / systemZoom + dualScreenTop
        const newWindow = window.open(url, title, 
        `
        scrollbars=yes,
        width=${w / systemZoom}, 
        height=${h / systemZoom}, 
        top=${top}, 
        left=${left}
        `
        )
        if (window.focus) newWindow.focus();
        newWindow.print();
    }
</script>
@endsection