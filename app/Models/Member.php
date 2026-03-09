<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'member_code',
        'name',
        'phone',
        'address',
        'join_date',
        'status',
    ];

    public function savings()
    {
        return $this->hasMany(Saving::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function slips()
    {
        return $this->hasMany(Slip::class);
    }

    public function dividends()
    {
        return $this->hasMany(Dividend::class);
    }
}
