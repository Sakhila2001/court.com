<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserSideController extends Controller
{
    public function list(){
        return view('supreme/userSide/list');
    }
    public function search(){
        return view('supreme/userSide/search');
    }
}
