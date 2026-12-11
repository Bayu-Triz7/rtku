<?php

namespace App\Http\Controllers\Api;

use App\Models\Bill;
use App\Models\Folks;
use App\Models\BillType;
use App\Models\FolkBill;
use App\Models\BillDetail;
use App\Models\AreaSetting;
use Illuminate\Http\Request;
use App\Models\NotFollowBillType;
use App\Http\Controllers\Controller;

class BillController extends Controller
{
    public function areaSetting()
    {
        return AreaSetting::find(auth()->user()->area_setting_id);
    }

    public function billList()
    {
        $bill = Bill::where('area_setting_id', $this->areaSetting()->id)->latest()->get();
        $list_tagihan = [];
        foreach ($bill as $bills) {
            $non_bill_type = NotFollowBillType::with('folks')->where('folk_id', auth()->user()->id)->get();
            $non_bill_type_id = [];
            foreach ($non_bill_type as $non_bill) {
                $non_bill_type_id[] = $non_bill->billType?->id;
            }
            $bill_type = BillType::whereNotIn('id', $non_bill_type_id)->where('area_setting_id', $this->areaSetting()->id)->orderBy('name')->pluck('name')->toArray();
            $bill_value = BillDetail::leftJoin('bill_types', 'bill_types.id', '=', 'bill_details.bill_type_id')->where('bill_id', $bills->id)->whereNotIn('bill_type_id', $non_bill_type_id)->where('bill_types.area_setting_id', $this->areaSetting()->id)->orderBy('name')->pluck('bill_details.price')->toArray();
            $bill_detail = [];
            $value = 0;
            foreach ($bill_type as $index => $bill_types) {
                $value += $bill_value[$index];
                $bill_detail[] = ['bill_name' => $bill_types, 'nominal_bayar' => $bill_value[$index]];
            }
            $payment_status = FolkBill::where('folk_id', auth()->user()->id)->where('bill_id', $bills->id)->first()?->payment_status;

            $list_tagihan[] = [
                'id' => $bills->id,
                'bill_month' => $bills->month_year,
                'created_at' => $bills->created_at,
                'total_payment' => array_sum($bill_value),
                'payment_status' => $payment_status,
                'bill_type' => $bill_detail
            ];
        }

        return $this->responseSuccess('Tagihan Perbulan', $list_tagihan);
    }

    public function billDetail($id)
    {
        $bill = Bill::findOrFail($id);

        // data bill
        $non_bill_type = NotFollowBillType::with('folks')->where('folk_id', auth()->user()->id)->get();
        $non_bill_type_id = [];
        foreach ($non_bill_type as $non_bill) {
            $non_bill_type_id[] = $non_bill->billType?->id;
        }
        $bill_type = BillType::whereNotIn('id', $non_bill_type_id)->where('area_setting_id', $this->areaSetting()->id)->orderBy('name')->pluck('name')->toArray();
        $bill_value = BillDetail::leftJoin('bill_types', 'bill_types.id', '=', 'bill_details.bill_type_id')->where('bill_id', $bill->id)->whereNotIn('bill_type_id', $non_bill_type_id)->where('bill_types.area_setting_id', $this->areaSetting()->id)->orderBy('name')->pluck('bill_details.price')->toArray();
        $bill_detail = [];
        $value = 0;
        foreach ($bill_type as $index => $bill_types) {
            $value += $bill_value[$index];
            $bill_detail[] = ['bill_name' => $bill_types, 'nominal_bayar' => $bill_value[$index]];
        }

        if (auth()->user()->type == "KEPALA_KELUARGA") {
            $folk_bill = FolkBill::where('folk_id', auth()->user()->id)->where('bill_id', $bill->id)->first();
            $list_tagihan = [
                'bill_type' => $bill_detail,
                'payment_status' => $folk_bill->payment_status,
                'payment_date' => $folk_bill->payment_date,
                'total_payment' => array_sum($bill_value),
                'old_bill_previous_month' => $folk_bill->old_bill,
                'all_total_Payment' => $folk_bill->folks?->total_bill
            ];
        } else {
            $list_tagihan = null;
        }

        // all bill
        $folkBill = FolkBill::where('bill_id', $bill->id)->get()->map(function ($query) use ($bill) {
            return [
                'id' => $query->id,
                'area_setting_id' => $query->area_setting_id,
                'folk_name' => $query->folks?->name,
                'bill_name' => $bill->name,
                'payment_status' => $query->payment_status,
                'payment_date' => $query->payment_date,
                'total_bill' => $query->total_bill,
                'paid_bill' => $query->paid_bill
            ];
        });

        return $this->responseSuccess('Detail Tagihan Bulan ' . $bill->month_year, ['bill_detail' => $list_tagihan, 'folk_bill' => $folkBill]);
    }
}
