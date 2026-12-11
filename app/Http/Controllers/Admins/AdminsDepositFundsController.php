<?php

namespace App\Http\Controllers\Admins;

use Carbon\Carbon;
use App\Models\Folks;
use App\Models\FolkBill;
use App\Models\DepositFunds;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AdminsDepositFundsController extends Controller
{
    public function folkBill(Request $request)
    {
        $data_folk_bill = FolkBill::find($request->id);
        $data = [
            'name' => $data_folk_bill->folks?->name,
            'house_number' => $data_folk_bill->folks?->house_number,
            'citizen_status' => $data_folk_bill->folks?->citizen_status,
            'total_bill' => $data_folk_bill->total_bill,
            'sisa' => $data_folk_bill->sub_total_bill,
            'old_bill' => $data_folk_bill->old_bill,
        ];
        return $data;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $folk_bill = FolkBill::find($request->folk_bill_id);
        if ($folk_bill->sub_total_bill < $request->value) {
            return back()->with('error', 'Total Dana yang di Masukkan Sudah Melebihi Total dari yang seharusnya dibayarkan !!');
        }
        DB::beginTransaction();
        try {
            $data = [
                'folk_bill_id' => $request->folk_bill_id,
                'folk_id' => $folk_bill->folk_id,
                'value' => $request->value,
                'description' => $request->description,
                'bill_id' => $folk_bill->bill_id
            ];
            DepositFunds::create($data);

            $folk_bill->update([
                'sub_total_bill' => $folk_bill->sub_total_bill - $request->value
            ]);

            // update total tagihan jika dibayar cicil dihapus
            if ($folk_bill->folks) {
                $folk = Folks::find($folk_bill->folk_id);
                $folk->update(['total_bill' => $folk->total_bill - $request->value]);
            }

            // ketika lunas maka akan menginput ke Kas
            if ($folk_bill->sub_total_bill == 0) {
                // update ke folk bill / tagihan warga
                $folk_bill['payment_status'] = "SUCCESSED_PAYMENT";
                $folk_bill['payment_date'] = Carbon::now();
                $folk_bill->update();

                // update ke kas
            }
            DB::commit();
            return redirect(route('admins.bill.show', $folk_bill->bill_id))->with('success', 'Dana Titipan/ Bayar Separuh Berhasil di Simpan');
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return redirect(route('admins.bill.show', $folk_bill->bill_id))->with('warning', $th);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DepositFunds $deposit_fund)
    {
        $folk_bill = FolkBill::find($deposit_fund->folk_bill_id);
        $bill_id = $folk_bill->bill_id;
        DB::beginTransaction();
        try {
            $folk_bill->update([
                'sub_total_bill' => $folk_bill->sub_total_bill + $deposit_fund->value
            ]);

            // update total tagihan jika dihapus ke warga
            if ($folk_bill->folks) {
                $folk = Folks::find($folk_bill->folk_id);
                $folk->update(['total_bill' => $folk->total_bill + $deposit_fund->value]);
            }

            // ketika lunas maka akan menginput ke Kas
            if ($folk_bill->payment_status == "SUCCESSED_PAYMENT") {
                // update ke folk bill / tagihan warga
                $folk_bill['payment_status'] = "WAITING_FOR_PAYMENT";
                $folk_bill['payment_date'] = null;
                $folk_bill->update();

                // update ke kas
            }
            $deposit_fund->delete();
            DB::commit();
            return redirect(route('admins.bill.show', $bill_id))->with('success', 'Dana Titipan/ Bayar Separuh Berhasil di Hapus');
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return redirect(route('admins.bill.show', $bill_id))->with('warning', $th);
        }
    }
}