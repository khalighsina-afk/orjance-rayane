<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentInstallment extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentInstallmentFactory> */
    use HasFactory;

    protected $fillable = ['payment_plan_id', 'amount', 'due_date', 'payed_at', 'status'];
    public function paymentPlan(): BelongsTo
    {
        return $this->belongsTo(PaymentPlan::class);
    }
}
