<?php

namespace Acelle\Model;

use Illuminate\Database\Eloquent\Model;
use Acelle\Library\Traits\HasUid;

class Coupon extends Model
{
    use HasUid;

    protected $fillable = [
        'code',
        'type',
        'amount',
        'usage_limit',
        'expiry_date',
        'status',
    ];

    protected $casts = [
        'expiry_date' => 'datetime',
        'status' => 'boolean',
    ];

    public static function findByCode($code)
    {
        return self::where('code', $code)->first();
    }

    public function isValid()
    {
        if (!$this->status) {
            return false;
        }

        if ($this->expiry_date && $this->expiry_date->isPast()) {
            return false;
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function calculateDiscount($total)
    {
        if ($this->type == 'percentage') {
            return $total * ($this->amount / 100);
        } else {
            return min($total, $this->amount);
        }
    }
}
