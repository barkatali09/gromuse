<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{


    public function index()
    {

        $user = auth()->user();


        return view(
            'frontend.profile.index',
            compact('user')
        );
    }




    public function update(Request $request)
    {

        $user = auth()->user();


        $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|email|unique:users,email,' . $user->id,

        ]);



        $user->update([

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



        $user = auth()->user();



        if (!Hash::check(
            $request->current_password,
            $user->password
        )) {


            return back()->withErrors([

                'current_password' => 'Wrong current password'

            ]);
        }



        $user->update([

            'password' => Hash::make(
                $request->password
            )

        ]);



        return back()->with(
            'success',
            'Password changed successfully'
        );
    }
}
