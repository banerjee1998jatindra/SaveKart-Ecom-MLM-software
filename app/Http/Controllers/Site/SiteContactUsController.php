<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Membership;
use App\Models\Product;
use App\Models\MembershipProduct;
use App\Models\Country;
use App\Models\City;
use App\Models\State;
use App\Models\AddressBook;
use App\Models\UserMembership;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Razorpay\Api\Api;
use App\Models\MlmSetting;
use App\Models\ContactUs;
use App\Models\User;
use App\Models\ProductVariationOption;
use App\Models\Order;
use App\Models\OrderItems;

class SiteContactUsController extends Controller
{
    public function index()
    {
        return view('site.contact');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|regex:/^[a-zA-Z\s]+$/|max:255',
            'email' => 'required|email',
            'phone' => 'required|digits:10|regex:/^[6789]/',
            'subject' => 'nullable',
            'message' => 'nullable',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors())->withInput();
        }else{
            $contact = new ContactUs();
            $contact->name = $request->name;
            $contact->email = $request->email;
            $contact->phone = $request->phone;
            $contact->subject = $request->subject ?? " ";
            $contact->message = $request->message;
            $res = $contact->save();

            if($res){
                return back()->with('success','Thank you for reaching out! Your message has been successfully submitted. Our team will review your request and get back to you as soon as possible. We look forward to connecting with you soon!');
            }else{
                return back()->with('error','Please try again');
            }
        }
    }

    public function getMembership()
    {

        $membershipProduct = MembershipProduct::with('product')->with('membership')->get();

        $memberships = Membership::with('products')->where('is_visible', 'active')->get();
       
        $countrys = Country::where('is_visible',1)->get();
        $address = AddressBook::where('user_id',Auth::id())->get();
        $direct_register = User::where('parent_id', Auth::id())->count();
        $user_memberships = UserMembership::select('membership_id')->where('user_id',Auth::user()->id)
        ->pluck('membership_id')
        ->toArray();

        return view('site.get_membership',[
            'memberships'=>$memberships,
            'countrys'=>$countrys,
            'address'=>$address,
            'direct_register'=>$direct_register,
            'membershipProduct' => $membershipProduct,
            'user_memberships' => $user_memberships
        ]);
    }

    public function selectProduct(Request $request)
    {
        $request->validate([
            'membership_id' => 'required|exists:memberships,id',
        ]);

        $product = Product::find($request->productId);

        if($product->product_type == 'attribute'){

            if($request->variation_id == null || $request->option_id == null){
                return response()->json([
                    'status' => false,
                    'msg' => ['Please Choose Product Variations'],
                ]);
            }
        }

        session([
            'membership_id' => $request->membership_id,
            'membership_product_id' => $request->productId,
            'variation_id' => $request->variation_id,
            'option_id' => $request->option_id,
        ]);

        return response()->json(['status'=>true]);
    }

    public function shippingAddress(Request $request)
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

        $findExistAddress = AddressBook::where('user_id',Auth::id())->first();
        if($findExistAddress){
            $findExistAddress->is_default = 0;
            $findExistAddress->update();
        }

        $address = new AddressBook();
        $address->user_id = Auth::id();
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

    public function processPayment(Request $request)
    {
        $membership = Membership::with('products')->find(session('membership_id'));

        if($membership){

            if ($request->payment_method == 'razorpay') {
                $amount = (int)$membership->invest_amount * 100;
                $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
                $order = $api->order->create([
                    'receipt' => 'membership_order_' . time(),
                    'amount' => $amount,
                    'currency' => 'INR',
                ]);

                return response()->json([
                    'success' => true,
                    'razorpay' => true,
                    'order_id' => $order->id,
                    'amount' => $amount,
                    'key' => env('RAZORPAY_KEY'),
                    'user' => Auth::user(),
                ]);
            } elseif ($request->payment_method == 'cod') {
                $this->submit_membership('COD','cash',$membership->id);
                return response()->json([
                    'success' => true,
                    'products'=>$membership->products,
                    'redirect' => route('user.dashboard'),
                    'message' => 'Order placed successfully!',
                ]);
            }
        }
        if(!$membership) return response()->json(['status'=>false,'msg'=>'Membership not found']);
        $user = Auth::user();

        return response()->json(['status'=>true,'redirect'=>route('user.dashboard')]);
    }

    public function razorpay_callback(Request $request)
    {
        $membership = Membership::with('products')->find(session('membership_id'));

        $products = $membership->products->map(function ($product) {
            $product->image_url = getProductMainImage($product->id);
            return $product;
        });


        try {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $payment = $api->payment->fetch($request->razorpay_payment_id);
            // dd($payment);
            if ($payment->status == 'captured') {
                $response = $this->submit_membership('razorpay',$request->razorpay_payment_id,$membership->id);
                return $response;
                // return response()->json([
                //     'success' => true,
                //     'redirect' => route('user.dashboard'),
                //     'products'=>$products,
                //     'message' => 'Payment successful, and You are now an active member.',
                // ]);
            } else {
                return response()->json(['success' => false, 'message' => 'Payment failed.']);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong. Please try again.',$e]);
        }
    }


    protected function submit_membership(string $payment_method=null, $razorpay_payment_id, $membership_id)
    {
        $findExistAddress = AddressBook::where('user_id',Auth::id())->where('is_default', 1)->first();
        $memberships = Membership::find($membership_id);

        $data = new UserMembership();
        $data->user_id = Auth::user()->id;
        $data->membership_id = $membership_id;
        $data->address_id = $findExistAddress->id;
        $data->invest_amount = $memberships->invest_amount;
        $data->return_amount = $memberships->return_amonut;
        $data->purchase_date = now()->toDateString();
        $data->purchase_time = now()->toTimeString();
        $data->payment_method=$payment_method;
        $data->payment_details = $razorpay_payment_id;
        $data->payment_status = $payment_method == ('razorpay' || 'wallet') ? 'completed' : 'pending';
        $data->plan_status = $payment_method == ('razorpay' || 'wallet') ? 'active' : 'inactive';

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

        $transaction = new Transaction();
        $transaction->transaction_type = Transaction::GET_MEMBERSHIP;
        $transaction->amount = $memberships->invest_amount;
        if($payment_method == 'wallet'){
            $transaction->wallet_type = Transaction::WALLET;
            $transaction->amount_type = Transaction::DEBIT;
        }
        $transaction->payment_details = $razorpay_payment_id;
        $transaction->payment_type = $payment_method;
        $transaction->created_by_id = Auth::user()->id;
        $transaction->user_id = Auth::user()->id;
        $transaction->transaction_date = now()->toDateString();
        $transaction->transaction_time = now()->toTimeString();
        $transaction->status = $payment_method == ('razorpay' || 'wallet') ? 'success' : 'pending';
        $transaction->save();
        
        $data->transaction_id = $transaction->id;
        $data->save();

        $user = User::find(Auth::user()->id);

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
                if ($parent->membership_status != 'active') continue;
                $percentage = (float)$bonusSetting->percentage;
                $percentage_amount = ($investAmount * $percentage) / 100;

                // Save transaction
                $transaction = new Transaction();
                $transaction->transaction_type = Transaction::DIRECT_BONUS;
                $transaction->amount = $percentage_amount;
                $transaction->wallet_type = Transaction::DIRECT_WALLET;
                $transaction->amount_type = Transaction::CREDIT;
                $transaction->created_by_id = Auth::id();
                $transaction->generated_against = Auth::id();
                $transaction->user_id = $parent->id;
                $transaction->transaction_date = now()->toDateString();
                $transaction->transaction_time = now()->toTimeString();
                $transaction->status = 'success';
                $transaction->save();
                $parent->direct_bonus_wallet += $percentage_amount;
                $parent->save();
            }
        }
        
        $user->membership_status = $payment_method == ('razorpay' || 'wallet') ? 'active' : 'pending';
        $user->save();

        $payload = [
            'user_membership_id' => $data->id,
            'variation_id' => session('option_id')
        ];

        return $this->get_free_product($payload);
    }

    public function get_free_product($request)
    {
        $product = Product::find(session('membership_product_id'));
        $isAttributeProduct = $product->product_type === 'attribute';

        if ($isAttributeProduct && !$request['variation_id']) {
            return response()->json(['error' => 'Please select a variation before Order.'], 422);
        }

        $variationName = null;
        if ($isAttributeProduct && $request['variation_id']) {
            $variation = ProductVariationOption::find($request['variation_id']);
            $variationName = $variation ? $variation->variation_name : 'No variation selected';
        }

        $availableStock = $product->stock;
        $variationName = null;
        if ($isAttributeProduct && $request['variation_id']) {
            $variation = ProductVariationOption::find($request['variation_id']);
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

        if($product){
            
            $memberships = UserMembership::where('id',$request['user_membership_id'])->first();
            
            $order = new Order();
            $order->order_number = generateOrderNumber();
            $order->user_id = Auth::id();
            $order->address_book_id = AddressBook::where('user_id', Auth::id())->where('is_default', 1)->value('id');
            $order->coupone_code = null;
            $order->coupone_discount = 0.00;
            $order->price_subtotal = $memberships->invest_amount;
            $order->price_gst = 0.00;
            $order->price_shipping = 0.00;
            $order->total_amount = $memberships->invest_amount;
            $order->discounted_price = 0.00;
            $order->payment_method = $memberships->payment_method ?? '';
            $order->payment_status = $memberships->payment_status == 'completed' ? 'success' : 'pending';
            $order->payment_date = $memberships->created_at;
            $order->transaction_id = $memberships->payment_details;
            $order->save();

            update_order_number($order->id, $order->order_number);

            $order_item = new OrderItems();
            $order_item->order_id = $order->id;
            $order_item->product_id = $product->id;
            $order_item->product_variation_options_id = $request['variation_id'];
            $order_item->product_name = $product->name . (!empty($variationName) ? " ({$variationName})" : "");
            $order_item->quantity = 1;
            $order_item->price = $memberships->invest_amount;
            $order_item->subtotal = $memberships->invest_amount * 1;
            $order_item->save();

            Product::where('id', $product->id)
                ->decrement('stock', 1);

            $findExistAddress = AddressBook::where('user_id', Auth::id())->where('is_default', 1)->first();
            $memberships->product_id = $product->id;

            $memberships->product_details = json_encode([
                'id' => $product->id ?? null,
                'name' => $product->name ?? '',
                'product_type' => $product->product_type ?? '',
                'price' => $product->price ?? 0,
                'product_price' => $product->product_price ?? 0,
                'total_price' => $product->total_price ?? 0,
                'sku ' => $product->sku ?? 0,
            ]);

            
            $memberships->product_shipping_address = json_encode([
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

            $memberships->save();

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
                'product_name' => $product->name . (!empty($variationName) ? " ({$variationName})" : ""),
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
                'message' => 'Payment successful, and You are now an active member.',
                'invoice' => $invoice,
                'redirect' => route('user.dashboard'),
            ]);
        }
    }

    public function sponsor_store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sponsor_id' => 'required',
            'sponsor_name' => 'required',
        ]);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors())->withInput();
        }

        $sponsor = User::where('sponsor_id', $request->sponsor_id)->first();
        if(!$sponsor){
            return response()->json(['status'=>false, 'message'=>'Sponsor Not found']);
        }

        $user = User::find(Auth::user()->id);
        $user->parent_id = $sponsor->id;
        $user->save();

        if($user){
            return response()->json(['status'=>true, 'message'=>'data insert successfully']);
        }
    }

    public function verifyAadhaar(Request $request)
    {
        return response()->json(['status'=>true]);
    }

    public function verifyAadhaarOtp(Request $request)
    {
         return response()->json(['status'=>true]);
    }

    public function verifyPan(Request $request)
    {
         return response()->json(['status'=>true]);
    }

    public function verifyBank(Request $request)
    {
         return response()->json(['status'=>true,'bank_name'=>'ICICI BANK', 'customer_id' => "12345DDD"]);
    }

    public function kycStore(Request $request)
    {
        $user = User::find($request->user_id);
        $user->pan_card_number = $request->pan_number;
        $user->aadhar_card_number = $request->aadhaar_number;
        $user->bank_account_number = $request->account_number;
        $user->bank_ifsc_code = $request->ifsc_code;
        $user->bank_name = $request->bank_name;
        $user->bank_acc_holder_name = $request->customer_id;
        $user->kyc_status = 'success';
        $user->save();

        return response()->json(['status'=>true,'message'=>'Kyc Data insert successful']);
    }

    public function getMembershipStoreWallet(Request $request)
    {
        $membership = Membership::with('products')->find(session('membership_id'));

        if($membership->invest_amount > Auth::user()->wallet){
            return response()->json(['success' => false, 'message' => 'Your wallet balance is insufficient to complete this purchase.']);
        }

        $products = $membership->products->map(function ($product) {
            $product->image_url = getProductMainImage($product->id);
            return $product;
        });


        try {
            $response = $this->submit_membership('wallet',null,$membership->id);

            $user = User::find(Auth::user()->id);
            $user->wallet = $user->wallet -$membership->invest_amount;
            $user->save();

            return $response;

            return response()->json([
                'success' => true,
                'redirect' => route('user.dashboard'),
                'products'=>$products,
                'message' => 'Payment successful, and You are now an active member.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went wrong. Please try again.',$e]);
        }
    }
}
