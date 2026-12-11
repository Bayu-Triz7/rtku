<?php

namespace App\Http\Controllers\Admins;

use App\Models\Bill;
use Carbon\Carbon;
use App\Models\Folks;
use App\Models\FolkBill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AdminsFolkBillController extends Controller
{
    public function show($id)
    {
        $folk_bill = FolkBill::with('folks')->where('id', $id)->first();
        return $folk_bill;
    }

    public function update(Request $request, FolkBill $folkBill)
    {
        $bill_id = $folkBill->bill_id;
        DB::beginTransaction();
        try {
            if ($folkBill->paid_bill == 0 && $request->paid_bill > 0) {
                if (($request->old_bill + $request->total_bill) < $request->paid_bill) {
                    return back()->with('warning', 'Total Nominal yang di Masukkan Sudah Melebihi Total dari yang seharusnya dibayarkan !!');
                }

                $folkBill->update(['paid_bill' => $request->paid_bill, 'payment_date' => Carbon::now()]);

                // update total tagihan jika dibayar cicil dihapus
                if ($folkBill->folks) {
                    $folk = Folks::find($folkBill->folk_id);
                    $folk->update(['total_bill' => $folk->total_bill - $request->paid_bill]);
                }
            } elseif ($request->paid_bill > 0 && $folkBill->paid_bill > 0) {
                // kembalikan value awal tagihan
                if ($folkBill->folks) {
                    $old_folk = Folks::find($folkBill->folk_id);
                    $old_folk->update(['total_bill' => $old_folk->total_bill + $folkBill->paid_bill]);
                }

                if (($request->old_bill + $request->total_bill) < $folkBill->folks->total_bill) {
                    return back()->with('warning', 'Total Nominal yang di Masukkan Sudah Melebihi Total dari yang seharusnya dibayarkan !!');
                }

                $folkBill->update(['paid_bill' => $request->paid_bill, 'payment_date' => Carbon::now()]);

                // update total tagihan jika dibayar cicil dihapus
                if ($folkBill->folks) {
                    $folk = Folks::find($folkBill->folk_id);
                    $folk->update(['total_bill' => $folk->total_bill - $request->paid_bill]);
                }
            } elseif ($request->paid_bill == 0 && $folkBill->paid_bill > 0 || $request->paid_bill == 0 && $folkBill->paid_bill == 0) {
                // kembalikan value awal tagihan
                if ($folkBill->folks) {
                    $folk = Folks::find($folkBill->folk_id);
                    $folk->update(['total_bill' => $folk->total_bill + $folkBill->paid_bill]);
                }

                $folkBill->update(['paid_bill' => $request->paid_bill, 'payment_date' => null]);
            }

            if ($folkBill->paid_bill > 0) {
                $folkBill->update(['payment_status' => "SUCCESSED_PAYMENT"]);
            } else {
                $folkBill->update(['payment_status' => "WAITING_FOR_PAYMENT"]);
            }
            // update ke tagihan
            $bill = Bill::find($folkBill->bill_id);
            $incoming_bill = FolkBill::where('bill_id', $folkBill->bill_id)->sum('paid_bill');
            $bill->update(['total_bill' => $incoming_bill]);

            DB::commit();
            return redirect(route('admins.bill.show', $bill_id))->with('success', 'Tagihan yang di Bayar Berhasil Tersimpan');
        } catch (\Throwable $th) {
            // throw $th;
            return back()->with('warning', $th);
        }
    }
}