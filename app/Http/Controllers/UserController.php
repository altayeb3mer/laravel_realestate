<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User as ModelsUser;
use Illuminate\Foundation\Auth\User as AuthUser;


class  UserController extends Controller
{
   public function index()
   {
      return view('frontend.index');
   }


   public function userLogout(Request $request)
   {
      Auth::guard('web')->logout();

      $request->session()->invalidate();

      $request->session()->regenerateToken();
      //logout message
      $notification = array(
         'message' => 'User logout successfully',
         'alert-type' => 'success'
      );
      return redirect('/login')->with($notification);
   }

   public function userChangePasswordView()
   {
      return view('frontend.dashboard.change_password');
   }

   public function userProfile()
   {
      $id = Auth::user()->id;
      $userData = User::find($id);
      return view('frontend.dashboard.edit_profile', compact('userData'));
   }



   public function userProfileStore(Request $request)
   {

      $id = Auth::user()->id;
      $user = ModelsUser::find($id);
      // $user->username = $request->username;
      $user->name = $request->name;
      $user->email = $request->email;
      $user->phone = $request->phone;
      $user->address = $request->address;
      if ($request->file('photo')) {
         $file = $request->file('photo');
         @unlink(public_path('upload/user_images/' . $user->photo));
         $filename = date('YmdHi') . $file->getClientOriginalName();
         $file->move(public_path('upload/user_images'), $filename);
         $user->photo = $filename;
      }

      $user->save();
      $notification = array(
         'message' => 'User profile update successfully',
         'alert-type' => 'success'
      );
      return redirect()->back()->with($notification);
   }
   //password change fun
   public function userPasswordUpdate(Request $request)
   {
      $request->validate([
         'old_password' => 'required',
         'new_password' => 'required|confirmed'
      ]);
      //
      if (!Hash::check($request->old_password, auth::user()->password)) {
         $notification = array(
            'message' => 'Old Password Does Not Match',
            'alert-type' => 'error'
         );
         return back()->with($notification);
      }
      //update
      AuthUser::whereid(auth()->user()->id)->update([
         'password' => Hash::make($request->new_password)
      ]);
      $notification = array(
         'message' => 'Password Change successfully',
         'alert-type' => 'success'
      );
      return back()->with($notification);
   }
}
