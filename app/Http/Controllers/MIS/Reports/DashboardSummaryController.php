<?php

namespace App\Http\Controllers\MIS\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MRD\NursingCareIpdPharmacy;
use Carbon\Carbon;
use App\Models\Incentive\Incentive_doctor_incentive;


class DashboardSummaryController extends Controller
{
    private $viewPath;
    function __construct()
    {
        $this->viewPath = 'MIS/Reports/DashboardSummary/';
    }
    function dashboardSummaryReport(Request $request, $type)
    {
        $page_data = get_current_page_data();
        if($type=='nursingCare' || $type=='PharmacyIssue')
        {
            // Fetch all records from the last 24 hours
            $column = $type === 'nursingCare' ? 'created_at' : 'updated_at';
            $records = NursingCareIpdPharmacy::select('id', $column)
                ->where($column, '>=', Carbon::now()->subHours(24))
                ->get();

            $now = Carbon::now();

            // Initialize counters
            $counters = [
                'last_1_hour'   => 0,
                'last_2_hours'  => 0,
                'last_4_hours'  => 0,
                'last_8_hours'  => 0,
                'last_12_hours' => 0,
                'last_24_hours' => 0,
            ];

            // Loop through records and classify them
            // foreach ($records as $record) {
            //     $diffInMinutes = $record->created_at->diffInMinutes($now);

            //     if ($diffInMinutes <= 60) {
            //         $counters['last_1_hour']++;
            //     }
            //     if ($diffInMinutes <= 120) {
            //         $counters['last_2_hours']++;
            //     }
            //     if ($diffInMinutes <= 240) {
            //         $counters['last_4_hours']++;
            //     }
            //     if ($diffInMinutes <= 480) {
            //         $counters['last_8_hours']++;
            //     }
            //     if ($diffInMinutes <= 720) {
            //         $counters['last_12_hours']++;
            //     }
            //     if ($diffInMinutes <= 1440) {
            //         $counters['last_24_hours']++;
            //     }
            // }
            foreach ($records as $record) 
            {
                $timestamp = $record->$column;

                if ($timestamp) {
                    $diffInMinutes = $timestamp->diffInMinutes($now);

                    if ($diffInMinutes <= 60) {
                        $counters['last_1_hour']++;
                    }
                    if ($diffInMinutes <= 120) {
                        $counters['last_2_hours']++;
                    }
                    if ($diffInMinutes <= 240) {
                        $counters['last_4_hours']++;
                    }
                    if ($diffInMinutes <= 480) {
                        $counters['last_8_hours']++;
                    }
                    if ($diffInMinutes <= 720) {
                        $counters['last_12_hours']++;
                    }
                    if ($diffInMinutes <= 1440) {
                        $counters['last_24_hours']++;
                    }
                }
            }
            // Assign to your view data
            $page_data['nursing'] = $counters;
        }
        if($type=='incentive')
        {
            $page_data['incentive'] = Incentive_doctor_incentive::where('incentive_status','=','requested')->count();
        }
        return view($this->viewPath.'/'.__FUNCTION__,['page_data'=>$page_data,'type'=>$type]); 
    }
}
