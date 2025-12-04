<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function index()
    {
        try {
            return view('content.auth.login');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while loading the login page.']);
        }
    }

    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (Auth::attempt($request->only('email', 'password'))) {
                return redirect()->route('dashboard');
            }

            return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred during login.']);
        }
    }

    public function logout()
    {
        try {
            Auth::logout();
            return redirect()->route('login');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while logging out.']);
        }
    }

    public function showResetForm()
    {
        try {
            return view('content.auth.forgot-password-form');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while loading the reset form.']);
        }
    }

    public function sendResetLink(Request $request)
    {
        try {
            $request->validate(['email' => 'required|email']);

            $user = User::where('email', $request->email)->first();
            if (!$user) return back()->withErrors(['email' => 'Email not found']);

            $token = Str::random(64);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $request->email],
                ['token' => $token, 'created_at' => now()]
            );

            Mail::send('content.auth.password-email', ['token' => $token], function ($message) use ($request) {
                $message->to($request->email);
                $message->subject('Password Reset Link');
            });

            return back()->with('msg', 'Reset link sent to email.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while sending the reset link.']);
        }
    }

    public function showNewPasswordForm($token)
    {
        try {
            return view('content.auth.new-password-form', ['token' => $token]);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while loading the new password form.']);
        }
    }

    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required|min:6',
                'token' => 'required'
            ]);

            $row = DB::table('password_reset_tokens')
                ->where('email', $request->email)
                ->where('token', $request->token)
                ->first();

            if (!$row) return back()->withErrors(['email' => 'Invalid token']);

            $user = User::where('email', $request->email)->first();

            $user->password = bcrypt($request->password);
            $user->save();

            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return redirect()->route('login')->with('msg', 'Password updated successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'An error occurred while resetting the password.']);
        }
    }
}
