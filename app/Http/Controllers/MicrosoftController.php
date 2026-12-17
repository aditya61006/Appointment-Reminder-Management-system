<?php

namespace App\Http\Controllers;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Admin;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class MicrosoftController extends Controller
{
    public function redirectToMicrosoft()
    {
        // get microsoft openid configuration
        $metadata = Http::get(config('services.microsoft.metadata_url'));

        if(!$metadata->successful()) {
            return redirect()->route('admin.login')
                ->with('error', 'Unable to connect to Microsoft.');
        }

        $config = $metadata->json();

        $params = [
            'client_id' => config('services.microsoft.client_id'),
            'response_type' => 'code',
            'redirect_uri' => config('services.microsoft.redirect'),
            'response_mode' => 'query',
            'scope' => 'openid profile email',
        ];

        $url = $config['authorization_endpoint']
            .'?'. http_build_query($params);

        return redirect()->away($url);
    }

    public function handleMicrosoftCallback(Request $request)
    {
      session()->forget('microsoft_oauth_state');


        $code = $request->query('code');
        $metadataResponse = Http::get(config('services.microsoft.metadata_url'));
        $metadata = $metadataResponse->json();
        $tokenResponse = Http::asForm()->post($metadata['token_endpoint'],
            [
                'client_id' => config('services.microsoft.client_id'),
                'client_secret' => config('services.microsoft.client_secret'),
                'code' => $code,
                'redirect_uri' => config('services.microsoft.redirect'),
                'grant_type' => 'authorization_code',
                'scope' => 'openid profile email',
            ]
        );

        $idToken = $tokenResponse->json('id_token');
        
        $jwksResponse = Http::get($metadata['jwks_uri']);

        if (!$jwksResponse->successful()) {
            return redirect()->route('admin.login')
                ->with('error', 'Unable to retrieve Microsoft signing keys.');
        }

        $jwks = $jwksResponse->json();

        $tokenParts = explode('.', $idToken);
        $payload = json_decode(base64_decode(strtr($tokenParts[1], '-_', '+/')),true);
        if (!$payload) {
            return redirect()->route('admin.login')
                ->with('error', 'Unable to decode Microsoft ID token.');
        }
        $header = json_decode(base64_decode(strtr($tokenParts[0], '-_', '+/')),true);

        $publicKey = null;

        foreach ($jwks['keys'] as $key) {
            if (isset($key['kid']) && $key['kid'] === $header['kid']) {
                $publicKey = $key;
                break;
            }
        }

        $certificate = "-----BEGIN CERTIFICATE-----\n"
            . chunk_split($publicKey['x5c'][0], 64, "\n")
            . "-----END CERTIFICATE-----\n";

        $opensslKey = openssl_pkey_get_public($certificate);
        $signature = base64_decode(strtr($tokenParts[2], '-_', '+/'));
        $signedData = $tokenParts[0] . '.' . $tokenParts[1];
        $verification = openssl_verify($signedData,$signature,$opensslKey,OPENSSL_ALGO_SHA256);
        if ($verification !== 1) {
            return redirect()->route('admin.login')
                ->with('error', 'Microsoft ID token signature verification failed.');
        }


    }
}






