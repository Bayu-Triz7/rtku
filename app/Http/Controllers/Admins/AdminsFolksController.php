<?php

namespace App\Http\Controllers\Admins;

use App\Models\Folks;
use App\Models\AreaSetting;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\FolksRequest;
use App\Http\Controllers\Controller;

class AdminsFolksController extends Controller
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
        $count_kepala_keluarga = Folks::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()?->area_setting_id);
        })->where('type', "KEPALA_KELUARGA")->count();
        $data = Folks::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()?->area_setting_id);
        })->orderBy('house_number')->get();
        $data_per_kk = $data->whereNotNull('kk')->whereNotNull('nik')->sortBy('house_number')->sortByDesc('type')->groupBy('kk')->all();
        if (request()->ajax()) {
            if (request()->data == "folks") {
                return DataTables::of($data)
                    ->addColumn('type', function ($data) {
                        return $data->getTranslatedTypeAttribute();
                    })
                    ->addColumn('gender', function ($data) {
                        return $data->getTranslatedGenderAttribute();
                    })
                    ->addColumn('citizen_status', function ($data) {
                        if ($data->citizen_status == "Warga") {
                            return "<span class='badge bg-success text-white m-1'>Warga</span></div>";
                        } else {
                            return "<span class='badge bg-warning text-white m-1'>Non Warga</span></div>";
                        }
                    })
                    ->addColumn('action', function ($data) {
                        $actionShow = route('admins.folks.show', $data->id);
                        $actionEdit = route('admins.folks.edit', $data->id);
                        $actionDelete = route('admins.folks.destroy', $data->id);
                        return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                            view('components.action.detail', ['action' => $actionShow]) .
                            view('components.action.edit', ['action' => $actionEdit]) .
                            view('components.action.method_delete', ['action' => $actionDelete, 'id' => $data->id]) .
                            "</div>";
                    })
                    ->rawColumns(['type', 'gender', 'citizen_status', 'action'])
                    ->make(true);
            } elseif (request()->data == "folks_per_kk") {
                return DataTables::of($data_per_kk)
                    ->addColumn('kk', function ($data_per_kk) {
                        $no_kk = $data_per_kk[0]->kk;
                        return $no_kk;
                    })
                    ->addColumn('nik', function ($data_per_kk) {
                        $nik = "";
                        foreach ($data_per_kk as $value) {
                            $nik = $nik . ("<li>" . $value->nik . "</li>");
                        }
                        return $nik;
                    })
                    ->addColumn('name', function ($data_per_kk) {
                        $name = "";
                        foreach ($data_per_kk as $value) {
                            $name = $name . ("<li>" . $value->name . "</li>");
                        }
                        return $name;
                    })
                    ->addColumn('type', function ($data_per_kk) {
                        $name = "";
                        foreach ($data_per_kk as $value) {
                            // $name = $name . ("<li>" . $value->translated_type . "</li>");
                            $name = $name . ("<tr><td class='py-0'><li>" . $value->translated_type . "</li></td>" . "<td class='text-right py-0'>" . $value->translated_gender . "</td></tr>");
                        }
                        // return $name;
                        return "<table class='table table-sm'>" . $name . "</table>";
                    })
                    ->addColumn('action', function ($data_per_kk) {
                        $no_kk = $data_per_kk[0]->kk;
                        $actionShow = route('admins.folks.folks_by_kk', $no_kk);
                        return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                            view('components.action.detail', ['action' => $actionShow]) .
                            "</div>";
                    })
                    ->rawColumns(['kk', 'nik', 'name', 'type', 'action'])
                    ->make(true);
            }

        }
        return view('admins.folks.index', compact('rt', 'count_kepala_keluarga'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rt = $this->rt();
        $area_setting = AreaSetting::orderBy('rw')->orderBy('rt')->get();
        return view('admins.folks.create-edit', compact('rt', 'area_setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(FolksRequest $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();
            $data['area_setting_id'] = $request->area_setting_id;
            $data['name'] = ucwords($request->name);
            $data['total_bill'] = $request->total_bill;
            if ($request->password) {
                $data['password'] = bcrypt($request->password);
            } else {
                $data['password'] = bcrypt(date('dmY', strtotime($request->date_birth)));
            }
            $folks = Folks::create($data);
            DB::commit();
            return redirect(route('admins.folks.show', $folks->id))->with('success', 'Data Warga Berhasil di Simpan');
        } catch (\Throwable $th) {
            return back()->with('warning', $th)->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Folks $folk)
    {
        $rt = $this->rt();
        return view('admins.folks.show', compact('rt', 'folk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Folks $folk)
    {
        $rt = $this->rt();
        $area_setting = AreaSetting::orderBy('rw')->orderBy('rt')->get();
        return view('admins.folks.create-edit', compact('rt', 'area_setting', 'folk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(FolksRequest $request, Folks $folk)
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();
            $data['name'] = ucwords($request->name);
            $data['total_bill'] = $request->total_bill;
            if ($request->password) {
                $data['password'] = bcrypt($request->password);
            }
            $folk->update($data);
            DB::commit();
            return redirect(route('admins.folks.show', $folk->id))->with('success', 'Data Warga Berhasil di Update');
        } catch (\Throwable $th) {
            return back()->with('warning', $th)->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Folks $folk)
    {
        $folk->delete();
        return redirect(route('admins.folks.index'))->with('success', 'Data Warga Berhasil di Hapus');
    }

    public function showByKK($no_kk)
    {
        $rt = $this->rt();
        $kk = $no_kk;
        $folks = Folks::where('kk', $no_kk)->orderBy('type', "DESC")->get();
        return view('admins.folks.show_by_kk', compact('rt', 'kk', 'folks'));
    }

    public function setPassword()
    {
        $folk = Folks::where('area_setting_id', auth()->user()->area_setting_id)->get();
        foreach ($folk as $folks) {
            $folks->update(['password' => bcrypt(date('dmY', strtotime($folks->date_birth)))]);
        }
        return redirect(route('folks.index'))->with('success', 'Set Password Berhasil');
    }
}