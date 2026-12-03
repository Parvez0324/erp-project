<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails {
        sendResetLinkEmail as traitSendResetLinkEmail;
    }

    /**
     * Send a reset link to the given user, catching mail transport failures cleanly.
     */
    public function sendResetLinkEmail(Request $request)
    {
        try {
            return $this->traitSendResetLinkEmail($request);
        } catch (\Throwable $e) {
            \Log::error('Password reset email failed: ' . $e->getMessage());
            $msg = 'Unable to send reset email right now. Please check mail settings or contact support.';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'message' => $msg,
                    'errors' => ['email' => [$msg]],
                ], 422);
            }
            return back()->withInput($request->only('email'))->withErrors(['email' => $msg]);
        }
    }

    /**
     * Get the response for a successful password reset link.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $response
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    protected function sendResetLinkResponse(Request $request, $response)
    {
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => trans($response)]);
        }
        return back()->with('status', trans($response));
    }

    /**
     * Get the response for a failed password reset link.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $response
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    protected function sendResetLinkFailedResponse(Request $request, $response)
    {
        if ($request->ajax() || $request->wantsJson()) {
            throw ValidationException::withMessages([
                'email' => [trans($response)],
            ]);
        }
        return back()->withInput($request->only('email'))->withErrors(['email' => trans($response)]);
    }
}
