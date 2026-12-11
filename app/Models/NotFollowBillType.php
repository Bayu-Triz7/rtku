<?php

namespace App\Models;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotFollowBillType extends Model
{
    use HasFactory, LogActivityTrait;

    protected $fillable = [
        'bill_type_id',
        'folk_id',
    ];
    public $timestamps = false;

    public function billType()
    {
        return $this->belongsTo(BillType::class);
    }

    public function folks()
    {
        return $this->belongsTo(Folks::class, 'folk_id');
    }
}