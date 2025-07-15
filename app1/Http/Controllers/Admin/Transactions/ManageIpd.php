<?php

namespace App\Http\Controllers\Admin\Transactions;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\IPD\MasterIPDController;
use DB;
use QRCode;
use App\Models\IPD\{
    IPD_bed_transfer,
    IPD_company_ward_change,
    Ipd_Doctor_Transfer,
    IPD_service_cart,
    IPD_service,
    IPD_service_session_cart,
    IPD_transaction,
    IPD_Payment,
    IPD_Consultation,
    Ipd_package_session_cart,
    Ipd_package,
    Ipd_package_cart,
    IpdTpaPacakageSessionCart,
    IpdTpaPacakageCart,
    IpdTpaPackage,
    IpdFinalDiagnostic,
    IpdIcdEntrySessionCart,
    IpdIcdEntry,
    IpdDischargePatientModify
};

error_reporting(0);
class ManageIpd extends Controller
{
    public $order_mode = 'IPD';
    function __construct()
    {
        $this->qr_code_name = time().mt_rand(00,99);
        $this->hospital_controller = new HospitalController;
        $this->master_ipd_controller = new MasterIPDController;
    }
    function manage_ipd_admission(Request $request)
    {
        $page_data = get_current_page_data();
        if($post_data = $request->all())
        {
            $flag=0;
            $query = Patient::query();
            if($post_data['patient_role'] != '')
            {
                $flag=1;
                $query->where(['patient_code'=>$post_data['patient_role']]);
            }
            if($post_data['first_name'] != '')
            {
                $flag=1;
                $query->where(['first_name'=>$post_data['first_name']]);
            }
            if($post_data['middle_name'] != '')
            {
                $flag=1;
                $query->where(['middle_name'=>$post_data['middle_name']]);
            }
            if($post_data['last_name'] != '')
            {
                $flag=1;
                $query->where(['last_name'=>$post_data['last_name']]);
            }
            if($post_data['gnder_id'] != '')
            {
                $flag=1;
                $query->where(['gender_id'=>$post_data['gnder_id']]);
            }
            if($post_data['marital_id'] != '')
            {
                $flag=1;
                $query->where(['marital_id'=>$post_data['marital_id']]);
            }
            if($post_data['country_id'] != '')
            {
                $flag=1;
                $query->where(['country_id'=>$post_data['country_id']]);
            }
            if($post_data['state_id'] != '')
            {
                $flag=1;
                $query->where(['state_id'=>$post_data['state_id']]);
            }
            if($post_data['city_id'] != '')
            {
                $flag=1;
                $query->where(['city_id'=>$post_data['city_id']]);
            }
            if($post_data['area'] != '')
            {
                $flag=1;
                $query->where(['area'=>$post_data['area']]);
            }
            if($post_data['scheme_id'] != '')
            {
                $flag=1;
                $query->where(['scheme_id'=>$post_data['scheme_id']]);
            }
            if($post_data['email'] != '')
            {
                $flag=1;
                $query->where(['email'=>$post_data['email']]);
            }
            if($post_data['mobile'] != '')
            {
                $flag=1;
                $query->where(['mobile'=>$post_data['mobile']]);
            }
            if($post_data['other_mobile'] != '')
            {
                $flag=1;
                $query->where(['other_mobile'=>$post_data['other_mobile']]);
            }
            if($post_data['id_type'] != '')
            {
                $flag=1;
                $query->where(['id_type'=>$post_data['id_type']]);
            }
            if($post_data['id_number'] != '')
            {
                $flag=1;
                $query->where(['id_number'=>$post_data['id_number']]);
            }
            if($flag==1)
            {
                $results = $query->orderBy('id','DESC')->get();
            }
            else
            {
                $results = [];
            }
            return view('admin/transaction/manageipd/manage_ipd_admission',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
        else
        {
            $results =array();$post_data=[];
            return view('admin/transaction/manageipd/manage_ipd_admission',['results'=>$results,'page_data'=>$page_data,'post_data'=>$post_data]);
        }
    }
    function back_date_admission(Request $request)
    {
        $page_data = get_current_page_data();
        return view('admin/transaction/manageipd/back_date_admission',['page_data'=>$page_data]);
    }
    function store_back_date_admission(Request $request)
    {
        if($post_data = $request->all())
        {
            $patient = DB::table('patients')->where('patient_code',$post_data['member_code'])->first();
            $IpdConsulation = IPD_Consultation::where(['member_code'=>$post_data['member_code'],'status'=>1])->first();
            if($patient==true)
            {
                if($IpdConsulation==true)
                {
                    return redirect()->back()->with('error','This Patient already admitted in hospital.');
                }
                else
                {
                    $currentDate =  date('Y-m-d');
                    $admissionDate = substr($post_data['back_admission_date'],0,10);
                    ########## check admission date
                    $dateFormat = date_time_patterns($post_data['back_admission_date']);
                    if($admissionDate<$currentDate && $dateFormat==true)
                    {
                    
                        
                        $validated = $request->validate([
                            'appt_number' => 'required',
                            'member_code' => 'required',
                            'attendant_name' => 'required',
                            'attendant_mobile' => 'required',
                            'company_id' => 'required',
                            'department_id' => 'required',
                            'doctor_code' => 'required',
                            'sub_ward_id' => 'required',
                            'bed_id' => 'required',
                            'back_admission_date'=>"required",
                            'first_document' => 'mimes:png,jpg,jpeg,pdf|max:2048',
                            'second_document' => 'mimes:png,jpg,jpeg,pdf|max:2048'
                        ]);
                        // code for make backdate ipid
                        $start_date = $admissionDate.' 00:00:00'; 
                        $end_date =  $admissionDate.' 23:59:59';
                        $last_row = DB::table('ipd_consultations')->where('created_at','>', $start_date)->where('created_at','<', $end_date)->orderBy('id','desc')->first();
                        $order_id =  ltrim(substr($last_row->ip_id ,12),0)+1;
                        $autoIncrement = str_pad($order_id,4,"0",STR_PAD_LEFT);
                        $BackAptDate = date("dmy", strtotime($admissionDate));
                        $appointment_number = 'IPD/CONST/'.$BackAptDate.'/'.$autoIncrement;
                        $ipid = 'IPID/'.$BackAptDate.'/'.$autoIncrement;
                        // genrate qr code for ipd consultation
                        $qr_code_name = time().mt_rand(00,99);
                        $qrcode=$qr_code_name.'.png';
                        $path= website_setting()->assets.'/qr_code/ipd_consultation/'.$qr_code_name.'.png';
                        QRCode::text($qr_code_name)->setSize(8)->setMargin(2)->setOutFile($path)->png(); 
                        
                        $first_document = $request->file('first_document');
                        if($request->hasFile('first_document'))
                        {
                            $documentPath = website_setting()->assets.'/ipd/ipdConsultation';
                            $first_document_name = @time().$first_document->getClientOriginalName();
                            @$first_document->move($documentPath,$first_document_name);
                        }
                        else
                        {
                            $first_document_name = '';
                        }
                        $second_document = $request->file('second_document');
                        if($request->hasFile('second_document'))
                        {
                            $documentPath = website_setting()->assets.'/ipd/ipdConsultation';
                            $second_document_name = @time().$second_document->getClientOriginalName();
                            @$second_document->move($documentPath,$second_document_name);
                        }
                        else
                        {
                            $second_document_name = '';
                        }
                        
                        $db = new IPD_Consultation;
                        // $appointment_number = get_patient_current_ipid('IPD/CONST', 'ipd_consultations');
                        // $ipid = get_patient_current_ipid('IPID', 'ipd_consultations');
                        $db->appointment_number = $appointment_number;
                        $db->member_code = $post_data['member_code'];
                        $db->ip_id = $ipid;
                        $db->qr_code = $qrcode;
                        $db->title = $patient->title;
                        $db->first_name = $post_data['first_name'];
                        $db->middle_name = $post_data['middle_name'];
                        $db->last_name = $post_data['last_name'];
                        $db->patient_full_name = @get_patient_by_patient_code(@$post_data['member_code'])->title.' '.@get_patient_by_patient_code(@$post_data['member_code'])->first_name.' '.@get_patient_by_patient_code(@$post_data['member_code'])->middle_name.' '.@get_patient_by_patient_code(@$post_data['member_code'])->last_name;
                        $db->email = $post_data['email'];
                        $db->mobile = $post_data['mobile'];
                        $db->gender = $patient->gender_id;
                        $db->age = $post_data['age'];
                        $db->local_address = $post_data['local_address'];
                        $db->area = $post_data['area'];
                        $db->attendant_name = $post_data['attendant_name'];
                        $db->attendant_with_patient = $post_data['attendant_with_patient'];
                        $db->attendant_address = $post_data['attendant_address'];
                        $db->attendant_mobile = $post_data['attendant_mobile'];
                        $db->attendant_email = $post_data['attendant_email'];
                        $db->company_id = $post_data['company_id'];
                        $db->company_name = get_company_by_id($post_data['company_id'])->credit_compay;
                        $db->ref_letter_no = $post_data['ref_letter_no'];
                        $db->id_card_no = $post_data['id_card_no'];
                        $db->department_id = $post_data['department_id'];
                        $db->department_name = get_hospital_sub_department_by_id($post_data['department_id'])->name;
                        $db->doctor_id = $post_data['doctor_code'];
                        $db->doctor_unit_id = $post_data['doctor_unit_id'];
                        $db->sub_ward_id = $post_data['sub_ward_id'];
                        $db->bed_id = $post_data['bed_id'];
                        $db->bed_name = get_bed_by_id($post_data['bed_id'])->bed_number;
                        $db->chargeable_tariff = $post_data['chargeable_tariff'];
                        $db->treating_doctor_id = $post_data['treating_doctor'];
                        $db->mlc = $post_data['mlc'];
                        $db->remark = $post_data['remarks'];
                        $db->referred_type_id = $post_data['referral_type_id'];
                        $db->referred_by_id = $post_data['referred_by_master_id'];
                        $db->chief_complain_id = $post_data['chief_complain_id'];
                        $db->package_id = $post_data['package_id'];
                        $db->patient_type = $post_data['patient_type'];
                        $db->provisional_diagnosis = $post_data['provisional_diagnosis'];
                        $db->first_document_name = $post_data['first_document_name'];
                        $db->first_document = $first_document_name;
                        $db->second_document_name = $post_data['second_document_name'];
                        $db->second_document = $second_document_name;
                        $db->consultation_type = $patient->patient_type;
                        $db->center_code = Auth()->User()->center_code;
                        $db->user_id = Auth()->User()->id;
                        $db->user_name = Auth()->User()->name;
                        $db->timestamp = time();
                        $db->created_at = $post_data['back_admission_date'];
                        $db->updated_at = $post_data['back_admission_date'];
                        $db->save();
                        
                        ##########  insert data in hospital service transaction
                        $data['patient_mode'] = $this->order_mode;
                        $data['transaction_for'] = 'IPD Admission';
                        $data['transaction_for_type'] ='';
                        $data['transaction_for_id'] = $db->id;
                        $data['transaction_for_no'] = $appointment_number;
                        $data['uhid_wpid'] = $post_data['member_code'];
                        $data['ipid_opid'] = $ipid;
                        $data['title_id'] = $patient->title;
                        $data['title_name'] = $patient->title;
                        $data['first_name'] = $patient->first_name;
                        $data['middle_name'] = $patient->middle_name;
                        $data['last_name'] = $patient->last_name;
                        $data['dob'] = $patient->dob;
                        $data['days'] = $patient->days;
                        $data['month'] = $patient->months;
                        $data['year'] = $patient->years;
                        $data['age'] = $patient->age;
                        $data['email_id'] = $patient->email;
                        $data['gender_id'] = $patient->gender_id;
                        $data['gender_name'] = get_gender_by_id($patient->gender_id)->name;
                        $data['marital_id'] = $patient->marital_id;
                        $data['marital_name'] = get_maritals_by_id($patient->marital_id)->name;
                        $data['occupation'] = $patient->occupation;
                        $data['mobile_no'] = $patient->mobile;
                        $data['company_id'] = $post_data['company_id'];
                        $data['company_name'] = get_company_by_id($post_data['company_id'])->credit_compay;
                        
                        $data['department_id'] = $post_data['department_id'];
                        $data['department_name'] = get_hospital_sub_department_by_id($post_data['department_id'])->name;
                        $data['doctor_code'] = $post_data['doctor_code'];
                        $data['doctor_name'] = get_member_by_code($post_data['doctor_code'])->fist_name.' '.get_member_by_code($post_data['doctor_code'])->middle.' '.get_member_by_code($post_data['doctor_code'])->last_name;
                        $data['doctor_unit_id'] = $post_data['doctor_unit_id'];
                        $data['doctor_unit_name'] = get_doctor_unit_by_id($post_data['doctor_unit_id'])->unit_name;
                        $data['ward_id'] = $post_data['sub_ward_id'];
                        $data['ward_name'] = get_sub_ward_by_id($post_data['sub_ward_id'])->name;
                        $data['bed_id'] = $post_data['bed_id'];
                        $data['bed_name'] = get_bed_by_id($post_data['bed_id'])->bed_number;
                        $data['admission_type'] = $post_data['patient_type'];
                        $data['chief_complain_id_or_provisnal_diagnostic_id'] = $post_data['provisional_diagnosis'];
                        $data['chief_complain_id_or_provisnal_diagnostic_name'] = get_ipd_provisional_diagnoses_row_by_id($post_data['provisional_diagnosis'])->name;
                        $data['remkars'] = ucfirst(@$post_data['remarks']);
                        $data['guardian_for_id'] = $patient->guardian_of;
                        $data['guardian_for_name'] = $patient->guardian_of;
                        $data['guardian_name'] = $patient->guardian_name;
                        $data['blood_group_id'] = $patient->blood_group_id;
                        $data['blood_group_name'] = get_blood_group_id($patient->blood_group_id)->name;
                        $data['religion_id'] = $patient->religion_id;
                        $data['religion_name'] = get_religions_by_id($patient->religion_id)->name;
                        $data['address'] = $patient->local_address;
                        $data['country_id'] = $patient->country_id;
                        $data['country_name'] = get_country_by_id($patient->country_id)->name;
                        $data['state_id'] = $patient->state_id;
                        $data['state_name'] = get_state_by_id($patient->state_id)->name;
                        $data['city_id'] = $patient->city_id;
                        $data['city_name'] = get_city_by_id(@$patient->city_id)->name;
                        $data['area_id'] = $patient->area;
                        $data['area_name'] = get_area_with_pin_code_by_id($patient->area)->area_name;
                        $data['pin_code'] = $patient->pin_code;
                        $data['pan_no'] = $patient->pan_no;
                        $data['id_type_id'] = $patient->id_type;
                        $data['id_type_name'] = get_id_type_by_id($patient->id_type)->name;
                        $data['id_type_no'] = $patient->id_number;
                        $data['patient_type'] =$patient->patient_type;
                        $data['created_at'] = $post_data['back_admission_date'];
                        $data['updated_at'] = $post_data['back_admission_date'];
                        
                        $this->hospital_controller->store_data_in_hospital_service_transactions($data);
                        
                        ########## after ipd admission update bed master
                        $bed_id = $post_data['bed_id'];
                        $update_data['status'] = 0;
                        
                        $this->master_ipd_controller->update_bed_master($bed_id, $update_data);
                        
                        $other_url = '/ipd/ipd_consultation_receipt/'.$db->id;
                        return redirect()->back()->with(['success'=>'IPD Consultation Booked successfully.','other_url'=>$other_url]);
                    }
                    else
                    {
                        return redirect()->back()->with('error','Invalid Date or Date Format.');
                    }
                }
            }
            else
            {
                return redirect()->back()->with('error','Invalid Patient.');
            }
        }
    }
}
