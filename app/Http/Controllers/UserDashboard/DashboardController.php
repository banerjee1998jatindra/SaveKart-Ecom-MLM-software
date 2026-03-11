<?php

namespace App\Http\Controllers\UserDashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserMembership;
use App\Models\Transaction;
use App\Models\Membership;
use App\Models\Product;
use App\Models\MembershipProduct;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\PayoutTransaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $now = Carbon::now('Asia/Kolkata');
        $current_month_start = $now->copy()->startOfMonth();
        $current_month_end = $now->copy()->endOfMonth();

        $user_all_membership = UserMembership::where('user_id',Auth::id())->get();
        if (!$user_all_membership) {
            return redirect()->route('home');
        }

        $direct_team_members = User::where('parent_id', Auth::id())->whereHas('roles', function ($query) {
                $query->where('name', 'User');
            })->count();

        $all_team_members = User::find(Auth::id())->getUserTree();
        $active_team_members = $this->countActiveMembers([$all_team_members]);
        $all_team_members = $this->countAllMembers([$all_team_members]);

        $investment_and_return_amount = UserMembership::where('user_id',Auth::id())->where('plan_status', 'active')->get();
        $investment_amount = $investment_and_return_amount->sum('invest_amount');
        $return_amount = $investment_and_return_amount->sum('return_amount');

        $total_payouts_income = PayoutTransaction::where('user_id', Auth::id())->sum('paid_amount');
        $total_payouts_current_month_income =  PayoutTransaction::where('user_id', Auth::id())->whereBetween('created_at', [$current_month_start, $current_month_end])->sum('paid_amount');
        $total_direct_bonus_income = Transaction::where('user_id', Auth::id())->where('transaction_type', Transaction::DIRECT_BONUS)->sum('amount');
        $total_repurchase_bonus_income = Transaction::where('user_id', Auth::id())->where('transaction_type', Transaction::REPURCHASE_BONUS)->sum('amount');
        $total_today_direct_bonus_income = Transaction::where('user_id', Auth::id())->where('transaction_type', Transaction::DIRECT_BONUS)->where('transaction_date', Carbon::today())->sum('amount');
        $total_today_repurchase_bonus_income = Transaction::where('user_id', Auth::id())->where('transaction_type', Transaction::REPURCHASE_BONUS)->where('transaction_date', Carbon::today())->sum('amount');


        $data = [
            'direct_team_members'=>$direct_team_members,
            'active_team_members'=>$active_team_members,
            'all_team_members'=>$all_team_members,
            'investment_amount'=>$investment_amount,
            'return_amount'=>$return_amount,
            'total_payouts_income' => $total_payouts_income,
            'total_payouts_current_month_income' => $total_payouts_current_month_income,
            'total_direct_bonus_income' => $total_direct_bonus_income,
            'total_repurchase_bonus_income' => $total_repurchase_bonus_income,
            'total_today_direct_bonus_income' => $total_today_direct_bonus_income,
            'total_today_repurchase_bonus_income' => $total_today_repurchase_bonus_income,
        ];
        return view('userDashboard.dashboard',['data'=>$data]);
    }

    
    private function countActiveMembers($members)
    {
        $count = 0;

        foreach ($members as $member) {
            if ($member['status'] == 1) {
                $count++;
            }

            if (!empty($member['children'])) {
                $count += $this->countActiveMembers($member['children']);
            }
        }

        return $count;
    }

    private function countAllMembers($members)
    {
        $count = 0;

        foreach ($members as $member) {
            $count++;

            if (!empty($member['children'])) {
                $count += $this->countAllMembers($member['children']);
            }
        }

        return $count;
    }

    public function freeProducts()
    {
        $userMembership = UserMembership::with('membership')->where('user_id',Auth::user()->id)->first();
        $products = $userMembership->membership->products;
        return view('userDashboard.free_products',['products'=>$products]);
    }
}
