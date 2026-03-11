<?php

namespace App\Http\Controllers\UserDashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\IncomeClaimTransaction;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class IncomeClaimController extends Controller
{
    public function index()
    {
        $user = User::find(Auth::user()->id);
        return view('userDashboard.incomeClaim.index',['user'=>$user]);
    }

    public function claimSubmit(Request $request)
    {
        if($request->amount <= 0){
            return back()->with('error', 'please enter valid amount');
        }

        $user = Auth::user();
        if($user->wallet_1_status == 0){
            return back()->with('error', 'Your wallet is currently inactive. Please reach out to admin for support.');
        }

        if(Auth::user()->wallet < $request->amount){
            return back()->with('error', 'insufficient Your Wallet Balance');
        }

        $lastClaim = IncomeClaimTransaction::where('user_id', $user->id)->orderBy('claim_date_time', 'desc')->first();
        $now = Carbon::now('Asia/Kolkata');

        if ($lastClaim && ! empty($lastClaim->claim_date_time)) {
            $lastClaimAt = Carbon::parse($lastClaim->claim_date_time, 'Asia/Kolkata');
            $availableAt = $lastClaimAt->copy()->addMinutes(5);
            if ($now->lt($availableAt)) {
                $remaining = $now->diffForHumans($availableAt, true);
                return back()->with('error', "Please wait {$remaining} before submitting a new claim request.");
            }
        }

        $transaction_details = json_encode([
            'bank_account_number' => $user->bank_account_number,
            'bank_ifsc_code' =>  $user->bank_ifsc_code,
            'bank_name' =>  $user->bank_name,
            'bank_acc_holder_name' =>  $user->bank_acc_holder_name,
        ]);
        $data = new IncomeClaimTransaction();
        $data->user_id = Auth::user()->id;
        $data->amount = $request->amount;
        $data->transaction_details = $transaction_details;
        $data->claim_date_time =  \Carbon\Carbon::now('Asia/Kolkata');
        $data->save();

        if($data){
            return back()->with('success', 'Your Request Submited Successfully.');
        }
    }
}
