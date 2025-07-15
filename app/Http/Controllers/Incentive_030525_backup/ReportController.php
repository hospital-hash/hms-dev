<?php

namespace App\Http\Controllers\Incentive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Incentive\{
    Incentive_doctor_incentive,
    Incentive_doctor_incentive_cart,
};


class ReportController extends Controller
{
    function doctorIncentive(Request $request)
    {
        $page_data = $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $month = $post_data['month'];
            $year = $post_data['year'];
            $fromDate = "01-$month-$year";
            $to_date = "31-$month-$year";
            // $from_date = strtotime($fromDate.' 00:00:00');
            // $to_date = strtotime($to_date.' 23:59:59');
            $from_date = date("Y-m-d 00:00:00", strtotime($fromDate));
            $to_date = date("Y-m-d 23:59:59", strtotime($to_date));
          
            $query = Incentive_doctor_incentive::query();
            
            if($post_data['doctor_id'] != '')
            {
                $query->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            return view('incentive/reports/doctorIncentive',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();
            return view('incentive/reports/doctorIncentive',['results'=>$results,'page_data'=>$page_data]);
        }
    }
}
