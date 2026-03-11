<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('assets/admin-assets/plugins/dropify/css/dropify.min.css') }}">

    <title>Document</title>
</head>
<style>
    /* Invoice  */
    .invoice-container {
        max-width: 800px;
        margin: 0 auto;
        border: 1px solid #000;
        padding: 20px;
        /* max-height: 100vh; 
        overflow-y: auto; */
    }

    h1,
    h2,
    h3,
    h4 {
        margin: 0;
        padding: 0;
    }

    .section-title {
        background-color: #000;
        color: #fff;
        padding: 5px 10px;
        margin-bottom: 10px;
        font-size: 16px;
    }

    .order-number {
        text-align: center;
        font-size: 20px;
        font-weight: bold;
        margin: 10px 0 20px 0;
    }

    .details,
    .addresses,
    .products {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    .details td,
    .addresses td,
    .products th,
    .products td {
        padding: 5px 10px;
        border: 1px solid #000;
    }

    .addresses td {
        vertical-align: top;
    }

    .addresses th {
        text-align: left;
        background-color: #f0f0f0;
    }

    .products th {
        background-color: #000;
        color: #fff;
        text-align: left;
    }

    .products td img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        margin-right: 10px;
        vertical-align: middle;
    }

    .total-table {
        width: 100%;
        border-collapse: collapse;
    }

    .total-table td {
        padding: 5px 10px;
    }

    .total-table tr td:last-child {
        text-align: right;
    }

    @media print {
        body {
            margin: 0;
        }

        .invoice-container {
            border: none;
            padding: 0;
        }
    }
</style>

<body>
    <div class="invoice-container">
        <div class="section-title">Order Details</div>
        <div class="order-number">Order Number: #{{$invoice['order_number']}}</div>

        <table class="details">
            <tr>
                <td><strong>Status</strong></td>
                <td>{{$invoice['status']}}</td>
                <td><strong>Payment Method</strong></td>
                <td>{{$invoice['payment_method']}}</td>
            </tr>
            <tr>
                <td><strong>Payment Status</strong></td>
                <td>{{$invoice['payment_status']}}</td>
                <td><strong>Date</strong></td>
                <td>{{$invoice['payment_date']}}</td>
            </tr>
            <tr>
                <td><strong>Updated</strong></td>
                <td colspan="3">1 minute ago</td>
            </tr>
        </table>

        <table class="addresses">
            <tr>
                <th>Shipping Address</th>
                <th>Billing Address</th>
            </tr>
            <tr>
                <td>
                    <strong>First Name:</strong> {{$invoice['product_shipping_address']['product_shipping_first_name']}}<br>
                    <strong>Last Name:</strong> {{$invoice['product_shipping_address']['product_shipping_last_name']}}<br>
                    <strong>Email:</strong> {{$invoice['product_shipping_address']['product_shipping_email']}}<br>
                    <strong>Phone Number:</strong> {{$invoice['product_shipping_address']['product_shipping_phone_number']}}<br>
                    <strong>Address:</strong> {{$invoice['product_shipping_address']['product_shipping_address']}}<br>
                    <strong>Country:</strong> {{$invoice['shipping_country']}}<br>
                    <strong>State:</strong> {{$invoice['shipping_state']}}<br>
                    <strong>City:</strong> {{$invoice['shipping_city']}}<br>
                    <strong>Pincode:</strong> {{$invoice['product_shipping_address']['product_shipping_zip_code']}}
                </td>
                <td>
                    <strong>First Name:</strong> {{$invoice['product_billing_address']['billing_first_name']}}<br>
                    <strong>Last Name:</strong> {{$invoice['product_billing_address']['billing_last_name']}}<br>
                    <strong>Email:</strong> {{$invoice['product_billing_address']['billing_email']}}<br>
                    <strong>Phone Number:</strong> {{$invoice['product_billing_address']['billing_phone_number']}}<br>
                    <strong>Address:</strong> {{$invoice['product_billing_address']['billing_address']}}<br>
                    <strong>Country:</strong> {{$invoice['billing_country']}}<br>
                    <strong>State:</strong> {{$invoice['billing_state']}}<br>
                    <strong>City:</strong> {{$invoice['billing_city']}}<br>
                    <strong>Pincode:</strong> {{$invoice['product_billing_address']['billing_zip_code']}}
                </td>
            </tr>
        </table>

        <div class="section-title">Products</div>
        <table class="products">
            <tr>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Quantity</th>
                <th>GST</th>
                <th>Total</th>
            </tr>
            <tr>
                <td><img src="https://via.placeholder.com/50" alt="Product"> {{$invoice['product_name']}}</td>
                <td>{{$invoice['amount']}}</td>
                <td>1</td>
                <td>{{$invoice['gst']}}</td>
                <td>{{$invoice['amount']}}</td>
            </tr>
        </table>

        <table class="total-table">
            <tr>
                <td>Subtotal</td>
                <td>{{$invoice['amount']}}</td>
            </tr>
            <tr>
                <td>GST</td>
                <td>0</td>
            </tr>
            <tr>
                <td>Shipping</td>
                <td>0</td>
            </tr>
            <tr>
                <td>Coupon Discount</td>
                <td>0.00</td>
            </tr>
            <tr>
                <td>Total Discount</td>
                <td>0.00</td>
            </tr>
            <tr>
                <td><strong>Total</strong></td>
                <td><strong>{{$invoice['amount']}}</strong></td>
            </tr>
        </table>
    </div>
</body>

</html>


<script src="{{ asset('assets/admin-assets/plugins/dropify/js/dropify.min.js') }}"></script>
<script src="{{ asset('assets/admin-assets/page-assets/js/form/dropify.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>