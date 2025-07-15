<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\HospitalController;

use DB;
use App\Models\User;
use App\Models\User_role_management;
use App\Models\OPD\{
    
    OPD_Consultation,
    OPD_Service_cart,
    OPD_Service,
    OpdPackage,
};

use App\Models\IPD\IPD_service;
use App\Models\IPD\IPD_Consultation;
use App\Models\IPD\IPD_service_cart;
use App\Models\Admin\TPA_Master;
use App\Models\Admin\Billing_head_master;
use App\Models\Admin\Service_head;
use App\Models\Admin\Service_master;
use Illuminate\Support\Facades\Hash;

class ReportController extends Controller
{
    function patient_wise_service_report(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['department'] = array_sub_department();
        $page_data['users'] = User::get();
        $page_data['company'] = TPA_Master::where('status',1)->get();
        $page_data['billing_head'] = Billing_head_master::get();
        $page_data['service_head'] = Service_head::get();
        $page_data['service_master'] = Service_master::get();
        $results = [];
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $ipd_qry = IPD_service_cart::query();
            $opd_qry = OPD_Service_cart::query();
            // $ipd_qry = DB::table(ipd_service_carts);
            // $opd_qry = DB::table(opd_service_carts);
            if($post_data['company_id']!=null)
            {
                $ipd_qry->where(['company_id'=>$post_data['company_id']]);
                $opd_qry->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['billing_head_id']!=null)
            {
                $ipd_qry->where(['billing_head_id'=>$post_data['billing_head_id']]);
                $opd_qry->where(['billing_head_id'=>$post_data['billing_head_id']]);
            }
            if($post_data['service_head_id']!=null)
            {
                $ipd_qry->where(['service_head_id'=>$post_data['service_head_id']]);
                $opd_qry->where(['service_head_id'=>$post_data['service_head_id']]);
            }
            if($post_data['service_master_id']!=null)
            {
                $ipd_qry->where(['service_master_id'=>$post_data['service_master_id']]);
                $opd_qry->where(['service_master_id'=>$post_data['service_master_id']]);
            }
            if($post_data['patient_type']!=null)
            {
                $ipd_qry->where(['service_type'=>$post_data['patient_type']]);
                $opd_qry->where(['service_type'=>$post_data['patient_type']]);
            }
            if($post_data['user_id']!=null)
            {
                $ipd_qry->where(['user_id'=>$post_data['user_id']]);
                $opd_qry->where(['created_by_id'=>$post_data['user_id']]);
            }
            if($post_data['module_type']=='')
            {
                $ipd_results = $ipd_qry->where(['cancellation_order_id'=>null])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
                $opd_results = $opd_qry->where(['cancellation_order_id'=>null])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
                $results = array_merge(@$ipd_results->toArray(),@$opd_results->toArray());
            }
            if($post_data['module_type']=='OPD')
            {
                $results = $opd_qry->where(['cancellation_order_id'=>null])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            }
            if($post_data['module_type']=='IPD')
            {
                $results = $ipd_qry->where(['cancellation_order_id'=>null])->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            }
            // $query = DB::table('hospital_service_transactions');
            // if($post_data['company_id']!=null)
            // {
            //     $query->where(['company_id'=>$post_data['company_id']]);
            // }
            // if($post_data['billing_head_id']!=null)
            // {
            //     $query->where(['billing_head_id'=>$post_data['billing_head_id']]);
            // }
            // if($post_data['service_head_id']!=null)
            // {
            //     $query->where(['service_head_id'=>$post_data['service_head_id']]);
            // }
            // if($post_data['service_master_id']!=null)
            // {
            //     $query->where(['service_master_code'=>$post_data['service_master_id']]);
            // }
            // if($post_data['patient_type']!=null)
            // {
            //     $query->where(['patient_type'=>$post_data['patient_type']]);
            // }
            // if($post_data['module_type']!=null)
            // {
            //     $query->where(['patient_mode'=>$post_data['module_type']]);
            // }
            // if($post_data['user_id']!=null)
            // {
            //     $query->where(['created_by_id'=>$post_data['user_id']]);
            // }
            // if($post_data['department_id']!=null)
            // {
            //     $query->where(['department_id'=>$post_data['department_id']]);
            // }
            // $results = $query->whereBetween('created_at',[$from_date,$to_date])->orderBy('id','DESC')->get();
            
            return view('admin/patient_wise_service_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('admin/patient_wise_service_report',['results'=>$results,'page_data'=>$page_data]);
        }
    }
    function department_discharge_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['const_type'] = get_active_record_array_results('consultation_types');
        if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            $query = IPD_Consultation::query();
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $results = $query->select('consultation_type','updated_at','status','department_id')->whereBetween('update_timestamp',[$from_date,$to_date])->where(['status'=>3])->groupBy('department_id')->get();
            return view('admin/reports/department_discharge_summary',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('admin/reports/department_discharge_summary',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function admission_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['const_type'] = get_active_record_array_results('consultation_types');
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $query = IPD_Consultation::query();
            if($post_data['patient_type'] != '')
            {
                $query->where(['consultation_type'=>$post_data['patient_type']]);
            }
            $results = $query->whereBetween('created_at',[$from_date,$to_date])->groupBy('department_id')->get();
            
            return view('admin/reports/admission_summary',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results = array();
            return view('admin/reports/admission_summary',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function opd_wise_bill_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $consult = OPD_Consultation::query();
            $service = OPD_Service::query();
            $package = OpdPackage::query();
            if($post_data['company_id'] != '')
            {
                $consult->where(['company_id'=>$post_data['company_id']]);
                $service->where(['company_id'=>$post_data['company_id']]);
                $package->where(['company_id'=>$post_data['company_id']]);
            }
            if($post_data['patient_type'] != '')
            {
                $consult->where(['consultation_type'=>$post_data['patient_type']]);
                $service->where(['service_type'=>$post_data['patient_type']]);
            }
            if($post_data['uhid'] != '')
            {
                $consult->where(['member_code'=>$post_data['uhid']]);
                $service->where(['uhid'=>$post_data['uhid']]);
                $package->where(['uhid'=>$post_data['uhid']]);
            }
            if($post_data['referral_type_id'] != '')
            {
                $consult->where(['referred_type_id'=>$post_data['referral_type_id']]);
            }
            if($post_data['referred_by_master_id'] != '')
            {
                $consult->where(['referred_by_id'=>$post_data['referred_by_master_id']]);
            }
            // $consults = $consult->whereBetween('created_at',[$from_date,$to_date])->get();
            $consults = $consult->select('member_code','consultation_type','created_at','member_code','op_id','doctor_id','department_id','company_id','referred_type_id','payable_amt','paid_amount','discount_amount','bill_no','created_by_name')->whereBetween('created_at',[$from_date,$to_date])->get();
            $packages = $package->whereBetween('created_at',[$from_date,$to_date])->get();
            // dd($packages);
            $services = $service->whereBetween('created_at',[$from_date,$to_date])->get();
            return view('admin/reports/opd_wise_bill_report',['consults'=>$consults,'services'=>$services,'packages'=>$packages,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $consults = array();$services = array();
            return view('admin/reports/opd_wise_bill_report',['consults'=>$consults,'services'=>$services,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function receipt_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));

            $opdConsults = DB::table('opd_consultations')
                        ->select('member_code','consultation_type','created_at','member_code as uhid','op_id as opid','payable_amt as bill_amount','paid_amount as receive_amount','discount_amount','receipt_no','created_at')
                        ->where(['consultation_type'=>'internal'])
                        ->where('opd_consultations.paid_amount','>','0')
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();

            $opdServices = DB::table('opd_services')
                        ->select('receipt_no','uhid','opid','total_charge as bill_amount','paid_amt as receive_amount','discount_amt as discount_amount','balance_amt','refund_amount','created_at','service_type')
                        ->where(['service_type'=>'internal'])
                        ->where('opd_services.paid_amt','>','0')
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();

            $opdTraxns = DB::table('opd_transactions')
                        ->select('uhid','opid','credit_amount as receive_amount','debit_amount as refund_amount','receipt_no','reason','created_at')
                        ->Where(['reason'=>'OPD Payment'])
                        ->orWhere(['reason'=>'Service Cancellation Refund'])
                        ->whereBetween('created_at',[$from_date,$to_date])
                        ->get()
                        ->toArray();

            $ipdTraxns = DB::table('ipd_transactions')
                        ->select('uhid','ipid','credit_amount as receive_amount','debit_amount as refund_amount','receipt_no','reason','created_at')
                        ->Where(['reason'=>'Add Balance'])
                        ->orWhere(['reason'=>'Refund Balance'])
                        ->get()
                        ->toArray();
            
            $results = array_merge($opdConsults,$opdServices,$opdTraxns,$ipdTraxns);
            return view('admin/reports/receipt_report',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $consults = array();$services = array();
            return view('admin/reports/receipt_report',['consults'=>$consults,'services'=>$services,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function doctor_wise_bill_report(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            $consult = IPD_Consultation::query();
            if($post_data['patient_type'] != '')
            {
                $consult->where(['consultation_type'=>$post_data['patient_type']]);
            }
            if($post_data['doctor_id'] != '')
            {
                $consult->where(['doctor_id'=>$post_data['doctor_id']]);
            }
            if($post_data['referral_type_id'] != '')
            {
                $consult->where(['referred_type_id'=>$post_data['referral_type_id']]);
            }
            if($post_data['referred_by_master_id'] != '')
            {
                $consult->where(['referred_by_id'=>$post_data['referred_by_master_id']]);
            }
            if($post_data['ipid'] != '')
            {
                $consult->where(['ip_id'=>$post_data['ipid']]);
                $consults = $consult->select('ip_id','member_code','ipd_discount_amount','bed_name','sub_ward_id','company_name','doctor_id','referred_by_id','department_id','created_at','updated_at','discharge_bill_no','write_of_amount','update_timestamp')->where(['status'=>3])->get();
            }
            else
            {
                $consults = $consult->select('ip_id','member_code','ipd_discount_amount','bed_name','sub_ward_id','company_name','doctor_id','referred_by_id','department_id','created_at','updated_at','discharge_bill_no','write_of_amount','update_timestamp')->whereBetween('update_timestamp',[$from_date,$to_date])->where(['status'=>3])->get();
            }
            return view('admin/reports/doctor_wise_bill_report',['consults'=>$consults,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $consults = array();$services = array();
            return view('admin/reports/doctor_wise_bill_report',['consults'=>$consults,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function department_admission_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['department'] = DB::table('hospital_sub_departments');
        
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            if($post_data['department_id']!=null)
            {
                $page_data['department']->where(['id'=>$post_data['department_id']]);
            }
            $page_data['department'] = $page_data['department']->orderBy('name')->where('status',1)->get();
            // dd($post_data);whereBetween('created_at',[$from_date,$to_date])->
            $page_data['results'] = [];
            foreach($page_data['department'] as $department)
            {
                /////  variables for opd_ipd_module
                $opd_results =[]; $ipd_results = [];
                $total_opd_bill_amount=0;$total_opd_discount_amount=0;$total_opd_paid_amount=0; $total_opd_out_standing=0;
                $total_ipd_bill_amount=0; $total_ipd_discount_amount=0; $total_ipd_paid_amount=0;$total_ipd_out_standing=0;
                if($post_data['opd_ipd_module']==null || $post_data['opd_ipd_module']=='opd')
                {
                    // all opd records as per department id
                    $opd_results = DB::table('opd_consultations')->select('id','member_code','op_id','department_id')->where(['department_id'=>$department->id,'consultation_type'=>'internal'])->whereBetween('created_at',[$from_date,$to_date])->get();
                    // opd transaction details
                    
                    foreach($opd_results as $opd_conslt)
                    {
                        if($department->id==$opd_conslt->department_id)
                        {
                            $opd_bill_detail = HospitalController::get_opd_bill_details_by_opid_uhid($opd_conslt->op_id,$opd_conslt->member_code);
                            $total_opd_bill_amount += $opd_bill_detail['all_total_charge'];
                            $total_opd_discount_amount += $opd_bill_detail['all_total_discount'];
                            $total_opd_paid_amount += $opd_bill_detail['all_total_paid_amt'];
                            $total_opd_out_standing += $opd_bill_detail['all_total_outstanding_amount'];
                        }
                        
                    }
                }
                if($post_data['opd_ipd_module']==null || $post_data['opd_ipd_module']=='ipd')
                {
                    // all ipd records as per department id
                    $ipd_results = DB::table('ipd_consultations')->select('id','member_code','ip_id','department_id')->where(['department_id'=>$department->id,'consultation_type'=>'internal'])->whereBetween('created_at',[$from_date,$to_date])->get();
                    
                    foreach($ipd_results as $ipd_result)
                    {
                        if($department->id==$ipd_result->department_id)
                        {
                            $ipd_bill_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipd_result->ip_id, $ipd_result->member_code);
                            $total_ipd_bill_amount += $ipd_bill_detail['totalHospitalServiceCharge'] + $ipd_bill_detail['totalPharmacyCharge'] + $ipd_bill_detail['totalPackageCharge'];
                            $total_ipd_discount_amount += $ipd_bill_detail['totalHospitalDiscount'] + $ipd_bill_detail['totalPharmacyDiscountAmt'];
                            $total_ipd_paid_amount += $ipd_bill_detail['totalPaidAmount'];
                            $total_ipd_out_standing += $ipd_bill_detail['totalDueAmount'];
                            
                        }
                    }
                }

                $page_data['results'][] = [
                    'department'=>@$department->name,
                    'opd_count'=>count(@$opd_results),
                    'ipd_count'=>count(@$ipd_results),
                    'total_bill'=>@$total_opd_bill_amount + @$total_ipd_bill_amount,
                    'total_discount'=>@$total_opd_discount_amount + @$total_ipd_discount_amount,
                    'total_paid'=>@$total_opd_paid_amount + @$total_ipd_discount_amount,
                    'total_out_standing'=>@$total_opd_out_standing + @$total_ipd_out_standing,
                ];
            }
            return view('admin/reports/department_admission_summary',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('admin/reports/department_admission_summary',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function doctor_admission_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['doctor'] = DB::table('members');
        
        if($post_data = $request->all())
        {
            $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            // dd($post_data);//whereBetween('created_at',[$from_date,$to_date])->
            if($post_data['doctor_id']!=null)
            {
                $page_data['doctor']->where(['member_code'=>$post_data['doctor_id']]);
            }
            $page_data['doctor'] = $page_data['doctor']->select('id','member_code','status','first_name','middle_name','last_name','department_id')->orderBy('first_name')->get();
            
            $page_data['results'] = [];
            foreach($page_data['doctor'] as $doctor)
            {
                /////  variables for opd_ipd_module
                @$department_name = get_hospital_sub_department_by_id($doctor->department_id)->name;
                $opd_results =[]; $ipd_results = [];
                $total_opd_bill_amount=0;$total_opd_discount_amount=0;$total_opd_paid_amount=0; $total_opd_out_standing=0;
                $total_ipd_bill_amount=0; $total_ipd_discount_amount=0; $total_ipd_paid_amount=0;$total_ipd_out_standing=0;
                if($post_data['opd_ipd_module']==null || $post_data['opd_ipd_module']=='opd')
                {
                    // all opd records as per department id
                    $opd_results = DB::table('opd_consultations')->select('id','member_code','op_id','department_id','doctor_id')->where(['doctor_id'=>$doctor->member_code,'consultation_type'=>'internal'])->whereBetween('created_at',[$from_date,$to_date])->get();
                    // opd transaction details
                    
                    foreach($opd_results as $opd_conslt)
                    {
                        if($doctor->member_code==$opd_conslt->doctor_id)
                        {
                            $opd_bill_detail = HospitalController::get_opd_bill_details_by_opid_uhid($opd_conslt->op_id,$opd_conslt->member_code);
                            $total_opd_bill_amount += $opd_bill_detail['all_total_charge'];
                            $total_opd_discount_amount += $opd_bill_detail['all_total_discount'];
                            $total_opd_paid_amount += $opd_bill_detail['all_total_paid_amt'];
                            $total_opd_out_standing += $opd_bill_detail['all_total_outstanding_amount'];
                        }
                        
                    }
                }
                if($post_data['opd_ipd_module']==null || $post_data['opd_ipd_module']=='ipd')
                {
                    // all ipd records as per department id
                    $ipd_results = DB::table('ipd_consultations')->select('id','member_code','ip_id','department_id','department_name','doctor_id')->where(['doctor_id'=>$doctor->member_code,'consultation_type'=>'internal'])->whereBetween('created_at',[$from_date,$to_date])->get();
                    
                    foreach($ipd_results as $ipd_result)
                    {
                        if($doctor->member_code==$ipd_result->doctor_id)
                        {
                            $ipd_bill_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipd_result->ip_id, $ipd_result->member_code);
                            $total_ipd_bill_amount += $ipd_bill_detail['totalHospitalServiceCharge'] + $ipd_bill_detail['totalPharmacyCharge'] + $ipd_bill_detail['totalPackageCharge'];
                            $total_ipd_discount_amount += $ipd_bill_detail['totalHospitalDiscount'] + $ipd_bill_detail['totalPharmacyDiscountAmt'];
                            $total_ipd_paid_amount += $ipd_bill_detail['totalPaidAmount'];
                            $total_ipd_out_standing += $ipd_bill_detail['totalDueAmount'];
                        }
                    }
                }
                if(count(@$ipd_results)>0 || count(@$opd_results)>0){
                    $page_data['results'][] = [
                        'doctor'=>@$doctor->first_name.' '.@$doctor->middle_name.' '.@$doctor->last_name,
                        'department_name'=>$department_name,
                        'opd_count'=>count(@$opd_results),
                        'ipd_count'=>count(@$ipd_results),
                        'total_bill'=>@$total_opd_bill_amount + @$total_ipd_bill_amount,
                        'total_discount'=>@$total_opd_discount_amount + @$total_ipd_discount_amount,
                        'total_paid'=>@$total_opd_paid_amount + @$total_ipd_discount_amount,
                        'total_out_standing'=>@$total_opd_out_standing + @$total_ipd_out_standing,
                    ];
                }
            }
            return view('admin/reports/doctor_admission_summary',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('admin/reports/doctor_admission_summary',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function company_discharge_summary(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['company'] = DB::table('tpa_masters');
        
        if($post_data = $request->all())
        {
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            if($post_data['company_id']!=null)
            {
                $page_data['company']->where(['id'=>$post_data['company_id']]);
            }
            $page_data['company'] = $page_data['company']->orderBy('credit_compay')->where('status',1)->get();
            // dd($post_data);whereBetween('created_at',[$from_date,$to_date])->
            $page_data['results'] = [];
            foreach($page_data['company'] as $company)
            {
                // all ipd records as per department id
                $ipd_results = DB::table('ipd_consultations')->select('id','member_code','ip_id','department_id','company_id')->where(['company_id'=>$company->id,'consultation_type'=>'internal'])->where('status',3)->whereBetween('update_timestamp',[$from_date,$to_date])->get();
                $total_ipd_bill_amount=0; $total_ipd_discount_amount=0; $total_ipd_paid_amount=0;$total_ipd_out_standing=0; $total_ipd_write_off=0;
                foreach($ipd_results as $ipd_result)
                {
                    if($company->id==$ipd_result->company_id)
                    {
                        $ipd_bill_detail = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipd_result->ip_id, $ipd_result->member_code);
                        // echo "<pre>";print_r($ipd_bill_detail); die();
                        $total_ipd_bill_amount += $ipd_bill_detail['totalHospitalServiceCharge'] + $ipd_bill_detail['totalPharmacyCharge'] + $ipd_bill_detail['totalPackageCharge'];
                        $total_ipd_discount_amount += $ipd_bill_detail['totalHospitalDiscount'] + $ipd_bill_detail['totalPharmacyDiscountAmt'];
                        $total_ipd_paid_amount += $ipd_bill_detail['totalPaidAmount'];
                        $total_ipd_out_standing += $ipd_bill_detail['totalDueAmount'];
                        $total_ipd_write_off += $ipd_bill_detail['write_of_amount'];
                        
                    }
                }

                $page_data['results'][] = [
                    'company'=>@$company->credit_compay,
                    'total_patient'=>count(@$ipd_results),
                    'total_bill'=>@$total_ipd_bill_amount,
                    'total_paid'=>@$total_ipd_paid_amount,
                    'total_discount'=>@$total_ipd_discount_amount,
                    'total_out_standing'=>@$total_ipd_out_standing,
                    'total_write_off'=>@$total_ipd_write_off,
                ];
            }
            return view('admin/reports/company_discharge_summary',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            return view('admin/reports/company_discharge_summary',['page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
}
