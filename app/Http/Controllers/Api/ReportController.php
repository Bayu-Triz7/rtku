<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ReportRequest;
use App\Models\Report;
use App\Models\AreaSetting;
use Illuminate\Http\Request;
use App\Models\ReportCategory;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function areaSetting()
    {
        return AreaSetting::find(auth()->user()->area_setting_id);
    }

    public function index()
    {
        return $this->responseSuccess('data kategori laporan', ReportCategory::where('area_setting_id', $this->areaSetting()->id)->orderBy('name')->get());
    }

    public function store(ReportRequest $request)
    {
        DB::beginTransaction();

        try {
            $request->validated();
            $data = [
                'area_setting_id' => $this->areaSetting()->id,
                'folk_id' => auth()->user()->id,
                'report_category_id' => $request->report_category_id,
                'name' => ucwords($request->name),
                'report' => ucfirst($request->report)
            ];
            if ($request->hasFile('image')) {
                $data['image'] = 'storage/' . $request->file('image')->store('images/report', 'public');
            }
            $report = Report::create($data);
            DB::commit();

            return $this->responseSuccess('Data Laporan Berhasil di Simpan', $report);
        } catch (\Throwable $th) {
            //throw $th;
            return $this->responseError($th);
        }
    }
}
