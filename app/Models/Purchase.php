<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Purchase extends Model
{
    /** @use HasFactory<\Database\Factories\PurchaseFactory> */
    use HasFactory;


    protected $fillable= ['customer_id', 'user_id', 'total', 'note'];

    public function customers():BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function users():BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function purchasesItems():HasMany
    {
        return $this->hasMany(Purchase_item::class);
    }

    public function payments():HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function paymentPlans():HasOne
    {
        return $this->hasOne(PaymentPlan::class);
    }
}
