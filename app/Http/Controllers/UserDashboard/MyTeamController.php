<?php

namespace App\Http\Controllers\UserDashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class MyTeamController extends Controller
{
    public function tree(){
        
        $userId = Auth::id();
        $treeData = User::find($userId)->getUserTree();
        return view('userDashboard.myTeam.tree',[
            'tree_data' => $treeData
        ]);
    }

}
