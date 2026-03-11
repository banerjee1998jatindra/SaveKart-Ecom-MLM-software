<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserMembership;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Membership;
use App\Models\Country;
use App\Models\City;
use App\Models\State;
use App\Models\AddressBook;
use Illuminate\Support\Facades\Validator;
use App\Models\Transaction;
use App\Models\Product;
use App\Models\ProductVariationOption;
use App\Models\Order;
use App\Models\OrderItems;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use App\Models\MlmSetting;
use Razorpay\Api\Invoice;

class MemberController extends Controller
{
    public function members()
    {
        $users = User::whereHas('roles', function ($query) {
            $query->where('name', 'User');
        })->get();
        return view('admin.member.members',compact('users'));
    }

    public function membersCreate()
    {
        return view('admin.member.createMember');
    }

    public function membersStore(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'sponsor_id' =>  ['required', 'max:8'],
            'sponsor_name' =>  ['required', 'string', 'max:255'],
        ]);
        if($validator->fails()) {

            return response()->json(['status'=>false,'msg'=>$validator->errors()->all()]);
        }

        $name = $request->name;
        $nameParts = explode(' ', $name, 2);

        do {
            $rand = rand(10000000, 99999999);
            $exists = User::where('sponsor_id', $rand)->exists();
        } while ($exists);

        $user = User::create([
            'name' => $request->name,
            'first_name' => $nameParts[0],
            'last_name' => $nameParts[1] ?? '',
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'decode_password' => $request->password,
            'sponsor_id' => $rand,
            'parent_id' => $request->sponsor_user_id,
            'status' => $request->is_visible,
            'phone' => $request->phone
        ]);

        if ($request->hasFile('image')) {
            $user->addMedia($request->file('image'))->toMediaCollection('User');
        }
        
        $user->user_id = generateUniqueId('user');

        $user->syncRoles('User');
        $user->update();

        event(new Registered($user));

        return response()->json([
            'status' => true,
            'message' => 'Members Created Successfully.',
        ]);
    }

    public function membersEdit($id)
    {
        $data = User::with('parent')->find($id);
        return view('admin.member.editMember',compact('data'));
    }

    public function membersUpdate(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'sponsor_id' =>  ['required', 'max:8'],
            'sponsor_name' =>  ['required', 'string', 'max:255'],
            'phone' => ['nullable','regex:/^[6-9]\d{9}$/']
        ]);
        if($validator->fails()) {

            return response()->json(['status'=>false,'msg'=>$validator->errors()->all()]);
        }

        $name = $request->name;
        $nameParts = explode(' ', $name, 2);

        $user = User::find($request->id);

        $user->update([
            'name' => $request->name,
            'first_name' => $nameParts[0],
            'last_name' => $nameParts[1] ?? '',
            'password' => Hash::make($request->password),
            'decode_password' => $request->password,
            'parent_id' => $request->sponsor_user_id,
            'status' => $request->is_visible,
            'phone' => $request->phone
        ]);
        
        if ($request->hasFile('image')) {
            $user->clearMediaCollection('User');
            $user->addMedia($request->file('image'))->toMediaCollection('User');
        }

        return response()->json([
            'status' => true,
            'message' => 'Members Updated Successfully.',
        ]);
    }

    public function getSponsor(Request $request)
    { 
        if($request->sponsor_id){

            $user = User::where('sponsor_id', $request->sponsor_id)->first();
            if($user){
                $message = 'Sponsor Get Successfully';
                $sponsor_name = $user->first_name.' '.$user->last_name;
                return response()->json(["sponsor_name"=>$sponsor_name, 'user_id'=>$user->id, 'message'=>$message, "status"=>true]);
            }else{
                return response()->json(['status'=>false, 'msg'=>['Sponsor Not Found.']]);
            }

        }else{
            return response()->json(['status'=>false, 'msg'=>['Sponsor ID not round.']]);
        }
    }

    public function destroy(string $id)
    {  
        if (UserMembership::where('user_id', $id)->exists()) {
            return back()->with(['error' => "User can't be deleted! User already purchased a plan."]);
        }

        if (User::where('parent_id', $id)->exists()) {
            return back()->with(['error' => "User cannot be deleted as they have associated child users."]);
        }

        $user = User::findOrFail($id);
        $res = $user->delete();
        if($res){
            return back()->with(['success'=>'User Deleted Successfully']);
        }else{
            return back()->with(['error'=>'User Not Deleted']);
        }
    }

    public function index()
    {
        $data = UserMembership::all();

        return view('admin.member.index',['data'=>$data]);
    }

    public function planDetail($id)
    {
        $data = UserMembership::with('Transaction')->with('User')->with('Address')->find($id);

        $address = json_decode($data->billing_address, true);
        $address['billing_city_name'] = City::get_city_name($address['billing_city']);
        $address['billing_state_name'] = State::get_state_name($address['billing_state']);
        $address['billing_country_name'] = Country::get_country_name($address['billing_country']);

        $product_details = json_decode($data->product_details, true);
        $plan_details = json_decode($data->plan_details, true);
        return view('admin.member.plan-details',['data'=>$data,'address'=>$address, 'product_details'=> $product_details,'plan_details'=>$plan_details]);
    }

    public function planInvoice($id)
    {
        $memberships = UserMembership::with('Transaction')->with('User')->with('Address')->find($id);

        $order = Order::where('transaction_id',$memberships->payment_details)->first();

        $product_shipping_address = json_decode($memberships->product_shipping_address, true);
        $product_billing_address = json_decode($memberships->billing_address, true);
        $product = json_decode($memberships->product_details, true);

        $billing_country = Country::get_country_name($product_billing_address['billing_country']);
        $billing_state = State::get_state_name($product_billing_address['billing_state']);
        $billing_city = City::get_city_name($product_billing_address['billing_city']);

        $shipping_country = Country::get_country_name($product_shipping_address['product_shipping_country']);
        $shipping_state = State::get_state_name($product_shipping_address['product_shipping_state']);
        $shipping_city = City::get_city_name($product_shipping_address['product_shipping_city']);
        
        $invoice = [
            'product_shipping_address' => $product_shipping_address,
            'product_billing_address' => $product_billing_address,
            'billing_country' => $billing_country, 
            'billing_state' => $billing_state, 
            'billing_city' => $billing_city, 
            'shipping_country' => $shipping_country, 
            'shipping_state' => $shipping_state, 
            'shipping_city' => $shipping_city,
            'product_name' => $product['name'],
            'status' => $memberships->plan_status,
            'amount' => $memberships->invest_amount,
            'quantity' => 1,
            'gst' => 0.00,
            'order_number' => $order->order_number,
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'payment_date' => \Carbon\Carbon::parse($order->payment_date)->format('d-m-Y h:i A'),
            'payment_id' => $order->transaction_id,
        ];
        return view('admin.member.invoice',['invoice'=>$invoice]);
    }

    public function createMemberPlan()
    {
        $users = User::where('status', 1)
            ->whereHas('roles', function($query) {
                $query->where('name', 'User');
            })
        ->get();

        $memberships = Membership::with('membershipProducts.product')->where('is_visible','active')->get();
        // dd($memberships);
        $countrys = Country::where('is_visible',1)->get();

        return view('admin.member.create_plan',[
            'users'=>$users,
            'memberships'=>$memberships,
            'countrys' => $countrys
        ]);
    }

    public function StoreMemberPlan(Request $request)
    {
        $user_id = $request->user_id;
        $membership_id = $request->plan_id;
        $payment_method = $request->payment_method;
        $razorpay_payment_id = $request->payment_detail;
        $payment_date = $request->payment_date;


        $product = Product::find($request->product_id);
        $isAttributeProduct = $product->product_type === 'attribute';

        if ($isAttributeProduct && !$request->has('variation_id')) {
            return response()->json(['error' => 'Please select a variation before Order.'], 422);
        }

        $variationName = null;
        if ($isAttributeProduct && $request->has('variation_id')) {
            $variation = ProductVariationOption::find($request->variation_id);
            $variationName = $variation ? $variation->variation_name : 'No variation selected';
        }

        $availableStock = $product->stock;
        $variationName = null;
        if ($isAttributeProduct && $request->has('variation_id')) {
            $variation = ProductVariationOption::find($request->variation_id);
            if (!$variation) {
                return response()->json([
                    'status' => 'false',
                    'massage' => 'Selected variation is invalid.'
                ]);
            }
            $availableStock = $variation->stock;
            $variationName = $variation->variation_name;
        }

        if ($availableStock < 1) {
            return response()->json([
                'status' => false,
                'massage' => 'Only ' . $availableStock . ' left in stock for ' . $product->name . ($variationName ? ' (' . $variationName . ')' : '') . '.'
            ]);
        }

        $findExistAddress = AddressBook::where('user_id',$user_id)->where('is_default', 1)->first();
        $memberships = Membership::find($membership_id);

        $data = new UserMembership();
        $data->user_id = $user_id;
        $data->membership_id = $membership_id;
        $data->address_id = $findExistAddress->id;
        $data->invest_amount = $memberships->invest_amount;
        $data->return_amount = $memberships->return_amonut;
        $data->purchase_date = now()->toDateString();
        $data->purchase_time = now()->toTimeString();
        $data->payment_method=$payment_method;
        $data->payment_details = $razorpay_payment_id;
        $data->payment_status = 'completed';
        $data->plan_status = 'active';

        $data->plan_details = json_encode([
            'id' => $memberships->id,
            'plan_id' => $memberships->plan_id,
            'plan_name' => $memberships->plan_name ?? '',
            'invest_amount' => $memberships->invest_amount ?? 0,
            'return_amount' => $memberships->return_amonut ?? 0,
            'direct_register' => $memberships->direct_register ?? 0,
        ]);

        $data->billing_address = json_encode([
            'id' => $findExistAddress->id ?? null,
            'user_id' => $findExistAddress->user_id ?? '',
            'billing_first_name' => $findExistAddress->billing_first_name ?? '',
            'billing_last_name' => $findExistAddress->billing_last_name ?? '',
            'billing_email' => $findExistAddress->billing_email ?? '',
            'billing_phone_number' => $findExistAddress->billing_phone_number ?? '',
            'billing_address' => $findExistAddress->billing_address ?? '',
            'billing_country' => $findExistAddress->billing_country ?? '',
            'billing_state' => $findExistAddress->billing_state ?? '',
            'billing_city' => $findExistAddress->billing_city ?? '',
            'billing_zip_code' => $findExistAddress->billing_zip_code ?? '',
        ]);

        $data->product_shipping_address = json_encode([
            'id' => $findExistAddress->id ?? null,
            'user_id' => $findExistAddress->user_id ?? '',
            'product_shipping_first_name' => $findExistAddress->shipping_first_name ?? '',
            'product_shipping_last_name' => $findExistAddress->shipping_last_name ?? '',
            'product_shipping_email' => $findExistAddress->shipping_email ?? '',
            'product_shipping_phone_number' => $findExistAddress->shipping_phone_number ?? '',
            'product_shipping_address' => $findExistAddress->shipping_address ?? '',
            'product_shipping_country' => $findExistAddress->shipping_country ?? '',
            'product_shipping_state' => $findExistAddress->shipping_state ?? '',
            'product_shipping_city' => $findExistAddress->shipping_city ?? '',
            'product_shipping_zip_code' => $findExistAddress->shipping_zip_code ?? '',
        ]);

        $data->product_details = json_encode([
            'id' => $product->id ?? null,
            'name' => $product->name ?? '',
            'product_type' => $product->product_type ?? '',
            'price' => $product->price ?? 0,
            'product_price' => $product->product_price ?? 0,
            'total_price' => $product->total_price ?? 0,
            'sku ' => $product->sku ?? 0,
        ]);
        
        $data->product_id = $product->id;

        $transaction = new Transaction();
        $transaction->transaction_type = Transaction::GET_MEMBERSHIP;
        $transaction->amount = $memberships->invest_amount;
        $transaction->payment_details = $razorpay_payment_id;
        $transaction->payment_type = $payment_method;
        $transaction->created_by_id = Auth::id();
        $transaction->user_id = $user_id;
        $transaction->transaction_date = $payment_date;
        $transaction->transaction_time = now()->toTimeString();
        $transaction->status = 'success';
        $transaction->save();

        
        
        $data->transaction_id = $transaction->id;
        $data->save();

        $user = User::find($user_id);

        if($transaction->status == 'success')
        {
            $direct_bonus = MlmSetting::where('name',MlmSetting::DIRECT_BONUS)->orderBy('level', 'asc')->get();
            $direct_bonus_counts = $direct_bonus->count();

            $uplines = [];
            $currentParentId = $user->parent_id;

            for ($i = 0; $i < $direct_bonus_counts; $i++) {

                if (!$currentParentId) break;
                $parent = User::find($currentParentId);
                if (!$parent) break;
                $uplines[] = $parent;
                $currentParentId = $parent->parent_id;
            }

            $investAmount = $memberships->invest_amount ?? 0;

            foreach ($uplines as $level => $parent) {

                $bonusSetting = $direct_bonus->where('level', $level + 1)->first();

                if (!$bonusSetting) continue;
                if ($bonusSetting->status != 'active') continue;
                $percentage = (float)$bonusSetting->percentage;
                $percentage_amount = ($investAmount * $percentage) / 100;

                // Save transaction
                $transaction = new Transaction();
                $transaction->transaction_type = Transaction::DIRECT_BONUS;
                $transaction->amount = $percentage_amount;
                $transaction->wallet_type = Transaction::DIRECT_WALLET;
                $transaction->amount_type = Transaction::CREDIT;
                $transaction->created_by_id = Auth::id();
                $transaction->generated_against = $user->id;
                $transaction->user_id = $parent->id;
                $transaction->transaction_date = now()->toDateString();
                $transaction->transaction_time = now()->toTimeString();
                $transaction->status = 'success';
                $transaction->save();
                $parent->direct_bonus_wallet += $percentage_amount;
                $parent->save();
            }
        }

        $user->membership_status = 'active';
        $user->save();


        // Create Order


        if($product){
            
            $memberships = UserMembership::where('user_id',$user_id)->first();
            
            $order = new Order();
            $order->order_number = generateOrderNumber();
            $order->user_id = $user_id;
            $order->address_book_id = AddressBook::where('user_id',$user_id)->where('is_default', 1)->value('id');
            $order->coupone_code = null;
            $order->coupone_discount = 0.00;
            $order->price_subtotal = $memberships->invest_amount;
            $order->price_gst = 0.00;
            $order->price_shipping = 0.00;
            $order->total_amount = $memberships->invest_amount;
            $order->discounted_price = 0.00;
            $order->payment_method = $memberships->payment_method ?? '';
            $order->payment_status = 'success';
            $order->payment_date = $memberships->created_at;
            $order->transaction_id = $memberships->payment_details;
            $order->save();

            update_order_number($order->id, $order->order_number);

            $order_item = new OrderItems();
            $order_item->order_id = $order->id;
            $order_item->product_id = $product->id;
            $order_item->product_variation_options_id = $request->variation_id;
            $order_item->product_name = $product->name;
            if ($variationName != null) {
                $order_item->product_name .= ' (' . $variationName . ')';
            }
            $order_item->quantity = 1;
            $order_item->price = $memberships->invest_amount;
            $order_item->subtotal = $memberships->invest_amount * 1;
            $order_item->save();

            Product::where('id', $product->id)
                ->decrement('stock', 1);


            $product_shipping_address = json_decode($memberships->product_shipping_address, true);
            $product_billing_address = json_decode($memberships->billing_address, true);

            $billing_country = Country::get_country_name($product_billing_address['billing_country']);
            $billing_state = State::get_state_name($product_billing_address['billing_state']);
            $billing_city = City::get_city_name($product_billing_address['billing_city']);

            $shipping_country = Country::get_country_name($product_shipping_address['product_shipping_country']);
            $shipping_state = State::get_state_name($product_shipping_address['product_shipping_state']);
            $shipping_city = City::get_city_name($product_shipping_address['product_shipping_city']);
            
            $invoice = [
                'product_shipping_address' => $product_shipping_address,
                'product_billing_address' => $product_billing_address,
                'billing_country' => $billing_country, 
                'billing_state' => $billing_state, 
                'billing_city' => $billing_city, 
                'shipping_country' => $shipping_country, 
                'shipping_state' => $shipping_state, 
                'shipping_city' => $shipping_city,
                'product_name' => $product->name,
                'status' => 'pending',
                'amount' => $memberships->invest_amount,
                'quantity' => 1,
                'gst' => 0.00,
                'order_number' => $order->order_number,
                'payment_method' => $order->payment_method,
                'payment_status' => $order->payment_status,
                'payment_date' => \Carbon\Carbon::parse($order->payment_date)->format('d-m-Y h:i A'),
                'payment_id' => $order->transaction_id,
            ];

            return response()->json([
                'status' => true,
                'redirect' => route('user.dashboard'),
                'message' => 'Members Plan Created Successfully.',
                'invoice' => $invoice
            ]);
        }
    }

    public function getUserAddress(Request $request)
    {
        if($request->user_id){

            $address = AddressBook::where('user_id',$request->user_id)->get()->map(function ($addrs) {
                $addrs->full_address = get_address_by_id($addrs->id);
                return $addrs;
            });

            return response()->json(['status'=>true,'message'=>'Data Get successfully','address'=>$address]);
        }
    }

    public function storeUserAddress(Request $request)
    {
       $validator = Validator::make($request->all(), [
            'first_name' => 'required|regex:/^[a-zA-Z\s]+$/|max:255',
            'last_name' => 'required|regex:/^[a-zA-Z\s]+$/|max:255',
            'email' => 'required|email',
            'phone' => 'required|digits:10|regex:/^[6789]/',
            'country' => 'required|exists:countries,id',
            'state' => 'required|exists:states,id',
            'city' => 'nullable|exists:cities,id',
            'pincode' => 'required|digits:6',
            'address' => 'nullable|string|max:255',
        ],[
            'pincode.digits' => 'The pincode must be exactly 6 digits.',
        ]);
        if ($validator->fails()) {
            return response()->json(['status'=>false,'msg'=>$validator->errors()->all()]);
        }

        $user_id = $request->user_id;

        $findExistAddress = AddressBook::where('user_id',$user_id)->first();
        if($findExistAddress){
            $findExistAddress->is_default = 0;
            $findExistAddress->update();
        }

        $address = new AddressBook();
        $address->user_id = $user_id;
        $address->shipping_first_name = $address->billing_first_name = $request->first_name;
        $address->shipping_last_name = $address->billing_last_name = $request->last_name;
        $address->shipping_email = $address->billing_email = $request->email;
        $address->shipping_phone_number = $address->billing_phone_number = $request->phone;
        $address->shipping_address = $address->billing_address = $request->address;
        $address->shipping_country = $address->billing_country = $request->country;
        $address->shipping_state = $address->billing_state = $request->state;
        $address->shipping_city = $address->billing_city = $request->city;
        $address->shipping_zip_code = $address->billing_zip_code = $request->pincode;
        $address->is_default = 1;
        if($address->save()){
            return response()->json(['status'=>true,'address'=>$address,'msg'=>'Address Save Successfully.']);
        }else{
            
            return response()->json(['status'=>false,'msg'=>'Address Not Saved']);
        }
    }

    public function treeView(Request $request)
    {
        $id = $request->id;
        if ($id) {
            $user = User::with('children.children')->find($id);

            if (!$user) {
                return back()->with('error', 'User not found.');
            }

            $tree = $this->buildUserTree($user);
        } else {
            $admin = Auth::user();
            $topLevelUsers = User::whereHas('roles', function ($q) {
                    $q->where('name', 'User');
                })
                ->where(function ($q) {
                    $q->whereNull('parent_id')
                    ->orWhere('parent_id', 0);
                })
                ->with('children.children')
                ->get();

            $tree = [
                'id' => $admin->id,
                'name' => $admin->name,
                'member_number' => $admin->sponsor_id ?? 'ADMIN',
                'role' => 'Admin',
                'children' => $topLevelUsers->map(function ($user) {
                    return $this->buildUserTree($user);
                }),
            ];
        }

        return view('admin.member.tree-view', ['tree' => $tree]);
    }

    private function buildUserTree($user)
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'member_number' => $user->sponsor_id,
            'status' => $user->status,
            'profile_image' => $user->profile_image,
            'children' => $user->children->map(function ($child) {
                return $this->buildUserTree($child);
            }),
        ];
    }

    public function serchMembers(Request $request)
    {
        $user = User::where('name', 'like', '%' . $request->data . '%')->get();
        return response()->json(['status'=>true,'data'=>$user]);
    }

    public function wallet1Toggle($id)
    {
        $user = User::findOrFail($id);
        $user->wallet_1_status = !$user->wallet_1_status;
        $user->save();

        return back()->with('success', 'Wallet 1 status updated');
    }

    public function wallet2Toggle($id)
    {
        $user = User::findOrFail($id);
        $user->wallet_2_status = !$user->wallet_2_status;
        $user->save();

        return back()->with('success', 'Wallet 2 status updated');
    }

    public function rechargeToggle($id)
    {
        $user = User::findOrFail($id);
        $user->recharge_permission = !$user->recharge_permission;
        $user->save();

        return back()->with('success', 'Recharge permission updated');
    }

    public function getProductVariation(Request $request)
    {
        $product = Product::with('variations','variations.options')->find($request->product_id);
        if (!$product) {
            return response()->json(['status' => false]);
        }

        return response()->json([
            'status' => true,
            'product_type' => $product->product_type,
            'product_name' => $product->name,
            'variations' => $product->variations
        ]);
    }
}
