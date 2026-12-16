<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use Illuminate\Support\Str;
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

        if (Auth::guard('admin')->attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password.'])
            ->onlyInput('email');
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

    public function showRegister()
    {
        return view('admin.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Admin::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.login')
            ->with('success', 'Account created successfully. Please login.');
    }

    public function redirectToGoogle()
{
    $params = [
        'client_id' => config('services.google.client_id'),
        'redirect_uri' => config('services.google.login_redirect'),
        'response_type' => 'code',
        'scope' => 'openid email profile',
        'prompt' => 'select_account',
    ];

    $url = 'https://accounts.google.com/o/oauth2/v2/auth?'
        . http_build_query($params);

    return redirect()->away($url);
}

    public function handleGoogleCallback(Request $request)
    {
        $code = $request->query('code');


        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://oauth2.googleapis.com/token',
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'code' => $code,
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => config('services.google.login_redirect'),
                'grant_type' => 'authorization_code',
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/x-www-form-urlencoded',
            ],
        ]);

        $response = curl_exec($ch);

        $tokenData = json_decode($response, true);
        print_r($tokenData);

        // getting user information 

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://www.googleapis.com/oauth2/v2/userinfo',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $tokenData['access_token'],
            ],
        ]);

        $userResponse = curl_exec($ch);
        $googleUser = json_decode($userResponse, true);

        if (
            empty($googleUser['email']) ||
            empty($googleUser['verified_email'])
        ) {

            return redirect()->route('admin.login')
                ->with('error', 'Please use a verified Google email.');
        }

        $admin = Admin::where('google_id', $googleUser['id'])->first();

        if (!$admin) {
            $admin = Admin::where('email', $googleUser['email'])->first();

            if ($admin) {
                if ($admin->google_id && $admin->google_id !== $googleUser['id']) {
                    return redirect()->route('admin.login')
                        ->with('error', 'This account is linked to another Google account.');
                }

                $admin->google_id = $googleUser['id'];
                $admin->save();
            }
        }

        if (!$admin) {
            $admin = Admin::create([
                'name' => $googleUser['name'] ?? 'Google User',
                'email' => $googleUser['email'],
                'google_id' => $googleUser['id'],
                'password' => Hash::make(Str::random(40)),
            ]);
        }

        Auth::guard('admin')->login($admin);

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function redirectToGithub()
    {

        $params = [
            'client_id' => config('services.github.client_id'),
            'redirect_uri' => config('services.github.redirect'),
            'scope' => 'read:user user:email'
        ];

        $url = 'https://github.com/login/oauth/authorize?'
            . http_build_query($params);

        return redirect()->away($url);
    }


    public function handleGithubCallback(Request $request)
    {
        $code = $request->query('code');

        // exchange code for access token
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://github.com/login/oauth/access_token',
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'client_id' => config('services.github.client_id'),
                'client_secret' => config('services.github.client_secret'),
                'code' => $code,
                'redirect_uri' => config('services.github.redirect'),
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
            ],
        ]);

        $response = curl_exec($ch);
        $tokenData = json_decode($response, true);
        $accessToken = $tokenData['access_token'];





        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.github.com/user',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'Accept: application/vnd.github+json',
                'X-GitHub-Api-Version: 2022-11-28',
                'User-Agent: Laravel-Appointment-System',
            ],
        ]);

        $userResponse = curl_exec($ch);
        $githubUser = json_decode($userResponse, true);
        print_r($githubUser);




        // get gitHub email addresses
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => 'https://api.github.com/user/emails',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $accessToken,
                'Accept: application/vnd.github+json',
                'X-GitHub-Api-Version: 2022-11-28',
                'User-Agent: Laravel-Appointment-System',
            ],
        ]);

        $emailResponse = curl_exec($ch);
        print_r($emailResponse);
        $githubEmails = json_decode($emailResponse, true);

        $verifiedEmail = collect($githubEmails)->first(function ($email) {
            return $email['primary'] && $email['verified'];
        });

        $email = $verifiedEmail['email'];

  
        $admin = Admin::where('github_id', $githubUser['id'])->first();

        if (!$admin) {
            $admin = Admin::where('email', $githubUser['email'])->first();

            if ($admin) {
                $admin->github_id = $githubUser['id'];
                $admin->save();
            }
        }

     
        if (!$admin) {
            $admin = Admin::create([
                'name' => $githubUser['name'] ?? $githubUser['login'],
                'email' => $email,
                'github_id' => $githubUser['id'],
                'password' => Hash::make(Str::random(40)),
            ]);
        }

        // Login admin
        Auth::guard('admin')->login($admin);

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

}


