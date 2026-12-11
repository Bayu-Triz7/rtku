<?php

namespace App\Http\Controllers\Api;

use App\Models\AreaSetting;
use App\Models\Information;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class InformationController extends Controller
{
    public function areaSetting()
    {
        return AreaSetting::find(auth()->user()->area_setting_id);
    }

    public function index()
    {
        $banner = Information::where('area_setting_id', $this->areaSetting()->id)->latest()->limit(3)->get();
        $information = Information::where('area_setting_id', $this->areaSetting()->id)->latest()->paginate(8);

        return $this->responseSuccess(null, ['banner' => $banner, 'information_list' => $information]);
    }
}
