<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PettyCashList extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['cash_id', 'bill_type_id', 'value'];
    protected $dates = ['deleted_at'];
    public $timestamps = false;

    public function cash()
    {
        return $this->belongsTo(Cash::class);
    }

    public function billType()
    {
        return $this->belongsTo(BillType::class);
    }
}
