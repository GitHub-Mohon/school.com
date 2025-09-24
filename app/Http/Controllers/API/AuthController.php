<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function signup(Request $request){
        $validUser = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required | email | unique:users,email',
            'role' => 'required',
            'password' => 'required | min:8',
        ]);

        if($validUser->fails()){

            return redirect()->route('login')->with(['status','Validation Error', 'errors',$validUser->errors()->all()]);
        }

        $addUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($request-> password)
        ]);
        
        $userRole = $request->role;

        return redirect()->route('login')->with('status','Successfully' . $userRole. 'Account Added!');
    }

    
    public function loginAdmin(Request $request){
        $validUser = Validator::make($request->all(),[
            'email' => 'required | email',
            'role' => 'required| in:admin',
            'password' => 'required | min:8',
        ]);

        
        if($validUser->fails()){

            return redirect()->route('login')->with(['status','Validation Error', 'errors',$validUser->errors()->all()]);
        }

        if(Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password])){

            $authUser = Auth::user();
            $token = $authUser->createToken('API Token')->plainTextToken;


            return redirect()->intended('/admin/dashboard');
        }else{
            return back()->withErrors(['status' => 'Invalid Email or Password']);
        }

    }
}
