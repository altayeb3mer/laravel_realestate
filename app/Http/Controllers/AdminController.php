<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User as ModelsUser;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function adminDashboard()
    {
        return view('admin.index');
    }
    public function adminLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
           //logout message
      $notification = array(
        'message' => 'Admin logout successfully',
        'alert-type' => 'success'
     );
        return redirect('admin/login')->with($notification);
    }


    public function adminLogin()
    {
        return view('admin.admin-login');
    }
    public function adminProfile()
    {
        $id = Auth::user()->id;
        $profileData = ModelsUser::find($id);
        return view('admin.admin-profile', compact('profileData'));
    }


    public function updateProfile(Request $request)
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
            @unlink(public_path('upload/admin_images/' . $user->photo));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('upload/admin_images'), $filename);
            $user->photo = $filename;
        }

        $user->save();
        $notification = array(
            'message' => 'Profile update successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }


    //password change view
    public function changePasswordView()
    {
        $id = Auth::user()->id;
        $profileData = ModelsUser::find($id);
        return view('admin.change-password', compact('profileData'));
    }
    //password change fun
    public function updatePassword(Request $request)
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




 
  public function AllAgent(){

    $allagent = ModelsUser::where('role','agent')->get();
    return view('backend.agentuser.all_agent',compact('allagent'));

  }// End Method 

  public function AddAgent(){

    return view('backend.agentuser.add_agent');

  }// End Method 


  public function StoreAgent(Request $request){

    ModelsUser::insert([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'password' => Hash::make($request->password),
        'role' => 'agent',
        'status' => 'active', 
    ]);


       $notification = array(
            'message' => 'Agent Created Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.agent')->with($notification); 


  }// End Method 


  public function EditAgent($id){

    $allagent = ModelsUser::findOrFail($id);
    return view('backend.agentuser.edit_agent',compact('allagent'));

  }// End Method 


  public function UpdateAgent(Request $request){

    $user_id = $request->id;

    ModelsUser::findOrFail($user_id)->update([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address, 
    ]);


       $notification = array(
            'message' => 'Agent Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('all.agent')->with($notification);  

  }// End Method 


  public function DeleteAgent($id){

    ModelsUser::findOrFail($id)->delete();

     $notification = array(
            'message' => 'Agent Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification); 

  }// End Method 


  public function changeStatus(Request $request){

    $user = ModelsUser::find($request->user_id);
    $user->status = $request->status;
    $user->save();

    return response()->json(['success'=>'Status Change Successfully']);

  }// End Method 


}
