<?php

namespace App\Models;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DepositFunds extends Model
{
    use HasFactory, LogActivityTrait, SoftDeletes;

    protected $fillable = [
        'folk_bill_id',
        'folk_id',
        'value',
        'description',
        'bill_id'
    ];
    protected $dates = ['deleted_at'];

    public function folkBill()
    {
        return $this->belongsTo(FolkBill::class);
    }

    public function folks()
    {
        return $this->belongsTo(Folks::class, 'folk_id');
    }
}