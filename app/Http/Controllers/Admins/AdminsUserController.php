<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Models\AreaSetting;
use App\Models\User;
use App\Models\MyVoucher;
use App\Models\MejaBooking;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Models\PerusahaanTenant;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use PhpParser\Node\Stmt\TryCatch;
use Spatie\Permission\Models\Role;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminsUserController extends Controller
{
    function __construct()
    {
        // $this->middleware('role:admin|checking');
        // $this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index', 'store']]);
        // $this->middleware('permission:role-create', ['only' => ['create', 'store']]);
        // $this->middleware('permission:role-edit', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:role-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $role_filter = Role::find($request->role);
        $user = User::when($role_filter, function ($query) use ($role_filter) {
            $query->role($role_filter);
        })
            ->when($request->search, function ($query) use ($request) {
                $query->where('name', 'LIKE', "%" . $request->search . "%");
                $query->orWhere('name', 'LIKE', "%" . strtoupper($request->search) . "%");
                $query->orWhere('name', 'LIKE', "%" . ucwords($request->search) . "%");
            })
            ->when(auth()->user()->area_setting_id == true, function ($query) {
                $query->where('area_setting_id', auth()->user()->area_setting_id);
            })
            ->orderBy('name')
            ->paginate(15)
            ->appends($request->all());
        $roles = Role::orderBy('name')->get();

        if ($request->ajax()) {
            $search = $request->search;
            $users = User::when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', "%" . $search . "%");
                $query->orWhere('name', 'LIKE', "%" . strtoupper($search) . "%");
                $query->orWhere('name', 'LIKE', "%" . ucwords($search) . "%");
            })
                ->take(10)
                ->get();
            return json_encode($users);
        }

        return view('admins.users.index', compact('user', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::when(auth()->user()->area_setting_id == true, function ($query) {
            $query->whereNot('name', "LIKE", "%Admin%");
        })->get();
        $area_setting = AreaSetting::when(auth()->user()->area_setting_id == true, function ($query) {
            $query->where('id', auth()->user()->area_setting_id);
        })->orderBy('rw')->orderBy('rt')->get();
        return view('admins.users.create-edit', compact('roles', 'area_setting'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm_password|min:8',
            'roles' => 'required',
            'area_setting_id' => 'nullable'
        ]);

        $input = $request->all();
        $input['name'] = ucwords($request->name);
        $input['password'] = Hash::make($input['password']);
        $user = User::create($input);
        $user->assignRole($request->roles);

        return redirect(route('admins.users.show', $user->id))->with('success', 'Data User Telah Dibuat');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::find($id);
        return view('admins.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::when(auth()->user()->area_setting_id == true, function ($query) {
            $query->whereNot('name', "LIKE", "%Admin%");
        })->get();
        $userRole = $user->roles->pluck('id', 'id')->all();
        $area_setting = AreaSetting::when(auth()->user()->area_setting_id == true, function ($query) {
            $query->where('id', auth()->user()->area_setting_id);
        })->orderBy('rw')->orderBy('rt')->get();

        return view('admins.users.create-edit', compact('user', 'roles', 'userRole', 'area_setting'));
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
        $user = User::find($id);

        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'roles' => 'required',
            'area_setting_id' => 'nullable'
        ]);

        $input = [
            'name' => ucwords($request->name),
            'email' => $request->email,
            'area_setting_id' => $request->area_setting_id,
        ];
        if ($request->password) {
            if (Hash::check($request->current_password, $user->password) == false) {
                return redirect()->back()->with('warning', 'Password Lama Tidak Sama dengan yang dimasukkan');
            }
            $this->validate($request, [
                'password' => 'same:confirm_password'
            ]);
            $input['password'] = Hash::make($request->password);
        }

        $user->update($input);
        if ($user->roles->pluck('name')->first() != $request->roles) {
            DB::table('model_has_roles')->where('model_id', $id)->delete();
            $user->assignRole($request->roles);
        }
        return redirect(route('admins.users.show', $id))->with('success', 'Data User Telah Diupdate');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            User::find($id)->delete();
            DB::commit();
            return redirect(route('admins.users.index'))->with('success', 'Data User Telah Dihapus');
        } catch (\Throwable $th) {
            return redirect(route('admins.users.index'))->with('success', "Data User Tidak Bisa Dihapus karena User Tersebut telah melakukan berbagai aktifitas pada aplikasi");
            //throw $th;
        }
    }

    public function userSearch(Request $request)
    {
        $search = strtolower($request->search);

        $users = User::select('id', 'name', 'email')
            ->where('name', 'like', '%' . $search . '%')
            ->orWhere('name', 'like', '%' . strtoupper($search) . '%')
            ->orWhere('email', 'like', '%' . $search . '%')
            ->orderBy('name')
            ->limit(5)
            ->get();

        $response = array();
        foreach ($users as $user) {
            $response[] = array(
                "id" => $user->name,
                "text" => $user->name . ', email = ' . $user->email
            );
        }
        return response()->json($response);
    }

    public function paginate($items, $perPage, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }
}