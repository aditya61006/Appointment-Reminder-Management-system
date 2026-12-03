<?php

namespace App\Http\Controllers;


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
        $url = 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query($params);  
        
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

        $tokens = $response->json();

        return response()->json($tokens);
    }
}
