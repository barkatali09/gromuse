<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{

    public function index()
    {
        $admin = auth()->user();

        return view('admin.profile.index', compact('admin'));
    }




    public function update(Request $request)
    {

        $admin = auth()->user();


        $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email,' . $admin->id,

        ]);



        $admin->update([

            'name' => $request->name,

            'email' => $request->email,

        ]);



        return back()->with(
            'success',
            'Profile updated successfully'
        );
    }





    public function password(Request $request)
    {

        $request->validate([

            'current_password' => 'required',

            'password' => 'required|min:8|confirmed',

        ]);



        $admin = auth()->user();



        if (!Hash::check(
            $request->current_password,
            $admin->password
        )) {


            return back()->withErrors([

                'current_password' => 'Current password is incorrect'

            ]);
        }



        $admin->update([

            'password' => Hash::make($request->password)

        ]);



        return back()->with(
            'success',
            'Password changed successfully'
        );
    }
}
