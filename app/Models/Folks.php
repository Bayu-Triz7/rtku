<?php

namespace App\Models;

use App\Models\Traits\searchTrait;
use App\Traits\LogActivityTrait;
use Laravel\Passport\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Folks extends Authenticatable
{
    use HasApiTokens, HasFactory, LogActivityTrait, SoftDeletes, searchTrait;

    const TYPE_KEPALA_KELUARGA = "KEPALA_KELUARGA";
    const TYPE_ANGGOTA_KELUARGA = "ANGGOTA_KELUARGA";

    const GENDER_LK = "LK";
    const GENDER_PR = "PR";

    const CLASSIFICATION_BALITA = "BALITA";
    const CLASSIFICATION_ANAK = "ANAK";
    const CLASSIFICATION_REMAJA = "REMAJA";
    const CLASSIFICATION_DEWASA = "DEWASA";
    const CLASSIFICATION_LANSIA = "LANSIA";

    protected $fillable = [
        'area_setting_id',
        'name',
        'type',
        'gender',
        'place_birth',
        'date_birth',
        'kk',
        'nik',
        'citizen_status',
        'house_number',
        'phone',
        'whatsapp',
        'total_bill',
        'classification',
        'token',
        'exp_token',
        'avatar',
        'password'
    ];
    protected $dates = ['deleted_at'];
    protected $appends = [
        'translated_type',
        'translated_gender',
        'translated_classification',
    ];
    public $timestamps = false;

    public function areaSetting()
    {
        return $this->belongsTo(AreaSetting::class);
    }

    public static function type()
    {
        return [
            self::TYPE_KEPALA_KELUARGA => 'KEPALA KELUARGA',
            self::TYPE_ANGGOTA_KELUARGA => 'ANGGOTA KELUARGA'
        ];
    }

    public function getTranslatedTypeAttribute()
    {
        return self::type()[$this->attributes['type']];
    }

    public static function gender()
    {
        return [
            self::GENDER_LK => 'Laki - Laki',
            self::GENDER_PR => 'Perempuan'
        ];
    }

    public function getTranslatedGenderAttribute()
    {
        return self::gender()[$this->attributes['gender']];
    }

    public static function classification()
    {
        return [
            self::CLASSIFICATION_BALITA => 'Balita',
            self::CLASSIFICATION_ANAK => 'Anak - Anak',
            self::CLASSIFICATION_REMAJA => 'Remaja',
            self::CLASSIFICATION_DEWASA => 'Dewasa',
            self::CLASSIFICATION_LANSIA => 'Lansia'
        ];
    }

    public function getTranslatedClassificationAttribute()
    {
        return self::classification()[$this->attributes['classification']];
    }

    public function nonBillType()
    {
        return $this->hasMany(NotFollowBillType::class, 'folk_id');
    }
}