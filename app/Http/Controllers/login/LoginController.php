<?php

namespace App\Http\Controllers\login;

use App\Http\Controllers\Controller;
use App\Http\Requests\SighInRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function index(){
         return view("auth.login");
    }

    public function store(SighInRequest $request)
    {
        $data = $request->validated();

        if(!Auth::attempt($data, true)){

            return back()->with('error', 'credenciales invalidas');
        }

        return redirect()->route('dashboard');
    }
}
