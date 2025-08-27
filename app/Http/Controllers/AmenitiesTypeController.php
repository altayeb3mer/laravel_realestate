<?php

namespace App\Http\Controllers;

use App\Models\Amenities;
use Illuminate\Http\Request;


class AmenitiesTypeController extends Controller
{
    //
        //
        public function allAmenities()
        {
            $data = Amenities::latest()->get();
            return view('backend.amenities.all_amenities', compact('data'));
        }
        public function addAmenitiesView()
        {
    
            return view('backend.amenities.add_amenities');
        }
        public function storeAmenities(Request $request)
        {
            $request->validate([
                'amenities_name' => 'required|unique:amenities|max:200',
            ]);
            Amenities::insert([
                'amenities_name' => $request->amenities_name,
            ]);
            $notification = array(
                'message' => $request->amenities_name .' created successfully',
                'alert-type' => 'success'
             );
             return redirect()->route('all.amenities')->with($notification);
        }
    
        public function editAmenitiesView($id){
            $item = Amenities::findOrFail($id);
            return view('backend.amenities.edit_amenities',compact('item'));
        }
        public function updateAmenities(Request $request)
        {
            $item = Amenities::findOrFail($request->id);
            Amenities::findOrFail($request->id)->update([
                'amenities_name' => $request->amenities_name,
            ]);
            $notification = array(
                'message' => $item->amenities_name .' updated successfully',
                'alert-type' => 'success'
             );
             return redirect()->route('all.amenities')->with($notification);
        }
    
    public function deleteAmenities($id){
        Amenities::findOrFail($id)->delete();
        $notification = array(
            'message' => 'Item deleted successfully',
            'alert-type' => 'success'
         );
         return redirect()->back()->with($notification);
    }
    
}
