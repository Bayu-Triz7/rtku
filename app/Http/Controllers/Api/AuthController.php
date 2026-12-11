<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Folks;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Kreait\Laravel\Firebase\Facades\Firebase;

class AuthController extends Controller
{
    public function loginWithPhonePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'whatsapp' => 'required',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'code' => 422,
                'success' => false,
                'data' => null,
                'message' => $validator->errors()->first()
            ]);
        }

        // login with password
        $user = Folks::where('whatsapp', $request->whatsapp)->first();
        if (! $user) {
            return $this->responseError('Whatsapp yang anda masukkan belum terdaftar', null);
        }

        if (Hash::check($request->password, $user->password)) {
            return $this->responseSuccess(
                'Login successfully',
                [
                    'user' => $user,
                    'token' => $user->createToken('RT-ku')->accessToken
                ]
            );
        } else {
            return response()->json([
                'code' => 422,
                'success' => false,
                'data' => null,
                'message' => "No. Telepon dan Password yang Anda Masukkkan Belum Sesuai"
            ]);
        }
    }

    public function loginWithEmail(Request $request)
    {
        $user_email = User::whereEmail($request->email)->first();
        if (! $user_email) {
            return $this->responseError('Email yang anda masukkan belum terdaftar', null);
        }

        return $this->responseSuccess(
            'Login successfully',
            [
                'user' => $user_email,
                'token' => $user_email->createToken('RT-ku')->accessToken,
                'role' => User::find($user_email->id)->roles->pluck('name')->first()
            ]
        );
    }

    public function loginWithPhone(Request $request)
    {
        $user_phone = Folks::where('whatsapp', $request->whatsapp)->first();
        if (! $user_phone) {
            return $this->responseError('Whatsapp yang anda masukkan belum terdaftar', null);
        }
        // $random = bcrypt(Str::random(6));

        // $user_phone->update([
        //     'token' => $random,
        //     'exp_token' => date('H:i:s', strtotime('+3min'))
        // ]);

        return $this->responseSuccess(
            'Login successfully',
            [
                'user' => $user_phone,
                'token' => $user_phone->createToken('RT-ku')->accessToken
            ]
        );
    }

    public function logout(Request $request)
    {
        $token = $request->user()->token();
        $token->revoke();

        return $this->responseSuccess('User Logged Out.');
    }

    public function updateFcmToken($fcm_token, $user_id)
    {
        if ($fcm_token) {
            User::find($user_id)->update(['fcm_token' => $fcm_token]);
        }
    }
}
