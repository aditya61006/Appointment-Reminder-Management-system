<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Mail\LoginOtpMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
class AdminController extends Controller
{

    // login method  
   public function login(){
    return view('admin.login');
   }

    //  admin authentication to check login credentials 
    
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);


        $admin = Admin::where('email', $credentials['email'])->first();


        $otp = (string) random_int(100000, 999999);


        Cache::put('admin_login_otp_' . $admin->id, [
            'hash' => Hash::make($otp),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5)->timestamp,
        ], now()->addMinutes(5));
        
        $request->session()->put('admin_otp_pending_id', $admin->id);

        try {
            // Send OTP to admin email
            Mail::to($admin->email)->send(new LoginOtpMail($otp));
        } catch (\Exception $e) {
            Cache::forget('admin_login_otp_' . $admin->id);
            $request->session()->forget('admin_otp_pending_id');

            return back()->with('error', 'Unable to send OTP. Please try again.');
        }

        return redirect()->route('admin.otp.form')
            ->with('success', 'OTP sent to your registered email address.');
    }

    public function showOtpForm(Request $request)
    {
        if (!$request->session()->has('admin_otp_pending_id')) {
            return redirect()->route('admin.login')
                ->with('error', 'Please login first.');
        }

        return view('admin.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $adminId = $request->session()->get('admin_otp_pending_id');

        if (!$adminId) {
            return redirect()->route('admin.login')
                ->with('error', 'Please login again.');
        }

        $cacheKey = 'admin_login_otp_' . $adminId;
        $otpData = Cache::get($cacheKey);

        if (!$otpData || now()->timestamp > $otpData['expires_at']) {
            Cache::forget($cacheKey);
            $request->session()->forget('admin_otp_pending_id');

            return redirect()->route('admin.login')
                ->with('error', 'OTP expired. Please login again.');
        }

        // Check maximum attempts
        if ($otpData['attempts'] >= 5) {
            Cache::forget($cacheKey);
            $request->session()->forget('admin_otp_pending_id');

            return redirect()->route('admin.login')
                ->with('error', 'Too many incorrect attempts. Please login again.');
        }

        // Verify entered OTP
        if (!Hash::check($request->otp, $otpData['hash'])) {

            $otpData['attempts']++;

            $remainingSeconds = max(1, $otpData['expires_at'] - now()->timestamp);

            Cache::put($cacheKey, $otpData, $remainingSeconds);

            return back()->with('error', 'Incorrect OTP. Please try again.');
        }

        // OTP correct: log in admin
        $admin = Admin::find($adminId);

        if (!$admin) {
            Cache::forget($cacheKey);
            $request->session()->forget('admin_otp_pending_id');

            return redirect()->route('admin.login')
                ->with('error', 'Admin account not found.');
        }

        Auth::guard('admin')->login($admin);

        $request->session()->regenerate();

        Cache::forget($cacheKey);
        $request->session()->forget('admin_otp_pending_id');

        return redirect()->route('admin.dashboard')
            ->with('success', 'Login successful!');
    }

    //  admin dashboard method 
    public function dashboard(){
        $totalAppointments = Appointment::count();

        $todaysAppointments = Appointment::where('appointment_date',today())->count();
        $pendingAppointments = Appointment::where('status','pending')->count();
        $completedAppointments = Appointment::where('status','completed')->count();
        $recentAppointments = Appointment::latest()->limit(3)->get();
        return view('admin.dashboard',compact('totalAppointments','todaysAppointments','pendingAppointments','completedAppointments','recentAppointments'));


    }

    public function logout(Request $request){
      Auth::guard('admin')->logout();
      $request->session()->invalidate();
      $request->session()->regenerateToken();
      return  redirect()->route('admin.login');
    }


    public function showForgotPassword()
    {
        return view('admin.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::broker('admins')->sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPassword(Request $request, $token)
    {
        return view('admin.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::broker('admins')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($admin, $password) {
                $admin->forceFill([
                    'password' => Hash::make($password),
                ])->save();

                event(new PasswordReset($admin));
            }
        );

        return $status === Password::PASSWORD_RESET ? redirect()->route('admin.login')->with('success', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}

