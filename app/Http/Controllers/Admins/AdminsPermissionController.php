<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminsPermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    function __construct()
    {
        // $this->middleware('role:Admin');
        // $this->middleware('permission:role-list|role-create|role-edit|role-delete|semua-menu', ['only' => ['index', 'store']]);
        // $this->middleware('permission:role-create|semua-menu', ['only' => ['create', 'store']]);
        // $this->middleware('permission:role-edit|semua-menu', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:role-delete|semua-menu', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $permission = Permission::orderBy('name')->paginate(15);
        $permission->appends($request->all());
        return view('admins.permission.index', compact('permission'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admins.permission.create-edit');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $replace = str_replace(" ", "-", $request->name);
        Permission::create(['name' => strtolower($replace)]);
        return redirect(route('admins.permission.index'))->with('success', 'Data Permission Telah Ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $permission = Permission::findOrFail($id);
        return view('admins.permission.show', compact('permission'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $permission = Permission::findOrFail($id);
        return view('admins.permission.create-edit', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);
        $replace = str_replace(" ", "-", $request->name);
        $permission->name = strtolower($replace);
        $permission->save();
        return redirect(route('admins.permission.show', $id))->with('success', 'Data Permission Telah Diupdate');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $permission = Permission::findOrFail($id);
        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.permission_id", $id)->count('permission_id');
        if ($rolePermissions > 0) {
            return back()->with('warning', 'Data Role yang akan Dihapus Telah digunakan oleh data Role');
        }
        $permission->delete();
        return redirect(route('admins.permission.index'))->with('success', 'Data Permission Telah Dihapus');
    }
}