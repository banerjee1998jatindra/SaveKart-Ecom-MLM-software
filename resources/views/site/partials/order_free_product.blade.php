<style>
    /* Products */
    .product-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        max-width: 1200px;
        width: 90%;
    }

    .product-card {
        background-color: #fff;
        border-radius: 15px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
    }

    .product-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .product-details {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-title {
        font-size: 18px;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }

    .product-description {
        font-size: 14px;
        color: #777;
        margin-bottom: 15px;
        flex: 1;
    }

    .product-price {
        font-size: 16px;
        color: #1abc9c;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .buy-btn {
        text-align: center;
        padding: 12px;
        background-color: #1abc9c;
        color: white;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s;
        text-decoration: none;
    }

    .buy-btn:hover {
        background-color: #16a085;
    }

    /* Responsive */
    @media(max-width: 600px) {
        .product-image {
            height: 180px;
        }
    }

    /* Invoice  */
    .invoice-container {
        max-width: 800px;
        margin: 0 auto;
        border: 1px solid #000;
        padding: 20px;
        /* max-height: 100vh; 
        overflow-y: auto; */
    }
    h1, h2, h3, h4 {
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
    .details, .addresses, .products {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .details td, .addresses td, .products th, .products td {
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
    .variation-option {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 2px solid transparent;
        border-radius: 10px;
        background: #fff;
        cursor: pointer;
        transition: all 0.25s ease-in-out;
        padding: 6px 10px;
        min-width: 36px;
        min-height: 36px;
        font-size: 14px;
        font-weight: 500;
        color: #333;
        position: relative;
    }

    /* For color options */
    .color-option {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        padding: 0;
        border: 2px solid #ddd;
    }

    /* For image options */
    .image-option img {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        object-fit: cover;
        transition: transform 0.2s ease-in-out;
    }

    /* Hover effect */
    .variation-option:hover {
        transform: translateY(-2px);
        border-color: #007bff;
        box-shadow: 0 4px 10px rgba(0, 123, 255, 0.15);
    }

    /* Selected state */
    .variation-option.selected {
        border-color: #007bff;
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
        background: rgba(0, 123, 255, 0.05);
        transform: scale(1.05);
    }

    /* Selected color option ring */
    .color-option.selected::after {
        content: "";
        position: absolute;
        top: -4px;
        left: -4px;
        right: -4px;
        bottom: -4px;
        border: 2px solid #007bff;
        border-radius: 50%;
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.4);
    }

    /* Text option specific */
    .text-option {
        border-radius: 6px;
        background-color: #f8f9fa;
    }
    .text-option:hover {
        background-color: #e9ecef;
    }
    .text-option.selected {
        background-color: #007bff;
        color: #fff;
    }
</style>
<!-- Products Modal -->
<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Choose Yours Products</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body (scrollable) -->
            <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                <div id="products" class="product-container p-3">
                </div>
            </div>
            <div class="modal-footer">
            </div>

        </div>
    </div>
</div>


<!-- Invoice Modal -->
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content p-4">
            <div class="modal-header">
                <h5 class="modal-title">Your Product Invoice</h5>
                <button type="button" id="downloadInvoice">Download</button>
            </div>
            <div id="invoice" class="product-container"></div>
        </div>
    </div>
</div>

@php
    $UserMembership = App\Models\UserMembership::with('membership.products.variations.options')
        ->where('user_id', Auth::id())
        ->where('plan_status', 'active')
        ->whereNull('product_id')
        ->first();
    $products = '';
    if ($UserMembership && $UserMembership->membership && $UserMembership->membership->products) {

        $products = $UserMembership->membership->products->map(function ($product) {
            $product->image_url = getProductMainImage($product->id);
            return $product;
        });
    }
@endphp


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>

    document.getElementById('downloadInvoice').addEventListener('click', function() {
        const button = this;
         button.disabled = true;
        const originalText = button.innerHTML;
        button.innerHTML = 'Generating PDF...';

        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('p', 'pt', 'a4');
        const div = document.getElementById('invoice');

        html2canvas(div).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const imgProps = doc.getImageProperties(imgData);
            const pdfWidth = doc.internal.pageSize.getWidth();
            const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

            doc.addImage(imgData, 'PNG', 0, 0, pdfWidth, pdfHeight);
            doc.save('invoice.pdf');

            button.disabled = false;
            button.innerHTML = originalText;
        });
    });
    $(document).ready(function() {

        let products = @json($products);
        console.log(products);
        if (products) {
            $('#products').empty();
            $('#productModal').modal('show');

            products.forEach(product => {
                let discountPrice = product.discount_price != 0 ? `<del>₹ ${product.price}</del>` : '';
                
                // Build variation HTML if applicable
                let variationsHtml = '';
                if (product.product_type === 'attribute' && product.variations?.length > 0) {
                    variationsHtml += `<div class="product-variations">`;

                    product.variations.forEach(variation => {
                        variationsHtml += `
                            <div class="pd_clr">
                                <h5>${variation.name}:</h5>
                                <div class="d-flex flex-wrap gap-2">`;

                        variation.options.forEach(option => {
                            if (option.variation_type === 'color') {
                                variationsHtml += `
                                    <a href="javascript:void(0)" 
                                    class="variation-option color-option" 
                                    style="background:${option.value};width:30px;height:30px;border-radius:50%;display:inline-block;"
                                    data-option-id="${option.id}"
                                    data-variation-id="${variation.id}"
                                    data-price="${option.price}"
                                    title="${variation.name}: ${option.value}">
                                    </a>`;
                            } else if (option.variation_type === 'image') {
                                variationsHtml += `
                                    <a href="javascript:void(0)" 
                                    class="variation-option image-option"
                                    data-option-id="${option.id}"
                                    data-variation-id="${variation.id}"
                                    data-price="${option.price}">
                                    <img src="{{ asset('storage') }}/${option.value}" width="30" height="30" style="border-radius:5px;">
                                    </a>`;
                            } else {
                                variationsHtml += `
                                    <a href="javascript:void(0)" 
                                    class="variation-option text-option"
                                    data-option-id="${option.id}"
                                    data-variation-id="${variation.id}"
                                    data-price="${option.price}">
                                    ${option.value}
                                    </a>`;
                            }
                        });

                        variationsHtml += `</div></div>`;
                    });

                    variationsHtml += `</div>`;
                }

                // Build product card
                let productCard = `
                    <div class="product-card mb-3 p-3 border rounded">
                        <img src="${product.image_url}" alt="${product.name}" class="product-image mb-2" width="100">
                        <h4>${product.name}</h4>
                        ${variationsHtml}
                        <a href="javascript:void(0);" 
                        class="btn btn-primary mt-2 add-to-pree-product"
                        data-product-id="${product.id}"
                        data-product-type="${product.product_type}">
                        Get for Free
                        </a>
                    </div>
                `;

                $('#products').append(productCard);
            });
        }

    // Handle variation selection
    $(document).on('click', '.variation-option', function() {
        $('.variation-option').removeClass('selected');
        $(this).addClass('selected').css('border', '2px solid #000');
        selectedVariationId = $(this).data('option-id');
        console.log("Selected variation:", selectedVariationId);
    });

        $(document).on('click', '.add-to-pree-product', function() {
            var productId = $(this).data('product-id');
            let isAttributeProduct = $(this).data('product-type') == 'attribute' ? true : false;
            var quantity = $('#quantity_6041ce9eca5d6').val();

            Swal.fire({
                icon: 'question', // 'success', 'error', 'warning', 'info', 'question'
                title: 'Get Free',
                html: "Are you sure to get this free product",
                showCloseButton: true,
                confirmButtonText: 'OK'
            }).then((result) => {
                if (result.isConfirmed) {

                    if (isAttributeProduct && !selectedVariationId) {
                        alert("Please select a variation before adding to cart.");
                        return;
                    }

                    if (!quantity || quantity === '') {
                        quantity = 1;
                    }

                    // Send AJAX request
                    $.ajax({
                        url: "{{ route('get.membership.free.product') }}",
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            product_id: productId,
                            variation_id: isAttributeProduct ? selectedVariationId : null,
                            quantity: quantity
                        },
                        success: function(response) {
                            console.log(response.status, response);
                            if (response.status == true) {
                                Swal.fire({
                                    icon: 'success', // 'success', 'error', 'warning', 'info', 'question'
                                    title: 'Successfully',
                                    html: response.massage,
                                    showCloseButton: true,
                                    confirmButtonText: 'OK'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        
                                        $('#productModal').modal('hide');
                                        $('#invoiceModal').modal('show');
                                        $('#invoice').html(`
                                            <div class="invoice-container">
                                                <div class="section-title">Order Details</div>
                                                <div class="order-number">Order Number: #${response.invoice.order_number}</div>

                                                <table class="details">
                                                    <tr>
                                                        <td><strong>Status</strong></td>
                                                        <td>${response.invoice.status}</td>
                                                        <td><strong>Payment Method</strong></td>
                                                        <td>${response.invoice.payment_method}</td>
                                                    </tr>
                                                    <tr>
                                                        <td><strong>Payment Status</strong></td>
                                                        <td>${response.invoice.payment_status}</td>
                                                        <td><strong>Date</strong></td>
                                                        <td>${response.invoice.payment_date}</td>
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
                                                            <strong>First Name:</strong> ${response.invoice.product_shipping_address.product_shipping_first_name}<br>
                                                            <strong>Last Name:</strong>  ${response.invoice.product_shipping_address.product_shipping_last_name}<br>
                                                            <strong>Email:</strong>  ${response.invoice.product_shipping_address.product_shipping_email}<br>
                                                            <strong>Phone Number:</strong>  ${response.invoice.product_shipping_address.product_shipping_phone_number}<br>
                                                            <strong>Address:</strong> ${response.invoice.product_shipping_address.product_shipping_address}<br>
                                                            <strong>Country:</strong> ${response.invoice.shipping_country}<br>
                                                            <strong>State:</strong> ${response.invoice.shipping_state}<br>
                                                            <strong>City:</strong> ${response.invoice.shipping_city}<br>
                                                            <strong>Pincode:</strong>  ${response.invoice.product_shipping_address.product_shipping_zip_code}
                                                        </td>
                                                        <td>
                                                            <strong>First Name:</strong> ${response.invoice.product_billing_address.billing_first_name}<br>
                                                            <strong>Last Name:</strong> ${response.invoice.product_billing_address.billing_last_name}<br>
                                                            <strong>Email:</strong> ${response.invoice.product_billing_address.billing_email}<br>
                                                            <strong>Phone Number:</strong> ${response.invoice.product_billing_address.billing_phone_number}<br>
                                                            <strong>Address:</strong> ${response.invoice.product_billing_address.billing_address}<br>
                                                            <strong>Country:</strong> ${response.invoice.billing_country}<br>
                                                            <strong>State:</strong> ${response.invoice.billing_state}<br>
                                                            <strong>City:</strong> ${response.invoice.billing_city}<br>
                                                            <strong>Pincode:</strong> ${response.invoice.product_billing_address.billing_zip_code}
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
                                                        <td><img src="https://via.placeholder.com/50" alt="Product"> ${response.invoice.product_name}</td>
                                                        <td>${response.invoice.amount}</td>
                                                        <td>1</td>
                                                        <td>${response.invoice.gst}</td>
                                                        <td>${response.invoice.amount}</td>
                                                    </tr>
                                                </table>

                                                <table class="total-table">
                                                    <tr>
                                                        <td>Subtotal</td>
                                                        <td>${response.invoice.amount}</td>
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
                                                        <td><strong>${response.invoice.amount}</strong></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        `)
                                        // window.location.href = response.redirect;
                                    }
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error', // 'success', 'error', 'warning', 'info', 'question'
                                    title: 'error',
                                    html: response.massage,
                                    showCloseButton: true,
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr, status, error) {
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                let errorMessages = '';

                                $.each(errors, function(key, value) {
                                    errorMessages += value[0] + '<br>';
                                });

                                console.log('error', 'Error', errorMessages);
                            } else {
                                console.log('error', 'Error', "Something went wrong. Please try again.");
                            }
                        }
                    });
                }
            });
        });

    });
</script>