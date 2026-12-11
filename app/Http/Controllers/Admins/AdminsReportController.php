<?php

namespace App\Http\Controllers\Admins;

use App\Models\Report;
use App\Models\AreaSetting;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ReportCategory;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class AdminsReportController extends Controller
{
    public function rt()
    {
        return AreaSetting::find(auth()->user()->area_setting_id)?->rt;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rt = $this->rt();
        $area_setting = AreaSetting::orderBy('rw')->orderBy('rt')->get();
        $report_category = ReportCategory::when(auth()->user()?->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->orderBy('name')->get();
        $report = Report::when(auth()->user()?->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->latest()->get();
        if (request()->ajax()) {
            if (request()->data == "category") {
                return DataTables::of($report_category)
                    ->addColumn('action', function ($report_category) {
                        $actionDelete = route('admins.report-category.destroy', $report_category->id);
                        return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                            ' <a type="button" class="btn btn-sm btn-secondary align-items-center" data-bs-toggle="modal" data-bs-target="#kt_update-' . $report_category->id . '"><i class="fa fa-pencil-alt"></i></a>' .
                            view('components.action.method_delete', ['action' => $actionDelete, 'id' => $report_category->id]) .
                            "</div>
                            <div class='modal fade' tabindex='-1' id='kt_update-{$report_category->id}'>
                                <div class='modal-dialog'>
                                    <div class='modal-content'>
                                        <form action='" . route('admins.report-category.update', $report_category->id) . "' method='POST' enctype='multipart/form-data'>
                                            <input type='hidden' name='_token' value='" . csrf_token() . "' autocomplete='off'>
                                            <input type='hidden' name='_method' value='PUT'>
                                            <div class='modal-header'>
                                                <h3 class='modal-title'>Tambahkan Kategori Laporan</h3>
                                            </div>
                                            
                                            <div class='modal-body'>
                                                <div class='fv-row mb-6'>
                                                    <label class='fs-6 fw-bold form-label' for='name'>
                                                        <span class='required'>Nama Kategori</span>
                                                        <i class='fas fa-exclamation-circle ms-1 fs-7' data-bs-toggle='tooltip' title='Masukkan Nama Kategori'></i>
                                                    </label>
                                                    <input type='text' class='form-control form-control-solid' id='name' placeholder='Masukkan Nama Kategori' name='name' value='$report_category->name' required />
                                                </div>
                                            </div>
                                            
                                            <div class='modal-footer'>
                                                <button type='button' class='btn btn-light' data-bs-dismiss='modal'>Close</button>
                                                <button type='submit' class='btn btn-primary'>Save changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>";
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            } elseif (request()->data == "report") {
                return DataTables::of($report)
                    ->addColumn('image', function ($report) {
                        $image = $report->image ? asset($report->image) : asset('assets/media/images/default-pict.jpg');
                        return "<img src='" . $image . "' width='100px' height='100px' />";
                    })
                    ->addColumn('report_category_id', function ($report) {
                        return $report->reportCategory?->name;
                    })
                    ->addColumn('report', function ($report) {
                        return Str::limit($report->report, 100, '...');
                    })
                    ->addColumn('created_at', function ($report) {
                        return date('l, d F Y H:i', strtotime($report->created_at));
                    })
                    ->addColumn('action', function ($report) {
                        $actionShow = route('admins.report.show', $report->id);
                        $actionDelete = route('admins.report.destroy', $report->id);
                        return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                            view('components.action.detail', ['action' => $actionShow]) .
                            // view('components.action.method_delete', ['action' => $actionDelete, 'id' => $report->id]) .
                            "</div>";
                    })
                    ->rawColumns(['image', 'report_category_id', 'report', 'created_at', 'action'])
                    ->make(true);
            }
        }
        return view('admins.report.index', compact('rt', 'area_setting'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        $rt = $this->rt();
        return view('admins.report.show', compact('report', 'rt'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        if ($report->image) {
            file_exists($report->image) ? unlink($report->image) : null;
        }
        $report->delete();
        return redirect(route('admins.report.index'))->with('success', 'Data Laporan Berhasil di Hapus');
    }
}