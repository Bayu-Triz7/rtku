<?php

namespace App\Http\Controllers\Api;

use App\Models\Bill;
use App\Models\Cash;
use App\Models\User;
use App\Models\Folks;
use App\Models\BillType;
use App\Models\FolkBill;
use App\Models\CloseBook;
use App\Models\BillDetail;
use App\Models\AreaSetting;
use App\Models\Information;
use Illuminate\Http\Request;
use App\Models\NotFollowBillType;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Pagination\Paginator;
use Illuminate\Pagination\LengthAwarePaginator;

class HomeController extends Controller
{
    public function areaSetting()
    {
        return AreaSetting::find(auth()->user()->area_setting_id);
    }

    public function paginate($items, $perPage, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, $options);
    }

    public function index()
    {
        if ($this->areaSetting()) {
            $keuangan = $this->areaSetting()->total_ledger;
            $kas = BillType::where('area_setting_id', $this->areaSetting()->id)->searchLike('name', "kas")->first();
            // $kas = $this->areaSetting()->total_cash;
            $bill_type = BillType::select('id', 'name', 'total_value')->where('area_setting_id', $this->areaSetting()->id)->whereNot('id', $kas->id)->get();

            $balance_in = 0;
            $balance_out = 0;
            $ledger = CloseBook::where('area_setting_id', auth()->user()->area_setting_id ?? null)->whereYear('created_at', date('Y', strtotime('now')))->latest()->get();
            foreach ($ledger as $ledgers) {
                $balance_in += Cash::where('area_setting_id', auth()->user()->area_setting_id ?? null)->whereIn('id', json_decode($ledgers->list_kas_id))->orderBy('created_at')->where('type', "IN")->sum('value');
                $balance_out += Cash::where('area_setting_id', auth()->user()->area_setting_id ?? null)->whereIn('id', json_decode($ledgers->list_kas_id))->orderBy('created_at')->where('type', "OUT")->sum('value');
            }

            $user = User::role('Ketua RT')->where('area_setting_id', $this->areaSetting()->id)->first();
            $informationRt = Information::where('area_setting_id', $this->areaSetting()->id)->latest()->limit(5)->get();
            // $bill = Bill::with('folkBill')->where('area_setting_id', $this->areaSetting()->id)->latest()->first();
            // $folkBill = $this->paginate(
            //     $bill->folkBill,
            //     3,
            //     null,
            //     array(
            //         "path" => url('api/home'),
            //         "pageName" => "page"
            //     )
            // );
            $bill = Bill::where('area_setting_id', $this->areaSetting()->id)->latest()->limit(5)->get();
            $folks = Folks::where('area_setting_id', $this->areaSetting()->id)->orderBy('name')->get()->map(function ($query) {
                return [
                    'id' => $query->id,
                    'area_setting_id' => $query->area_setting_id,
                    'avatar' => $query->avatar,
                    'name' => $query->name,
                    'type' => $query->type,
                    'gender' => $query->gender,
                    'place_birth' => $query->place_birth,
                    'date_birth' => $query->date_birth,
                    'citizen_status' => $query->citizen_status,
                    'house_number' => $query->house_number,
                    'phone' => $query->phone,
                    'whatsapp' => $query->whatsapp,
                    'total_bill' => $query->total_bill,
                    'classification' => $query->classification,
                    'translated_type' => $query->translated_type,
                    'translated_gender' => $query->translated_gender,
                    'translated_classification' => $query->translated_classification,
                ];
            });

            $data = [
                'finance' => [
                    'address' => $this->areaSetting()->address . " RT " . $this->areaSetting()->rt . " RW " . $this->areaSetting()->rw,
                    'ketua_rt' => $user->name ?? null,
                    'balance' => $keuangan,
                    'total_cash' => $kas->total_value,
                    'balance_per_bill' => $bill_type,
                ],
                'this_year_report' => [
                    'balance_in' => $balance_in,
                    'balance_out' => $balance_out
                ],
                'information' => $informationRt,
                'bill' => $bill,
                'folks' => $folks
            ];
        } else {
            $data = [
                'finance' => [
                    'address' => null,
                    'ketua_rt' => null,
                    'balance' => null,
                    'total_cash' => null,
                    'balance_per_bill' => null,
                ],
                'this_year_report' => [
                    'balance_in' => null,
                    'balance_out' => null
                ],
                'information' => null,
                'bill' => null,
                'folks' => null
            ];
        }

        return $this->responseSuccess(null, $data);
    }

    public function financialDetail()
    {
        $ledger = CloseBook::where('area_setting_id', $this->areaSetting()->id)->latest()->get();
        $datas = [];
        foreach ($ledger as $ledgers) {
            $report = Cash::select('id', 'type', 'value', 'description', 'created_at')->where('area_setting_id', $this->areaSetting()->id)->whereIn('id', json_decode($ledgers->list_kas_id))->orderBy('created_at')->get();
            $data_in = Cash::select('id', 'type', 'value', 'description', 'created_at')->where('area_setting_id', $this->areaSetting()->id)->whereIn('id', json_decode($ledgers->list_kas_id))->orderBy('created_at')->where('type', "IN")->get();
            $data_out = Cash::select('id', 'type', 'value', 'description', 'created_at')->where('area_setting_id', $this->areaSetting()->id)->whereIn('id', json_decode($ledgers->list_kas_id))->orderBy('created_at')->where('type', "OUT")->get();
            $datas[] = [
                'month' => $ledgers->month_year,
                'cash_in' => $data_in->sum('value'),
                'cash_out' => $data_out->sum('value'),
                'start_balance' => $ledgers->saldo_awal,
                'end_balance' => $ledgers->saldo_akhir,
                'value_in' => $data_in,
                'value_out' => $data_out,
                'report' => $report
                // 'cash_remaining' => $data_in->sum('value') - $data_out->sum('value'),
            ];
        }

        return $this->responseSuccess('Rincian Kas Masuk dan Keluar', $datas);
    }

    public function informationDetail($id)
    {
        return $this->responseSuccess('data informasi rt', Information::findOrFail($id));
    }

    public function billDetail()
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
            $payment_status = FolkBill::where('folk_id', auth()->user()->id)->where('bill_id', $bills->id)->first()->payment_status;

            $list_tagihan[$bills->month_year] = [
                'created_at' => $bills->created_at,
                'total_payment' => array_sum($bill_value),
                'payment_status' => $payment_status,
                'bill_type' => $bill_detail
            ];
        }

        return $this->responseSuccess('Tagihan Perbulan', $list_tagihan);
    }

    public function folkList()
    {
        $folks = Folks::where('area_setting_id', $this->areaSetting()->id)->orderBy('name')->get()->map(function ($query) {
            return [
                'id' => $query->id,
                'area_setting_id' => $query->area_setting_id,
                'avatar' => $query->avatar,
                'name' => $query->name,
                'type' => $query->type,
                'gender' => $query->gender,
                'place_birth' => $query->place_birth,
                'date_birth' => $query->date_birth,
                'citizen_status' => $query->citizen_status,
                'house_number' => $query->house_number,
                'phone' => $query->phone,
                'whatsapp' => $query->whatsapp,
                'total_bill' => $query->total_bill,
                'classification' => $query->classification,
                'translated_type' => $query->translated_type,
                'translated_gender' => $query->translated_gender,
                'translated_classification' => $query->translated_classification,
            ];
        });
        return $this->responseSuccess('List Data Warga', $folks);
    }

    public function folkDetail($id)
    {
        $folks = Folks::where('id', $id)->get()->map(function ($query) {
            return [
                'id' => $query->id,
                'area_setting_id' => $query->area_setting_id,
                'avatar' => $query->avatar,
                'name' => $query->name,
                'type' => $query->type,
                'gender' => $query->gender,
                'place_birth' => $query->place_birth,
                'date_birth' => $query->date_birth,
                'citizen_status' => $query->citizen_status,
                'house_number' => $query->house_number,
                'phone' => $query->phone,
                'whatsapp' => $query->whatsapp,
                'total_bill' => $query->total_bill,
                'classification' => $query->classification,
                'translated_type' => $query->translated_type,
                'translated_gender' => $query->translated_gender,
                'translated_classification' => $query->translated_classification,
            ];
        });
        return $this->responseSuccess('Data Warga', $folks);
    }

    public function folkSearch(Request $request)
    {
        $folksss = Folks::select(
            'id',
            'area_setting_id',
            'avatar',
            'name',
            'type',
            'gender',
            'place_birth',
            'date_birth',
            'citizen_status',
            'house_number',
            'phone',
            'whatsapp',
            'total_bill',
            'classification'
        )->where('area_setting_id', $this->areaSetting()->id)->searchLike('name', $request->name)->orderBy('name')->paginate(10)->appends($request->all());

        return $this->responseSuccess('Search Data Warga', $folksss);
    }

    public function cashHistory()
    {
        $ledger = CloseBook::where('area_setting_id', $this->areaSetting()->id ?? null)->latest()->get();
        $datas = [];
        foreach ($ledger as $ledgers) {
            $report = Cash::select('id', 'type', 'value', 'description', 'created_at')->where('area_setting_id', $this->areaSetting()->id ?? null)->whereIn('id', json_decode($ledgers->list_kas_id))->orderBy('created_at')->get();
            $data_in = Cash::select('id', 'type', 'value', 'description', 'created_at')->where('area_setting_id', $this->areaSetting()->id ?? null)->whereIn('id', json_decode($ledgers->list_kas_id))->orderBy('created_at')->where('type', "IN")->get();
            $data_out = Cash::select('id', 'type', 'value', 'description', 'created_at')->where('area_setting_id', $this->areaSetting()->id ?? null)->whereIn('id', json_decode($ledgers->list_kas_id))->orderBy('created_at')->where('type', "OUT")->get();
            $datas[] = [
                'month' => $ledgers->month_year,
                'value_in' => $data_in,
                'value_out' => $data_out,
                'cash_in' => $data_in->sum('value'),
                'cash_out' => $data_out->sum('value'),
                'saldo_awal' => $ledgers->saldo_awal,
                'saldo_akhir' => $ledgers->saldo_akhir,
                'report' => $report
                // 'cash_remaining' => $data_in->sum('value') - $data_out->sum('value'),
            ];
        }

        return $this->responseSuccess('Riwayat Buku Besar', $datas);
    }
}
