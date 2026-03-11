<li>
    <a href="{{ route('admin.member.tree.view', ['id' => $node['id']]) }}">
        <div class="member-view-box n-ppost">
            <div class="member-header"><span></span></div>
            <div class="member-image">
                <img src="{{ asset('Avatar-PNG-Download-Image.png') }}"
                    style="width:50px;height:50px;border-radius:50%;object-fit:cover;border:3px solid;"
                    alt="Member" class="rounded-circle">
            </div>
            <div class="member-footer">
                <div class="name"><span>{{ $node['name'] ?? '' }}</span></div>
                <div class="downline"><span>{{ $node['member_number'] ?? '' }}</span></div>
            </div>
        </div>
    </a>

    {{-- Recursively show children --}}
    @if (!empty($node['children']))
    <ul class="active">
        @foreach ($node['children'] as $child)
        @include('admin.member.tree-node', ['node' => $child])
        @endforeach
    </ul>
    @endif
</li>