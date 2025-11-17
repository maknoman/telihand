<?php

namespace Common\Auth\Fortify;

use Common\Core\Bootstrap\BootstrapData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;

class LogoutResponse implements LogoutResponseContract
{
    public function toResponse($request): JsonResponse|RedirectResponse
    {
        session()->forget('impersonator_id');

        if ($request->wantsJson()) {
            $data = app(BootstrapData::class)
                ->init()
                ->getEncoded();

            return response()->json([
                'bootstrapData' => $data,
                'status' => 'success',
            ]);
        }

        return redirect()->route('landing.home');
    }
}
