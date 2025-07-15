<?php

namespace App\Models\Account;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Incentive\{
    Incentive_doctor_incentive_cart
};

class AccountIncentiveDoctorPayment extends Model
{
    use HasFactory;
    public function incentiveDoctorIncentiveCarts()
    {
        return $this->hasMany(Incentive_doctor_incentive_cart::class, 'account_incentive_doctor_payment_id');
    }
}
