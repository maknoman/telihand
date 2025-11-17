<?php

namespace App\Http\Controllers\Api;

use App\Models\BrowserLoginToken;
use Common\Core\BaseController; // <- Use BeDrive BaseController
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BrowserLoginController extends BaseController
{
    /**
     * Generate a temporary browser login token
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $token = BrowserLoginToken::create([
            'user_id' => $user->id,
            'token' => Str::random(64),
            'expires_at' => now()->addMinutes(10), // short-lived
        ]);

        return $this->success([
            'token' => $token->token,
            'expires_at' => $token->expires_at,
        ]);
    }

    /**
     * Validate a browser login token
     */
    public function check(Request $request)
    {
        $token = BrowserLoginToken::where('token', $request->token)
            ->where('expires_at', '>', now())
            ->first();

        if (! $token) {
            return $this->error('Invalid or expired token.', [], 401);
        }

        return $this->success([
            'valid' => true,
            'user_id' => $token->user_id,
        ]);
    }
}
