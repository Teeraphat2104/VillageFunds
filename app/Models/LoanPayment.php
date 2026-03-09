<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'installment_no',
        'principal',
        'interest',
        'total_payment',
        'paid_date',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
