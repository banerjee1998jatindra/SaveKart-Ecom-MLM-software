<?php

namespace App\Http\Controllers\UserDashboard;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\CircleCode;
use App\Models\OperatorCode;
use Carbon\Carbon;
use App\Models\Recharge;
use App\Models\User;

class RechargeController extends Controller
{
    public function index(Request $request)
    {
        $operator_code = OperatorCode::query();
        $circle_code = CircleCode::all();

        $mobile_operator = $operator_code->where('service','Mobile')->get();
        return view('UserDashboard.recharge.index',[
            'mobile_operator' => $mobile_operator,
            'circle_code' => $circle_code,
        ]);
    }

    public function submit(Request $request)
    {
        $rules = [
            'operator'  => 'required',
            'number'    => 'required',
            'amount'    => 'required|numeric|min:1',
        ];

        switch ($request->type) {

            case 'mobile':
                $rules['circle'] = 'required';
                break;

            case 'dth':
                $rules['number'] = 'required';
                $rules['value1'] = 'required';
                break;

            case 'electricity':
                $rules['number'] = 'required';
                $rules['value2'] = 'required';
                break;
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {

            return response()->json(['status'=>'validation','msg'=>$validator->errors()->all() ]);
        };

        $balance = Auth::user()->direct_bonus_wallet;
        if($balance < $request->amount){
            return response()->json(['status' => false, 'message' => 'Insufficient Wallet Balance', 'data'=>'']);
        }

        $user =  Auth::user();
        if($user->recharge_permission == 0){
            return response()->json([
                'status' => false,
                'message' => 'Your Recharge Permission is currently inactive. Please reach out to admin for support.',
                'data' => []
            ]);
        }

        if($user->wallet_2_status == 0){
            return response()->json([
                'status' => false,
                'message' => 'Your wallet is currently inactive. Please reach out to admin for support.',
                'data' => []
            ]);
        }

        $lastRecharge = Recharge::where('user_id', Auth::id())->latest()->first();

        if ($lastRecharge) {
            $nextRechargeDate = Carbon::parse($lastRecharge->created_at)->addDays(25);
            $today = Carbon::now();
            if ($today->lt($nextRechargeDate)) {
                $remainingDays = $today->diffInDays($nextRechargeDate);
                return response()->json([
                    'status' => false,
                    'message' => 'You can recharge on ' . $nextRechargeDate->format('d M Y') . '. Remaining days: ' . $remainingDays . ' day(s).',
                    'data' => []
                ]);
            }
        }

        $username = config('services.a1topup.username');
        $password = config('services.a1topup.password');

         do {
            $orderId = Carbon::now()->format('YmdHis');
        } while (Recharge::where('orderid', $orderId)->exists());

        $number = Auth::user()->phone;

        $params = [
            'username'     => $username,
            'pwd'          => $password,
            'circlecode'   => $request->circle,
            'operatorcode' => $request->operator,
            'number'       => $number,
            'amount'       => $request->amount,
            'orderid'      => $orderId,
            'format'       => 'json',
        ];

        if ($request->filled('value1')) {
            $params['value1'] = $request->value1;
        }

        if ($request->filled('value2')) {
            $params['value2'] = $request->value2;
        }

        try {
            $body = $params;
            $curl = curl_init();
            
            curl_setopt_array($curl, array(  
              CURLOPT_URL => 'https://business.a1topup.com/recharge/api',
              CURLOPT_RETURNTRANSFER => true,  
              CURLOPT_ENCODING => '',  
              CURLOPT_MAXREDIRS => 10,  
              CURLOPT_TIMEOUT => 0,  
              CURLOPT_FOLLOWLOCATION => true,  
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,  
              CURLOPT_CUSTOMREQUEST => 'POST',  
              CURLOPT_POSTFIELDS    => $body,
            ));
            
            $response = curl_exec($curl);
            curl_close($curl); 

            $result = json_decode($response, true);

            Recharge::create([
                'user_id' => Auth::id(),
                'type'    => $request->type,
                'orderid' => $orderId,
                'txid'    => $result['txid'] ?? null,
                'opid'    => $result['opid'] ?? null,
                'number'  => $request->number,
                'amount'  => $request->amount,
                'status'  => 'pending',
                'operator_code' => $request->operator,
                'circle_code'   => $request->circle,
                'api_response'  => $response
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Recharge request submitted',
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Recharge failed',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
