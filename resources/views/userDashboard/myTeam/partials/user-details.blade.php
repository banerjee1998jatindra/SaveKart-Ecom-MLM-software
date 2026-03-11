@php 
    $endPoint = "get-user-details-on-tree";
    $method = "POST";
    $data = ['user_id'=>$user_id];
    $response = json_decode(callExternalApi($endPoint, $method, $data));
    $user = $response->data;
@endphp

@if($user)
    <div class="element">
        <label>Name :</label> 
        <strong style="padding-left: 50px;">{{ $user->name }}</strong>
    </div>
    <div class="left">
        <div class="element">
            <label>Sponsor ID :</label> 
            <strong>{{ $user->left?->sponsor_id ?? '' }}</strong>
        </div>
        <div class="element">
            <label>Joining Date :</label> 
            <strong>{{ $user->left?->joining_date }}</strong>
        </div>
        <div class="element">
            <label>Register (Left) :</label> 
            <strong>{{ $user->left?->register_left }}</strong>
        </div>
        <div class="element">
            <label>Activated (Left) :</label> 
            <strong>{{ $user->left?->activated_left }}</strong>
        </div>
        <div class="element">
            <label>Total Left :</label> 
            <strong>{{ $user->left?->total_left }}</strong>
        </div>
        <div class="element">
            <label>Total User :</label> 
            <strong>{{ $user->left?->total_user }}</strong>
        </div>
        <div class="element">
            <label>Left Business :</label> 
            <strong>{{ $user->left?->left_business }}</strong>
        </div>
    </div>
    <div class="right">
        <div class="element">
            <label>Rank :</label> 
            <strong>{{ $user->right?->rank ?? 'N/A' }}</strong>
        </div>
        <div class="element">
            <label>Confirm Date :</label> 
            <strong>{{ $user->right?->confirm_date ? $user->right?->confirm_date : 'N/A' }}</strong>
        </div>
        <div class="element">
            <label>Register (Right) :</label> 
            <strong>{{ $user->right?->register_right ?? 0 }}</strong>
        </div>
        <div class="element">
            <label>Activated (Right) :</label> 
            <strong>{{ $user->right?->activated_right ?? 0 }}</strong>
        </div>
        <div class="element">
            <label>Total Right :</label> 
            <strong>{{ $user->right?->total_right ?? 0 }}</strong>
        </div>
        <div class="element">
            <label>Right Business :</label> 
            <strong>{{ $user->right?->right_business ?? 0 }}</strong>
        </div>
    </div>
@endif