<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserMembership;
use App\Models\PayoutTransaction;
use App\Models\IncomeClaimTransaction;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PayoutsController extends Controller
{
    public function index(Request $request)
    {
        $now = Carbon::now('Asia/Kolkata');

        /**
         * 15-day payout cycle logic
         *
         * Admin opens:
         * - 16 → end of month  → calculate 1 → 15 of SAME month
         * - 1  → 15           → calculate 16 → end of PREVIOUS month
         */

        if ($now->day >= 16) {
            // Admin opened between 16 → end
            $business_start = $now->copy()->startOfMonth()->startOfDay();
            $business_end   = $now->copy()->day(15)->endOfDay();
        } else {
            // Admin opened between 1 → 15
            $business_start = $now->copy()->subMonth()->day(16)->startOfDay();
            $business_end   = $now->copy()->subMonth()->endOfMonth()->endOfDay();
        }

        $current_cycle_start = $business_start;
        $current_cycle_end   = $business_end;

        // Get business amount;
        $UserMembership = UserMembership::whereBetween('created_at', [
            $business_start,
            $business_end
        ])
        ->where('plan_status', 'active')
        ->get();

        $total_business_amount = $UserMembership->sum('invest_amount');
        $disburse_amount = $total_business_amount / 3;
        // end

        $selected_plans = UserMembership::with(['User', 'PayoutTransaction','TodayPayoutTransaction','membership'])
        ->where('plan_status', 'active')
        ->where('created_at', '<=', $business_end)
        ->orderBy('created_at', 'asc')
        ->get();

        $groupedByMonth = collect([
            $business_start->format('Y-m-d') . ' to ' . $business_end->format('Y-m-d')
                => $selected_plans
        ]);

        $monthCount = $groupedByMonth->count();
        $amount_per_month = $monthCount > 0 ? $disburse_amount / $monthCount : 0;

        $monthly_disbursements = [];

        foreach ($groupedByMonth as $month => $plans) {

            $filteredPlans = $plans->filter(function ($plan) use ($current_cycle_start, $current_cycle_end) {
                return !$plan->PayoutTransaction->whereBetween('created_at', [$current_cycle_start, $current_cycle_end])->count();
            });

            if ($filteredPlans->isEmpty()) {
                continue;
            }
            $recordCount = 0;
            foreach($plans as $a => $row){

                $recordCount += $row->membership->multiply;
            }
            $amount_per_user = $recordCount > 0 ? $amount_per_month / $recordCount : 0;

            $monthly_disbursements[$month] = [
                'month' => $month,
                'total_records' => $recordCount,
                'month_share' => round($amount_per_month, 2),
                'per_user_share' => round($amount_per_user, 2),
                'plans' => $filteredPlans->map(function ($plan) use ($amount_per_user, $current_cycle_start, $current_cycle_end) {

                    $total_paid = $plan->PayoutTransaction->sum('paid_amount');
                    $total_after_this_payout = $total_paid + ($amount_per_user * $plan->membership->multiply);

                    $accual_pay = $amount_per_user * $plan->membership->multiply;

                    $check_amount = $total_after_this_payout > $plan->return_amount
                        ? $plan->return_amount - $total_paid
                        : round($accual_pay, 2);

                    $check_amount = max(0, $check_amount);

                    return [
                        'id' => $plan->id,
                        'user_id' => $plan->user_id,
                        'membership_id' => $plan->membership_id,
                        'disburse_amount' => $check_amount,
                        'member_name' => $plan->User?->name, 
                        'referral_id' => $plan->User?->sponsor_id,
                        'no_of_payouts' => $plan->PayoutTransaction->count() + 1,
                        'total_return' => $plan->PayoutTransaction->sum('paid_amount'),
                        'pending_amount' => $plan->return_amount - $plan->PayoutTransaction->sum('paid_amount'),
                        'purchase_date'=> $plan->purchase_date,
                        'cycle_start'=> $current_cycle_start,
                        'cycle_end'=> $current_cycle_end
                    ];
                })
            ];
        }

        return view('admin.payout.index',['monthly_disbursements'=>$monthly_disbursements]);
    }

    public function singlePay(Request $request)
    {
        $user_membership = UserMembership::with('PayoutTransaction')->find($request['id']);

        $total_paid_amount = $user_membership->PayoutTransaction->sum('paid_amount');

        if($total_paid_amount >= $user_membership->return_amount){
            $user_membership->plan_status = 'completed';
            $user_membership->save();

           
            $user_all_membership = UserMembership::where('user_id',$user_membership->user_id)->get();
            $hasActive = $user_all_membership->contains('plan_status', 'active');
            if (!$hasActive) {
                $user = User::find($user_membership->user_id);
                $user->membership_status = 'inactive';
                $user->save();
            }

        }else{

            $payout_transaction = new PayoutTransaction();
            $payout_transaction->user_id = $user_membership->user_id;
            $payout_transaction->user_membership_id = $user_membership->id;
            $payout_transaction->created_by_id = Auth::user()->id;
            $payout_transaction->paid_amount = $request['amount'];
            $payout_transaction->cycle_start = $request->cycle_start;
            $payout_transaction->cycle_end   = $request->cycle_end;
            $payout_transaction->save();

            $user = User::find($user_membership->user_id);
            $user->wallet += $request['amount'];
            $user->save();

            $transaction = new Transaction();
            $transaction->transaction_type = Transaction::PAYOUT;
            $transaction->amount = $request['amount'];
            $transaction->wallet_type = Transaction::WALLET;
            $transaction->amount_type = Transaction::CREDIT;
            $transaction->payment_details = 'Paid By Admin';
            $transaction->payment_type ='wallet';
            $transaction->created_by_id = Auth::user()->id;
            $transaction->user_id = $user_membership->user_id;
            $transaction->transaction_date = now()->toDateString();
            $transaction->transaction_time = now()->toTimeString();
            $transaction->status = 'success';
            $transaction->save();
        }

        
        return response()->json(['status'=>true, 'message'=>'Payouts Successfully']);
    }

    public function bulkPay(Request $request)
    {
        foreach($request->payouts as $row){
            $user_membership = UserMembership::with('PayoutTransaction')->find($row['id']);

            $total_paid_amount = $user_membership->PayoutTransaction->sum('paid_amount');

            if($total_paid_amount >= $user_membership->return_amount){
                $user_membership->plan_status = 'completed';
                $user_membership->save();

                $user_all_membership = UserMembership::where('user_id',$user_membership->user_id)->get();
                $hasActive = $user_all_membership->contains('plan_status', 'active');

                if (!$hasActive) {
                    $user = User::find($user_membership->user_id);
                    $user->membership_status = 'inactive';
                    $user->save();
                }
                continue;
            }

            $payout_transaction = new PayoutTransaction();
            $payout_transaction->user_id = $user_membership->user_id;
            $payout_transaction->user_membership_id = $user_membership->id;
            $payout_transaction->created_by_id = Auth::user()->id;
            $payout_transaction->paid_amount = $row['amount'];
            $payout_transaction->cycle_start = $request->cycle_start;
            $payout_transaction->cycle_end   = $request->cycle_end;
            $payout_transaction->save();

            $user = User::find($user_membership->user_id);
            $user->wallet += $row['amount'];
            $user->save();

            $transaction = new Transaction();
            $transaction->transaction_type = Transaction::PAYOUT;
            $transaction->amount = $row['amount'];
            $transaction->wallet_type = Transaction::WALLET;
            $transaction->amount_type = Transaction::CREDIT;
            $transaction->payment_details = 'Paid By Admin';
            $transaction->payment_type ='wallet';
            $transaction->created_by_id = Auth::user()->id;
            $transaction->user_id = $user_membership->user_id;
            $transaction->transaction_date = now()->toDateString();
            $transaction->transaction_time = now()->toTimeString();
            $transaction->status = 'success';
            $transaction->save();
        }

        return response()->json(['status'=>true, 'message'=>'Payouts Successfully']);
    }

    public function claimRequest()
    {
        $data = IncomeClaimTransaction::with('User')->where('status','pending')->get();
        return view('admin.payout.claim_request',['data'=>$data]);
    }

    public function claimRequestSubmit(Request $request)
    {
        $data = IncomeClaimTransaction::find($request->id);
        $data->updated_by_id = Auth::user()->id;
        $data->updated_by_date_time = $request->transaction_date;
        $data->status = 'approved';
        $data->status_note = $request->transaction_note;
        $data->save();

        if($data)
        {
            $user = User::find($request->user_id);
            $user->wallet = $user->wallet - $request->amount;
            $user->save();

            $transaction = new Transaction();
            $transaction->transaction_type = Transaction::WITHDRAWAL;
            $transaction->amount = $request->amount;
            $transaction->wallet_type = Transaction::WALLET;
            $transaction->amount_type = Transaction::DEBIT;
            $transaction->payment_details = $data->transaction_details;
            $transaction->payment_type ='Bank';
            $transaction->created_by_id = Auth::user()->id;
            $transaction->user_id = $data->user_id;
            $transaction->transaction_date = now()->toDateString();
            $transaction->transaction_time = now()->toTimeString();
            $transaction->status = 'success';
            $transaction->save();

            return response()->json(['status' => true, 'message' => 'Claim Approved successfully']);
        }
    }

    public function claimRequestRejected(Request $request)
    {
        $data = IncomeClaimTransaction::find($request->id);
        $data->updated_by_id = Auth::user()->id;
        $data->updated_by_date_time = $request->rejection_date;
        $data->status = 'rejected';
        $data->status_note = $request->rejection_note;
        $data->save();

        if($data)
        {
            return response()->json(['status' => true, 'message' => 'Claim Rejected successfully']);
        }
    }

    public function indexOld(Request $request)
    {
        $now = Carbon::now('Asia/Kolkata');
        $first_day_of_previous_month =  $now->copy()->subMonth()->startOfMonth();
        $last_day_of_previous_month = $now->copy()->subMonth()->endOfMonth();
        
        $current_month_start = $now->copy()->startOfMonth();
        $current_month_end = $now->copy()->endOfMonth();

        
        $yesterday = now()->subDay()->toDateString();
        $today =  now()->toDateString();

        // Get business amount;
        $UserMembership = UserMembership::whereDate('created_at', $yesterday)
        ->where('plan_status', 'active')
        ->get();

        $total_business_amount = $UserMembership->sum('invest_amount');
        $disburse_amount = $total_business_amount / 3;
        // end

        $selected_plans = UserMembership::with(['User', 'PayoutTransaction','TodayPayoutTransaction','membership'])
        ->where('plan_status', 'active')
        ->where('created_at', '<=', $today)
        ->orderBy('created_at', 'asc')
        ->get();

        $groupedByMonth = $selected_plans->groupBy(function ($item) {
            return \Carbon\Carbon::parse($item->created_at)->format('Y-m-d');
        });

        $monthCount = $groupedByMonth->count();
        $amount_per_month = $monthCount > 0 ? $disburse_amount / $monthCount : 0;

        $monthly_disbursements = [];

        foreach ($groupedByMonth as $month => $plans) {
            // dd($month,$plans);

            $filteredPlans = $plans->filter(function ($plan) use ($today) {
                return !$plan->TodayPayoutTransaction()
                    ->exists();
            });

            if ($filteredPlans->isEmpty()) {
                continue;
            }
            $recordCount = 0;
            foreach($plans as $a => $row){

                $recordCount += $row->membership->multiply;
            }
            
            // $recordCount = $plans->count();
            $amount_per_user = $recordCount > 0 ? $amount_per_month / $recordCount : 0;

            $monthly_disbursements[$month] = [
                'month' => \Carbon\Carbon::createFromFormat('Y-m-d', $month)->format('F Y'),
                'total_records' => $recordCount,
                'month_share' => round($amount_per_month, 2),
                'per_user_share' => round($amount_per_user, 2),
                'plans' => $filteredPlans->map(function ($plan) use ($amount_per_user) {
                    $total_paid = $plan->PayoutTransaction->sum('paid_amount');
                    $total_after_this_payout = $total_paid + ($amount_per_user * $plan->membership->multiply);

                    $accual_pay = $amount_per_user * $plan->membership->multiply;

                    $check_amount = $total_after_this_payout > $plan->return_amount
                        ? $plan->return_amount - $total_paid
                        : round($accual_pay, 2);

                    $check_amount = max(0, $check_amount);

                    return [
                        'id' => $plan->id,
                        'user_id' => $plan->user_id,
                        'membership_id' => $plan->membership_id,
                        'disburse_amount' => $check_amount,
                        'member_name' => $plan->User->name, 
                        'referral_id' => $plan->User->sponsor_id,
                        'no_of_payouts' => $plan->PayoutTransaction->count() + 1,
                        'total_return' => $plan->PayoutTransaction->sum('paid_amount'),
                        'pending_amount' => $plan->return_amount - $plan->PayoutTransaction->sum('paid_amount'),
                        'purchase_date'=> $plan->purchase_date
                    ];
                })
            ];
        }

        return view('admin.payout.index',['monthly_disbursements'=>$monthly_disbursements]);
    }
}
