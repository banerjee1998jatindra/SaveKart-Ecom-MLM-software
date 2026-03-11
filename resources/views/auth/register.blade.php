<x-guest-layout>
    @section('title','Register')

    @section('login-title','Register your account')

    @section('auth_left_style','width: 600px !important;')

    <div id="error_alert"></div>

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf
        @error('sponsor_user_id')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror

        <div class="row">
            <div class="form-group col-md-6">
                <label class="form-label">Sponsor ID</label>
                <div class="input-group">
                    <input type="number"
                        name="sponsor_id"
                        id="sponsor_id"
                        value="{{ request('sponsorid') }}"
                        class="form-control"
                        placeholder="Enter Sponsor ID"
                        >
                </div>
                @error('sponsor_id')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group col-md-6">
                <label class="form-label">Sponsor Name</label>
                <div class="input-group">
                    <input type="text"
                        class="form-control"
                        value=""
                        name="sponsor_name"
                        id="sponsor_name"
                        placeholder="Sponsor Name"
                        readonly
                        >
                </div>
                @error('sponsor_name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
            <input type="hidden" name="sponsor_user_id" id="sponsor_user_id">
            <!-- Name -->
            <div class="form-group col-md-6">
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" class="block mt-1 w-full form-control" placeholder="Enter your name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div class="form-group col-md-6">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full form-control" type="email" placeholder="Enter email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

             <!-- Email Address -->
            <div class="form-group col-md-12">
                <x-input-label for="mobile" :value="__('Mobile')" />
                <x-text-input id="mobile" class="block mt-1 w-full form-control" type="number" placeholder="Enter Mobile Number" name="mobile" :value="old('mobile')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('mobile')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="form-group col-md-6">
                <x-input-label for="password" :value="__('Password')" />
    
                <x-text-input id="password" class="block mt-1 w-full form-control"
                                type="password"
                                name="password"
                                required placeholder="Password" autocomplete="new-password" />
    
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
    
            <!-- Confirm Password -->
            <div class="form-group col-md-6">
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
    
                <x-text-input id="password_confirmation" class="block mt-1 w-full form-control"
                                type="password"
                                name="password_confirmation" placeholder="Confirm password" required autocomplete="new-password" />
    
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>



        {{-- <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div> --}}
        <div class="text-center">
            <button type="submit" class="btn btn-primary btn-block">Create new account</button>
            <div class="text-muted mt-4">Already have account? <a href="{{ route('login') }}">Sign in</a></div>
        </div>
    </form>

</x-guest-layout>
<script>

    function errorAlert(text){
        $('#error_alert').append(`
            <div class="alert alert-danger">
                <span > ${text}</span>
            </div>
        `);
    }
    let sponsor_id = $('#sponsor_id').val();
    if(sponsor_id != ''){
        getSponsor(sponsor_id);
    }

    // get sponsor name

    function getSponsor(id){
        $('#error_alert').html('');
        let sponsor_id = id
        $.ajax({
            url: "{{ route('get.sponsor') }}",
            type: "POST",
            cache: false,
            data: {
                _token: "{{ csrf_token() }}",
                sponsor_id: sponsor_id
            },
            success: function(response) {
                if (response.status == true) {
                    $('#sponsor_name').val(response.sponsor_name);
                    $('#sponsor_user_id').val(response.user_id);
                    $('#error_alert').html('');
                }
                if(response.status == false){
                    $.each(response.msg, function(index, message) {
                        errorAlert(message);
                    });
                }
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    $('#sponsor_id').on('keyup', function() {
        $('#error_alert').text('');
        $('#sponsor_name').val('');
        let sponsor_id = $(this).val();

        if (sponsor_id.length <= 4){
            return;
        }

        getSponsor(sponsor_id);
    });
</script>


