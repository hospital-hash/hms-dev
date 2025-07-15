<?php error_reporting(0);?>
<!DOCTYPE html>
<html>
<style>
    body{font-size:20px;}
    

</style>
<body>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000"; " >
        <tbody>
            <tr>
                <td colspan="2">
                    <div class="logo-sec">
                        <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png"  style="height: 70px; width: auto; margin-top: 5px;">
                    </div>
                    <!-- <div class="logo-sec" style="float:right;">
                        <img src="{{ public_path('assets/login')}}/images/pdfrightimg.png"  style="height: 70px; width: auto; margin-top: 5px; float:right;">
                    </div> -->
                    <hr>
                </td>
                
            </tr>
        
            <tr>
                <td colspan="2" align="center"><strong style="font-size:20px;">Discharge Summary</strong></td>
            </tr>
        </tbody>
    </table>
    <?php 
        if($result->type=='ipd')
        {
            $company = get_company_by_id(get_ipd_consultations_by_id($result->opid_ipid)->company_id)->credit_compay;
            $ward = get_sub_ward_by_id(get_ipd_consultations_by_id($result->opid_ipid)->sub_ward_id)->name;
            $bed = get_ipd_consultations_by_id($result->opid_ipid)->bed_name;
            $doctor = get_member_by_code(get_ipd_consultations_by_id($result->opid_ipid)->doctor_id)->first_name.' '.get_member_by_code(get_ipd_consultations_by_id($result->opid_ipid)->doctor_id)->middle_name.' '.get_member_by_code(get_ipd_consultations_by_id($result->opid_ipid)->doctor_id)->last_name;
            $department = get_ipd_consultations_by_id($result->opid_ipid)->department_name;
            $date_of_addmission = get_ipd_consultations_by_id($result->opid_ipid)->created_at;

        }
        if($result->type=='opd')
        {
            $company = get_company_by_id(get_opd_consultations_by_id($result->opid_ipid)->company_id)->credit_compay;;
            $ward = '';
            $bed = '';
            $doctor =  get_member_by_code(get_opd_consultations_by_id($result->opid_ipid)->doctor_id)->first_name.' '.get_member_by_code(get_opd_consultations_by_id($result->opid_ipid)->doctor_id)->middle_name.' '.get_member_by_code(get_opd_consultations_by_id($result->opid_ipid)->doctor_id)->last_name;
            $department = get_hospital_sub_department_by_id(get_ipd_consultations_by_id($result->opid_ipid)->department_id)->name;
            $date_of_addmission = get_opd_consultations_by_id($result->opid_ipid)->created_at;
        }
    ?>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000"; ">
        <tbody>        
           
            <tr>
                <td width="25%">UHID</td>
                <td width="25%">: {{$result->uhid}}</td>
                <td width="25%">ID</td>
                <td width="25%">: {{$result->opid_ipid}}</td>
            </tr>
            <tr>
                <td width="25%">Patient Name</td>
                <td width="25%">: {{
                    get_patient_by_patient_code($result->uhid)->title.' '.
                    get_patient_by_patient_code($result->uhid)->first_name.' '.
                    get_patient_by_patient_code($result->uhid)->middle_name.' '.
                    get_patient_by_patient_code($result->uhid)->last_name
                }}</td>
                <td width="25%">Age /Gender</td>
                <td width="25%">: 
                    {{
                        get_patient_by_patient_code($result->uhid)->days.' '.
                        get_patient_by_patient_code($result->uhid)->no_of_month_or_year.' '.
                        get_patient_by_patient_code($result->uhid)->month_year
                    }}/
                    {{
                        get_gender_by_id(get_patient_by_patient_code($result->uhid)->gender_id)->name
                    }}
                </td>
            </tr>
            <tr>
                <td width="25%">Marital Status</td>
                <td width="25%">: {{@get_maritals_by_id(get_patient_by_patient_code($result->uhid)->marital_id)->name}}</td>
                <td width="25%">Patient Type</td>
                <td width="25%">: {{@$result->age}}</td>
            </tr>
            <tr>
                <td width="25%">Address</td>
                <td width="25%">: {{@get_patient_by_patient_code($result->uhid)->local_address}} {{get_patient_by_patient_code($result->uhid)->pin_code}}</td>
                <td width="25%">Religion</td>
                <td width="25%">: {{@get_religions_by_id(get_patient_by_patient_code($result->uhid)->religion_id)->name}}</td>
                
            </tr>
            <tr>
                <td width="25%">Company </td>
                <td width="25%">: {{$company}}</td>
                <td width="25%">Ward/Bed</td>
                <td width="25%">: {{$ward.'/ '.$bed}}</td>
            </tr>
            <tr>
                <td width="25%">Consulting Doctor</td>
                <td width="25%">:Dr. {{$doctor}}</td>
                <td width="25%">Department</td>
                <td width="25%">: {{$department}}</td>
            </tr>
            <tr>
                <td width="25%">Date Of Admission</td>
                <td width="25%">: {{$date_of_addmission}}</td>
                <td width="25%">Date Of Discharge</td>
                <td width="25%">: {{$result->date_of_discharge}}</td>
            </tr>
        </tbody>
    </table>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000"; ">
        <tbody>       
            @if($result->final_diagnosis)
            <tr>
                <td width="25%"><strong>Final Diagnosis </strong></td>
                <td width="75%">: {{$result->final_diagnosis}}</td>
            </tr> 
            @endif
            @if($result->chief_complain_id)
            <tr>
                <td width="25%"><strong>Chief Complaints </strong></td>
                <td width="75%">: 
                    @foreach(get_mrd_chief_complains() as $chief_complain)
                        @if(in_array($chief_complain->id,explode(', ', @$result->chief_complain_id)))
                            {{$chief_complain->name}}
                        @endif
                    @endforeach  
                </td>
            </tr>
            @endif
            @if($result->present_complaints_id)
            <tr>
                <td width="25%"><strong>Present Complaints</strong></td>
                <td width="75%">: 
                    @foreach(get_mrd_present_complaints() as $present_complain)
                        @if(in_array($present_complain->id,explode(', ', @$result->present_complaints_id)))
                            {{$present_complain->name}}
                        @endif
                    @endforeach 
                </td>
            </tr>
            @endif
            @if($result->medical_history_text)
            <tr>
                <td width="25%"><strong>Medical History</strong></td>
                <td width="75%">: {{$result->medical_history_text}}</td>
            </tr>
            @endif
            @if($result->family_history_text)
            <tr>
                <td width="25%"><strong>Family History</strong></td>
                <td width="75%">: {{$result->family_history_text}}</td>
            </tr>
            @endif
            @if($result->operative_note_text)
            <tr>
                <td width="25%"><strong>Operative Note</strong></td>
                <td width="75%">: {{$result->operative_note_text}}</td>
            </tr>
            @endif
            @if($result->treatment_given_text)
            <tr>
                <td width="25%"><strong>Treatment Given</strong></td>
                <td width="75%">: {{$result->treatment_given_text}}</td>
            </tr>
            @endif
            @if($result->investigation)
            <tr>
                <td width="25%"><strong>Investigation</strong></td>
                <td width="75%">: {{$result->investigation}}</td>
            </tr>
            @endif
            @if($result->nature_of_discharge)
            <tr>
                <td width="25%"><strong>Nature Of Discharge</strong></td>
                <td width="75%">: {{get_mrd_discharge_types_by_id($result->nature_of_discharge)->name}}</td>
            </tr>
            @endif
            @if(count($drug_davs)>0)
            <tr>
                <td width="25%"><strong>Drug Advice</strong></td>
                <td width="75%">: </td>
            </tr>
            
            <tr>
                <td colspan="2" width="100%">
                    <table class="table" width="100%">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Medicine</th>
                                <th scope="col">Advice</th>
                                <th scope="col">Days</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i=1 @endphp
                            @foreach($drug_davs as $drug_dav)
                            <tr>
                                <th scope="row">{{$i++}}</th>
                                <td align="center">{{$drug_dav->item_name}}</td>
                                <td align="center">{{$drug_dav->drug_adv_name}}</td>
                                <td align="center">{{$drug_dav->duragion_session.'-'.$drug_dav->duragion_time}}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </td>
            </tr>
            @endif
            @if($result->diet_advice)
            <tr>
                <td width="25%"><strong>Diet Advice</strong></td>
                <td width="75%">: {{$result->diet_advice}}</td>
            </tr>
             @endif
            @if($result->other_information)
            <tr>
                <td width="25%"><strong>Other Information</strong></td>
                <td width="75%">: {{$result->other_information}}</td>
            </tr>
             @endif
            @if($result->follow_up)
            <tr>
                <td width="25%"><strong>Follow Up</strong></td>
                <td width="75%">: {{$result->follow_up}}</td>
            </tr>
             @endif
            @if($result->follow_up_date)
            <tr>
                <td width="25%"><strong>Follow Up Date</strong></td>
                <td width="75%">: {{$result->follow_up_date}}</td>
            </tr>
             @endif
             <tr>
                <td colspan="2" align="center"><strong>In case of emergency contact on 9305100014</strong></td>
            </tr>
            <tr>
                <td><strong>Operator<strong>: {{$result->created_by_name}}
                </td>
                <td style="float:right;"><strong>Signature<strong><br>
                    <strong>Print Date</strong>: <?php echo date("d-m-Y i:s");?>
                </td>
            </tr>
        </tbody>
    </table>
</body>
</html>