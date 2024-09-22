<?php

namespace App\Http\Controllers\Incentive;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Controllers\HospitalController;

use App\Models\IPD\IPD_Consultation;
use App\Models\Marketing\{
    MarketingProMaster,
    MarketingOpdIpdReferralCommission,
};
use App\Models\Incentive\{
    Incentive_doctor_incentive,
    Incentive_doctor_incentive_cart,
};
use App\Models\Referral_by_master;
use DateTime;
use DB;

error_reporting(0);


class TransactionController extends Controller
{
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
        $this->store_time_stamp = time();
        $this->uuid = Str::uuid()->toString();
    }
    function doctorIncentive(Request $request)
    {
        $page_data = get_current_page_data();
        $page_data['pro'] = MarketingProMaster::select('id','name')->where('status',1)->orderBy('id','DESC')->orderBy('name')->get();
        $page_data['referral'] = Referral_by_master::select('id','name')->where('status',1)->orderBy('name','DESC')->get();
        if($post_data = $request->all())
        {
            // $from_date = date("Y-m-d 00:00:00", strtotime($post_data['from_date']));
            // $to_date = date("Y-m-d 23:59:59", strtotime($post_data['to_date']));
            $from_date = strtotime($post_data['from_date'].' 00:00:00');
            $to_date = strtotime($post_data['to_date'].' 23:59:59');
            $consult = IPD_Consultation::query();
            if($post_data['doctor_id'] != '')
            {
                $consult->where(['doctor_id'=>$post_data['doctor_id']]);
            }
             if($post_data['ipid'] != '')
            {
                $consult->where(['ip_id'=>$post_data['ipid']]);
            }
            // $consults = $consult->select('id','ip_id','member_code','company_id','company_name','department_id','created_at','update_timestamp','referred_by_id','doctor_id','department_name','created_at','patient_full_name')->whereBetween('created_at',[$from_date,$to_date])->where(['consultation_type'=>'internal','status'=>3])->get();
            $consults = $consult->select('ipd_consultations.id as ipd_id','ip_id','ipd_consultations.member_code as ipd_member_code','company_id','company_name','ipd_consultations.department_id as ipd_department_di','ipd_consultations.created_at as ipd_created_at','update_timestamp','referred_by_id','doctor_id','department_name','patient_full_name','ipd_consultations.status as ipd_status',

            ##### get members table columns 
            'current_salary','incentive_percent'
            )
            ->join('members','ipd_consultations.doctor_id','=','members.member_code')
            ->whereBetween('ipd_consultations.update_timestamp',[$from_date,$to_date])->where(['consultation_type'=>'internal','ipd_consultations.status'=>3])->groupBy('ip_id')->get();

            return view('incentive/transaction/doctorIncentive',['consults'=>$consults,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $consults = array();$services = array();
            return view('incentive/transaction/doctorIncentive',['consults'=>$consults,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function storeDoctorIncentive(Request $request)
    {
        if($request->post())
        {
            $validated = $request->validate([
                'doctor_id' => 'required',
                // 'ipid' => 'required',
            ]);
            $receipt_no =get_today_order_id('REC', 'incentive_doctor_incentives');
            $flat_status=0;
            if(count($request->ipid)>0)
            {
                // if($request->submit=='accept')
                // {
                //     $doctor = get_member_selected_rows_by_member_code($request->doctor_id);
                //     ##########  start calculate incentive amount  ##########
                //     for($j=0; $j<count($request->ipid); $j++)
                //     {   
                //         ##### get ipid
                //         $ip_id =  $request->ipid[$j];
                //         ##### get ipd patient details by ipid
                //         $ipd_qry = get_ipd_consultations_selected_row_by_ipid($ip_id);
                //         $ipd_detail = get_ipd_consultations_selected_row_by_ipid($ip_id);
                //         $get_ipd_bill = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ip_id, $ipd_detail->member_code);
                //         if($ipd_qry->doctor_id==$request->doctor_id)
                //         {
                //             ##### get incentive results as per comapnay
                //             $get_incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$ipd_detail->company_id])->get();
                //             ####  loop for get incentive status
                //             $patient_hospital_charge_for_incentive = 0;
                //             $patient_pharmacy_charge_for_incentive = 0;
                //             $patient_implant_charge_for_incentive = 0;
                //             foreach($get_incentives as $get_incentive)
                //             {
                //                 $incentive_status_check = '';
                //                 ######### check incentive free or paid  ##########
                //                 ##### if paid then add other charges as per selection
                //                 $incentive_for = $get_incentive->incentive_for;
                //                 if($get_incentive->incentive_for=='free_paid' && $get_incentive->permission_status==1)
                //                 {
                //                     $incentive_status_check='Paid';
                //                 }
                //                 ##### if free then incentive charge is 1000/-
                //                 if($get_incentive->incentive_for=='free_paid' && $get_incentive->permission_status==0)
                //                 {
                                    
                //                     $incentive_status_check='Free';
                //                 }
                //                 ##### get hospital incentive status
                //                 if($get_incentive->incentive_for=='hospital' && $get_incentive->permission_status==1)
                //                 {
                //                     $hospital_incentive_status=1;
                //                     $patient_hospital_charge_for_incentive = $get_ipd_bill['totalHospitalChargeAfterDiscount'];
                //                 }
                //                 ##### get hospital incentive status
                //                 if($get_incentive->incentive_for=='pharmacy' && $get_incentive->permission_status==1)
                //                 {
                //                     $pharmacy_incentive_status=1;
                //                     $patient_pharmacy_charge_for_incentive = $get_ipd_bill['totalPharmacyCharge'] - $get_ipd_bill['total_pharmacy_implant_charge'];
                //                 }
                //                 ##### get hospital incentive status
                //                 if($get_incentive->incentive_for=='implant' && $get_incentive->permission_status==1)
                //                 {
                //                     $implant_incentive_status=1;
                //                     $patient_implant_charge_for_incentive = $get_ipd_bill['total_pharmacy_implant_charge'];
                //                 }
                //             }
                //             $patient_total_charge_for_incentive_check = 0;
                //             if($incentive_status_check=="Free")
                //             {
                //                 $free_patient_total_charge_for_incentive_check=1000;
                                
                //             }
                //             else
                //             {
                //                 $free_patient_total_charge_for_incentive_check = 0;
                //             }
                //             if($incentive_status_check=="Paid")
                //             {
                //                 $patient_total_charge_for_incentive_check = ((($get_ipd_bill['totalPaidAmount'] + $get_ipd_bill['totalTdsAmount']) - $get_ipd_bill['totalRefundAmount']) + $get_ipd_bill['totalDueAmount']) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                                
                //                 // $patient_bill_calculation = ((($get_ipd_bill['totalPaidAmount'] + $get_ipd_bill['totalTdsAmount']) - $get_ipd_bill['totalRefundAmount']) + $get_ipd_bill['totalDueAmount']);
                //                 // $incentive_calculation = ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                //                 // echo $patient_bill_calculation.' :-: '.$patient_total_charge_for_incentive_check.' :-: '.$incentive_calculation.'<br>';
                //                 // echo $patient_total_charge_for_incentive_check.'<br>';
                //             }
                //             $total_patient_total_charge_for_incentive_check += $patient_total_charge_for_incentive_check;
                //             $total_free_patient_total_charge_for_incentive_check += $free_patient_total_charge_for_incentive_check;
                //         }
                //     }
                    
                //     $doctor_incentive_amount = (($total_patient_total_charge_for_incentive_check - $doctor->current_salary)*$doctor->incentive_percent)/100;
                //     // echo round($total_free_patient_total_charge_for_incentive_check);
                //     // dd($request->post());
                //     ##########  close calculate incentive amount  ##########
                //     if($doctor->current_salary>(round($total_patient_total_charge_for_incentive_check + $total_free_patient_total_charge_for_incentive_check)))
                //     {
                //         return redirect('incentive/transaction/doctor-incentive')->with('error','Net Collection Amount is less then Doctor Salary Amount.');
                        
                //     }
                // }
                
                for($i=0; $i<count($request->ipid); $i++)
                {
                    ##### get ipid
                    $ipid =  $request->ipid[$i];
                    ##### get ipd patient details by ipid
                    $ipd_qry = get_ipd_consultations_selected_row_by_ipid($ipid);
                    ##### get doctor details by doctor code
                    $doctor = get_member_selected_rows_by_member_code($ipd_qry->doctor_id);
                    ##### check doctor incentive cart row by ipid
                    $incentive_cart = Incentive_doctor_incentive_cart::where(['ipid_opid'=>$ipid])->first();
                    ##### get ipd transaction details by ipid and uhid
                    $ipd_bill = HospitalController::get_ipd_current_ipd_bill_amount_by_ipid_uhid($ipid, $ipd_qry->member_code);

                    ##### variable for patient hospital & pharmacy charge
                    $incentive_hospital_charge=0;$incentive_pharmacy_charge=0;$incentive_implant_charge=0;
                    ##########  calculate incentive amount  #########
                    ##### variable for calculate incentive amount 
                    $incentive_status=''; $total_incentive_amount=0;
                    $hospital_incentive_status=0;$pharmacy_incentive_status=0;$implant_incentive_status=0;
                    ##### get incentive results as per comapnay
                    $check_incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$ipd_qry->company_id])->get();
                    ####  loop for get incentive status
                    $patient_hospital_charge_for_incentive = 0;
                    $patient_pharmacy_charge_for_incentive = 0;
                    $patient_implant_charge_for_incentive = 0;
                    foreach($check_incentives as $check_incentive)
                    {
                        ######### check incentive free or paid  ##########
                        ##### if paid then add other charges as per selection
                        $incentive_for = $check_incentive->incentive_for;
                        if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==1)
                        {
                            $incentive_status='Paid';
                        }
                        ##### if free then incentive charge is 1000/-
                        if($check_incentive->incentive_for=='free_paid' && $check_incentive->permission_status==0)
                        {   
                            
                            $incentive_status='Free';
                        }
                        ##### get hospital incentive status
                        if($check_incentive->incentive_for=='hospital' && $check_incentive->permission_status==1)
                        {
                            $hospital_incentive_status=1;
                            $patient_hospital_charge_for_incentive = $ipd_bill['totalHospitalChargeAfterDiscount'];
                        }
                        ##### get hospital incentive status
                        if($check_incentive->incentive_for=='pharmacy' && $check_incentive->permission_status==1)
                        {
                            $pharmacy_incentive_status=1;
                            $patient_pharmacy_charge_for_incentive = $ipd_bill['totalPharmacyCharge'] - $ipd_bill['total_pharmacy_implant_charge'];
                        }
                        ##### get hospital incentive status
                        if($check_incentive->incentive_for=='implant' && $check_incentive->permission_status==1)
                        {
                            $implant_incentive_status=1;
                            $patient_implant_charge_for_incentive = $ipd_bill['total_pharmacy_implant_charge'];
                        }
                    }
                    $patient_total_charge_for_incentive=0;
                    if($incentive_status=="Free")
                    {
                        $free_patient_total_charge_for_incentive=1000;
                    }
                    else
                    {
                        $free_patient_total_charge_for_incentive = 0;
                    }
                    if($incentive_status=="Paid")
                    {
                        $patient_total_charge_for_incentive = ((($ipd_bill['totalPaidAmount'] + $ipd_bill['totalTdsAmount']) - $ipd_bill['totalRefundAmount']) + $ipd_bill['totalDueAmount']) - ($patient_hospital_charge_for_incentive + $patient_pharmacy_charge_for_incentive + $patient_implant_charge_for_incentive);
                        $doctor_incentive_percent = $doctor->incentive_percent;

                        $total_incentive_amount = (($patient_total_charge_for_incentive - $doctor_current_fee)*$doctor_incentive_percent)/100;
                    }
                    
                    if($ipd_qry==true && $ipd_qry->doctor_id ==$request->doctor_id && $incentive_cart==false)
                    {
                        $flat_status=1;
                        $insIDIC = new Incentive_doctor_incentive_cart;
                        $insIDIC->uid = Str::uuid()->toString();
                        $insIDIC->receipt_no = $receipt_no;
                        $insIDIC->order_id  = mt_rand().time().$i;
                        $insIDIC->uhid = $ipd_qry->member_code;
                        $insIDIC->ipid_opid = $ipd_qry->ip_id;
                        $insIDIC->patient_name = $ipd_qry->patient_full_name;
                        $insIDIC->doctor_id = $request->doctor_id;
                        $insIDIC->doctor_name = $doctor->first_name.' '.$doctor->middle_name.' '.$doctor->last_name;
                        $insIDIC->department_id = $ipd_qry->department_id;
                        $insIDIC->department_name = $ipd_qry->department_name;
                        $insIDIC->company_id = $ipd_qry->company_id;
                        $insIDIC->company_name = $ipd_qry->company_name;
                        $insIDIC->ipd_paid_amt = round($ipd_bill['totalPaidAmount']);
                        $insIDIC->ipd_tds_amount = round($ipd_bill['totalTdsAmount']);
                        $insIDIC->ipd_refund_amount = round($ipd_bill['totalRefundAmount']);
                        $insIDIC->ipd_hospital_amt = round($ipd_bill['totalHospitalServiceCharge']);
                        $insIDIC->ipd_hospital_discount = round($ipd_bill['totalHospitalDiscount']);
                        $insIDIC->ipd_pharmacy_amt = round($ipd_bill['totalPharmacyCharge'] - $ipd_bill['total_pharmacy_implant_charge']);
                        $insIDIC->ipd_pharmacy_discount = round($ipd_bill['totalPharmacyDiscountAmt'] - $ipd_bill['total_pharmacy_implant_discount_amt']);
                        $insIDIC->ipd_implant_amt = round($ipd_bill['total_pharmacy_implant_charge']);
                        $insIDIC->ipd_implant_discount = round($ipd_bill['total_pharmacy_implant_discount_amt']);
                        $insIDIC->ipd_due_amount = round($ipd_bill['totalDueAmount']);
                        $insIDIC->incentive_hospital_status = $hospital_incentive_status;
                        $insIDIC->incentive_pharmacy_status = $pharmacy_incentive_status;
                        $insIDIC->incentive_implant_status = $implant_incentive_status;
                        $insIDIC->total_commission_amount = $total_incentive_amount;
                        $insIDIC->center_code = Auth()->User()->center_code;
                        $insIDIC->created_by_id = Auth()->User()->id;
                        $insIDIC->created_by_name = Auth()->User()->name;
                        $insIDIC->status = ($request->submit=='accept') ? 1 : 0;
                        $insIDIC->time_stamps = time();
                        $insIDIC->save();
                        ###### calculate total amount #####
                        $total_paid_amount += round($ipd_bill['totalPaidAmount']);
                        $total_tds_amount += round($ipd_bill['totalTdsAmount']);
                        $total_refund_amount += round($ipd_bill['totalRefundAmount']);
                        $total_hosptal_charge += round($ipd_bill['totalHospitalServiceCharge']);
                        $total_hosptal_discount += round($ipd_bill['totalHospitalDiscount']);
                        $total_pharmacy_charge += round($ipd_bill['totalPharmacyCharge'] - $ipd_bill['total_pharmacy_implant_charge']);
                        $total_pharmacy_discount += round($ipd_bill['totalPharmacyDiscountAmt'] - $ipd_bill['total_pharmacy_implant_discount_amt']);
                        $total_implant_charge += round($ipd_bill['total_pharmacy_implant_charge']);
                        $total_implant_discount += round($ipd_bill['total_pharmacy_implant_discount_amt']);
                        $total_due_amount += round($ipd_bill['totalDueAmount']);
                        $total_patient_total_charge_for_incentive += $patient_total_charge_for_incentive;
                        $total_free_patient_total_charge_for_incentive += $free_patient_total_charge_for_incentive;
                    }
                }
            }
            if($flat_status==1)
            {
                
                $doctor_incentive_amount = (($total_patient_total_charge_for_incentive - $doctor->current_salary)*$doctor->incentive_percent)/100;
                $doctor_incentive_amount = ($doctor_incentive_amount>0) ? $doctor_incentive_amount : 0;
                
                $insIDI = new Incentive_doctor_incentive;
                $insIDI->uid = Str::uuid()->toString();
                $insIDI->receipt_no = $receipt_no;
                $insIDI->doctor_id	= $request->doctor_id;
                $insIDI->doctor_name = $doctor->first_name.' '.$doctor->second_name.' '.$doctor->last_name;
                $insIDI->department_id = $ipd_qry->department_id;
                $insIDI->department_name = $ipd_qry->department_name;
                $insIDI->total_paid_amt = $total_paid_amount;
                $insIDI->total_tds_amount = $total_tds_amount;
                $insIDI->total_refund_amount = $total_refund_amount;
                $insIDI->total_hospital_amt = $total_hosptal_charge;
                $insIDI->total_hospital_discount = $total_hosptal_discount;
                $insIDI->total_pharmacy_amt = $total_pharmacy_charge;
                $insIDI->total_pharmacy_amt = $total_pharmacy_discount;
                $insIDI->total_implant_amt = $total_implant_charge;
                $insIDI->total_pharmacy_discount = $total_implant_discount;
                $insIDI->total_due_amt = $total_due_amount;
                $insIDI->total_free_patient_commission_amt = $total_free_patient_total_charge_for_incentive;
                $insIDI->total_commission_amount = $doctor_incentive_amount;
                $insIDI->other_commission_amount = $request->other_incentive_amt;
                $insIDI->center_code = Auth()->User()->center_code;
                $insIDI->created_by_id = Auth()->User()->id;
                $insIDI->created_by_name = Auth()->User()->name;
                $insIDI->status = ($request->submit=='accept') ? 1 : 0;
                $insIDI->time_stamps = time();
                $insIDI->save();
            }
            return redirect('incentive/transaction/doctor-incentive')->with('success','Doctor Incentive Added Successfully.');
        }
    }
    function doctorIncentiveInvoice($uid,$time_stamps)
    {
        $page_data = get_current_page_data();
        $page_data['row'] = Incentive_doctor_incentive::where(['uid'=>$uid,'time_stamps'=>$time_stamps])->first();
        $page_data['results'] = Incentive_doctor_incentive_cart::where(['receipt_no'=>$page_data['row']->receipt_no])->get();
        return view('incentive/transaction/doctorIncentiveInvoice',['page_data'=>$page_data,'uid'=>$uid,'time_stamps'=>$time_stamps]);
    }
}
