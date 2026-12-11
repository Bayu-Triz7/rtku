<?php

namespace App\Http\Controllers\Admins;

use App\Models\AreaSetting;
use App\Models\Information;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\InformationRequest;

class AdminsInformationController extends Controller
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
        $data = Information::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()?->area_setting_id);
        })->latest()->get();
        if (request()->ajax()) {
            return DataTables::of($data)
                ->addColumn('thumb', function ($data) {
                    $image = $data->thumb ? asset($data->thumb) : asset('assets/media/images/default-pict.jpg');
                    return "<img src='" . $image . "' width='100px' height='100px' />";
                })
                ->addColumn('description', function ($data) {
                    return Str::limit($data->description, 100, '...');
                })
                ->addColumn('created_by', function ($data) {
                    return $data->users?->name;
                })
                ->addColumn('created_at', function ($data) {
                    return date('l, d F Y H:i', strtotime($data->created_at));
                })
                ->addColumn('action', function ($data) {
                    $actionShow = route('admins.information.show', $data->id);
                    $actionEdit = route('admins.information.edit', $data->id);
                    $actionDelete = route('admins.information.destroy', $data->id);
                    return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                        view('components.action.detail', ['action' => $actionShow]) .
                        view('components.action.edit', ['action' => $actionEdit]) .
                        view('components.action.method_delete', ['action' => $actionDelete, 'id' => $data->id]) .
                        "</div>";
                })
                ->rawColumns(['thumb', 'description', 'created_by', 'created_at', 'action'])
                ->make(true);
        }
        return view('admins.information.index', compact('rt'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rt = $this->rt();
        $area_setting = AreaSetting::orderBy('rw')->orderBy('rt')->get();
        return view('admins.information.create-edit', compact('rt', 'area_setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InformationRequest $request)
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();
            $data['area_setting_id'] = $request->area_setting_id;
            $data['created_by'] = $request->created_by;
            $data['title'] = ucwords($request->title);
            if ($request->hasFile('thumb')) {
                $data['thumb'] = 'storage/' . $request->file('thumb')->store('images/information', 'public');
            }
            $informations = Information::create($data);
            DB::commit();
            return redirect(route('admins.information.show', $informations->id))->with('success', 'Informasi Berhasil di Simpan');
        } catch (\Throwable $th) {
            return back()->with('warning', $th)->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Information $information)
    {
        $rt = $this->rt();
        return view('admins.information.show', compact('rt', 'information'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Information $information)
    {
        $rt = $this->rt();
        $area_setting = AreaSetting::orderBy('rw')->orderBy('rt')->get();
        return view('admins.information.create-edit', compact('rt', 'area_setting', 'information'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InformationRequest $request, Information $information)
    {
        DB::beginTransaction();

        try {
            $data = $request->validated();
            $data['title'] = ucwords($request->title);
            if ($request->hasFile('thumb')) {
                $data['thumb'] = 'storage/' . $request->file('thumb')->store('images/information', 'public');
                if ($information->thumb) {
                    file_exists($information->thumb) ? unlink($information->thumb) : null;
                }
            }
            $information->update($data);
            DB::commit();
            return redirect(route('admins.information.show', $information->id))->with('success', 'Informasi Berhasil di Update');
        } catch (\Throwable $th) {
            return back()->with('warning', $th)->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Information $information)
    {
        if ($information->thumb) {
            file_exists($information->thumb) ? unlink($information->thumb) : null;
        }
        $information->delete();
        return redirect(route('admins.information.index'))->with('success', 'Informasi Berhasil di Hapus');
    }

    public function shareWhatsapp($id)
    {
        $information = Information::find($id);
        $rt = $information->AreaSetting?->rt;
        return view('admins.information.share.whatsapp', compact('rt', 'information'));
    }

    public function shareTelegram($id)
    {
        $information = Information::find($id);
        $rt = $information->AreaSetting?->rt;
        return view('admins.information.share.telegram', compact('rt', 'information'));
    }
}