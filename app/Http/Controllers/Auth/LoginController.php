<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{

    /**
     * Show login page
     */
    public function index()
    {
        return view('auth.login');
    }


    /**
     * Login user
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([

            'email' => [
                'required',
                'email'
            ],

            'password' => [
                'required'
            ],

        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $request->session()->regenerate();

            if (auth()->user()->is_admin) {

                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        return back()->withErrors([

            'email' => 'Invalid email or password.'

        ])->onlyInput('email', 'remember');
    }



    /**
     * Logout
     */
    public function logout(Request $request)
    {

        Auth::logout();


        $request->session()->invalidate();


        $request->session()->regenerateToken();


        return redirect()
            ->route('login');
    }
}
