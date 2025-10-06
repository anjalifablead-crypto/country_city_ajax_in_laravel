<?php

namespace App\Http\Controllers;

use App\Models\Cities;
use App\Models\Countries;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $countries = Countries::orderBy('name')->get();
        return view('users.index', compact('countries'));
    }

    // Fetch all users for DataTable
    public function fetch()
    {
        $users = User::with('country', 'city')->latest()->get();
        return response()->json(['data' => $users]);
    }

    public function getCountries()
    {
        // only select id and name columns
        $countries = Countries::select('id', 'name')->orderBy('name')->get();
        return response()->json($countries);
    }

    // Fetch cities for selected country
    public function getCities($country_id)
    {
        $cities = Cities::where('country_id', $country_id)->orderBy('name')->get();
        return response()->json($cities);
    }

    // Insert / Update user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'uname' => 'required|string|max:100',
            'email' => 'required|email',
            'address' => 'required',
            'country' => 'required|integer',
            'city' => 'required|integer',
            'gender' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $validated;

        // image upload
        // if ($request->hasFile('image')) {
        //     $fileName = time() . '.' . $request->image->extension();
        //     $request->image->move(public_path('uploads'), $fileName);
        //     $data['image'] = $fileName;
        // }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads', 'public');
            $validated['image'] = $path; // store in DB
        } else {
            $validated['image'] = null; // or default placeholder image
        }

        // Reuse same function for insert or update
        User::updateOrCreate(['id' => $request->id], $data);

        return response()->json(['success' => true, 'message' => 'Record saved successfully']);
    }

    // Delete user
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->image && file_exists(public_path('uploads/' . $user->image))) {
            unlink(public_path('uploads/' . $user->image));
        }
        $user->delete();

        return response()->json(['success' => true, 'message' => 'Record deleted successfully']);
    }

    // Fetch single user for edit
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }
}
