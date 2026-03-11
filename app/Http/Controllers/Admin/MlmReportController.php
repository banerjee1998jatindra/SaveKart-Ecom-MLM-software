<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\User;

class MlmReportController extends Controller
{
    public function direct()
    {
        $direct_bonus = User::with(['transactions' => function ($query) {
            $query->where('transaction_type', Transaction::DIRECT_BONUS);
        }])
        ->whereHas('transactions', function ($query) {
            $query->where('transaction_type', Transaction::DIRECT_BONUS);
        })
        ->whereHas('roles', function ($query) {
            $query->where('name', 'User');
        })
        ->get();

        return view('admin.mlm-report.direct',['direct_bonus'=>$direct_bonus]);
    }

    public function viewTransaction($id,$type)
    {
        $transactions = Transaction::with('generated_against_user')->with('user')->where('user_id',$id)->where('transaction_type',$type)->get();
        return view('admin.mlm-report.report-view',['data'=>$transactions]);
    }

    public function repurchase()
    {
        $repurchase_bonus = User::with(['transactions' => function ($query) {
            $query->where('transaction_type', Transaction::REPURCHASE_BONUS);
        }])
        ->whereHas('transactions', function ($query) {
            $query->where('transaction_type', Transaction::REPURCHASE_BONUS);
        })
        ->whereHas('roles', function ($query) {
            $query->where('name', 'User');
        })
        ->get();

        return view('admin.mlm-report.repurchase',['repurchase_bonus'=>$repurchase_bonus]);
       
    }

    public function payouts()
    {
        $users = User::with('payout_transactions')
        ->whereHas('roles', function ($query) {
            $query->where('name', 'User');
        })
        ->whereHas('payout_transactions')
        ->get();

        return view('admin.mlm-report.payouts',['users'=>$users]);
    }

    public function payoutsView($id)
    {
        $user = User::with('payout_transactions')->where('id',$id)->first();
        return view('admin.mlm-report.payouts_view',['user'=>$user]);
    }

    public function memberClaim()
    {
        $users = User::with('IncomeClaimTransaction')
        ->whereHas('roles', function ($query) {
            $query->where('name', 'User');
        })
        ->whereHas('IncomeClaimTransaction')
        ->get();

        return view('admin.mlm-report.member_claim',['users'=>$users]);
    }

    public function memberClaimView($id)
    {
        $user = User::with('IncomeClaimTransaction')->where('id',$id)->first();
        // dd($user);
        return view('admin.mlm-report.member_claim_view',['user'=>$user]);
    }

    public function transaction()
    {
        $users = User::with(['transactions' => function ($query) {
            $query->where('wallet_type', Transaction::WALLET);
        }])
        ->whereHas('roles', function ($query) {
            $query->where('name', 'User');
        })
        ->whereHas('transactions')
        ->get();
        return view('admin.mlm-report.transaction',['users'=>$users]);
    }

    public function transactionView($id)
    {
        $user = User::with(['transactions' => function ($query) {
            $query->where('wallet_type', Transaction::WALLET);
        }])->where('id',$id)->first();
        return view('admin.mlm-report.transaction_view',['user'=>$user]);
    }

    public function directWalletTransaction()
    {
        $users = User::with(['transactions' => function ($query) {
            $query->where('wallet_type', Transaction::DIRECT_WALLET);
        }])
        ->whereHas('roles', function ($query) {
            $query->where('name', 'User');
        })
        ->whereHas('transactions')
        ->get();
        return view('admin.mlm-report.direct_wallet_transaction',['users'=>$users]);
    }

    public function directWalletTransactionView($id)
    {
        $user = User::with(['transactions' => function ($query) {
            $query->where('wallet_type', Transaction::DIRECT_WALLET);
        }])->where('id',$id)->first();
        return view('admin.mlm-report.direct_wallet_transaction_view',['user'=>$user]);
    }
}
