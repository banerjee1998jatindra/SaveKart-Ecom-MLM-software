@extends('layouts.user-dashboard-app')

@section('style')
@endsection

@section('content')
<!-- Outer Row -->
<div class="row justify-content-center">
    <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 shadow-lg ">
            <div class="card-body p-0">
                <div class="col-lg-12">
                    <div class="p-5">
                        <div class="text-center mb-4">
                            <h1 class="h4 text-gray-900">Edit Information</h1>
                        </div>
                        <div id="error_alert"></div>
                        <ul class="nav nav-pills mb-4 justify-content-between" id="editTabs" role="tablist">

                            <li class="nav-item col text-center" role="presentation">
                                <button class="nav-link active w-100 border-0" id="profile-tab" data-bs-toggle="pill" data-bs-target="#profile"
                                    type="button" role="tab" aria-controls="profile" aria-selected="false">
                                     Edit Profile
                                </button>
                            </li>

                            <li class="nav-item col text-center" role="presentation">
                                <button class="nav-link w-100 border-0" id="address-tab" data-bs-toggle="pill" data-bs-target="#address"
                                    type="button" role="tab" aria-controls="address" aria-selected="false">
                                    Edit Address
                                </button>
                            </li>
                            
                            <li class="nav-item col text-center" role="presentation">
                                <button class="nav-link w-100 border-0" id="bankdetails-tab" data-bs-toggle="pill" data-bs-target="#bankdetails"
                                    type="button" role="tab" aria-controls="bankdetails" aria-selected="false">
                                    Kyc Details
                                </button>
                            </li>
                            <li class="nav-item col text-center" role="presentation">
                                <button class="nav-link w-100 border-0" id="loginpassword-tab" data-bs-toggle="pill" data-bs-target="#loginpassword"
                                    type="button" role="tab" aria-controls="loginpassword" aria-selected="false">
                                    Login Password
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="editTabsContent">
                            
                            <!-- Profile Tab -->
                            <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                 <form class="user" id="profileForm" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <!-- Image Upload Section -->
                                        <div class="col-md-4 mb-4" style="margin: auto;">
                                            <div class="card shadow">
                                                <div class="card-body text-center">
                                                    <img src="{{ $user->getFirstMediaUrl('User') }}" alt="avatar" class="rounded-circle img-fluid" style="width: 180px; height: 180px; object-fit: contain;">
                                                    
                                                    <div class="custom-file mt-3">
                                                        <input type="file" class="custom-file-input" id="customFile" name="user_image">
                                                        <label class="custom-file-label" for="customFile">Choose file</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Profile Info Section -->
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="name">First Name</label>
                                                    <input type="text" name="first_name" value="{{$user->first_name}}" id="name" class="form-control" placeholder="Full Name">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="name">Last Name</label>
                                                    <input type="text" name="last_name" value="{{$user->last_name}}" id="name" class="form-control" placeholder="Full Name">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="phone">Email</label>
                                                    <input type="email" name="email" value="{{$user->email}}" id="email" class="form-control" placeholder="enter Email" readonly>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="phone">Mobile</label>
                                                    <input type="tel" name="phone" value="{{$user->phone}}" id="phone" class="form-control" placeholder="Phone">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="date_of_birth">Date Of Birth (Ex DD/MM/YYYY)</label>
                                                    <input type="date" name="date_of_birth" value="{{$user->date_of_birth}}" id="date_of_birth" class="form-control">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="gender">Gender</label>
                                                    <select name="gender" id="gender" class="form-control">
                                                        <option value="">---select---</option>
                                                        <option value="male" {{ $user->gender == 'male' ? 'selected' : '' }}>Male</option>
                                                        <option value="female" {{ $user->gender == 'female' ? 'selected' : '' }}>Female</option>
                                                        <option value="other" {{ $user->gender == 'other' ? 'selected' : '' }}>Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="col-12 text-end mt-3">
                                        <button type="submit" id="save_profile" class="btn btn-primary btn-user btn-block">
                                            Save Profile
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- ADDRESS TAB -->
                            <div class="tab-pane fade" id="address" role="tabpanel" aria-labelledby="address-tab">
                                <div id="addressList" class="row gy-3">
                                    @foreach($user->address_book as $addr)
                                        <div class="col-12" id="addr-card-{{ $addr->id }}" data-address='@json($addr)'>
                                            <div class="card shadow-sm">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start">
                                                        <div>
                                                            <!-- Billing Address -->
                                                            <p class="mb-1"><strong>Billing:</strong></p>
                                                            <p class="mb-1">
                                                                <span class="billing_first_name">{{ $addr->billing_first_name }}</span>
                                                                <span class="billing_last_name">{{ $addr->billing_last_name }}</span>
                                                                <span class="billing_email">{{ $addr->billing_email }}</span>
                                                                <span class="billing_phone_number">{{ $addr->billing_phone_number }}</span>
                                                            </p>
                                                            <p class="mb-1 address-billing">{{ $addr->billing_address }}</p>
                                                            <p class="mb-1">
                                                                <span class="billing_country" data-id-country>{{App\Models\Country::get_country_name($addr->billing_country)}}</span>,
                                                                <span class="billing_state" data-id-state>{{App\Models\State::get_state_name($addr->billing_state)}}</span>
                                                                <span class="billing_city" data-id-city>{{App\Models\City::get_city_name($addr->billing_city)}}</span> - 
                                                                <span class="billing_zip">{{ $addr->billing_zip_code }}</span>
                                                            </p>

                                                            <!-- Shipping Address -->
                                                            <p class="mb-1 mt-2"><strong>Shipping:</strong></p>
                                                            <p class="mb-1">
                                                                <span class="shipping_first_name">{{ $addr->shipping_first_name }}</span>
                                                                <span class="shipping_last_name">{{ $addr->shipping_last_name }}</span>
                                                                <span class="shipping_email">{{ $addr->shipping_email }}</span>
                                                                <span class="shipping_phone_number">{{ $addr->shipping_phone_number }}</span>
                                                            </p>
                                                            <p class="mb-1 address-shipping">{{ $addr->shipping_address }}</p>
                                                            <p class="mb-1">
                                                                <span class="shipping_country" data-id-country>{{App\Models\Country::get_country_name($addr->shipping_country)}}</span>,
                                                                <span class="shipping_state" data-id-state>{{App\Models\State::get_state_name($addr->shipping_state)}}</span>
                                                                <span class="shipping_city" data-id-city>{{App\Models\City::get_city_name($addr->shipping_city)}}</span> - 
                                                                <span class="shipping_zip">{{ $addr->shipping_zip_code }}</span>
                                                            </p>
                                                        </div>

                                                        <div class="text-end ms-3">
                                                            <button class="btn btn-sm btn-outline-primary mb-1 edit-address-btn" data-id="{{ $addr->id }}">Edit</button>
                                                            <button class="btn btn-sm btn-outline-danger delete-address-btn" data-id="{{ $addr->id }}">Delete</button>
                                                        </div>
                                                    </div>

                                                    {{-- Inline edit area (hidden until clicked) --}}
                                                    <div class="mt-3 edit-area" style="display: none;"></div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Add an Add New Address button if you want --}}
                                <div class="mt-3">
                                    <button id="addNewAddressBtn" class="btn btn-sm btn-success">Add New Address</button>
                                </div>
                            </div>

                            <!-- Bank Details Tab -->
                            <div class="tab-pane fade" id="bankdetails" role="tabpanel" aria-labelledby="bankdetails-tab">
                                <form class="user" id="bankDetailsForm">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="usr">Aadhar Number</label>
                                            <input type="text" name="aadhar_number" value="{{$user->aadhar_card_number}}"  class="form-control " placeholder="Enter Your Aadhar Number" >
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="usr">Pan Number</label>
                                            <input type="text" name="pan_number" value="{{$user->pan_card_number}}"   class="form-control " placeholder="Enter Pan Numebr" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="usr">Bank Name</label>
                                            <input type="text" name="bank_name" value="{{$user->bank_name}}"   class="form-control " placeholder="Enter Your Bank Name" >
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="usr">Account Name (As Per Bank)</label>
                                            <input type="text" name="account_name" value="{{$user->bank_acc_holder_name}}"  class="form-control " placeholder="Enter account name" required>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="usr">IFSC</label>
                                            <input type="text" name="ifsc_code" value="{{$user->bank_ifsc_code}}"   class="form-control " placeholder="Enter ifsc code">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="usr">Account Number</label>
                                            <input type="text" name="account_number" value="{{$user->bank_account_number}}" class="form-control " placeholder="Enter account number">
                                        </div>
                                    </div>
                                </form>
                                    <div class="col-12 text-end">
                                        <button type="submit" id="save_bank_details" class="btn btn-primary btn-user btn-block disabled" >Save Bank Details</button>
                                    </div>
                            </div>

                            <!-- Login Password Tab -->
                            <div class="tab-pane fade" id="loginpassword" role="tabpanel" aria-labelledby="loginpassword-tab">
                                <form class="user" id="loginPasswordForm">
                                    @csrf
                                    <div class="m-auto">
                                        <div class="col-md-12 mb-3">
                                            <label for="usr">Old Password:</label>
                                            <input type="password" name="current_password" class="form-control " placeholder="Enter Old Password" required>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label for="usr">New Password:</label>
                                            <input type="password" name="new_password" class="form-control " placeholder="Enter New Password" required>
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <label for="usr">Confirm Password:</label>
                                            <input type="password" name="new_password_confirmation" class="form-control " placeholder="Password Confirmation" required>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12 text-end">
                                        <button type="submit" id="save_password" class="btn btn-primary btn-user btn-block">Save Password</button>
                                    </div>
                                </form>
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
    $(document).ready(function(){
        $('#editTabs button').on('click', function() {
            $('#editTabs button').removeClass('active');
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


        // Update Profile
        $('#save_profile').on('click', function(e) {
            e.preventDefault();

            let isValid = true;

            // Get all field values
            let first_name = $('input[name="first_name"]').val();
            let last_name = $('input[name="last_name"]').val();
            let email = $('input[name="email"]').val();
            let date_of_birth = $('input[name="date_of_birth"]').val();
            let gender = $('select[name="gender"]').val();
            let phone = $('input[name="phone"]').val();
            let user_image = $('input[name="user_image"]').val();

            if (user_image == '') {
                errorAlert('User Image is required.');
                $('input[name="user_image"]').focus();
                isValid = false;
                return false;
            }

            let allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif|\.webp)$/i;

            if (!allowedExtensions.exec(user_image)) {
                errorAlert('Only image files (JPG, JPEG, PNG, GIF, WEBP) are allowed.');
                $('input[name="user_image"]').val('');
                $('input[name="user_image"]').focus();
                isValid = false;
                return false;
            }

            if (first_name === '') {
                errorAlert('First name is required.');
                $('input[name="first_name"]').focus();
                isValid = false;
                return false;
            } else if (!/^[A-Za-z\s]+$/.test(first_name)) {
                errorAlert('First Name should contain letters only.');
                $('input[name="first_name"]').focus();
                isValid = false;
                return;
            }else{
                $('#error_alert').text('');
            }

            if (last_name === '') {
                errorAlert('last name is required.');
                $('input[name="last_name"]').focus();
                isValid = false;
                return false;
            } else if (!/^[A-Za-z\s]+$/.test(last_name)) {
                errorAlert('last Name should contain letters only.');
                $('input[name="last_name"]').focus();
                isValid = false;
                return;
            }else{
                $('#error_alert').text('');
            }

            if (email === '') {
                errorAlert('Email is required.');
                $('input[name="email"]').focus();
                isValid = false;
                return false;
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                errorAlert('Please enter a valid email address.');
                $('input[name="email"]').focus();
                isValid = false;
                return false;
            } else {
                $('#error_alert').text('');
            }

            if (phone === '') {
                errorAlert('Phone number is required.');
                $('input[name="phone"]').focus();
                isValid = false;
                return false;
            } else if (!/^[0-9]{10}$/.test(phone)) {
                errorAlert('Phone number must be 10 digits.');
                $('input[name="phone"]').focus();
                isValid = false;
                return false;
            } else {
                $('#error_alert').text('');
            }

            // Date of Birth validation
            if (date_of_birth === '') {
                errorAlert('Date of Birth is required.');
                $('input[name="date_of_birth"]').focus();
                isValid = false;
                return false;
            } else {
                $('#error_alert').text('');
            }

            if (gender === '' || gender === null) {
                errorAlert('Please select your gender.');
                $('select[name="gender"]').focus();
                isValid = false;
                return false;
            } else {
                $('#error_alert').text('');
            }

            let form = $('#profileForm')[0];
            let formData = new FormData(form);

            if (isValid) {
                $.ajax({
                    url: "{{route('user.profile.update')}}",
                    type: "POST",
                    cache: false,
                    data: formData,
                    processData: false, 
                    contentType: false, 
                    success: function(response) {
                        if (response.status ) {
                            $('#error_alert').text('');
                            $('#form').find('input, textarea, select').val('');
                            Swal.fire({
                                icon: 'success', // 'success', 'error', 'warning', 'info', 'question'
                                title: 'Successfully',
                                html: response.msg,
                                showCloseButton: true,
                                confirmButtonText: 'OK'
                            });
                        }
                        if(response.status == false){
                            $.each(response.msg, function(index, message) {
                                errorAlert(message);
                            });
                        }
                        
                        return false;
                    },
                    error: function(err) {
                        console.log(err);
                    }
                });
            }else{
                return false;
            }
        });

        // address 
        const addressList = $('#addressList');
        const countrys = @json($countrys);

       

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function editFormHtml(addr) {
            let countryOptions = '';
            countrys.forEach(country => {
                const selected = (country.id == addr.billing_country) ? 'selected' : '';
                countryOptions += `<option value="${country.id}" ${selected}>${country.name}</option>`;
            });

            // Return form HTML
            return `
                <form class="inline-edit-form" data-id="${addr.id || ''}">
                    <input type="hidden" name="id" value="${addr.id || ''}">
                    
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label>Billing First Name</label>
                            <input type="text" name="billing_first_name" class="form-control" value="${escapeHtml(addr.billing_first_name || '')}">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Billing Last Name</label>
                            <input type="text" name="billing_last_name" class="form-control" value="${escapeHtml(addr.billing_last_name || '')}">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Billing Email</label>
                            <input type="text" name="billing_email" class="form-control" value="${escapeHtml(addr.billing_email || '')}">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Billing Phone</label>
                            <input type="text" name="billing_phone_number" class="form-control" value="${escapeHtml(addr.billing_phone_number || '')}">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Billing Address</label>
                            <textarea name="billing_address" class="form-control" rows="2">${escapeHtml(addr.billing_address || '')}</textarea>
                        </div>
                        
                        <div class="col-md-4 mb-2">
                            <label>Billing Zip</label>
                            <input name="billing_zip_code" class="form-control" value="${escapeHtml(addr.billing_zip_code || '')}">
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Billing Country</label>
                            <select name="billing_country" class="form-control billing_country" id="billing_country_${addr.id}">
                                <option value="">Select Country</option>
                                ${countryOptions}
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Billing State</label>
                            <select name="billing_state" class="form-control billing_state" id="billing_state_${addr.id}">
                                <option value="">Select State</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label>Billing City</label>
                            <select name="billing_city" class="form-control billing_city" id="billing_city_${addr.id}">
                                <option value="">Select City</option>
                            </select>
                        </div>
                    </div>

                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-sm btn-primary me-2 save-address-btn">
                            <i class="bi bi-check-circle"></i> Save
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary cancel-edit-btn">
                            <i class="bi bi-x-circle"></i> Cancel
                        </button>
                    </div>
                </form>
            `;
        }

        addressList.on('click', '.cancel-edit-btn', function() {
            const editArea = $(this).closest('.edit-area');
            editArea.slideUp(200, function() { $(this).empty(); });
        });

        addressList.on('submit', '.inline-edit-form', function(e) {
            e.preventDefault();
            const form = $(this);
            const id = form.data('id');
            const card = $(`#addr-card-${id}`);
            const editArea = card.find('.edit-area');

            const formData = new FormData(this);
            let csrfToken = "{{ csrf_token() }}";
            formData.append('_token', csrfToken);
            formData.append('id', id);

            $.ajax({
                url:"{{route('user.profile.update.address')}}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(json) {
                    if (json.status == true) {
                        const updated = json.address || Object.fromEntries(formData.entries());
                        const billingHtml = (updated.billing_address || '').replace(/\n/g, '<br>');
                        const shippingHtml = (updated.shipping_address || '').replace(/\n/g, '<br>');

                        card.find('.address-billing').html(billingHtml);
                        card.find('.address-shipping').html(shippingHtml);

                        const newData = $.extend({}, JSON.parse(card.attr('data-address')), updated);
                        card.attr('data-address', JSON.stringify(newData));

                        editArea.slideUp(200).empty();
                        Swal.fire({
                            icon: 'success', // 'success', 'error', 'warning', 'info', 'question'
                            title: 'Successfully',
                            html: json.message,
                            showCloseButton: true,
                            confirmButtonText: 'OK'
                        });
                    } 

                    if(json.status == false){
                        $.each(json.msg, function(index, message) {
                            errorAlert(message);
                        });
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert('An error occurred while updating the address.');
                }
            });
        });

        addressList.on('click', '.delete-address-btn', function() {
            const id = $(this).data('id');
            if (!confirm('Are you sure you want to delete this address?')) return;

            let url = "{{ route('user.profile.delete.address', ['id' => ':id']) }}";
            url = url.replace(':id', id);
            let csrfToken = "{{ csrf_token() }}";

            $.ajax({
                url: url,
                type: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                success: function(json) {
                    if (json.status) {
                        $(`#addr-card-${id}`).remove();
                        Swal.fire({
                            icon: 'success', // 'success', 'error', 'warning', 'info', 'question'
                            title: 'Successfully',
                            html: json.message,
                            showCloseButton: true,
                            confirmButtonText: 'OK'
                        });
                    } else {
                        alert('Failed to delete address. ' + (json.message || ''));
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert('An error occurred while deleting the address.');
                }
            });
        });

        $('#addNewAddressBtn').on('click', function() {
            const tempId = 'new-' + Date.now();
            const html = `
                <div class="col-12" id="addr-card-${tempId}">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="edit-area">
                                ${editFormHtml({})}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            addressList.prepend(html);
        });

        addressList.on('click', '.edit-address-btn', function() {
            const id = $(this).data('id');
            const card = $(`#addr-card-${id}`);
            const editArea = card.find('.edit-area');

            $('#addressList .edit-area').hide().empty();

            const addr = JSON.parse(card.attr('data-address'));
            editArea.html(editFormHtml(addr)).slideDown();

            $('html, body').animate({ scrollTop: editArea.offset().top - 100 }, 400);

            const billingCountry = addr.billing_country;
            const billingState = addr.billing_state;
            const billingCity = addr.billing_city;

            if (billingCountry) {
                const stateSelect = editArea.find(`#billing_state_${addr.id}`);
                const citySelect = editArea.find(`#billing_city_${addr.id}`);

                $.ajax({
                    url: "{{ route('get-state-list') }}",
                    method: 'POST',
                    data: { country_id: billingCountry, _token: "{{ csrf_token() }}" },
                    dataType: 'json',
                    success: function(states) {
                        let options = '<option value="">Select State</option>';
                        states.forEach(state => {
                            const selected = (state.id == billingState) ? 'selected' : '';
                            options += `<option value="${state.id}" ${selected}>${state.name}</option>`;
                        });
                        stateSelect.html(options);

                        if (billingState) {
                            $.ajax({
                                url: "{{ route('get-city-list') }}",
                                method: 'POST',
                                data: { state_id: billingState, _token: "{{ csrf_token() }}" },
                                dataType: 'json',
                                success: function(cities) {
                                    let options = '<option value="">Select City</option>';
                                    cities.forEach(city => {
                                        const selected = (city.id == billingCity) ? 'selected' : '';
                                        options += `<option value="${city.id}" ${selected}>${city.name}</option>`;
                                    });
                                    citySelect.html(options);
                                }
                            });
                        }
                    }
                });
            }
        });

        $(document).on('change', '.billing_country', function() {
            const countryId = $(this).val();
            const form = $(this).closest('form');
            const stateSelect = form.find('.billing_state');
            const citySelect = form.find('.billing_city');

            stateSelect.html('<option value="">Loading...</option>');
            citySelect.html('<option value="">Select City</option>');

            $.ajax({
                url: "{{ route('get-state-list') }}",
                method: 'POST',
                data: { country_id: countryId, _token: "{{ csrf_token() }}" },
                dataType: 'json',
                success: function(states) {
                    let options = '<option value="">Select State</option>';
                    states.forEach(state => {
                        options += `<option value="${state.id}">${state.name}</option>`;
                    });
                    stateSelect.html(options);
                }
            });
        });

        $(document).on('change', '.billing_state', function() {
            const stateId = $(this).val();
            const form = $(this).closest('form');
            const citySelect = form.find('.billing_city');

            citySelect.html('<option value="">Loading...</option>');
            $.ajax({
                url: "{{ route('get-city-list') }}",
                method: 'POST',
                data: { state_id: stateId, _token: "{{ csrf_token() }}" },
                dataType: 'json',
                success: function(cities) {
                    let options = '<option value="">Select City</option>';
                    cities.forEach(city => {
                        options += `<option value="${city.id}">${city.name}</option>`;
                    });
                    citySelect.html(options);
                }
            });
        });

        $('#loginPasswordForm').on('submit',function(e){
            e.preventDefault();
            const formData = new FormData(this);
            $.ajax({
                url:"{{route('user.profile.update.password')}}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.status == true) {
                        Swal.fire({
                            icon: 'success', // 'success', 'error', 'warning', 'info', 'question'
                            title: 'Successfully',
                            html: response.message,
                            showCloseButton: true,
                            confirmButtonText: 'OK'
                        });
                    } 
                    if(response.status == false){
                        $.each(response.message, function(index, message) {
                            errorAlert(message);
                        });
                    }
                },
                error: function(xhr) {
                    console.error(xhr.responseText);
                    alert('An error occurred while updating the address.');
                }
            });
        });


    });
</script>
@endsection