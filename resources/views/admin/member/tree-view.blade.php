@extends('layouts.app')

@section('title') System User @endsection
@section('style')
<style>
    .n-ppost-name {
        top: 0;
        left: 66%;
        margin-top: 10px;
        width: 460px;
        opacity: 0;
        -webkit-transform: translate3d(0, -15px, 0);
        transform: translate3d(0, -15px, 0);
        -webkit-transition: all 150ms linear;
        -o-transition: all 150ms linear;
        transition: all 150ms linear;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.4;
        visibility: hidden;
        pointer-events: none;
        position: absolute;
        background: #79cf3ed1;
        color: #000;
        padding: 10px;
        z-index: 999999999999;
    }

    .n-ppost:hover+.n-ppost-name {
        opacity: 1;
        visibility: visible;
        -webkit-transform: translate3d(0, 0, 0);
        transform: translate3d(0, 0, 0);
    }

    .left {
        float: left;
        width: 50%;
    }

    .left .element {
        float: left;
        width: 100%;
        text-align: left;
    }

    .right {
        float: left;
        width: 50%;
    }

    .right .element {
        float: left;
        width: 100%;
        text-align: left;
    }

    .left .element label {
        float: left;
        width: 43%;
    }

    .right .element label {
        float: left;
        width: 43%;
    }

    .n-ppost-name .element {
        text-align: left;
    }

    /*----------------genealogy-scroll----------*/

    .genealogy-scroll::-webkit-scrollbar {
        width: 5px;
        height: 8px;
    }

    .genealogy-scroll::-webkit-scrollbar-track {
        border-radius: 10px;
        background-color: #e4e4e4;
    }

    .genealogy-scroll::-webkit-scrollbar-thumb {
        background: #212121;
        border-radius: 10px;
        transition: 0.5s;
    }

    .genealogy-scroll::-webkit-scrollbar-thumb:hover {
        background: #d5b14c;
        transition: 0.5s;
    }


    /*----------------genealogy-tree----------*/
    .genealogy-body {
        white-space: nowrap;
        overflow-y: visible;
        padding: 50px;
        min-height: 500px;
        padding-top: 10px;
        text-align: center;
    }

    .genealogy-tree {
        display: inline-block;
    }

    .genealogy-tree ul {
        padding-top: 20px;
        position: relative;
        padding-left: 0px;
        display: flex;
        justify-content: center;
    }

    .genealogy-tree li {
        float: left;
        text-align: center;
        list-style-type: none;
        position: relative;
        padding: 20px 5px 0 5px;
    }

    .genealogy-tree li::before,
    .genealogy-tree li::after {
        content: '';
        position: absolute;
        top: 0;
        right: 50%;
        border-top: 2px solid #ccc;
        width: 50%;
        height: 18px;
    }

    .genealogy-tree li::after {
        right: auto;
        left: 50%;
        border-left: 2px solid #ccc;
    }

    .genealogy-tree li:only-child::after,
    .genealogy-tree li:only-child::before {
        display: none;
    }

    .genealogy-tree li:only-child {
        padding-top: 0;
    }

    .genealogy-tree li:first-child::before,
    .genealogy-tree li:last-child::after {
        border: 0 none;
    }

    .genealogy-tree li:last-child::before {
        border-right: 2px solid #ccc;
        border-radius: 0 5px 0 0;
        -webkit-border-radius: 0 5px 0 0;
        -moz-border-radius: 0 5px 0 0;
    }

    .genealogy-tree li:first-child::after {
        border-radius: 5px 0 0 0;
        -webkit-border-radius: 5px 0 0 0;
        -moz-border-radius: 5px 0 0 0;
    }

    .genealogy-tree ul ul::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        border-left: 2px solid #ccc;
        width: 0;
        height: 20px;
    }

    .genealogy-tree li a {
        text-decoration: none;
        color: #666;
        font-family: arial, verdana, tahoma;
        font-size: 11px;
        display: inline-block;
        border-radius: 5px;
        -webkit-border-radius: 5px;
        -moz-border-radius: 5px;
    }

    .genealogy-tree li a:hover,
    .genealogy-tree li a:hover+ul li a {
        background: #c8e4f8;
        color: #000;
    }

    .genealogy-tree li a:hover+ul li::after,
    .genealogy-tree li a:hover+ul li::before,
    .genealogy-tree li a:hover+ul::before,
    .genealogy-tree li a:hover+ul ul::before {
        border-color: #fbba00;
    }

    /*--------------memeber-card-design----------*/

    .member-view-box {
        /* padding-bottom: 10px; */
        text-align: center;
        /* border-radius: 4px; */
        position: relative;
        /* border: 1px; */
        /* border-color: #e4e4e4; */
        /* border-style: solid; */
    }

    .member-image {
        padding: 10px;
        width: 100%;
        position: relative;
    }

    .member-image img {
        width: 100px;
        height: 100px;
        border-radius: 6px;
        background-color: #fff;
        z-index: 1;
    }

    .member-header-active {
        padding: 5px 0;
        text-align: center;
        background: #02a499;
        color: #fff;
        font-size: 14px;
        border-radius: 4px 4px 0 0;
    }

    .member-header-inactive {
        padding: 5px 0;
        text-align: center;
        background: #ec4561;
        color: #fff;
        font-size: 14px;
        border-radius: 4px 4px 0 0;
    }

    .member-footer {
        text-align: center;
    }

    .member-footer div.name {
        color: #000;
        /* font-size: 14px; */
        font-size: 12px;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .member-footer div.emptyname {
        padding: 12px;
    }

    .member-footer div.downline {
        color: #000;
        font-size: 12px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.8);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .loading-overlay .spinner-border {
        width: 3rem;
        height: 3rem;
    }
</style>
@endsection
@section('content')

<div class="section-body">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-action">
                <h1 class="page-title">Tree Views</h1>
                <ol class="breadcrumb page-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('mlm.dashboard') }}">MLM Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tree View</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="section-body mt-4">
    <div class="container-fluid">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Tree View of Member {{ session('api_user')->name ?? '' }}</h6>
            </div>

            <div class="card-body table-responsive">
                <div class="d-flex justify-content-between align-items-center">
                    <!-- Search Form -->
                    <div style="position: relative;">
                        <form action="" method="get" class="d-flex" id="search-form">
                            <input type="search" id="search-query" class="form-control form-control-sm me-2"
                                placeholder="Search by name or ID" name="query" minlength="3" autocomplete="off">
                        </form>

                        <!-- Suggestions Dropdown -->
                        <div id="suggestions" class="list-group position-absolute w-100"
                            style="display: none; z-index: 999;"></div>
                    </div>


                    <!-- Back Button -->
                    <div>
                        <button onclick="history.back()" class="btn btn-outline-success">
                            Back
                        </button>
                    </div>

                </div>
                <div class="body genealogy-body genealogy-scroll">
                    <div class="genealogy-tree">
                        <ul>
                            @if(!empty($tree))
                                @include('admin.member.tree-node', ['node' => $tree])
                            @else
                                <li><p class="text-center text-muted">No members found</p></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    $(document).ready(function () {
        let timer;
        let token = "{{ Session::get('api_token') }}"; // ✅ Bearer token
        let suggestionList = $('#suggestions');
    
        $('#search-query').on('keyup', function () {
            clearTimeout(timer);
            let query = $(this).val().trim();
    
            if (query.length < 3) {
                suggestionList.hide().empty();
                return;
            }
            console.log(query);
    
            timer = setTimeout(function () {
                $.ajax({
                    url: "{{ route('admin.member.search') }}",
                    type: 'POST',
                    data: {data:query},
                    headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                    success: function (response) {
                        suggestionList.empty();
                        console.log(response);
    
                        let suggestions = response.status && response.data ? response.data : [];
    
                        if (suggestions.length > 0) {
                            suggestionList.show(); 
    
                            let uniqueSuggestions = [];
                            let seenIds = new Set();
    
                            $.each(suggestions, function (index, customer) {
                                if (!seenIds.has(customer.id)) {
                                    seenIds.add(customer.id);
                                    uniqueSuggestions.push(customer);
                                }
                            });
    
                            // ✅ Append filtered suggestions
                            let url = "{{ route('admin.member.tree.view') }}";
                            $.each(uniqueSuggestions, function (index, customer) {
                                console.log(customer);
                                let item = $('<a>')
                                    .addClass('list-group-item list-group-item-action')
                                    .attr('href', url + '?id=' + customer.id)
                                    .html(customer.name + ' (' + customer.sponsor_id + ')')
                                    .on('click', function () {
                                        $('#search-query').val(customer.sponsor_id);
                                        $('#suggestions').hide();
                                    });
    
                                suggestionList.append(item);
                            });
                        } else {
                            // ✅ Always show “No results found” instead of hiding
                            suggestionList.show();
                            suggestionList.append('<a class="list-group-item">No results found</a>');
                        }
                    },
                    error: function (xhr) {
                        console.error(xhr.responseText);
                        suggestionList.empty().show()
                            .append('<a class="list-group-item text-danger">Error fetching results</a>');
                    }
                });
            }, 400); // 🔹 debounce 400ms
        });
    
        // Hide dropdown when clicking outside
        $(document).click(function (e) {
            if (!$(e.target).closest('#search-form, #suggestions').length) {
                suggestionList.hide();
            }
        });
    });
</script>

@endsection