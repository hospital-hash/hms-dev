<?php

namespace App\Http\Controllers\MIS\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
        return view($this->viewPath.'/'.__FUNCTION__,['page_data'=>$page_data,'type'=>$type]); 
    }
}
