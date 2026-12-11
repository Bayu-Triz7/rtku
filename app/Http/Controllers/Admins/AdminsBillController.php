<?php

namespace App\Http\Controllers\Admins;

use Carbon\Carbon;
use App\Models\Bill;
use App\Models\Cash;
use App\Models\Folks;
use App\Models\BillType;
use App\Models\FolkBill;
use App\Models\BillDetail;
use App\Models\AreaSetting;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\NotFollowBillType;
use App\Http\Requests\BillRequest;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AdminsBillController extends Controller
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
        $data = Bill::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->latest()->get();
        if (request()->ajax()) {
            return DataTables::of($data)
                ->addColumn('month_year', function ($data) {
                    return date('F Y', strtotime($data->month_year));
                })
                ->addColumn('total_bill', function ($data) {
                    return number_format($data->total_bill);
                })
                ->addColumn('created_by', function ($data) {
                    return $data->users?->name;
                })
                ->addColumn('created_at', function ($data) {
                    return date('d F Y', strtotime($data->created_at));
                })
                ->addColumn('status_close_bill', function ($data) {
                    if ($data->status_close_bill == true) {
                        return "<div class='justify-content-center'><span class='badge bg-danger text-white m-1'>Tagihan di Tutup</span></div>";
                    } elseif ($data->status_close_bill == false) {
                        return "<div class='justify-content-center'><span class='badge bg-warning text-white m-1'>Tagihan Tersedia</span></div>";
                    }
                })
                ->addColumn('total_unpaid', function ($data) {
                    return FolkBill::where('payment_status', "WAITING_FOR_PAYMENT")->count();
                })
                ->addColumn('action', function ($data) {
                    $actionDetail = route('admins.bill.show', $data->id);
                    $actionEdit = route('admins.bill.edit', $data->id);
                    $actionDelete = route('admins.bill.destroy', $data->id);
                    // $delete = $data->status_close_bill == false ? view('components.action.method_delete', ['action' => $actionDelete, 'id' => $data->id]) : "";
                    $delete = view('components.action.method_delete', ['action' => $actionDelete, 'id' => $data->id]);
                    return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                        view('components.action.detail', ['action' => $actionDetail]) .
                        view('components.action.edit', ['action' => $actionEdit]) .
                        $delete .
                        "</div>";
                })
                ->rawColumns(['month_year', 'total_bill', 'created_by', 'created_at', 'total_unpaid', 'status_close_bill', 'action'])
                ->make(true);
        }
        return view('admins.bill.index', compact('rt'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cek_cash = BillType::when(auth()->user()->area_setting_id, function ($query) {
            $query->where('area_setting_id', auth()->user()->area_setting_id);
        })->searchLike('name', "kas")->first();
        if (! $cek_cash) {
            return back()->with('warning', "Tagihan Kas Belum Ada, Segera Lakukan Pembuatan Tagihan Kas");
        }

        $folk = Bill::latest()->first();
        if ($folk && $folk->status_close_bill == false) {
            return back()->with('warning', 'Tagihan Lama Belum Ditutup, Silahkan Tutup Tagihan Lama Terlebih Dahulu !!');
        }
        $rt = $this->rt();
        $area_setting = AreaSetting::orderBy('rw')->orderBy('rt')->get();
        return view('admins.bill.create-edit', compact('rt', 'area_setting'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BillRequest $request)
    {
        $check_bill = Bill::where('month_year', $request->month_year)->first();
        if ($check_bill) {
            return back()->with('warning', "Data Bulan Tahun Tagihan Sama Dengan Data Sebelumnya Silahkan cek kembali");
        }

        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['name'] = ucwords($request->name);
            $bill = Bill::create($data);

            // auto create list bill type
            $BillTypeData = [];
            $billType = BillType::where('area_setting_id', $bill->area_setting_id)->orderBy('name')->get();
            if (count($billType) > 0) {
                foreach ($billType as $bill_types) {
                    $billDetail = [
                        'area_setting_id' => $bill->area_setting_id,
                        'bill_id' => $bill->id,
                        'bill_type_id' => $bill_types->id,
                        // 'default_price' => $bill_types->price,
                        'price' => $bill_types->price
                    ];
                    BillDetail::create($billDetail);
                    $BillTypeData[] = $billDetail;
                }

                // data warga
                $folks = Folks::where('area_setting_id', $bill->area_setting_id)->where('type', "KEPALA_KELUARGA")->get();
                if (count($folks) > 0) {
                    foreach ($folks as $folk) {
                        // tampilkan semua data bill type
                        $total_tagihan = 0;
                        foreach ($BillTypeData as $bill_type_data) {
                            $non_bill_type = NotFollowBillType::where('bill_type_id', $bill_type_data['bill_type_id'])->where('folk_id', $folk->id)->first();
                            if ($non_bill_type == false) {
                                $total_tagihan += $bill_type_data['price'];
                            }
                        }

                        // simpan ke tagihan ke warga
                        $folk_bill = FolkBill::create([
                            'area_setting_id' => $bill->area_setting_id,
                            'bill_id' => $bill->id,
                            'folk_id' => $folk->id,
                            'payment_status' => "WAITING_FOR_PAYMENT",
                            'payment_date' => null,
                            'total_bill' => $total_tagihan,
                            'old_bill' => $folk->total_bill
                        ]);

                        // simpan total tagihan ke data warga
                        $folk->update(['total_bill' => $folk->total_bill + $total_tagihan]);
                    }

                    // update total harga semua tagihan
                    $folk_paid_bill = FolkBill::where('bill_id', $bill->id)->sum('paid_bill');
                    Bill::find($bill->id)->update(['total_bill' => $folk_paid_bill]);
                } else {
                    return back()->with('warning', 'Data Warga dengan Type "KEPALA KELUARGA" Kosong, Silahkan Isi Terlebih Dahulu')->withInput();
                }
            } else {
                return back()->with('warning', 'Data Jenis Tagihan Kosong, Silahkan Isi Terlebih Dahulu')->withInput();
            }

            DB::commit();
            return redirect(route('admins.bill.show', $bill->id))->with('success', "Data Tagihan Berhasil di Simpan");
        } catch (\Throwable $th) {
            return back()->with('error', $th)->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $bill = Bill::with('folkBill')->find($id);
        $rt = $this->rt();
        $data_folk_bill = FolkBill::where('bill_id', $id)->where('payment_status', "WAITING_FOR_PAYMENT")->get();
        $folk_bill = $bill->folkBill->sortByDesc('payment_status');
        $deposit_funds = $bill->depositFunds->sortByDesc('id');
        $folk_total_bill = $folk_bill->sum('total_bill');
        if (request()->ajax()) {
            if (request()->data == "deposit_funds") {
                return DataTables::of($deposit_funds)
                    ->addColumn('name', function ($deposit_funds) {
                        return $deposit_funds->folks?->name;
                    })
                    ->addColumn('house_number', function ($deposit_funds) {
                        return $deposit_funds->folks?->house_number;
                    })
                    ->addColumn('value', function ($deposit_funds) {
                        return "Rp. " . number_format($deposit_funds->value);
                    })
                    ->addColumn('created_at', function ($deposit_funds) {
                        return date('d F Y H:i', strtotime($deposit_funds->created_at));
                    })
                    ->addColumn('description', function ($deposit_funds) {
                        return $deposit_funds->description;
                    })
                    ->addColumn('action', function ($deposit_funds) {
                        $actionDelete = route('admins.deposit_funds.destroy', $deposit_funds->id);
                        return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" .
                            view('components.action.method_delete', ['action' => $actionDelete, 'id' => "deposit-" . $deposit_funds->id]) .
                            "</div>";
                    })
                    ->rawColumns(['name', 'house_number', 'value', 'description', 'action'])
                    ->make(true);
            } elseif (request()->data == "folk_bill") {
                return DataTables::of($folk_bill)
                    ->addColumn('name', function ($folk_bill) {
                        return $folk_bill->folks?->name . "<br>No. " . $folk_bill->folks?->house_number;
                    })
                    ->addColumn('old_bill', function ($folk_bill) {
                        return "Rp. " . number_format($folk_bill->old_bill);
                    })
                    ->addColumn('total_bill', function ($folk_bill) {
                        return "Rp. " . number_format($folk_bill->total_bill);
                    })
                    ->addColumn('sub_total_bill', function ($folk_bill) {
                        return "Rp. " . number_format($folk_bill->old_bill + $folk_bill->total_bill);
                    })
                    ->addColumn('paid_bill', function ($folk_bill) {
                        return "Rp. " . number_format($folk_bill->paid_bill) . "<br><span class='badge bg-success text-white m-1'>" . ($folk_bill->payment_date ? date('d F Y H:i', strtotime($folk_bill->payment_date)) . "</span>" : null);
                    })
                    ->addColumn('payment_status', function ($folk_bill) {
                        if ($folk_bill->getTranslatedPaymentStatusAttribute() == "Menunggu Pembayaran") {
                            return "<span class='badge bg-warning text-white m-1'>Menunggu Pembayaran</span></div>";
                        } elseif ($folk_bill->getTranslatedPaymentStatusAttribute() == "Pembayaran Berhasil") {
                            $date = date('d F Y H:i', strtotime($folk_bill->payment_date));
                            return "<span class='badge bg-success text-white m-1'>Pembayaran Berhasil<br>{$date}</span></div>";
                        }
                    })
                    ->addColumn('bill_detail', function ($folk_bill) {
                        $non_bill_type = NotFollowBillType::with('folks')->where('folk_id', $folk_bill->folk_id)->get();
                        $non_bill_type_id = [];
                        foreach ($non_bill_type as $non_bill) {
                            $non_bill_type_id[] = $non_bill->billType?->id;
                        }
                        $bill_type = BillType::whereNotIn('id', $non_bill_type_id)->where('area_setting_id', $folk_bill->area_setting_id)->orderBy('name')->pluck('name')->toArray();
                        $bill_value = BillDetail::leftJoin('bill_types', 'bill_types.id', '=', 'bill_details.bill_type_id')->where('bill_id', $folk_bill->bill_id)->whereNotIn('bill_type_id', $non_bill_type_id)->where('bill_types.area_setting_id', $folk_bill->area_setting_id)->orderBy('name')->pluck('bill_details.price')->toArray();
                        $bill_detail = "";
                        $value = 0;
                        foreach ($bill_type as $index => $bill_types) {
                            $value += $bill_value[$index];
                            $bill_detail = $bill_detail . ("<tr><td class='py-0'><li>" . $bill_types . "</li></td><td class='py-0'>:</td>" . "<td class='text-right py-0'>" . "Rp. " . number_format($bill_value[$index]) . "</td></tr>");
                        }
                        return "<table class='table table-sm'>" . $bill_detail . "<tr><td>Total<td><td class='text-right'>Rp. " . number_format($value) . "<td></tr></table>";
                    })
                    ->addColumn('next_month_bill', function ($folk_bill) {
                        return "Rp. " . number_format($folk_bill->folks?->total_bill);
                    })
                    ->addColumn('action', function ($folk_bill) {
                        $button = '<a type="button" class="btn btn-sm btn-primary align-items-center" onclick="update(' . $folk_bill->id . ')">Update Total Bayar Tagihan</a>';
                        $action = $folk_bill->bill->status_close_bill == false ? $button : "";
                        $share = '<a type="button" class="btn btn-sm btn-secondary align-items-center" onclick="share(' . $folk_bill->id . ')">Kirim</a>';

                        return "<div class='d-flex gap-2 flex-nowrap justify-content-center'>" . $action . $share . "</div>";
                    })
                    ->rawColumns(['name', 'old_bill', 'total_bill', 'paid_bill', 'payment_status', 'bill_detail', 'sub_total_bill', 'next_month_bill', 'action'])
                    ->make(true);
            }
        }
        return view('admins.bill.show', compact('bill', 'rt', 'folk_total_bill', 'data_folk_bill'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bill $bill)
    {
        $rt = $this->rt();
        $area_setting = AreaSetting::orderBy('rw')->orderBy('rt')->get();
        return view('admins.bill.create-edit', compact('rt', 'bill', 'area_setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BillRequest $request, Bill $bill)
    {
        $check_bill = Bill::where('month_year', $request->month_year)->first();
        if ($check_bill) {
            return back()->with('warning', "Data Bulan Tahun Tagihan Sama Dengan Data Sebelumnya Silahkan cek kembali");
        }
        DB::beginTransaction();
        try {
            $data = $request->validated();
            $data['name'] = ucwords($request->name);
            $bill->update($data);
            DB::commit();
            return redirect(route('admins.bill.show', $bill->id))->with('success', "Data Tagihan Berhasil di Update");
        } catch (\Throwable $th) {
            return back()->with('error', $th)->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bill $bill)
    {
        if ($bill->status_close_bill) {
            return redirect(route('admins.bill.show', $bill->id))->with('warning', "Untuk Menghapus Data ini Silahkan Batalkan Tutup Tagihan");
        }
        DB::beginTransaction();
        try {
            if (count($bill->folkBill) > 0) {
                foreach ($bill->folkBill as $folk_bill) {
                    if ($folk_bill->paid_bill > 0) {
                        $old_folk = Folks::find($folk_bill->folk_id);
                        $old_folk->update(['total_bill' => $old_folk->total_bill + $folk_bill->paid_bill]);
                    }

                    $folk = Folks::find($folk_bill->folk_id);
                    $folk->update(['total_bill' => $folk->total_bill - $folk_bill->total_bill]);
                }
                FolkBill::where('bill_id', $bill->id)->delete();
            }
            if (count($bill->billDetail) > 0) {
                BillDetail::where('bill_id', $bill->id)->delete();
            }
            $bill->delete();
            DB::commit();
            return redirect(route('admins.bill.index', $bill->id))->with('success', "Data Tagihan Berhasil di Hapus");
        } catch (\Throwable $th) {
            return back()->with('error', $th);
        }
    }

    // public function successPayment($id)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $folk_bill = FolkBill::find($id);
    //         $folk_bill['payment_status'] = "SUCCESSED_PAYMENT";
    //         $folk_bill['payment_date'] = Carbon::now();
    //         // $folk_bill['sub_total_bill'] = 0;
    //         $folk_bill->update();

    //         // update data ke KAS

    //         // update total tagihan tersisa ke data warga
    //         if ($folk_bill->folks) {
    //             $folk = Folks::find($folk_bill->folk_id);
    //             $folk->update(['total_bill' => $folk->total_bill - $folk_bill->total_bill]);
    //         }

    //         DB::commit();
    //         return redirect(route('admins.bill.show', $folk_bill->bill_id))->with('success', 'Status Tagihan ' . $folk_bill->folks?->name . ' Berhasil di Ubah Ke Pembayaran Berhasil');
    //     } catch (\Throwable $th) {
    //         //throw $th;
    //         return back()->with('error', $th);
    //     }
    // }

    // public function waitingPayment($id)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $folk_bill = FolkBill::find($id);
    //         $folk_bill['payment_status'] = "WAITING_FOR_PAYMENT";
    //         $folk_bill['payment_date'] = null;
    //         // $folk_bill['sub_total_bill'] = $folk_bill->total_bill;
    //         $folk_bill->update();

    //         // update data ke KAS

    //         // update total tagihan tersisa ke data warga
    //         if ($folk_bill->folks) {
    //             $folk = Folks::find($folk_bill->folk_id);
    //             $folk->update(['total_bill' => $folk->total_bill + $folk_bill->total_bill]);
    //         }

    //         DB::commit();
    //         return redirect(route('admins.bill.show', $folk_bill->bill_id))->with('success', 'Status Tagihan ' . $folk_bill->folks?->name . ' Berhasil di Ubah Ke Menunggu Pembayaran');
    //     } catch (\Throwable $th) {
    //         //throw $th;
    //         return back()->with('error', $th);
    //     }
    // }

    public function closeBill($id)
    {
        $bill = Bill::findOrFail($id);
        DB::beginTransaction();
        try {
            $bill->update(['status_close_bill' => true]);

            // simpan tagihan dan create ke KAS BESAR
            $data = [
                'area_setting_id' => $bill->area_setting_id,
                'bill_type_id' => null,
                'created_by' => $bill->created_by,
                'model_name' => "Bill",
                'model_id' => $bill->id,
                'type' => "IN",
                'value' => $bill->total_bill,
                'description' => "Semua Uang Tagihan Warga bulan {$bill->month_year}",
                'type_cash' => "KAS"
            ];
            $cash = Cash::create($data);

            // update total kas 
            // disimpan ke Kas
            $kas = BillType::where('area_setting_id', $cash->area_setting_id)->searchLike('name', "kas")->first();
            $kas->update(['total_value' => $kas->total_value + $cash->value]);

            // di simpan total ke kas besar untuk pentotalan (pencocokan)
            $areaSetting = AreaSetting::find($cash->area_setting_id);
            $areaSetting->update(['total_ledger' => $areaSetting->total_ledger + $cash->value]);

            // disimpan ke pertagihan nya 
            $billType = BillType::where('area_setting_id', $cash->area_setting_id)->whereNot('id', $kas->id)->get();
            foreach ($billType as $bill_type) {
                $folk = Folks::whereDoesntHave('nonBillType', function ($query) use ($bill_type) {
                    $query->where('bill_type_id', $bill_type->id);
                })->where('area_setting_id', $bill->area_setting_id)->where('type', "KEPALA_KELUARGA")->count();
                $total_cash = $folk * $bill_type->price;
                // $remaining_cash = $total_cash - $bill_type->total_bill;          // tanpa kurangkan total tagihan bulanan

                // masukkan ke kas kecilnya langsung
                $bill_type = BillType::find($bill_type->id);
                // $bill_type->update(['total_value' => $bill_type->total_value + $remaining_cash]);
                $bill_type->update(['total_value' => $bill_type->total_value + $total_cash]);          // tanpa kurangkan total tagihan bulanan

                // kurangkan Kasnya
                $kas->update(['total_value' => $kas->total_value - $total_cash]);
            }

            // totalkan Kas Besarnya
            $totalCash = BillType::where('area_setting_id', $cash->area_setting_id)->sum('total_value');
            $areaSetting->update(['total_ledger' => $totalCash]);

            // $data_bill = [
            //     'area_setting_id' => $bill->area_setting_id,
            //     'bill_type_id' => null,
            //     'created_by' => $bill->created_by,
            //     'model_name' => "Bill",
            //     'model_id' => $bill->id,
            //     'type' => "OUT",
            //     'value' => $billType->sum('total_bill'),
            //     'description' => "Membayar Tagihan Bulanan {$bill->month_year}",
            //     'type_cash' => "KAS"
            // ];
            // Cash::create($data_bill);

            DB::commit();
            return redirect(route('admins.bill.show', $bill->id))->with('success', 'Tagihan Bulan ' . $bill->month_year . ' Berhasil diTutup dan Tagihan Berhasil Masuk Ke KAS BESAR');
        } catch (\Throwable $th) {
            //throw $th;
            return back()->with('error', $th);
        }
    }

    public function cancelCloseBIll($id)
    {
        DB::beginTransaction();
        try {
            $bill = Bill::find($id);
            $bill->update(['status_close_bill' => false]);

            // delete data kas
            foreach ($bill->cash($id) as $cash) {
                if ($cash->status_close_book == true) {
                    return back()->with('warning', "Data Tidak Bisa Dihapus Karena data telah tersimpan ke BUKU BESAR yang sudah diTUTUP");
                }
                $cash->delete();
            }

            // $cash_in = $bill->total_bill;
            $kas = BillType::where('area_setting_id', $cash->area_setting_id)->searchLike('name', "kas")->first();
            // $kas->update(['total_value' => $kas->total_value - $cash_in]);

            // disimpan ke pertagihan nya 
            $cash_in = $bill->total_bill;
            $billType = BillType::where('area_setting_id', $cash->area_setting_id)->whereNot('id', $kas->id)->get();
            foreach ($billType as $bill_type) {
                $folk = Folks::whereDoesntHave('nonBillType', function ($query) use ($bill_type) {
                    $query->where('bill_type_id', $bill_type->id);
                })->where('area_setting_id', $bill->area_setting_id)->where('type', "KEPALA_KELUARGA")->count();
                $total_cash = $folk * $bill_type->price;
                // $remaining_cash = $total_cash - $bill_type->total_bill;

                // kurangkan total kas
                $cash_in = $cash_in - $total_cash;

                // masukkan ke kas kecilnya langsung
                $bill_type = BillType::find($bill_type->id);
                // $bill_type->update(['total_value' => $bill_type->total_value - $remaining_cash]);
                $bill_type->update(['total_value' => $bill_type->total_value - $total_cash]);
            }

            $folk_kas = Folks::whereDoesntHave('nonBillType', function ($query) use ($kas) {
                $query->where('bill_type_id', $kas->id);
            })->where('area_setting_id', $bill->area_setting_id)->where('type', "KEPALA_KELUARGA")->count() * $kas->price;
            $old_cash = $cash_in + $folk_kas;

            // cek total pemasukan yang diterima
            if ($cash_in < 0 || $old_cash == 0) {
                $kas->update(['total_value' => $kas->total_value - $cash_in]);
            } else {
                $kas->update(['total_value' => $kas->total_value - $cash_in]);
            }

            // totalkan Kas Besarnya
            $totalCash = BillType::where('area_setting_id', $cash->area_setting_id)->sum('total_value');
            $areaSetting = AreaSetting::find($cash->area_setting_id);
            $areaSetting->update(['total_ledger' => $totalCash]);

            DB::commit();
            return redirect(route('admins.bill.show', $id))->with('success', 'Tagihan Bulan ' . $bill->month_year . ' Berhasil diBatalkan Masuk Ke KAS BESAR');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', $th)->withInput();
        }
    }

    public function shareWhatsapp($id)
    {
        $folk_bill = FolkBill::find($id);

        $non_bill_type = NotFollowBillType::with('folks')->where('folk_id', $folk_bill->folk_id)->get();
        $non_bill_type_id = [];
        foreach ($non_bill_type as $non_bill) {
            $non_bill_type_id[] = $non_bill->billType?->id;
        }
        $bill_type = BillType::whereNotIn('id', $non_bill_type_id)->where('area_setting_id', $folk_bill->area_setting_id)->orderBy('name')->pluck('name')->toArray();
        $bill_value = BillDetail::leftJoin('bill_types', 'bill_types.id', '=', 'bill_details.bill_type_id')->where('bill_id', $folk_bill->bill->id)->whereNotIn('bill_type_id', $non_bill_type_id)->where('bill_types.area_setting_id', $folk_bill->area_setting_id)->orderBy('name')->pluck('bill_details.price')->toArray();
        $bill_detail = "";
        $value = 0;
        foreach ($bill_type as $index => $bill_types) {
            $value += $bill_value[$index];
            $rename_bill = str_replace(' ', '%20', $bill_types);
            $bill_detail = $bill_detail . ("-%20" . $rename_bill . "%20:%20" . "Rp.%20" . number_format($bill_value[$index]) . "%0A");
        }
        $rename_folk = str_replace(' ', '%20', $folk_bill->folks->name);
        $rename_month = str_replace(' ', '%20', $folk_bill->bill->month_year);
        $total_bill = number_format($folk_bill->total_bill);
        $old_bill = number_format($folk_bill->old_bill);
        $all_total_bill = number_format($folk_bill->total_bill + $folk_bill->old_bill);

        $text = "Berikut%20Tagihan%20*{$rename_folk}*%20pada%20bulan%20*_{$rename_month}_*%0A%0A" . $bill_detail . "%0A" . "Total%20Tagihan%20Bulan%20*{$rename_month}*%20:%20Rp.%20*{$total_bill}*%0A" . "Sisa%20Tagihan%20Bulan%20Sebelumnya%20:%20Rp.%20*{$old_bill}*%0A" . "Semua%20Total%20Tagihan%20:%20Rp.%20*{$all_total_bill}*";

        $phone = $folk_bill->folks?->whatsapp;
        if ($phone) {
            if (stripos($phone, "+") !== FALSE ?? true) {
                $phone = substr($phone, 1);
                return redirect("https://api.whatsapp.com/send?phone={$phone}&text={$text}");
            } else {
                $phone_cek = substr($phone, 0, 1);
                if ($phone_cek == 0) {
                    $phone = "62" . substr($phone, 1);
                    return redirect("https://api.whatsapp.com/send?phone={$phone}&text={$text}");
                } else {
                    return redirect("https://api.whatsapp.com/send?phone={$phone}&text={$text}");
                }
            }
        } else {
            return redirect("https://api.whatsapp.com/send?text={$text}");
        }
    }

    public function shareTelegram($id)
    {
        $folk_bill = FolkBill::find($id);

        $non_bill_type = NotFollowBillType::with('folks')->where('folk_id', $folk_bill->folk_id)->get();
        $non_bill_type_id = [];
        foreach ($non_bill_type as $non_bill) {
            $non_bill_type_id[] = $non_bill->billType?->id;
        }
        $bill_type = BillType::whereNotIn('id', $non_bill_type_id)->where('area_setting_id', $folk_bill->area_setting_id)->orderBy('name')->pluck('name')->toArray();
        $bill_value = BillDetail::leftJoin('bill_types', 'bill_types.id', '=', 'bill_details.bill_type_id')->where('bill_id', $folk_bill->bill->id)->whereNotIn('bill_type_id', $non_bill_type_id)->where('bill_types.area_setting_id', $folk_bill->area_setting_id)->orderBy('name')->pluck('bill_details.price')->toArray();
        $bill_detail = "";
        $value = 0;
        foreach ($bill_type as $index => $bill_types) {
            $value += $bill_value[$index];
            $rename_bill = str_replace(' ', '%20', $bill_types);
            $bill_detail = $bill_detail . ("-%20" . $rename_bill . "%20:%20" . "Rp.%20" . number_format($bill_value[$index]) . "%0A");
        }
        $rename_folk = str_replace(' ', '%20', $folk_bill->folks->name);
        $rename_month = str_replace(' ', '%20', $folk_bill->bill->month_year);
        $total_bill = number_format($folk_bill->total_bill);
        $old_bill = number_format($folk_bill->old_bill);
        $all_total_bill = number_format($folk_bill->total_bill + $folk_bill->old_bill);

        $url = "Berikut%20Tagihan%20**{$rename_folk}**%20pada%20bulan%20**{$rename_month}**";
        $text = "%0A" . $bill_detail . "%0A" . "Total%20Tagihan%20Bulan%20**{$rename_month}**%20:%20Rp.%20**{$total_bill}**%0A" . "Sisa%20Tagihan%20Bulan%20Sebelumnya%20:%20Rp.%20**{$old_bill}**%0A" . "Semua%20Total%20Tagihan%20:%20Rp.%20**{$all_total_bill}**";
        return redirect("https://t.me/share/url?url={$url}&text={$text}");
    }
}