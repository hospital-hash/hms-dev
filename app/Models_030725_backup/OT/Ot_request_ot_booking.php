<?php

namespace App\Models\OT;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class Ot_request_ot_booking extends Model
{
    use HasFactory;
    function get_requested_ot_by_uhid_ipid($uhid,$ipid,$companyId,$serviceHeadId,$serviceId,$wardId)
    {
        return DB::table('ot_request_ot_bookings')->select('id')->where(['uhid'=>$uhid,'ipid_opid'=>$ipid,'company_id'=>$companyId,'service_head_id'=>$serviceHeadId,'service_master_code'=>$serviceId,'ward_id'=>$wardId,'status'=>1])->first();
    }
}
