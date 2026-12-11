<?php

namespace App\Http\Controllers\Admins;

use App\Models\Folks;
use App\Models\BillType;
use App\Models\AreaSetting;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\NotFollowBillType;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AdminsBillTypeController extends Controller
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
        $data = BillType::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->orderBy('name');
        $cek_cash = BillType::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->searchLike('name', "kas")->first();
        if (request()->ajax()) {
            return DataTables::of($data)
                ->addColumn('price', function ($data) {
                    return "Rp. " . number_format($data->price);
                })
                ->addColumn('total_value', function ($data) {
                    return "Rp. " . number_format($data->total_value);
                })
                ->addColumn('total_bill', function ($data) {
                    return "Rp. " . number_format($data->total_bill);
                })
                ->addColumn('action', function ($data) {
                    $actionDetail = route('admins.bill-type.show', $data->id);
                    $actionEdit = route('admins.bill-type.edit', $data->id);
                    $actionDelete = route('admins.bill-type.destroy', $data->id);
                    return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                        // ' <a type="button" class="btn btn-sm btn-secondary align-items-center" onclick="update(' . $data->id . ')" data-bs-toggle="tooltip" title="Update"><i class="fa fa-pencil-alt"></i></a>' .
                        view('components.action.detail', ['action' => $actionDetail]) .
                        view('components.action.edit', ['action' => $actionEdit]) .
                        view('components.action.method_delete', ['action' => $actionDelete, 'id' => $data->id]) .
                        "</div>";
                })
                ->rawColumns(['price', 'action'])
                ->make(true);
        }
        return view('admins.bill-type.index', compact('rt', 'cek_cash'));
    }

    public function create()
    {
        $rt = $this->rt();
        $area_setting = AreaSetting::orderBy('rw')->orderBy('rt')->get();
        return view('admins.bill-type.create-edit', compact('rt', 'area_setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $billType = BillType::create([
            'area_setting_id' => $request->area_setting_id,
            'name' => ucwords($request->name),
            'price' => $request->price,
            'total_bill' => $request->total_bill
        ]);
        return redirect(route('admins.bill-type.show', $billType->id))->with('success', 'Data Jenis Tagihan Berhasil di Simpan');
    }

    public function show(BillType $billType)
    {
        $rt = $this->rt();
        $folk_registered = DB::table('not_follow_bill_types')->where('bill_type_id', $billType->id)->select('folk_id')->get()->pluck('folk_id')->toArray();
        $folks = Folks::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->whereNotIn('id', $folk_registered)->where('type', 'KEPALA_KELUARGA')->orderBy('house_number')->get();
        return view('admins.bill-type.show', compact('rt', 'folks', 'billType'));
    }

    public function edit(BillType $billType)
    {
        $rt = $this->rt();
        $area_setting = AreaSetting::orderBy('rw')->orderBy('rt')->get();
        return view('admins.bill-type.create-edit', compact('rt', 'area_setting', 'billType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, BillType $billType)
    {
        $billType->update([
            // 'area_setting_id' => auth()->user()?->area_setting_id,
            'name' => ucwords($request->name),
            'price' => $request->price,
            'total_bill' => $request->total_bill
        ]);
        return redirect(route('admins.bill-type.show', $billType->id))->with('success', 'Data Jenis Tagihan Berhasil di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BillType $billType)
    {
        $billType->delete();
        return redirect(route('admins.bill-type.index'))->with('success', 'Data Jenis Tagihan Berhasil di Hapus');
    }

    public function notFollow(Request $request)
    {
        foreach ($request->folk_id as $folk) {
            NotFollowBillType::create([
                'bill_type_id' => $request->bill_type_id,
                'folk_id' => $folk
            ]);
        }
        return redirect(route('admins.bill-type.show', $request->bill_type_id))->with('success', 'Data Warga Yang Tidak Mengikuti Jenis Tagihan Ini Berhasil di Tambahkan');
    }

    public function destroyNotFollow(Request $request)
    {
        foreach ($request->not_follow_bill_id as $data) {
            if ($data) {
                NotFollowBillType::destroy($data);
            }
        }
        return redirect(route('admins.bill-type.show', $request->bill_type_id))->with('success', 'Data Warga Yang Tidak Mengikuti Jenis Tagihan Ini Berhasil di Hapus');
    }
}