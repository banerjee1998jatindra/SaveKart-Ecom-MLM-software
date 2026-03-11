<?php

namespace App\Http\Controllers\UserDashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\User;
use App\Models\IncomeClaimTransaction;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Recharge;

class ReportController extends Controller
{
    public function direct()
    {
        $direct_bonus = Transaction::with('generated_against_user')
        ->with('user')
        ->where('user_id',Auth::user()->id)
        ->where('transaction_type',Transaction::DIRECT_BONUS)
        ->get();

        return view('userDashboard.report.direct',['direct_bonus'=>$direct_bonus]);
    }

    public function repurchase()
    {
        $repurchase_bonus = Transaction::with('generated_against_user')
        ->with('user')
        ->where('user_id',Auth::user()->id)
        ->where('transaction_type',Transaction::REPURCHASE_BONUS)
        ->get();

        return view('userDashboard.report.repurchase',['repurchase_bonus'=>$repurchase_bonus]);
       
    }

    public function earningFplan()
    {
        $user = User::with('payout_transactions')->where('id',Auth::user()->id)->first();
        return view('userDashboard.report.earning_from_plan',['user'=>$user]);
    }

    public function myClaim()
    {
        $data = IncomeClaimTransaction::where('user_id',Auth::user()->id)->get();
        return view('userDashboard.report.my_claim',['data'=>$data]);
    }

    public function rechargeHistory()
    {
        $data = Recharge::with(['operator','circle','user'])->where('user_id',Auth::user()->id)->orderBy('id','desc')->get();
        // dd($data);
        return view('userDashboard.report.recharge',['data'=>$data]);
    }

    public function transactionHistory()
    {
        $data = Transaction::where('wallet_type', Transaction::WALLET)->where('user_id',Auth::user()->id)->orderBy('id','desc')->get();
        // dd($data);
        return view('userDashboard.report.transaction',['data'=>$data]);
    }

    public function directWalletTransactionHistory()
    {
        $data = Transaction::where('wallet_type', Transaction::DIRECT_WALLET)->where('user_id',Auth::user()->id)->orderBy('id','desc')->get();
        return view('userDashboard.report.direct_wallet_transaction',['data'=>$data]);
    }
}
