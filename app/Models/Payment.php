<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'id_order',
        'metode',
        'amount',
        'bukti_file_id',
        'verified_by',
        'status',
        'verified_at',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_order');
    }

    public function buktiFile()
    {
        return $this->belongsTo(File::class, 'bukti_file_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
