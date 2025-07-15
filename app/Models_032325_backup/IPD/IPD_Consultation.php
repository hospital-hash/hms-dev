<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\IPD\{
    Sub_ward, 
    IpdTpaPacakageCart
};
use App\Models\{
    Member
};

class IPD_Consultation extends Model
{
    protected $table = "ipd_consultations";
    use HasFactory;

    ##########   all function for mediclaim     ##########
    // tpa tracker has many relationship
    function mediclaim_tpa_tracker()
    {
        return $this->hasMany('App\Models\Mediclaim\MediclaimTpaTracker','ipid','ip_id');
    }
    function getIpdPatientWithOtherDetails()
    {
        $query = DB::table('ipd_consultations as ic')
                 // ipd rows
                 ->select('ic.id','ic.member_code','ic.ip_id','ic.member_code','ic.update_timestamp','ic.company_name','ic.department_name','ic.bed_name','ic.created_at','ic.patient_type','ic.package_status',
                 // patient rows
                 'p.title','p.first_name','p.middle_name','p.last_name',
                 // sub wards rows
                 'sw.name'
                 )
                 ->leftJoin('patients as p','ic.member_code','=','p.patient_code')
                 ->leftjoin('sub_wards as sw','ic.sub_ward_id','=','sw.id')
                 ->where(['ic.consultation_type'=>Auth()->User()->user_type,'ic.status'=>1])
                 ->orderBy('ic.id','DESC')
                 ->get();
        return $query;
    }
    public function subWard()
    {
        return $this->belongsTo(Sub_ward::class, 'sub_ward_id', 'id');
    }
    public function tpaPackageCarts()
    {
        return $this->hasMany(IpdTpaPacakageCart::class, 'ipid', 'ip_id');
    }
    // Define the relationship to the Member (Doctor)
    public function admittedDoctor()
    {
        return $this->belongsTo(Member::class, 'doctor_id', 'member_code');
    }
    public function referralDoctor()
    {
        return $this->belongsTo(Member::class, 'referred_by_id', 'member_code');
    }
}
