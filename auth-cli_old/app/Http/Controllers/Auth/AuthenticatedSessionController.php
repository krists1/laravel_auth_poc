<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Laravel\Fortify\Features;
use Symfony\Component\HttpFoundation\Response;

class AuthenticatedSessionController extends Controller
{
    public function create(Request $request)//: Response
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
        //return Inertia::location('http://server.auth.test/oauth/authorize?'.$query);
    }
}
