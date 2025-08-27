<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PropertyType;

class PropertyTypeController extends Controller
{
    //
    public function allType()
    {
        $data = PropertyType::latest()->get();
        return view('backend.type.all_type', compact('data'));
    }
    public function addTypeView()
    {

        return view('backend.type.add_type');
    }
    public function storeType(Request $request)
    {
        $request->validate([
            'type_name' => 'required|unique:property_types|max:200',
            'type_icon' => 'required'
        ]);
        PropertyType::insert([
            'type_name' => $request->type_name,
            'type_icon' =>  $request->type_icon
        ]);
        $notification = array(
            'message' => $request->type_name .' created successfully',
            'alert-type' => 'success'
         );
         return redirect()->route('all.type')->with($notification);
    }

    public function editTypeView($id){
        $item = PropertyType::findOrFail($id);
        return view('backend.type.edit_type',compact('item'));
    }
    public function updateType(Request $request)
    {
        $item = PropertyType::findOrFail($request->id);

        PropertyType::findOrFail($request->id)->update([
            'type_name' => $request->type_name,
            'type_icon' =>  $request->type_icon
        ]);
        $notification = array(
            'message' => $item->type_name .' updated successfully',
            'alert-type' => 'success'
         );
         return redirect()->route('all.type')->with($notification);
    }

public function deleteType($id){
    PropertyType::findOrFail($id)->delete();
    $notification = array(
        'message' => 'Item deleted successfully',
        'alert-type' => 'success'
     );
     return redirect()->back()->with($notification);
}


}
