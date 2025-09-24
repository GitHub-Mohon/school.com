<?php

namespace App\Http\Controllers;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class TeacherAuthController extends Controller
{
    public function index(){
        return view('teacher.login');
    }

    public function authenticate(Request $request){

        $request->validate([
            'email' => 'required | email',
            'password' => 'required'
        ]);



        if(Auth::guard('teacher')->attempt(['email'=>$request->email, 'password'=> $request->password])){

            // echo'ok';

            if(Auth::guard('teacher')->user()->role != 'teacher'){
                Auth::guard('teacher')->logout();
                return redirect()->route('teacher.login')->with('errors','Sorry you are unauthorized');
            }
            return redirect()->route('teacher.dashboard');
        }else{

            // echo 'wrong';
            return redirect()->route('teacher.login')->with('errors','Authentication went wrong');
        }


    }

    public function dashboard(){

        $data['announcement'] = Announcement::where('type','teacher')->latest()->limit(1)->get();

        // dd($announcement);

        return view('teacher.dashboard',$data);
    }

    public function logout(){

        Auth::guard('teacher')->logout();

        return redirect()->route('teacher.login')->with('success','Logout Successfully');
    }

    public function changePassword(){
        return view('teacher.changePassword');
    }

    public function updatePassword(Request $request){
        $request->validate([
            "old_password" => "required",
            "new_password" => "required",
            "password_confirmation" => "required | same:new_password",
        ]);

        $old_password = $request->old_password;
        $new_password = $request->new_password;

        $user = User::findOrFail(Auth::guard('teacher')->user()->id);
        // dd($user);

        if(Hash::check($old_password, $user->password)){
            $user->update([
                'password' => $new_password,
            ]);
            return redirect()->back()->with("success","Password Updated Successfully");
        }else{
            return redirect()->back()->with("errors","Old password doses not match");
        }

    }
}
