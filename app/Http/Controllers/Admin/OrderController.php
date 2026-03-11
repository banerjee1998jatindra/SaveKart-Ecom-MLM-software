<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItems;
use App\Models\AddressBook;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderStatusHistory;

class OrderController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:Order Show', only: ['index','show']),
            // new Middleware('permission:Order Create', only: ['create','store']),
            new Middleware('permission:Order Edit', only: ['update_order_status','update_payment_status']),
            new Middleware('permission:Order Delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $orders = Order::orderBy('id','desc')->get();
        return view('admin.orders.index',compact('orders'));
    }

    public function show($id){
        $order = Order::find($id);
        $buyer_details = User::find($order->user_id);
        $address_book = AddressBook::find($order->address_book_id);
        $order_items = $order->items;

        $shipment_flag = 0;
        $shipway_order = null;
        $response = callExternalApi('getorders?orderid='.$order->order_number, 'GET', []);
        $response = json_decode($response);

        if (isset($response->success) && $response->success == 1 && !empty($response->message) &&  $response->message != 'No order found') {
            $shipment_flag = 1;
            $shipway_order = $response->message[0];
        }

        return view('admin.orders.show',compact('order','buyer_details','order_items','address_book','shipment_flag','shipway_order'));
    }

    public function update_order_status(Request $request)
    {
        $order = Order::with(['items.product', 'addressBook', 'user'])->find($request->order_id);

        if ($order->order_status === $request->order_status) {
            return redirect()->back()->with(['error' => 'No status change detected']);
        }

        DB::transaction(function () use ($order, $request) {
            $oldStatus = $order->order_status;
            $newStatus = $request->order_status;

            if ($request->order_status == 'shipped') {
                $this->pushOrderToShipway($order);
            }

            if($request->order_status == 'Rejected'){
                $order->cancel_cause = $request->cancel_cause;
                // $order->is_cancel = 1;
                
                if($order->order_status == 'Order Placed' || $order->order_status == 'Order Confirmed'){
                    $order->cancel_cause = $request->cancel_cause;
                    // $order->is_cancel = 1;
                }else{
                    return redirect()->back()->with(['error'=>'Order is now being '.ucfirst($order->order_status).', and it cannot be reject or cancel at this time.']);
                }
            }elseif($request->order_status == 'Delivered'){
                $order->status = 1;
            }

            OrderStatusHistory::create([
                'order_id'     => $order->id,
                'old_status'   => $oldStatus,
                'new_status'   => $newStatus,
                'changed_by'   => Auth::user()->id,
                'changed_role' => 'admin',
                'remark'       => $request->remark ?? null,

                // Shipment fields
                'courier_name'   => $newStatus === 'shipped' ? $request->courier_name : null,
                'tracking_number'=> $newStatus === 'shipped' ? $request->tracking_number : null,
                'shipped_at'     => $newStatus === 'shipped' ? now() : null,

                // Cancel
                'cancel_reason'  => $newStatus === 'Rejected' ? $request->cancel_cause : null,
            ]);
            $order->order_status = $request->order_status;
            $result = $order->update();
        });

        if ($request->order_status == 'shipped') {
            return redirect()->back()->with(['success'=>'Order has been marked as shipped and successfully pushed to Shipway.']);
        }

        return redirect()->back()->with(['success'=>'Status Updated Successfully']);
    }

    public function update_payment_status(Request $request){
        $order = Order::find($request->order_id);
        $order->payment_status = $request->order_status;
        if($request->order_status == 'success'){
            $order->payment_date = now();
        }
        $order->update();
        return redirect()->back()->with(['success'=>'Payment Updated Successfully']);
    }

    public function destroy($id){
        $order = Order::find($id);
        if($order){
            $res = $order->delete();
            if($res){
                return back()->with('success','Deleted Successfully');
            }else{
                return back()->with('error','Not Deleted');
            }
        }else{
            return back()->with('error','Not Found');
        }
    }

    private function pushOrderToShipway($order)
    {
        $products = [];

        foreach ($order->items as $item) {

            $products[] = [
                "product" => $item->product_name,
                "price" => (string) $item->price,
                "product_code" => $item->product_id,
                "hsn_code" => "0000",
                "product_quantity" => (string) $item->quantity,
                "discount" => "0",
                "tax_rate" => "0",
                "tax_title" => "IGST"
            ];
        }

        $address = $order->addressBook;

        $payload = [
            "order_id" => $order->order_number,
            "products" => $products,
            "payment_type" => $order->payment_method == 'COD' ? "C" : "P",
            "order_total" => (string) $order->total_amount,
            "shipping_firstname" => $address->shipping_first_name ?? '',
            "shipping_lastname" => $address->shipping_last_name ?? '',
            "shipping_address" => $address->shipping_address ?? '',
            "shipping_city" => $address->city->name ?? '',
            "shipping_state" => $address->state->name ?? '',
            "shipping_country" => $address->country->name,
            "shipping_phone" => $address->shipping_phone_number ?? '',
            "shipping_zipcode" => $address->shipping_zip_code ?? '',
            "order_date" => $order->created_at->format('Y-m-d H:i:s'),
            "shipping" => (string) $order->price_shipping,
            "discount" => (string) $order->coupone_discount,
            "taxes" => (string) $order->price_gst,
        ];

        $response = callExternalApi('v2orders', 'POST', $payload);
    }
}