@extends('layouts.user-dashboard-app')

@section('content')
<div class="row justify-content-center">
    <div class="col-xl-8 col-lg-10 col-md-12">
        <div class="card shadow-lg border-0">
            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <h4 class="text-gray-900">Utility Recharge</h4>
                </div>
                <div id="error_alert"></div>

                <!-- Recharge Tabs -->
                <ul class="nav nav-pills mb-4 justify-content-between" id="rechargeTabs" role="tablist">

                    <li class="nav-item col text-center">
                        <button class="nav-link active w-100"
                            data-bs-toggle="pill"
                            data-bs-target="#mobile_recharge">
                            MOBILE
                        </button>
                    </li>

                    <!-- <li class="nav-item col text-center">
                        <button class="nav-link w-100"
                            data-bs-toggle="pill"
                            data-bs-target="#dth_recharge">
                            DTH
                        </button>
                    </li> -->

                    <!-- <li class="nav-item col text-center">
                        <button class="nav-link w-100"
                            data-bs-toggle="pill"
                            data-bs-target="#postpaid_recharge">
                            POSTPAID
                        </button>
                    </li>

                    <li class="nav-item col text-center">
                        <button class="nav-link w-100"
                            data-bs-toggle="pill"
                            data-bs-target="#gas_recharge">
                            GAS
                        </button>
                    </li> -->

                </ul>

                <!-- Tab Content -->
                <div class="tab-content">

                    <!-- MOBILE -->
                    <div class="tab-pane fade show active" id="mobile_recharge">
                        <form id="mobileRechargeForm">
                            @csrf
                            <input type="hidden" name="type" value="mobile">
                            <div class="mb-3">
                                <label>Mobile Number</label>
                                <input type="text" name="number" value="{{Auth::user()->phone}}" class="form-control" placeholder="Enter mobile number" require readonly>
                            </div>

                            <div class="mb-3">
                                <label>Operator</label>
                                <select name="operator" class="form-control" require>
                                    <option value="">Select Operator</option>
                                    @foreach($mobile_operator as $row)
                                        <option value="{{$row->operator_code}}">{{$row->operator_name}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Choose Circle</label>
                                <select name="circle" class="form-control" require>
                                    <option value="">Select Operator</option>
                                    @foreach($circle_code as $row)
                                        <option value="{{$row->circle_code}}">{{$row->state}}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Amount</label>
                                <input type="number" name="amount" min="10" max="350" class="form-control" placeholder="Enter amount" require>
                            </div>

                            <button type="submit"  id="rechargeBtn" class="btn btn-primary w-100" >Recharge Now</button>
                        </form>
                    </div>

                    <!-- DTH -->
                    <div class="tab-pane fade" id="dth_recharge">
                        <form id="dthRechargeForm">
                            @csrf
                            <div class="mb-3">
                                <label>Subscriber ID</label>
                                <input type="text" name="subscriber_id" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>DTH Operator</label>
                                <select name="operator" class="form-control"></select>
                            </div>

                            <div class="mb-3">
                                <label>Amount</label>
                                <input type="number" name="amount" class="form-control">
                            </div>

                            <button class="btn btn-primary w-100">Recharge Now</button>
                        </form>
                    </div>

                    <!-- POSTPAID -->
                    <div class="tab-pane fade" id="postpaid_recharge">
                        <form id="postpaidRechargeForm">
                            @csrf
                            <div class="mb-3">
                                <label>Mobile Number</label>
                                <input type="text" name="mobile_number" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Operator</label>
                                <select name="operator" class="form-control"></select>
                            </div>

                            <div class="mb-3">
                                <label>Bill Amount</label>
                                <input type="number" name="amount" class="form-control">
                            </div>

                            <button class="btn btn-primary w-100">Pay Bill</button>
                        </form>
                    </div>

                    <!-- GAS -->
                    <div class="tab-pane fade" id="gas_recharge">
                        <form id="gasRechargeForm">
                            @csrf
                            <div class="mb-3">
                                <label>Consumer Number</label>
                                <input type="text" name="consumer_number" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Gas Provider</label>
                                <select name="provider" class="form-control"></select>
                            </div>

                            <div class="mb-3">
                                <label>Amount</label>
                                <input type="number" name="amount" class="form-control">
                            </div>

                            <button class="btn btn-primary w-100">Pay Gas Bill</button>
                        </form>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
    @section('script')

    <script>
        $(document).ready(function(){
            $('#rechargeTabs button').on('click', function() {
                $('#rechargeTabs button').removeClass('active');
                $(this).addClass('active');
                $('.tab-pane').removeClass('show active');
                var target = $(this).data('bs-target');
                $(target).addClass('show active');
            });

            function errorAlert(text){
                $('#error_alert').append(`
                    <div class="alert alert-danger alert-dismissible fade show"  role="alert">
                        <span > ${text}</span>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                `);
            }

            // Recharge Ajax

            $('#mobileRechargeForm').on('submit', function (e) {
                e.preventDefault();
                
                let btn = $('#rechargeBtn');
                let originalHtml = btn.html();

                $(this).button('loading')

                let form = $(this);
                let formData = form.serialize();

                $.ajax({
                    url: "{{ route('user.recharge.submit') }}",
                    type: "POST",
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function () {
                        btn.prop('disabled', true);
                        btn.html('<i class="fa fa-spinner fa-spin"></i> Processing...');
                    },
                    success: function (response) {

                        $('#error_alert').text('');

                        if(response.status == 'validation'){
                            $.each(response.msg, function(index, message) {
                                errorAlert(message);
                            });
                        }

                        let html = '';

                        if(response.status == false)
                        {
                            $.each(response.data, function (key, value) {
                                html += `<b>${key}:</b> ${value}<br>`;
                            });
                            Swal.fire({
                                icon: 'error',
                                title: 'Failed',
                                text: response.message,
                                html: html
                            });
                        }

                        if(response.status  == true)
                        {
                            $.each(response.data, function (key, value) {
                                html += `<b>${key}:</b> ${value}<br>`;
                            });
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                html: html
                            });
                        }
                    },
                    error: function (xhr) {
                        console.error(xhr.responseText);
                        alert('Something went wrong');
                    },
                    complete: function () {
                        btn.prop('disabled', false);
                        btn.html(originalHtml);
                    }
                });
            });
        });
    </script>
    @endsection
@endsection
