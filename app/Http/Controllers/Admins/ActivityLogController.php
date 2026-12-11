<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index()
    {
        $user = User::where('area_setting_id', auth()->user()->area_setting_id)->pluck('id');
        $data = Activity::whereNotNull('causer_id')->whereIn('causer_id', $user)->latest()->get();
        if (request()->ajax()) {
            return DataTables::of($data)
                ->editColumn('created_at', function ($data) {
                    return date('d/m/y H:i', strtotime($data->created_at));
                })
                ->addColumn('role', function ($data) {
                    return json_encode(User::find($data->causer_id)->getRoleNames()) ?? '<i class="text-danger">user deleted</i>';
                })
                ->addColumn('email', function ($data) {
                    return User::findOrFail($data->causer_id)->email ?? '<i class="text-danger">user deleted</i>';
                })
                ->editColumn('description', function ($data) {
                    if ($data->event == 'updated' || $data->event == 'deleted') {
                        $description = $data->description .
                            ' <a type="button" onclick="see_previous_data(' . $data->id . ')" class="text-primary font-italic">See Previous Data</a>';
                    } else {
                        $description = $data->description;
                    }
                    return $description;
                })
                ->rawColumns(['description', 'role', 'email'])
                ->make(true);
        }
        return view('admins.activity-log.index');
    }

    public function previous_data($id)
    {
        $data = Activity::find($id)->properties;
        $data = json_decode($data);
        $list = '';
        foreach ($data->old as $key => $value) {
            if ($value) {
                $list .= "<tr>
                            <th width=100%>" . ucwords(str_replace("_", " ", $key)) . "</th>
                            <th>{$value}</th>
                        </tr>";
            }
        }
        return $list;
    }
}