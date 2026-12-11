<?php

namespace App\Http\Controllers\Admins;

use App\Models\Cash;
use App\Models\BillType;
use App\Models\AreaSetting;
use App\Models\CloseBook;
use App\Models\PettyCashList;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Requests\CashRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AdminsCashController extends Controller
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
        $total_kas = AreaSetting::find(auth()->user()->area_setting_id ?? null)?->total_ledger;
        $kas = BillType::where('area_setting_id', auth()->user()->area_setting_id)->searchLike('name', "kas")->first()->id;

        $bill_type = BillType::where('area_setting_id', auth()->user()->area_setting_id ?? null)->orderByRaw("CASE WHEN id = {$kas} then 1 END")->get();
        $data_in = Cash::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->where('type', "IN")->where('status_close_book', false)->latest()->get();
        $data_out = Cash::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->where('type', "OUT")->where('status_close_book', false)->latest()->get();
        if (request()->ajax()) {
            if (request()->data == "IN") {
                return DataTables::of($data_in)
                    ->addColumn('description', function ($data_in) {
                        return Str::limit($data_in->description, 50, '...');
                    })
                    ->addColumn('type_cash', function ($data_in) {
                        if ($data_in->type_cash == "KAS") {
                            return $data_in->getTranslatedtypeAttribute() . "<br>" . $data_in->getTranslatedTypeCashAttribute();
                        } else {
                            return $data_in->getTranslatedtypeAttribute() . "<br>" . $data_in->getTranslatedTypeCashAttribute() . " " . $data_in->billType?->name;
                        }
                    })
                    ->addColumn('value', function ($data_in) {
                        if ($data_in->type == "IN") {
                            return "<span class='badge bg-success text-white m-1'>+ Rp. " . number_format($data_in->value) . "</span></div>";
                        } else {
                            return "<span class='badge bg-danger text-white m-1'>- Rp. " . number_format($data_in->value) . "</span></div>";
                        }
                    })
                    ->addColumn('created_at', function ($data_in) {
                        return date('d F Y', strtotime($data_in->created_at));
                    })
                    ->addColumn('action', function ($data_in) {
                        $actionDetail = route('admins.cash.show', $data_in->id);
                        // $actionEdit = route('admins.cash.edit', $data_in->id);
                        $actionDelete = route('admins.cash.destroy', $data_in->id);
                        return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                            view('components.action.detail', ['action' => $actionDetail]) .
                            // view('components.action.edit', ['action' => $actionEdit]) .
                            view('components.action.method_delete', ['action' => $actionDelete, 'id' => $data_in->id]) .
                            "</div>";
                    })
                    ->rawColumns(['description', 'type_cash', 'value', 'created_at', 'action'])
                    ->make(true);
            } elseif (request()->data == "OUT") {
                return DataTables::of($data_out)
                    ->addColumn('description', function ($data_out) {
                        return Str::limit($data_out->description, 50, '...');
                    })
                    ->addColumn('type_cash', function ($data_out) {
                        if ($data_out->type_cash == "KAS") {
                            return $data_out->getTranslatedtypeAttribute() . "<br>" . $data_out->getTranslatedTypeCashAttribute();
                        } else {
                            return $data_out->getTranslatedtypeAttribute() . "<br>" . $data_out->getTranslatedTypeCashAttribute() . " " . $data_out->billType?->name;
                        }
                    })
                    ->addColumn('value', function ($data_out) {
                        if ($data_out->type == "IN") {
                            return "<span class='badge bg-success text-white m-1'>+ Rp. " . number_format($data_out->value) . "</span></div>";
                        } else {
                            return "<span class='badge bg-danger text-white m-1'>- Rp. " . number_format($data_out->value) . "</span></div>";
                        }
                    })
                    ->addColumn('created_at', function ($data_out) {
                        return date('d F Y', strtotime($data_out->created_at));
                    })
                    ->addColumn('action', function ($data_out) {
                        $actionDetail = route('admins.cash.show', $data_out->id);
                        // $actionEdit = route('admins.cash.edit', $data_out->id);
                        $actionDelete = route('admins.cash.destroy', $data_out->id);
                        return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                            view('components.action.detail', ['action' => $actionDetail]) .
                            // view('components.action.edit', ['action' => $actionEdit]) .
                            view('components.action.method_delete', ['action' => $actionDelete, 'id' => $data_out->id]) .
                            "</div>";
                    })
                    ->rawColumns(['description', 'type_cash', 'value', 'created_at', 'action'])
                    ->make(true);
            }
        }
        return view('admins.cash.index', compact('rt', 'total_kas', 'kas', 'bill_type'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rt = $this->rt();
        $kas = BillType::where('area_setting_id', auth()->user()->area_setting_id)->searchLike('name', "kas")->first();
        $bill_type = BillType::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->whereNot('id', $kas->id)->orderBy('name')->get();
        $area_setting = AreaSetting::orderBy('rw')->orderBy('rt')->get();
        return view('admins.cash.create-edit', compact('rt', 'bill_type', 'area_setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CashRequest $request)
    {
        if ($request->type_cash == "KAS_KECIL" && in_array(null, $request->bill_type_id)) {
            return back()->with('warning', "Mohon Pilih Jenis Kas Kecil")->withInput();
        }
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['model_name'] = "Cashes";
            $cash = Cash::create($data);
            // query simpan data ke kas masing"
            $areaSetting = AreaSetting::find($request->area_setting_id);
            if ($data['type_cash'] == "KAS") {
                if ($data['type'] == "IN" && $areaSetting) {
                    // update ke kas
                    $kas = BillType::where('area_setting_id', auth()->user()->area_setting_id)->searchLike('name', "kas")->first();
                    $kas->update(['total_value' => $kas->total_value + $request->value]);
                    // update ke buku besar
                    $areaSetting->update(['total_ledger' => $areaSetting->total_ledger + $request->value]);
                } elseif ($data['type'] == "OUT" && $areaSetting) {
                    // update ke kas
                    $kas = BillType::where('area_setting_id', auth()->user()->area_setting_id)->searchLike('name', "kas")->first();
                    $kas->update(['total_value' => $kas->total_value - $request->value]);
                    // update ke buku besar
                    $areaSetting->update(['total_ledger' => $areaSetting->total_ledger - $request->value]);
                }
            } elseif ($data['type_cash'] == "KAS_KECIL") {
                foreach ($request->bill_type_id as $index => $bill) {
                    PettyCashList::create([
                        'cash_id' => $cash->id,
                        'bill_type_id' => $bill,
                        'value' => $request->value_petty_cash[$index]
                    ]);
                    if (isset($bill) && is_numeric($bill)) {
                        $bill_type = BillType::find($bill);
                        if ($data['type'] == "IN" && $bill_type) {
                            $bill_type->update(['total_value' => $bill_type->total_value + $request->value_petty_cash[$index]]);
                            $areaSetting->update(['total_ledger' => $areaSetting->total_ledger + $request->value_petty_cash[$index]]);
                        } elseif ($data['type'] == "OUT" && $bill_type) {
                            $bill_type->update(['total_value' => $bill_type->total_value - $request->value_petty_cash[$index]]);
                            $areaSetting->update(['total_ledger' => $areaSetting->total_ledger - $request->value_petty_cash[$index]]);
                        }
                    }

                    // update kas total
                    Cash::find($cash->id)->update(['value' => array_sum($request->value_petty_cash)]);
                }
            }
            DB::commit();
            return redirect(route('admins.cash.show', $cash->id))->with('success', "Data Kas Berhasil di Simpan");
        } catch (\Throwable $th) {
            //throw $th;
            return back()->with('warning', $th)->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cash $cash)
    {
        $rt = $this->rt();
        return view('admins.cash.show', compact('rt', 'cash'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cash $cash)
    {
        $rt = $this->rt();
        $bill_type = BillType::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->orderBy('name')->get();
        $area_setting = AreaSetting::orderBy('rw')->orderBy('rt')->get();
        return view('admins.cash.create-edit', compact('rt', 'bill_type', 'area_setting', 'cash'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CashRequest $request, Cash $cash)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cash $cash)
    {
        if ($cash->model_name == "Bill") {
            return back()->with('warning', 'Data Hanya Bisa Dihapus Melalui Tagihan Tersebut');
        }
        DB::beginTransaction();
        try {
            // query simpan data ke kas masing"
            $areaSetting = AreaSetting::find($cash->area_setting_id);
            if ($cash['type_cash'] == "KAS") {
                if ($cash['type'] == "IN" && $areaSetting) {
                    // update ke kas
                    $kas = BillType::where('area_setting_id', auth()->user()->area_setting_id)->searchLike('name', "kas")->first();
                    $kas->update(['total_value' => $kas->total_value - $cash->value]);
                    // update ke buku besar
                    $areaSetting->update(['total_ledger' => $areaSetting->total_ledger - $cash->value]);
                } elseif ($cash['type'] == "OUT" && $areaSetting) {
                    // update ke kas
                    $kas = BillType::where('area_setting_id', auth()->user()->area_setting_id)->searchLike('name', "kas")->first();
                    $kas->update(['total_value' => $kas->total_value + $cash->value]);
                    // update ke buku besar
                    $areaSetting->update(['total_ledger' => $areaSetting->total_ledger + $cash->value]);
                }
            } elseif ($cash['type_cash'] == "KAS_KECIL") {
                foreach ($cash->pettyCashList as $petty_cash) {
                    if (isset($petty_cash)) {
                        $bill_type = BillType::find($petty_cash['bill_type_id']);
                        if ($cash['type'] == "IN" && $bill_type) {
                            $bill_type->update(['total_value' => $bill_type->total_value - $petty_cash->value]);
                            $areaSetting->update(['total_ledger' => $areaSetting->total_ledger - $petty_cash->value]);
                        } elseif ($cash['type'] == "OUT" && $bill_type) {
                            $bill_type->update(['total_value' => $bill_type->total_value + $petty_cash->value]);
                            $areaSetting->update(['total_ledger' => $areaSetting->total_ledger + $petty_cash->value]);
                        }
                    }
                    PettyCashList::destroy($petty_cash->id);
                }
            }
            $cash->delete();

            DB::commit();
            return redirect(route('admins.cash.index'))->with('success', "Data Kas Berhasil di Hapus");
        } catch (\Throwable $th) {
            //throw $th;
            return back()->with('warning', $th)->withInput();
        }
    }

    public function billType($id)
    {
        $bill_types = BillType::where('area_setting_id', $id)->get();
        foreach ($bill_types as $bill_type) {
            echo "<option value='$bill_type->id'>$bill_type->name , Total Kas : " . number_format($bill_type->total_value) . "</option>";
        }
    }

    public function closeBook()
    {
        DB::beginTransaction();
        try {
            $get_cash_list = Cash::where('area_setting_id', auth()->user()->area_setting_id ?? null)->where('status_close_book', false)->latest()->get();
            if (count($get_cash_list) > 0) {
                $cash_list = [];
                foreach ($get_cash_list as $data_cash) {
                    $data_cash->update(['status_close_book' => true]);
                    $cash_list[] = $data_cash->id;
                }

                $last_close_book = CloseBook::where('area_setting_id', auth()->user()->area_setting_id ?? null)->latest()->first();
                $old_saldo_akhir = $last_close_book->saldo_akhir ?? 0;
                $cash_in = Cash::where('area_setting_id', auth()->user()->area_setting_id ?? null)->whereIn('id', $cash_list)->where('type', "IN")->sum('value');
                $cash_out = Cash::where('area_setting_id', auth()->user()->area_setting_id ?? null)->whereIn('id', $cash_list)->where('type', "OUT")->sum('value');
                $saldo_akhir = ($old_saldo_akhir + $cash_in) - $cash_out;
                CloseBook::create([
                    'area_setting_id' => $get_cash_list[0]->area_setting_id,
                    'created_by' => auth()->user()->id,
                    'month_year' => date('F Y', strtotime($get_cash_list[0]->created_at)),
                    'list_kas_id' => json_encode($cash_list),
                    'saldo_awal' => $old_saldo_akhir,
                    'saldo_akhir' => $saldo_akhir
                ]);
            } else {
                return back()->with('warning', "Data Kas Kosong");
            }

            DB::commit();
            return redirect(route('admins.cash.index'))->with('success', "BUKU BESAR Berhasil di tutup");
        } catch (\Throwable $th) {
            return back()->with('warning', $th)->withInput();
        }
    }

    public function closeBookList()
    {
        $rt = $this->rt();
        $ledger = CloseBook::where('area_setting_id', auth()->user()->area_setting_id ?? null)->latest()->get();
        $datas = [];
        foreach ($ledger as $ledgers) {
            $data_in = Cash::where('area_setting_id', auth()->user()->area_setting_id ?? null)->whereIn('id', json_decode($ledgers->list_kas_id))->orderBy('created_at')->where('type', "IN")->get();
            $data_out = Cash::where('area_setting_id', auth()->user()->area_setting_id ?? null)->whereIn('id', json_decode($ledgers->list_kas_id))->orderBy('created_at')->where('type', "OUT")->get();
            $datas[] = [
                'month' => $ledgers->month_year,
                'value_in' => $data_in,
                'value_out' => $data_out,
                'cash_in' => $data_in->sum('value'),
                'cash_out' => $data_out->sum('value'),
                'saldo_awal' => $ledgers->saldo_awal,
                'saldo_akhir' => $ledgers->saldo_akhir
                // 'cash_remaining' => $data_in->sum('value') - $data_out->sum('value'),
            ];
        }
        return view('admins.cash.close-book.index', compact('rt', 'datas'));
    }
}