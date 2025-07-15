<?php

namespace App\Models\OT;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Models\IPD\{
    IPD_Consultation,
    IpdTpaPacakageCart
};


class Ot_request_ot_booking extends Model
{
    use HasFactory;
    function get_requested_ot_by_uhid_ipid($uhid,$ipid,$companyId,$serviceHeadId,$serviceId,$wardId)
    {
        return DB::table('ot_request_ot_bookings')->select('id')->where(['uhid'=>$uhid,'ipid_opid'=>$ipid,'company_id'=>$companyId,'service_head_id'=>$serviceHeadId,'service_master_code'=>$serviceId,'ward_id'=>$wardId,'status'=>1])->first();
    }
    // Define the one-to-one relationship
    public function ipdConsultation()
    {
        return $this->hasOne(IPD_Consultation::class, 'ip_id', 'ipid_opid');
    }
    // Define the relationship to the IpdTpaPackageCart model
    public function ipdTpaPackageCart()
    {
        return $this->belongsTo(IpdTpaPacakageCart::class, 'ipd_tpa_pacakage_cart_id', 'id');
    }

}

