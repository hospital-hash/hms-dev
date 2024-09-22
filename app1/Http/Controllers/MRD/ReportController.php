<?php

namespace App\Http\Controllers\MRD;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\IPD\{
    IPD_Consultation,
    IpdIcdEntry
};
use DB;
class ReportController extends Controller
{
    function icd_code_report(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['icdEntry'] = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = IpdIcdEntry::query();
            if($post_data['ipid'] != '')
            {
                $query->where(['ipid'=>$post_data['ipid']]);
            }
            if($post_data['diagnostic_id'] != '')
            {
                $query->where(['ipd_final_diagnostic_id'=>$post_data['diagnostic_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('mrd/reports/icd_code_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('mrd/reports/icd_code_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function birth_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = DB::table('ot_request_ot_bookings');
            // if($post_data['gender_id'] != '')
            // {
            //     $query->where(['gender'=>$post_data['gender_id']]);
            // }
            if($post_data['patient_type'] != '')
            {
                $query->where(['request_booking_type'=>$post_data['patient_type']]);
            }
            if($post_data['ot_type'] != '')
            {
                $query->where(['ot_type'=>$post_data['ot_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->whereIn('ot_type',['4','7'])->orderBy('id','DESC')->get();
            return view('mrd/reports/birth_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('mrd/reports/birth_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function death_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = IPD_Consultation::query();
            if($post_data['gender_id'] != '')
            {
                $query->where(['gender'=>$post_data['gender_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            if($post_data['discharge_type_code'] != '')
            {
                $query->where(['discharge_type_id'=>$post_data['discharge_type_code']]);
            }
            $results = $query->whereBetween('updated_at',[$from_date,$to_date])->where(['status'=>3])->orderBy('id','DESC')->get();
            return view('mrd/death_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = [];
            return view('mrd/death_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
}
