<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Recharge;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CallbackController extends Controller
{
    public function handle(Request $request)
    {
        Log::info('A1Topup Callback', $request->all());
        
        $orderId = $request->txid;
        $status  = $request->status;
        $opid    = $request->opid;

        $recharge = Recharge::where('orderid', $orderId)->first();

        if (!$recharge) {
            return response('Invalid Txn', 404);
        }

        if ($recharge->status !== 'pending') {
            return response('Already Processed', 200);
        }

        DB::transaction(function () use ($recharge, $status, $opid) {

            $user = User::find($recharge->user_id);

            if ($status === 'Success') {

                $user->direct_bonus_wallet -= $recharge->amount;
                $user->save();

                $recharge->status = 'success';

            } else {
                $recharge->status = 'failed';
            }

            $recharge->opid = $opid;
            $recharge->save();
        });

        return response('OK', 200);
    }
}
