<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Membership;
use App\Models\Product;
use App\Models\MembershipProduct;
use Illuminate\Support\Facades\Auth;
use App\Models\FilterAttribute;

class MembershipController extends Controller
{
    public function index()
    {
        $data = Membership::with('createdBy')->where('is_visible','active')->get();
        return view('admin.membership.index',['data'=>$data]);
    }
    public function add()
    {
        $products = Product::where('is_visible',1)->get();
        return view('admin.membership.add',['products'=>$products]);
    }

    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plan_id' => 'required|integer',
            'plan_name' => 'required',
            'invest_amount' => 'required|numeric',
            'return_amonut' => 'required|numeric',
            'direct_register' => 'required|numeric',
            'is_visible' => 'required|in:active,inactive',
        ]);
        if($validator->fails()) {

            return response()->json(['status'=>false,'msg'=>$validator->errors()->all()]);
        }

        $encoded_description = json_encode($request->description ?? [], true);
        $data = Membership::create([
            'plan_id'           => $request->plan_id,
            'plan_name'         => $request->plan_name,
            'invest_amount'     => $request->invest_amount,
            'return_amonut'     => $request->return_amonut,
            'direct_register'   => $request->direct_register,
            'description'       => $encoded_description,
            'created_by_id'     => Auth::id(),
            'is_visible'        => $request->is_visible,
        ]);

        if ($request->hasFile('image')) {
            $data->addMedia($request->file('image'))->toMediaCollection('Membership');
        }

        if ($request->has('product_ids')) {
            foreach ($request->product_ids as $productId) {
                MembershipProduct::create([
                    'membership_id' => $data->id,
                    'product_id'    => $productId,
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'msg'    => 'Membership created successfully!',
        ]);

    }

    public function edit($id)
    {
        $membership = Membership::with('products')->findOrFail($id);
        $products = Product::all();
        $descriptions = json_decode($membership->description, true) ?? [];

        return view('admin.membership.edit', [
            'data' => $membership,
            'products' => $products,
            'descriptions' => $descriptions,
        ]);
    }

    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plan_id' => 'required|integer',
            'plan_name' => 'required',
            'invest_amount' => 'required|numeric',
            'return_amonut' => 'required|numeric',
            'direct_register' => 'required|numeric',
            'is_visible' => 'required|in:active,inactive',
        ]);
        if($validator->fails()) {

            return response()->json(['status'=>false,'msg'=>$validator->errors()->all()]);
        }
        $id = $request->id;
        $membership = Membership::find($id);

        if (!$membership) {
            return response()->json([
                'status' => false,
                'msg' => 'Membership not found!',
            ]);
        }
        $encoded_description = json_encode($request->description ?? []);
        $membership->update([
            'plan_id'           => $request->plan_id,
            'plan_name'         => $request->plan_name,
            'invest_amount'     => $request->invest_amount,
            'return_amonut'     => $request->return_amonut,
            'direct_register'   => $request->direct_register,
            'description'       => $encoded_description,
            'created_by_id'     => Auth::id(),
            'is_visible'        => $request->is_visible,
        ]);

        if ($request->hasFile('image')) {
            $membership->clearMediaCollection('Membership');
            $membership->addMedia($request->file('image'))->toMediaCollection('Membership');
        }

        if ($request->has('product_ids')) {

            $deletedCount = MembershipProduct::where('membership_id', $membership->id)->delete();
            foreach ($request->product_ids as $productId) {
                MembershipProduct::create([
                    'membership_id' => $membership->id,
                    'product_id'    => $productId,
                ]);
            }
        }

        if($membership){
            return response()->json([
                'status' => true,
                'msg' => 'Membership updated successfully!',
                'data' => $membership
            ]);
        }
    }

    public function delete(Request $request)
    {
        $id = $request->id;
        $data = Membership::find($id);

        if($data){
            $data->delete();
            return back()->with('success','Membership deleted successfully!');
        } else {
            return back()->with('error','Membership not found!');
        }
    }
}
