<?php

namespace App\Http\Controllers\Api;

use App\Models\Folks;
use App\Models\AreaSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\FolksRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function areaSetting()
    {
        return AreaSetting::find(auth()->user()->area_setting_id);
    }

    public function index()
    {
        $profile = Folks::find(auth()->user()->id);
        return $this->responseSuccess('data profile', $profile);
    }

    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'type' => 'required',
            'gender' => 'required',
            'place_birth' => 'required',
            'date_birth' => 'required',
            'kk' => 'nullable',
            'nik' => 'nullable',
            'citizen_status' => 'required',
            'house_number' => 'required',
            'phone' => 'nullable',
            'whatsapp' => 'nullable|unique:folks,whatsapp,' . $request->user()->id,
            'classification' => 'required'
        ], [
            'whatsapp.unique' => 'Nomor Whatsapp Telah digunakan !!',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 422,
                'success' => false,
                'data' => null,
                'message' => $validator->errors()->first()
            ]);
        }

        DB::beginTransaction();

        try {
            $profile = Folks::findOrFail($request->user()->id);
            $data = $request->all();
            $data['name'] = ucwords($request->name);
            $profile->update($data);
            DB::commit();

            return $this->responseSuccess('Data Update Profile Berhasil', $profile);
        } catch (\Throwable $th) {
            return $this->responseError('th');
        }
    }

    public function familyList()
    {
        $profile = Folks::find(auth()->user()->id);
        $familyList = Folks::where('kk', $profile->kk)->orderBy('type', 'DESC')->get();

        return $this->responseSuccess('data keluarga', $familyList);
    }

    public function familyDetail($id)
    {
        return $this->responseSuccess('data Keluarga Detail', Folks::findOrFail($id));
    }

    public function updateFamily(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'type' => 'required',
            'gender' => 'required',
            'place_birth' => 'required',
            'date_birth' => 'required',
            'kk' => 'nullable',
            'nik' => 'nullable',
            'citizen_status' => 'required',
            'house_number' => 'required',
            'phone' => 'nullable',
            'whatsapp' => 'nullable|unique:folks,whatsapp,' . $id,
            'classification' => 'required'
        ], [
            'whatsapp.unique' => 'Nomor Whatsapp Telah digunakan !!',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 422,
                'success' => false,
                'data' => null,
                'message' => $validator->errors()->first()
            ]);
        }

        DB::beginTransaction();

        try {
            $profile = Folks::findOrFail($id);
            $data = $request->all();
            $data['name'] = ucwords($request->name);
            $profile->update($data);
            DB::commit();

            return $this->responseSuccess('Data Update Family Berhasil', $profile);
        } catch (\Throwable $th) {
            return $this->responseError('th');
        }
    }

    public function changeAvatar(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'avatar' => 'image',
        ], [
            'avatar.image' => 'Format diperbolehkan .jpeg, .jpg, .png',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'code' => 422,
                'success' => false,
                'data' => null,
                'message' => $validator->errors()->first()
            ]);
        }

        $folks = Folks::findOrFail($id);
        if ($request->file('avatar')) {
            $data['avatar'] = 'storage/' . $request->file('avatar')->store('images/folks', 'public');
            if ($folks->avatar) {
                file_exists($folks->avatar) ? unlink($folks->avatar) : null;
            }
        }
        $folks->update($data);
        return $this->responseSuccess('Avatar Has Change', $folks);
    }

    public function changePassword(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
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

        $user = Folks::findOrFail($id);

        if ($user->password) {
            if (Hash::check($request->old_password, $user->password)) {
                $data['password'] = bcrypt($request->password);
                $user->update($data);

                return $this->responseSuccess('Password Has Change', $user);
            } else {
                return response()->json([
                    'code' => 422,
                    'success' => false,
                    'data' => null,
                    'message' => "Password Lama yang Anda Masukkkan Belum Sesuai"
                ]);
            }
        } else {
            $data['password'] = bcrypt($request->password);
            $user->update($data);

            return $this->responseSuccess('Password Has Change', $user);
        }
    }
}
