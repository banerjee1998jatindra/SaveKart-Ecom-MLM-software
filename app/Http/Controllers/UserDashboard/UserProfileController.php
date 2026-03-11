<?php

namespace App\Http\Controllers\UserDashboard;

use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\AddressBook;
use App\Models\User;
use App\Models\Country;

class UserProfileController extends Controller
{
    public function index()
    {
        $user = User::with('address_book')->find(Auth::user()->id);
        $country = Country::all();
        return view('userDashboard.profile.index',['user' => $user,'countrys'=>$country]);
    }

    public function profileUpdate(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'email' => ['required'],
            'phone' => ['required'],
            'date_of_birth' => ['required'],
            'gender' => ['required'],
        ]);

        if ($validator->fails()) {

            return response()->json(['status'=>false,'msg'=>$validator->errors()->all() ]);
        };

        $data = User::find(Auth::user()->id);

        $data->update([  
            'first_name'   => $request->first_name,
            'last_name'    => $request->last_name,
            'email'        => $request->email,
            'phone'        => $request->phone,
            'date_of_birth'=> $request->date_of_birth,
            'gender'       => $request->gender,
        ]);

        if ($request->hasFile('user_image')) {
            $data->clearMediaCollection('User');
            $data->addMedia($request->file('user_image'))->toMediaCollection('User');
        }

        if($data){
            return response()->json(['status' => true, 'message' => 'User Profile Update Successfully']);
        }

    }

    public function profileUpdateAddress(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'billing_first_name' => ['required'],
            'billing_last_name' => ['required'],
            'billing_email' => ['required'],
            'billing_phone_number' => ['required'],
            'billing_address' => ['required'],
            'billing_zip_code' => ['required'],
            'billing_country' => ['required'],
            'billing_state' => ['required'],
            'billing_city' => ['required'],
        ]);

        if ($validator->fails()) {

            return response()->json(['status'=>false,'msg'=>$validator->errors()->all() ]);
        };

        if($request->id != null){
            $address = AddressBook::find($request->id);
        }else{
            $address = new AddressBook();
        }
        $address->user_id = Auth::id();
        $address->shipping_first_name = $address->billing_first_name = $request->billing_first_name;
        $address->shipping_last_name = $address->billing_last_name = $request->billing_last_name;
        $address->shipping_email = $address->billing_email = $request->billing_email;
        $address->shipping_phone_number = $address->billing_phone_number = $request->billing_phone_number;
        $address->shipping_address = $address->billing_address = $request->billing_address;
        $address->shipping_country = $address->billing_country = $request->billing_country;
        $address->shipping_state = $address->billing_state = $request->billing_state;
        $address->shipping_city = $address->billing_city = $request->billing_city;
        $address->shipping_zip_code = $address->billing_zip_code = $request->billing_zip_code;
        $address->is_default = 0;
        $address->save();

        if($address){
            return response()->json(['status'=>true, 'message' => 'Address Updated Successfully']);
        }
    }

    public function profileUpdatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {

            return response()->json(['status'=>false,'message'=>$validator->errors()->all() ]);
        };

        $user = User::find(Auth::user()->id);

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => ['Current password is incorrect.'],
            ], 400);
        }
        
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Password updated successfully.',
        ]);
    }

    public function profileUDeleteAddress($id)
    {
        $address = AddressBook::find($id);
        $address->delete();
        if($address)
        {
            return response()->json(['status'=>true,'message'=>'Address Deleted Successfully']);
        }
    }
}
