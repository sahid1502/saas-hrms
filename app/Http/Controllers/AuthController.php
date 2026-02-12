<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    // --- VIEW METHODS (GET) ---

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // --- ACTION METHODS (POST) ---

    public function register(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:6',
        ]);

        try {
            DB::beginTransaction();

            // 1. Create Company
            $company = Company::create(['name' => $request->company_name]);

            // 2. Create User
            $user = User::create([
                'company_id' => $company->id,
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            DB::commit();

            // 3. Generate JWT Token
            $token = Auth::guard('api')->login($user);

            // 4. Attach Token to Cookie (Valid for 60 minutes)
            $cookie = cookie('jwt_token', $token, 60);

            return redirect()->route('dashboard')->withCookie($cookie);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Registration failed: ' . $e->getMessage()]);
        }
    }

   public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return back()->withErrors(['email' => 'Invalid credentials']);
        }
        $cookie = cookie('jwt_token', $token, 60);
        return redirect()->route('dashboard')->withCookie($cookie);
    }

    public function logout()
    {
        try {
            Auth::guard('api')->logout();
        } catch (\Exception $e) {
        }
        $cookie = Cookie::forget('jwt_token');
        return redirect()->route('login')->withCookie($cookie);
    }
}
