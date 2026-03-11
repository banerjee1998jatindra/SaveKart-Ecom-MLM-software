@extends('site.user_dashboard.dashboard')

@section('tab-title') Order Details @endsection

@section('tab-pane-content')
    <!-- Orders Section -->
    <div class="tab-pane fade show active">
        <div class="card">
            <div class="card-header text-white" style="background-color: rgb(0, 0, 0);">Order Details</div>
            <div class="card-body">
                <div class="table-responsive text-center">
                    <!-------------order------------->
                    <div id="orders" class="product-order">
                        <div class="order-details-container">
                            <div class="order-head justify-content-between text-center">
                                <h2 class="title">Order Number:&nbsp;#{{ $order->order_number }}</h2>
                                @if($order->order_status == 'delivered')
                                    <div class="col-md-4">
                                        <div class="float-end d-none d-md-block">
                                            <div class="dropdown">
                                                @php $invoice_url = route('invoice',$order->order_number) @endphp
                                                <a href="javascript:void(0)" onclick="javascript:popupCenter({url: '{{$invoice_url}}', title: 'Invoise', w: 1000, h: 600});" class="btn btn-info" aria-expanded="false">
                                                    <i class="mdi mdi-cloud-download me-2"></i> Download Invoice
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="order-body">
                                <div class="row">
                                    <div class="col-12 card p-3 mb-4">
                                        <div class="row order-row-item">
                                            <div class="col-3">
                                                </div>
                                            <div class="col-3 text-left">
                                                Status
                                            </div>
                                            <div class="col-3 text-left">
                                                <strong>{{ ucfirst($order->order_status) }}</strong>
                                            </div>
                                            <div class="col-3">
                                                </div>
                                        </div>
                                        <div class="row order-row-item">
                                            <div class="col-3">
                                                </div>
                                            <div class="col-3 text-left">
                                                Payment Method
                                            </div>
                                            <div class="col-3 text-left">
                                                {{ $order->payment_method }}
                                            </div>
                                            <div class="col-3">
                                                </div>
                                        </div>
                                        <div class="row order-row-item">
                                            <div class="col-3">
                                                </div>
                                            <div class="col-3 text-left">
                                                Payment Status
                                            </div>
                                            <div class="col-3 text-left">
                                                {{ ucfirst($order->payment_status) }}
                                            </div>
                                            <div class="col-3">
                                                </div>
                                        </div>
                                        <div class="row order-row-item">
                                            <div class="col-3">
                                                </div>
                                            <div class="col-3 text-left">
                                                Date
                                            </div>
                                            <div class="col-3 text-left">
                                                <?= format_datetime($order->created_at); ?>
                                            </div>
                                            <div class="col-3">
                                                </div>
                                        </div>
                                        <div class="row order-row-item">
                                            <div class="col-3">
                                                </div>
                                            <div class="col-3 text-left">
                                                Updated
                                            </div>
                                            <div class="col-3 text-left">
                                                <?= time_ago($order->updated_at); ?>
                                            </div>
                                            <div class="col-3">
                                                </div>
                                        </div>
                                        <div class="row order-row-item">
                                            <div class="col-3">
                                                </div>
                                            <div class="col-3 text-left text-bold">
                                                <strong> Tracking Number </strong>
                                            </div>
                                            <div class="col-3 text-left">
                                               <strong> {{$tracking_number}} </strong>
                                            </div>
                                            <div class="col-3">
                                                </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row shipping-container">
                                    <div class="col-md-12 col-lg-6 m-b-sm-15">
                                        <h3 class="block-title text-left pb-3">Shipping Address</h3>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                First Name
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->shipping_first_name; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                Last Name
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->shipping_last_name; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                Email
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->shipping_email; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                Phone Number
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->shipping_phone_number; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                Address
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->shipping_address; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                Country
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->country->name; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                State
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->state->name; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                City
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->city->name; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item pb-3">
                                            <div class="col-6 text-left">
                                                Pincode
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->shipping_zip_code; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 col-lg-6">
                                        <h3 class="block-title text-left pb-3">Billing Address</h3>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                First Name
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->billing_first_name; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                Last Name
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->billing_last_name; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                Email
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->billing_email; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                Phone Number
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->billing_phone_number; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                Address
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->billing_address; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                Country
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->country->name; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                State
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->state->name; ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                City
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->city->name ?>
                                            </div>
                                        </div>
                                        <div class="row shipping-row-item">
                                            <div class="col-6 text-left">
                                                Pincode
                                            </div>
                                            <div class="col-6 text-left">
                                                <?= $address_book->billing_zip_code; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <?php $is_order_has_physical_product = false; ?>
                                <div class="row table-orders-container">
                                    <div class="col-6 col-table-orders">
                                        <h3 class="block-title text-left pb-2">Products</h3>
                                    </div>
                                    <div class="col-12 card p-3 mb-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered dt-responsive nowrap text-left" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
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
                                                    @foreach ($order_items as $item)
                                                    <tr>
                                                        {{-- <td>{{ $item->product_id }}</td> --}}
                                                        <td>
                                                            <a href="{{ route('product.details',$item->product->slug) }}" target="_blank">
                                                                <img src="{{ getProductMainImage($item->product->id) }}" data-src="" alt="" class="lazyload img-responsive post-image" style="width:80px;" />
                                                            </a>
                                                            {{ $item->product_name }}
                                                        </td>
                                                        <td>{{ $item->price }}</td>
                                                        <td>{{ $item->quantity }}</td>
                                                        <td>{{ 0.00 }}</td>
                                                        @php $subtotal += $item->subtotal @endphp
                                                        <td>{{ $item->subtotal }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                            <div class="d-flex justify-content-end mt-4 text-left">
                                                <div class="col-lg-4">
                                                    <div class="row mb-0">
                                                        <label for="example-text-input" class="col-sm-4 col-form-label float-end">Subtotal</label>
                                                        <div class="col-sm-8"><strong class="float-end">{{ $subtotal }}</strong></div>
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
                                                        <label for="example-text-input" class="col-sm-4 col-form-label float-end">Coupon Discount</label>
                                                        <div class="col-sm-8"><strong class="float-end">{{ $order->coupone_discount }} @if($order->coupone_discount > 0) ( Coupon Code - {{ $order->coupone_code }} ) @endif</strong></div>
                                                    </div>
                                                    <div class="row mb-0">
                                                        <label for="example-text-input" class="col-sm-4 col-form-label float-end">Total Discount</label>
                                                        <div class="col-sm-8"><strong class="float-end">{{ $order->discounted_price }}</strong></div>
                                                    </div>
                                                    <div class="row mb-0">
                                                        <label for="example-text-input" class="col-sm-4 col-form-label float-end">Total</label>
                                                        <div class="col-sm-8"><strong class="float-end">{{ $order->total_amount }}</strong></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @php
                                    $canCancel = in_array($order->order_status, ['pending', 'confirmed', 'processing']);
                                    $canReturn = false;
                                    $canReturnSubmit = false;

                                    if ($order->order_status == 'delivered') {
                                        $deliveredDate = \Carbon\Carbon::parse($order->updated_at);
                                        $canReturn = $deliveredDate->diffInDays(now()) <= 7;
                                    }

                                    $existingReturnTicket = $order->supportTickets()
                                        ->whereIn('category', ['return', 'refund'])
                                        ->whereIn('status', ['open', 'under_review'])
                                        ->first();

                                    if($order->supportTickets && $order->supportTickets->count() > 0){
                                        $canReturnSubmit = true;
                                    }
                                @endphp

                                <div class="mt-3">
                                    {{-- Cancel Order Button --}}
                                    @if($canCancel)
                                        <div class="alert alert-info p-2">
                                            <strong>Cancellation Policy:</strong><br>
                                            • Order can be cancelled only before it is shipped.<br>
                                            • Once the order status is "Shipped" or "Out for Delivery", cancellation is not allowed.<br>
                                            • If payment was made online, refund will be credited to the original payment method within 5-7 working days.
                                        </div>
                                        <form action="{{ route('order.cancel', $order->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            <div class="form-group mb-2">
                                                <label for="return_reason"><strong>Reason for Cancel <span class="text-danger">*</span></strong></label>
                                                <textarea name="cancel_reason" id="cancel_reason" class="form-control"
                                                    rows="3" placeholder="Please enter the reason for Cancel..." required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-danger"
                                                onclick="return confirm('Are you sure you want to cancel this order?')">
                                                Cancel Order
                                            </button>
                                        </form>
                                    @endif

                                    {{-- Return & Refund Button --}}
                                    @if($canReturn && $canReturnSubmit == false)
                                        <div class="alert alert-warning p-2 mt-3">
                                            <strong>Return & Refund Policy:</strong><br>
                                            • Return request must be raised within 7 days of delivery.<br>
                                            • Product must be unused, undamaged, and in original packaging.<br>
                                            • Refund will be processed after successful quality check.<br>
                                            • Refund will be credited within 7-10 working days to the original payment method.
                                            • Return or refund will be processed only after approval of a valid reason and confirmation from our customer support team.
                                        </div>
                                        <form action="{{ route('order.return.request', $order->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf

                                            {{-- Request Type --}}
                                            <div class="form-group mb-3">
                                                <label><strong>Request Type <span class="text-danger">*</span></strong></label>
                                                <select name="request_type" class="form-control" required>
                                                    <option value="">-- Select Request Type --</option>
                                                    <option value="return">Return</option>
                                                    <option value="refund">Refund</option>
                                                </select>
                                            </div>

                                            {{-- Reason --}}
                                            <div class="form-group mb-3">
                                                <label><strong>Reason <span class="text-danger">*</span></strong></label>
                                                <input type="text" name="reason" class="form-control"
                                                    placeholder="Enter short reason (e.g. Damaged product)" required>
                                            </div>

                                            {{-- Description --}}
                                            <div class="form-group mb-3">
                                                <label><strong>Description (Optional)</strong></label>
                                                <textarea name="description" class="form-control"
                                                    rows="3" placeholder="Explain your issue in detail..."></textarea>
                                            </div>

                                            {{-- Product Selection --}}
                                            <div class="form-group mb-3">
                                                <label><strong>Select Products <span class="text-danger">*</span></strong></label>

                                                @foreach($order->items as $item)
                                                    <div class="form-check mb-2 border p-2 rounded">

                                                        {{-- Send 0 if unchecked --}}
                                                        <input type="hidden"
                                                            name="products[{{ $item->product_id }}][selected]"
                                                            value="0">

                                                        {{-- Checkbox --}}
                                                        <input class="form-check-input"
                                                            type="checkbox"
                                                            name="products[{{ $item->product_id }}][selected]"
                                                            value="1">

                                                        <label class="form-check-label">
                                                            {{ $item->product->name }} 
                                                            (Qty: {{ $item->quantity }})
                                                        </label>

                                                        {{-- Optional Quantity --}}
                                                        <input type="hidden"
                                                            name="products[{{ $item->product_id }}][quantity]"
                                                            value="{{ $item->quantity }}">
                                                    </div>
                                                @endforeach
                                            </div>

                                            {{-- Image Upload --}}
                                            <div class="form-group mb-3">
                                                <label><strong>Upload Image (Optional)</strong></label>
                                                <input type="file" name="image" id="return_image"
                                                    class="form-control"
                                                    accept="image/*">

                                                {{-- Image Preview --}}
                                                <div class="mt-3">
                                                    <img id="image_preview"
                                                        src="#"
                                                        alt="Preview"
                                                        style="display:none; max-width:200px; border-radius:8px; border:1px solid #ddd;">
                                                </div>
                                            </div>

                                            {{-- Submit Button --}}
                                            <button type="submit"
                                                class="btn btn-warning"
                                                onclick="return confirm('Do you want to request return/refund?')">
                                                Submit Request
                                            </button>
                                        </form>
                                    @endif

                                    @if($existingReturnTicket)
                                        <div class="alert alert-info mt-3">
                                            <strong>Return/Refund Request Already Submitted</strong><br>
                                            Status: 
                                            <span class="badge bg-primary text-uppercase">
                                                {{ str_replace('_',' ', $existingReturnTicket->status) }}
                                            </span><br>

                                            Submitted on: 
                                            {{ $existingReturnTicket->created_at->format('d M Y, h:i A') }}

                                            @if($existingReturnTicket->status === 'rejected')
                                                <div class="text-danger mt-2">
                                                    Your request was rejected. Please contact support.
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Show message if return expired --}}
                                    @if($order->order_status == 'delivered' && !$canReturn)
                                        <span class="text-danger d-block mt-2">
                                            Return period expired (7 days completed).
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-------------address------------>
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
<script>
    $(document).ready(function () {

        $('#return_image').change(function () {
            let reader = new FileReader();

            reader.onload = function (e) {
                $('#image_preview')
                    .attr('src', e.target.result)
                    .show();
            }

            if (this.files && this.files[0]) {
                reader.readAsDataURL(this.files[0]);
            }
        });

    });
</script>
@endsection
