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
    public function index() {
        return view('content.auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(Auth::attempt($request->only('email','password'))) {
            return redirect()->route('users.index');
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('login');
    }

    // Password reset methods (basic example)
    public function showResetForm() {
        return view('auth.passwords.email');
    }

    public function sendResetLink(Request $request) {
        $request->validate(['email'=>'required|email']);
        $user = User::where('email', $request->email)->first();
        if (!$user) return back()->withErrors(['email'=>'Email not found']);

        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => now()]
        );

        // Send email using Materio template (you can customize)
        Mail::send('emails.reset', ['token'=>$token], function($message) use ($request){
            $message->to($request->email);
            $message->subject('Password Reset Link');
        });

        return back()->with('status', 'Reset link sent to email.');
    }

    public function showNewPasswordForm($token) {
        return view('auth.passwords.reset', ['token' => $token]);
    }

    public function resetPassword(Request $request) {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|confirmed|min:6',
            'token'=>'required'
        ]);

        $row = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if(!$row) return back()->withErrors(['email'=>'Invalid token']);

        $user = User::where('email', $request->email)->first();
        $user->password = $request->password; 
        $user->save();

        DB::table('password_reset_tokens')->where('email',$request->email)->delete();

        return redirect()->route('login')->with('status', 'Password updated successfully');
    }
}
