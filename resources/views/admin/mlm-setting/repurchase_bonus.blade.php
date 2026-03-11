@extends('layouts.app')

@section('title','MLM Setting')

@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">MLM Setting</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('mlm.dashboard') }}">MLM Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Repurchase Bonus Setting</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div id="error_alert"></div>

<form action="#" method="post" id="submitForm" enctype="multipart/form-data">
    @csrf
    <div class="section-body mt-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Repurchase Bonus Settings</h3>
                        </div>
                        <div class="card-body">
                            
                            <div id="levels_wrapper">
                                @php $levelCount = 0; @endphp
                                @forelse ($repurchase_bonus as $bonus)
                                    @php $levelCount++; @endphp
                                    <div class="form-group row level-row" data-level="{{ $bonus->level }}">
                                        <label class="col-md-3 col-form-label">
                                            Level {{ $bonus->level }} Repurchase Bonus (%) <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-8">
                                            <input type="number"
                                                   step="any"
                                                   class="form-control"
                                                   placeholder="Enter Level {{ $bonus->level }} Bonus"
                                                   name="repurchase_bonus[{{ $bonus->level }}]"
                                                   value="{{ $bonus->percentage }}"
                                                   required>
                                        </div>
                                    </div>
                                @empty
                                    {{-- Default first level if none found --}}
                                    @php $levelCount = 1; @endphp
                                    <div class="form-group row level-row" data-level="1">
                                        <label class="col-md-3 col-form-label">
                                            Level 1 Repurchase Bonus (%) <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-8">
                                            <input type="number"
                                                   step="any"
                                                   class="form-control"
                                                   placeholder="Enter Level 1 Bonus"
                                                   name="repurchase_bonus[1]"
                                                   required>
                                        </div>
                                    </div>
                                @endforelse
                            </div>

                            <div class="pb-3">
                                <button type="button" class="btn btn-success" id="add_level_btn">Add Level</button>
                            </div>

                            <div class="col-sm-12 pb-3">
                                <button type="submit" class="btn btn-primary float-right">Submit</button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection

@section('script')

<script>
$(document).ready(function(){

    function errorAlert(text){
        $('#error_alert').append(`
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <span>${text}</span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `);
    }

    function updateRemoveButtons() {
        $('.remove-level-btn').remove();
        const totalLevels = $('.level-row').length;
        if (totalLevels > 1) {
            $('.level-row').last().find('.col-md-8').after(`
                <div class="col-md-1 d-flex align-items-center">
                    <button type="button" class="btn btn-danger remove-level-btn">Remove</button>
                </div>
            `);
        }
    }

    // Get initial level count from Blade
    let levelCount = "{{ $levelCount ?? 1 }}";

    // Add Level
    $('#add_level_btn').on('click', function(){
        levelCount++;
        const newRow = `
            <div class="form-group row level-row" data-level="${levelCount}">
                <label class="col-md-3 col-form-label">
                    Level ${levelCount} Repurchase Bonus (%) <span class="text-danger">*</span>
                </label>
                <div class="col-md-8">
                    <input type="number" 
                           step="any"
                           class="form-control"
                           placeholder="Enter Level ${levelCount} Bonus"
                           name="repurchase_bonus[${levelCount}]"
                           required>
                </div>
            </div>
        `;
        $('#levels_wrapper').append(newRow);
        updateRemoveButtons();
    });

    // Remove last level
    $(document).on('click', '.remove-level-btn', function(){
        $(this).closest('.level-row').remove();
        levelCount--;
        updateRemoveButtons();
    });

    // Initialize buttons
    updateRemoveButtons();

    // AJAX form submit
    $('#submitForm').on('submit', function(e){
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: "{{ route('mlm.setting.store') }}",
            type: "POST",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function(response){
                $('#error_alert').text('');
                if (response.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Successfully',
                        html: response.message,
                        showCloseButton: true,
                        confirmButtonText: 'OK'
                    });
                } else {
                    $.each(response.msg, function(index, message) {
                        errorAlert(message);
                    });
                }
            },
            error: function(err){
                console.log(err);
            }
        });
    });
});
</script>

@endsection
