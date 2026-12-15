<?php

namespace App\Http\Controllers\Admin;

use App\Actions\AttemptToAuthenticate;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use App\Responses\Admin\LoginResponse;
use App\Responses\Admin\LogoutResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Pipeline;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Actions\PrepareAuthenticatedSession;

class LoginController extends Controller
{
    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(LoginRequest $request)
    {
        $result = app(Pipeline::class)
            ->send($request)
            ->through([
                AttemptToAuthenticate::class,
                PrepareAuthenticatedSession::class,
            ])
            ->then(function ($request) {
                return app(LoginResponse::class);
            });

        return $result;
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return app(LogoutResponse::class);
    }
}
