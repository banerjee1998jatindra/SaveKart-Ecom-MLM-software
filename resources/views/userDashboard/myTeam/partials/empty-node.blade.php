<li>
    <a href="javascript:void(0);">
        <div class="member-view-box">
            <div class="member-header"><span></span></div>
            <div class="member-image">
                <img src="{{ asset('assets/images/user-16.png') }}"
                     style="width:50px;height:50px;border-radius:50%;object-fit:cover;border:3px dashed gray;"
                     alt="Empty" class="rounded-circle">
            </div>
            <div class="member-footer">
                <div class="name"><span>Empty</span></div>
                <!--<div class="downline"><span>—</span></div>-->
            </div>
        </div>
    </a>

    {{-- Keep showing placeholders down to 4 levels --}}
    @if($level < 4)
        <ul class="active">
            @include('dashboard.pages.my_team.partials.empty-node', ['level' => $level + 1])
            @include('dashboard.pages.my_team.partials.empty-node', ['level' => $level + 1])
        </ul>
    @endif
</li>
