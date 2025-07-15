<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Member_detail;
use App\Models\IPD\IPD_Consultation;

class Member extends Model
{
    use HasFactory;
     // Define the one-to-one relationship with MemberDetail
     public function memberDetail()
     {
         return $this->hasOne(Member_detail::class, 'member_id', 'id');
     }
     // Define the relationship to the IpdConsultation (Doctor has many consultations)
    public function consultations()
    {
        return $this->hasMany(IpdConsultation::class, 'doctor_id', 'id');
    }
}
