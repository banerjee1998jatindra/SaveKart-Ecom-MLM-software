<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\MlmSetting;

class MlmSettingController extends Controller
{
    public function directBonus()
    {
        $derect_bonus = MlmSetting::where('name',MlmSetting::DIRECT_BONUS)->get();
        return view('admin.mlm-setting.direct_bonus',['derect_bonus'=>$derect_bonus]);
    }

    public function repurchaseBonus()
    {
        $repurchase_bonus = MlmSetting::where('name',MlmSetting::REPURCHASE_BONUS)->get();
        return view('admin.mlm-setting.repurchase_bonus',['repurchase_bonus'=>$repurchase_bonus]);
    }

    public function store(Request $request)
    {

        if($request->direct_bonus){
            $delete = MlmSetting::where('name', MlmSetting::DIRECT_BONUS)->delete();
            foreach($request->direct_bonus as $row => $value){
                $data = new MlmSetting();
                $data->name = MlmSetting::DIRECT_BONUS;
                $data->percentage = $value;
                $data->level = $row;
                $data->save();
            }
        }
        
        
        if($request->repurchase_bonus){
            $delete = MlmSetting::where('name', MlmSetting::REPURCHASE_BONUS)->delete();
            foreach($request->repurchase_bonus as $row => $value){
                $data = new MlmSetting();
                $data->name = MlmSetting::REPURCHASE_BONUS;
                $data->percentage = $value;
                $data->level = $row;
                $data->save();
            }
        }

        return response()->json([
            'status' => true,
            'message'    => 'MLM Setting Updated successfully!',
        ]);

    }
}
