<div id="left-sidebar" class="sidebar">
    <h5 class="brand-name">{{ config('app.name', 'Laravel') }}<a href="javascript:void(0)" class="menu_option float-right"><i class="icon-grid font-16" data-toggle="tooltip" data-placement="left" title="Grid & List Toggle"></i></a></h5>
    <ul class="nav nav-tabs">
        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#menu-uni">E-Com</a></li>
        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#menu-mlm">MLM</a></li>
    </ul>
    <div class="tab-content mt-3">
        <div class="tab-pane fade show active" id="menu-uni" role="tabpanel">
            <nav class="sidebar-nav">
                <ul class="metismenu">
                    @can('Dashboard')
                    <li class="active"><a href="{{ route('dashboard') }}"><i class="fa fa-dashboard"></i><span>Dashboard</span></a></li>
                    @endcan

                    @can('Order Show')
                    <li>
                        <a href="{{ route('order.index') }}">
                            <i class="fa fa-shopping-cart"></i><span>Orders</span>
                        </a>
                    </li>
                    @endcan
                    <li>
                        <a href="{{ route('support.ticket') }}">
                            <i class="fa fa-shopping-cart"></i><span>Support Tickets</span>
                        </a>
                    </li>

                    @canany(['Permission Show', 'Role Show'])
                    <li>
                        <a href="javascript:;">
                            <i class="fa fa-lock"></i><span>Roles Permissions</span>
                        </a>
                        <ul>
                            @can('Role Show')
                            <li><a href="{{ route('roles') }}">Roles</a></li>
                            @endcan
                            @can('Permission Show')
                            <li><a href="{{ route('permission') }}">Permission</a></li>
                            @endcan
                        </ul>
                    </li>
                    @endcanany

                    @canany(['Web User Show', 'System User Show'])
                    <li>
                        <a href="javascript:;">
                            <i class="fa fa-users"></i><span>Users</span>
                        </a>
                        <ul>
                            @can('Web User Show')
                            <li><a href="{{ route('web-user.index') }}">Web Users</a></li>
                            @endcan
                            @can('System User Show')
                            <li><a href="{{ route('system-user.index') }}">System Users</a></li>
                            @endcan
                        </ul>
                    </li>
                    @endcanany

                    @canany(['Product Show', 'Category Show', 'Brand Show'])
                    <li>
                        <a href="javascript:;">
                            <i class="fa fa-gift"></i><span>Product Management</span>
                        </a>
                        <ul>
                            @can('Category Show')
                            <li><a href="{{ route('category.index') }}">Category</a></li>
                            @endcan
                            @can('Brand Show')
                            <li><a href="{{ route('brand.index') }}">Brand</a></li>
                            @endcan
                            @can('Product Show')
                            <li><a href="{{ route('product.index') }}">Products</a></li>
                            @endcan
                            @can('Product Show')
                            <li><a href="{{ route('filter-attributes.index') }}">Filter Attributes</a></li>
                            @endcan
                            <li><a href="{{ route('products.hsn.code') }}">Hsn Code</a></li>
                        </ul>
                    </li>
                    @endcanany

                    @can('Slider Show')
                    <li class="active"><a href="{{ route('slider.index') }}"><i class="fa fa-image"></i><span>Slider</span></a></li>
                    @endcan

                    @can('Coupon Show')
                    <li class="active"><a href="{{ route('coupon.index') }}"><i class="fa fa-ticket"></i><span>Coupon</span></a></li>
                    @endcan

                    @can('Testimonial Show')
                    <li class="active"><a href="{{ route('testimonial.index') }}"><i class="fa fa-comment"></i><span>Testimonial</span></a></li>
                    @endcan

                    @can('ContactUs Show')
                    <li class="active"><a href="{{ route('contact-us.index') }}"><i class="fa fa-envelope"></i><span>Contact Us</span></a></li>
                    @endcan
                </ul>
            </nav>
        </div>
        
        <!-- For MLM Dashboard -->
        <div class="tab-pane fade show " id="menu-mlm" role="tabpanel">
            <nav class="sidebar-nav">
                <ul class="metismenu">
                    <li class="active"><a href="{{route('mlm.dashboard')}}"><i class="fa fa-dashboard"></i><span>Dashboard</span></a></li>
                    <li>
                        <a href="javascript:;">
                            <i class="fa fa-users"></i><span>Master Data</span>
                        </a>
                        <ul>
                            <li class="active"><a href="{{ route('admin.membership.index') }}"><i class="fa fa-dashboard"></i><span>Membership</span></a></li>
                        </ul>
                    </li>
                     <li>
                        <a href="javascript:;">
                            <i class="fa fa-users"></i><span>MLM Setting</span>
                        </a>
                        <ul>
                            <li class="active"><a href="{{route('mlm.setting.direct.bonus')}}"><i class="fa fa-dashboard"></i><span>Direct Bonus</span></a></li>
                            <li class="active"><a href="{{route('mlm.setting.repurchase.bonus')}}"><i class="fa fa-dashboard"></i><span>Repurchase Bonus</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="javascript:;">
                            <i class="fa fa-users"></i><span>Members Management</span>
                        </a>
                        <ul>
                            <li class="active"><a href="{{route('admin.member.members')}}"><i class="fa fa-dashboard"></i><span>Members</span></a></li>
                            <li class="active"><a href="{{route('admin.member.index')}}"><i class="fa fa-dashboard"></i><span>Assign Members</span></a></li>
                            <li class="active"><a href="{{route('admin.member.tree.view')}}"><i class="fa fa-dashboard"></i><span>Tree View </span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="javascript:;">
                            <i class="fa fa-users"></i><span>Member Payouts</span>
                        </a>
                        <ul>
                            <li class="active"><a href="{{route('admin.payouts.index')}}"><i class="fa fa-dashboard"></i><span>payouts</span></a></li>
                            <li class="active"><a href="{{route('admin.payout.claim.request')}}"><i class="fa fa-dashboard"></i><span>Claim Request</span></a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="javascript:;">
                            <i class="fa fa-users"></i><span>Reports</span>
                        </a>
                        <ul>
                            <li class="active"><a href="{{route('mlm.report.direct')}}"><i class="fa fa-dashboard"></i><span>Direct</span></a></li>
                            <li class="active"><a href="{{route('mlm.report.repurchase')}}"><i class="fa fa-dashboard"></i><span>Repurchase</span></a></li>
                            <li class="active"><a href="{{route('mlm.report.payouts')}}"><i class="fa fa-dashboard"></i><span>payouts</span></a></li>
                            <li class="active"><a href="{{route('mlm.report.member.claim')}}"><i class="fa fa-dashboard"></i><span>Member Claim</span></a></li>
                            <li class="active"><a href="{{route('mlm.report.transaction')}}"><i class="fa fa-dashboard"></i><span>Wallet Transaction</span></a></li>
                            <li class="active"><a href="{{route('mlm.report.direct.wallet.transaction')}}"><i class="fa fa-dashboard"></i><span>Direct Transaction</span></a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>