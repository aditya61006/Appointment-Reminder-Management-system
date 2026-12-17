<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\GoogleToken;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GoogleCalendarController extends Controller
{
    public function googleConnection(){        
        $state = Str::random(40);
        
        $params = [
            'scope' =>'https://www.googleapis.com/auth/calendar.events',
            'client_id'=> config('services.google.client_id'),
            'redirect_uri'=> config('services.google.redirect'),
            'access_type' => 'offline',
            'response_type'=> 'code',
            'prompt'=> 'consent',
            'state'=> $state
        ];
        $url = 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query($params);  // Admin signs in and grants permission.
        
        return redirect()->away($url);
       
    }

    public function callback(Request $request){


        $response = Http::post('https://oauth2.googleapis.com/token',
            [
                'code' => $request->code,
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => config('services.google.redirect'),
                'grant_type' => 'authorization_code',
            ]
        );

        $tokens = $response->json();  // convert json in assosiative array 
        
        // storing  tokens in db
        GoogleToken::updateOrCreate([
            'id' => 1
        ],[
            'access_token'=> $tokens['access_token'],
            'refresh_token'=> $tokens['refresh_token'],
            'expires_at'=> now()->addSeconds($tokens['expires_in']) 
        ]);
        return redirect()->route('admin.dashboard')->with('success','Google Calendar Connected Successfully');
    }

    public function createEvent($appointment_id)
    {
        $appointment = Appointment::findOrFail($appointment_id);
        $startTime = Carbon::parse($appointment->appointment_date.''.$appointment->appointment_time,'Asia/Kolkata');
        $endTime = $startTime->copy()->addHour();

        $token = GoogleToken::first();
        
        if (now() >= $token->expires_at) {
            $token->access_token = GoogleCalendarController::refreshToken($token);
        }

        $response = Http::withToken($token->access_token)
            ->post('https://www.googleapis.com/calendar/v3/calendars/primary/events', [
                'summary' => 'Appointment - '.$appointment->customer_name,
                'description' => $appointment->description,
                'start' => [
                    'dateTime' => $startTime->toRfc3339String(),
                ],
                'end' => [
                    'dateTime' => $endTime->toRfc3339String(),
                ],
            ]);

        $data =  $response->json();
        $appointment->google_event_id = $data['id'];
        $appointment->save();
        
    }

    public function updateEvent($appointment_id){
        $appointment = Appointment::findOrFail($appointment_id);
        $startTime = Carbon::parse($appointment->appointment_date.''.$appointment->appointment_time,'Asia/Kolkata');
        $endTime  = $startTime->copy()->addHour();
        

        $token = GoogleToken::first();

        if($token->expires_at <= now()){
            $token->access_token = GoogleCalendarController::refreshToken($token);
        }
        $response = Http::withToken($token->access_token)->patch('https://www.googleapis.com/calendar/v3/calendars/primary/events/'.$appointment->google_event_id,[
            'summary' => 'Appointment - ' . $appointment->customer_name,
            'description' => $appointment->description ?? 'Appointment',
            'start' => [
                'dateTime' => $startTime->toRfc3339String(),
                'timeZone' => 'Asia/Kolkata',
            ],
            'end' => [
                'dateTime' => $endTime->toRfc3339String(),
                'timeZone' => 'Asia/Kolkata',
            ],
        ]);
        return $response->json();
    }

    public function refreshToken($token){
    $response = Http::asForm()->post('https://oauth2.googleapis.com/token',[
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'refresh_token' => $token->refresh_token,
            'grant_type' => 'refresh_token',    
        ]
    );

    $data = $response->json();

        if (!$response->successful() || !isset($data['access_token'])) {
            \Log::error('Google token refresh failed', [
                'status' => $response->status(),
                'error' => $data['error'] ?? 'Unknown error',
                'description' => $data['error_description'] ?? null,
            ]);

            return null;
        }


        $token->update([
        'access_token' => $data['access_token'],
        'expires_at' => now()->addSeconds($data['expires_in']),
    ]);

    return $data['access_token'];
}
    public function deleteEvent($appointment_id){
        $appointment = Appointment::findOrFail($appointment_id);

        

        $token = GoogleToken::first();
        if(now()>= $token->expires_at){
            $token->access_token = GoogleCalendarController::refreshToken($token);
                    }

        $response = Http::withToken($token->access_token)->delete('https://www.googleapis.com/calendar/v3/calendars/primary/events/'.$appointment->google_event_id);
        return $response->json();
    }

    public function disconnect()
    {
        GoogleToken::truncate();
        return redirect()->route('admin.dashboard')
            ->with('success', 'Google Calendar disconnected successfully!');
    }
}
