<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('user.dashboard')}}">
        <!-- <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div> -->
        <div class="sidebar-brand-text mx-3">Savekart</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="{{route('user.dashboard')}}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{route('user.profile.index')}}">
            <i class="fas fa-user-circle"></i>
            <span>Profile</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{route('product.all')}}">
            <i class="fas fa-shopping-bag"></i>
            <span>Shop</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{route('get.membership')}}">
            <i class="fas fa-shopping-bag"></i>
            <span>Get Membership</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#collapseTeam"
            aria-expanded="true" aria-controls="collapseTeam">
            <i class="fas fa-users"></i>
            <span>My Team</span>
        </a>
        <div id="collapseTeam" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{route('admin.membership.tree')}}">Tree</a>
            </div>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{route('user.recharge')}}">
            <i class="fas fa-mobile-alt"></i>
            <span>Recharge</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="{{route('user.income.claim')}}">
            <i class="fas fa-shopping-bag"></i>
            <span>Claim My Income</span></a>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="javascript:void(0);" data-toggle="collapse" data-target="#reports"
            aria-expanded="true" aria-controls="reports">
            <i class="fas fa-chart-line"></i>
            <span>Reports</span>
        </a>
        <div id="reports" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{route('user.report.direct')}}">Direct </a>
                <a class="collapse-item" href="{{route('user.report.repurchase')}}">Repurchase</a>
                <a class="collapse-item" href="{{route('user.report.earning.plan')}}">Earning From Plan</a>
                <a class="collapse-item" href="{{route('user.report.my.claim')}}">My Claim</a>
                <a class="collapse-item" href="{{route('user.report.recharge.history')}}">Recharge History</a>
                <a class="collapse-item" href="{{route('user.report.transaction.history')}}">Wallet Transaction</a>
                <a class="collapse-item" href="{{route('user.report.direct.wallet.transaction.history')}}">Direct Wallet Transaction</a>
            </div>
        </div>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>