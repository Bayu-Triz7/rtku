<?php

namespace App\Http\Controllers\Admins;

use App\Models\User;
use App\Models\Folks;
use App\Models\Report;
use App\Models\BillType;
use App\Models\AreaSetting;
use App\Models\Information;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;

class AdminsDashboardController extends Controller
{
    public function rt()
    {
        return AreaSetting::find(auth()->user()->area_setting_id)?->rt;
    }

    public function index()
    {
        $rt = $this->rt();

        $total_kas = AreaSetting::find(auth()->user()->area_setting_id ?? null)?->total_ledger;

        $kas = BillType::where('area_setting_id', auth()->user()->area_setting_id)->searchLike('name', "kas")->first()->id;
        $bill_type = BillType::where('area_setting_id', auth()->user()->area_setting_id ?? null)->orderByRaw("CASE WHEN id = {$kas} then 1 END")->get();

        $folks = Folks::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()?->area_setting_id);
        })->orderBy('house_number')->get();
        $folks_count = count($folks);
        $role = Role::whereNot('name', 'LIKE', '%Admin%')->get();
        $user_role = [];
        foreach ($role as $roles) {
            $user = User::when(auth()->user()->area_setting_id == true, function ($query) {
                $query->where('area_setting_id', auth()->user()->area_setting_id);
            })->role($roles->name)->get();
            if (count($user) > 0) {
                $user_role[] = [
                    'role' => $roles->name,
                    'user' => $user
                ];
            }
        }

        $information = Information::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()?->area_setting_id);
        })->latest()->take(5)->get();
        $report = Report::when(auth()->user()?->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->latest()->take(5)->get();

        if (request()->ajax()) {
            return DataTables::of($folks)
                ->addColumn('citizen_status', function ($folks) {
                    if ($folks->citizen_status == "Warga") {
                        return "<span class='badge bg-success text-white m-1'>Warga</span></div>";
                    } else {
                        return "<span class='badge bg-warning text-white m-1'>Non Warga</span></div>";
                    }
                })
                ->addColumn('classification', function ($folks) {
                    return $folks->translated_classification;
                })
                ->rawColumns(['citizen_status', 'classification'])
                ->make(true);
        }

        return view('admins.dashboard.dashboard', compact('rt', 'total_kas', 'kas', 'bill_type', 'folks', 'folks_count', 'user_role', 'information', 'report'));
    }
}
