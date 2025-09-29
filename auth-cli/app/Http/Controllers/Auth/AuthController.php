<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request) : \Illuminate\Http\RedirectResponse
    {
        $request->session()->put('state', $state = Str::random(40));
        $request->session()->put('code_verifier', $codeVerifier = Str::random(128));

        $codeChallenge = strtr(rtrim(base64_encode(
            hash('sha256', $codeVerifier, true)
        ), '='), '+/', '-_');

        $query = http_build_query([
            'client_id' => '01995cac-06dc-714b-8d62-e1b368ddc20c',
            'redirect_uri' => 'http://cli.auth.test/auth/callback',
            'response_type' => 'code',
            'scope' => '',
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
            'prompt' => 'consent', // "none", "consent", or "login"
        ]);

        return redirect()->away('http://server.auth.test/oauth/authorize?'.$query);
    }

    public function authCallback(Request $request)
    {
        $state = $request->session()->pull('state');
        $codeVerifier = $request->session()->pull('code_verifier');

        if(!(strlen($state) > 0 && $state === $request->state)) {
            return 'bad state';
        }

        $response = \Illuminate\Support\Facades\Http::asForm()->post('http://laravel.auth/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => '01995cac-06dc-714b-8d62-e1b368ddc20c',
            'redirect_uri' => 'http://cli.auth.test/auth/callback',
            'code_verifier' => $codeVerifier,
            'code' => $request->code,
        ]);

        session()->put('bearer_token', $response->json()['access_token']);

        return redirect('/');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function userinfo()
    {
        dd(
            Http::withToken(session('bearer_token'))
            ->get('http://laravel.auth/api/user')
            ->json()
        );
    }
}
