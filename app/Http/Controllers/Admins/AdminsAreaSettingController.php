<?php

namespace App\Http\Controllers\Admins;

use App\Http\Requests\AreaSettingRequest;
use App\Models\AreaSetting;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class AdminsAreaSettingController extends Controller
{
    function __construct()
    {
        $this->middleware('role:Super Admin');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = AreaSetting::orderBy('id', 'desc')->get();
        // ini untuk menampilkan data yang sudah dihapus
        // $data = AreaSetting::onlyTrashed()->get();
        if (request()->ajax()) {
            return DataTables::of($data)
                ->addColumn('rt_rw', function ($data) {
                    return $data->rt . " / " . $data->rw;
                })
                ->addColumn('district_id', function ($data) {
                    $district_id = collect(json_decode(file_get_contents(public_path() . "/data_smg/semarang_kec.json"), true))->where('id', $data->district_id);
                    foreach ($district_id as $dis) {
                        $district_id = $dis['name'];
                    }
                    return $district_id;
                })
                ->addColumn('village_id', function ($data) {
                    $village_id = collect(json_decode(file_get_contents(public_path() . "/data_smg/semarang_kel.json"), true))->where('id', $data->village_id);
                    foreach ($village_id as $vill) {
                        $village_id = $vill['name'];
                    }
                    return $village_id;
                    ;
                })
                ->addColumn('status', function ($data) {
                    if ($data->status == true) {
                        return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                            "<span class='badge bg-success text-white m-1'>Aktif</span>" . "</div>";
                    } else {
                        return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                            "<span class='badge bg-warning text-white m-1'>Non-Aktif</span>" . "</div>";
                    }
                })
                ->addColumn('action', function ($data) {
                    $actionShow = route('admins.area-setting.show', $data->id);
                    $actionEdit = route('admins.area-setting.edit', $data->id);
                    $actionDelete = route('admins.area-setting.destroy', $data->id);
                    return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                        view('components.action.detail', ['action' => $actionShow]) .
                        view('components.action.edit', ['action' => $actionEdit]) .
                        view('components.action.method_delete', ['action' => $actionDelete, 'id' => $data->id]) .
                        "</div>";
                })
                ->rawColumns(['rt_rw', 'district_id', 'village_id', 'status', 'action'])
                ->make(true);
        }
        return view('admins.area-setting.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $district_id = public_path() . "/data_smg/semarang_kec.json";
        $district = collect(json_decode(file_get_contents($district_id), true))->sortBy('name');
        $village_id = public_path() . "/data_smg/semarang_kel.json";
        $village = collect(json_decode(file_get_contents($village_id), true))->sortBy('name');
        return view('admins.area-setting.create-edit', compact('district', 'village'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AreaSettingRequest $request)
    {
        $data = $request->validated();
        $area = AreaSetting::create($data);
        return redirect(route('admins.area-setting.show', $area->id))->with('success', 'Data Area Setting Berhasil di Simpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(AreaSetting $areaSetting)
    {
        $district_id = collect(json_decode(file_get_contents(public_path() . "/data_smg/semarang_kec.json"), true))->where('id', $areaSetting->district_id);
        $village_id = collect(json_decode(file_get_contents(public_path() . "/data_smg/semarang_kel.json"), true))->where('id', $areaSetting->village_id);
        foreach ($district_id as $dis) {
            $areaSetting['district_id'] = $dis['name'];
        }
        foreach ($village_id as $vill) {
            $areaSetting['village_id'] = $vill['name'];
        }
        return view('admins.area-setting.show', compact('areaSetting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AreaSetting $areaSetting)
    {
        $district_id = public_path() . "/data_smg/semarang_kec.json";
        $district = collect(json_decode(file_get_contents($district_id), true))->sortBy('name');
        $village_id = public_path() . "/data_smg/semarang_kel.json";
        $village = collect(json_decode(file_get_contents($village_id), true))->sortBy('name');
        return view('admins.area-setting.create-edit', compact('district', 'village', 'areaSetting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AreaSettingRequest $request, AreaSetting $areaSetting)
    {
        $data = $request->validated();
        $areaSetting->update($data);
        return redirect(route('admins.area-setting.show', $areaSetting->id))->with('success', 'Data Area Setting Berhasil di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AreaSetting $areaSetting)
    {
        $areaSetting->delete();
        return redirect(route('admins.area-setting.index'))->with('success', 'Data Area Setting Berhasil di Hapus');
    }

    public function restore($id)
    {
        // ini mengembalikan semua data yang telah dihapus
        // AreaSetting::onlyTrashed()->restore();
        AreaSetting::onlyTrashed()->where('id', $id)->restore();
        return redirect(route('admins.area-setting.index'))->with('success', 'Data Area Setting Berhasil di Pulihkan');
    }

    public function deleteRestoreData($id)
    {
        // ini mengembalikan semua data yang telah dihapus
        // AreaSetting::onlyTrashed()->forceDelete();
        AreaSetting::onlyTrashed()->where('id', $id)->forceDelete();
        return redirect(route('admins.area-setting.index'))->with('success', 'Data Area Setting Berhasil di Hapus ');
    }
}