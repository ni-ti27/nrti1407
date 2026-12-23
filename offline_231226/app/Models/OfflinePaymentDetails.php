<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfflinePaymentDetails extends Model
{
    protected $table = 'offline_payment_details';

    protected $primaryKey = 'id';

    protected $fillable = [
        'reg_no',
        'payment_type',
        'cash_receipt_no',
        'cash_receipt_date',
        'amount',
        'collected_by',
        'receipt_path',
        'receipt_name',
        'original_receipt_name',
        'payment_method',
        'verified_at',
        'verified_by',
    ];
    protected $casts = [
        'verified_at' => 'datetime',
    ];
}