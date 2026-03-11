<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use App\Models\PayoutTransaction;

class MlmDashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now('Asia/Kolkata');
        $current_month_start = $now->copy()->startOfMonth();
        $current_month_end = $now->copy()->endOfMonth();

        $total_members = User::whereHas('roles', function ($query) {
            $query->where('name', 'User');
        })->count();

        $active_members = User::where('membership_status','active')->whereHas('roles', function ($query) {
            $query->where('name', 'User');
        })->count();

        $today_business = Transaction::where('transaction_type',Transaction::GET_MEMBERSHIP)
                        ->where('transaction_date',Carbon::today())
                        ->where('status','success')
                        ->sum('amount');
        
        $total_business = Transaction::where('transaction_type',Transaction::GET_MEMBERSHIP)
                        ->where('status','success')
                        ->sum('amount');

        $total_payouts = PayoutTransaction::sum('paid_amount');
        $total_payouts_current_month =  PayoutTransaction::whereBetween('created_at', [$current_month_start, $current_month_end])->sum('paid_amount');
        
        $total_direct_bonus = Transaction::where('transaction_type', Transaction::DIRECT_BONUS)->sum('amount');
        $total_repurchase_bonus = Transaction::where('transaction_type', Transaction::REPURCHASE_BONUS)->sum('amount');

        $total_today_direct_bonus = Transaction::where('transaction_type', Transaction::DIRECT_BONUS)->where('transaction_date', Carbon::today())->sum('amount');
        $total_today_repurchase_bonus = Transaction::where('transaction_type', Transaction::REPURCHASE_BONUS)->where('transaction_date', Carbon::today())->sum('amount');

        $data = [
            'total_members' => $total_members,
            'active_members' => $active_members,
            'today_business' => $today_business,
            'total_business' => $total_business,
            'total_payouts' => $total_payouts,
            'total_direct_bonus' => $total_direct_bonus,
            'total_repurchase_bonus' => $total_repurchase_bonus,
            'total_today_direct_bonus' => $total_today_direct_bonus,
            'total_today_repurchase_bonus' => $total_today_repurchase_bonus,
            'total_payouts_current_month' => $total_payouts_current_month
        ];

        return view('admin.mlm-dashboard.index',['data'=>$data]);
    }
}
