<?php

namespace App\Http\Controllers\Admins;

use Illuminate\Http\Request;
use App\Models\ReportCategory;
use App\Http\Controllers\Controller;

class AdminsReportCategoryController extends Controller
{
    public function store(Request $request)
    {
        ReportCategory::create([
            'area_setting_id' => $request->area_setting_id,
            'name' => ucwords($request->name)
        ]);
        return redirect(route('admins.report.index'))->with('success', 'Kategori Laporan Berhasil di Simpan');
    }

    public function update(Request $request, ReportCategory $reportCategory)
    {
        $reportCategory->update(['name' => ucwords($request->name)]);
        return redirect(route('admins.report.index'))->with('success', 'Kategori Laporan Berhasil di Update');
    }

    public function destroy(ReportCategory $reportCategory)
    {
        $reportCategory->delete();
        return redirect(route('admins.report.index'))->with('success', 'Kategori Laporan Berhasil di Hapus');
    }
}