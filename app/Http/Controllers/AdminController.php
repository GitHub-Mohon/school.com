<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index(){
        return view('admin/login');
    }

    public function auth(Request $request){
        
        $request->validate([
            'email' => 'required | email',
            'password' => 'required'
        ]);


        
        if(Auth::guard('admin')->attempt(['email'=>$request->email, 'password'=> $request->password])){

            // echo'ok';

            if(Auth::guard('admin')->user()->role != 'admin'){
                Auth::guard('admin')->logout();
                return redirect()->route('admin.login')->with('errors','Sorry you are unauthorized');
            }
            return redirect()->route('admin.dashboard');
        }else{

            // echo 'wrong';
            return redirect()->route('admin.login')->with('errors','Authentication went wrong');
        }
    }

    public function logout(){
        Auth::guard('admin')->logout();

        return redirect()->route('admin.login')->with('status','You Successfully Logout');
    }

    public function register(){
        $newUser = User::create([
            'name' => 'Roni',
            'email' => 'roni@gmail.com',
            'role' => 'student',
            'password' => bcrypt('1234'),
        ]);

        if($newUser){

            return redirect()->route('admin.login')->with('success', 'Admin user created successfully! Please log in.');

        }else{
            return redirect()->route('admin.login')->with('errors', 'Failed to create admin user.');
        }
    }
    
    public function dashboard(){
        return view('admin/dashboard');
    }
    public function form(){
        return view('admin/form');
    }
    public function table(){
        return view('admin/table');
    }

}
