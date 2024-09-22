@extends('layouts/invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', get_service_head($rows->service_head_id)->name)
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/lab_reporting/'.@$rows->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0);?>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000; ">
        <tbody>        
            <tr>
                <td width="20%" ><strong>UHID</strong><td>
                <td width="30%" >: {{@$rows->uhid}}<td>
                <td width="20%" ><strong>ID</strong><td>
                <td width="30%" >: {{@$rows->ipid_opid}}<td>
            </tr>
            <tr>
                <td width="20%"><strong>Patient</strong><td>
                <td width="30%">: {{
                    @get_patient_by_patient_code($rows->uhid)->title.' '.
                    @get_patient_by_patient_code($rows->uhid)->first_name.' '.
                    @get_patient_by_patient_code($rows->uhid)->middle_name.' '.
                    @get_patient_by_patient_code($rows->uhid)->last_name
                }}<td>
                <?php
                    $patientData = get_opd_consultations_ipd_consultation_by_id_by_type($rows->ipid_opid, strtolower($rows->service_type));
                
                ?>
                <td width="20%"><strong>Age/Gender</strong><td>
                <td width="30%">: {{$patientData['age'].' / '.
                    @get_gender_by_id(get_patient_by_patient_code($rows->uhid)->gender_id)->name
                }}<td>
            </tr>
            <?php
                if($rows->service_type=='OPD')
                {
                
                   $consult_doctor = get_member_by_code(get_opd_consultations_by_id($rows->ipid_opid)->doctor_id)->first_name.' '.get_member_by_code(get_opd_consultations_by_id($rows->ipid_opid)->doctor_id)->middle_name.' '.get_member_by_code(get_opd_consultations_by_id($rows->ipid_opid)->doctor_id)->last_name;
                   $department = get_hospital_sub_department_by_id(get_opd_consultations_by_id($rows->ipid_opid)->department_id)->name;
                   $ward_bed = 'OPD';
                   $refer_doctor = get_member_by_code(get_opd_service_cart_row_by_opid($results[0]->service_order_id)->doctor_code)->first_name.' '.get_member_by_code(get_opd_service_cart_row_by_opid($results[0]->service_order_id)->doctor_code)->middle_name.' '.get_member_by_code(get_opd_service_cart_row_by_opid($results[0]->service_order_id)->doctor_code)->last_name;
                   $serviceBookingDate = get_opd_service_cart_row_by_opid($results[0]->service_order_id)->created_at;
                }
                if($rows->service_type=='IPD')
                {
                    $consult_doctor = get_member_by_code(get_ipd_consultations_by_id($rows->ipid_opid)->doctor_id)->first_name.' '.get_member_by_code(get_ipd_consultations_by_id($rows->ipid_opid)->doctor_id)->middle_name.' '.get_member_by_code(get_ipd_consultations_by_id($rows->ipid_opid)->doctor_id)->last_name;
                    $department = get_hospital_sub_department_by_id(get_ipd_consultations_by_id($rows->ipid_opid)->department_id)->name;
                    $ward_bed = get_ward_master_by_id(get_ipd_consultations_by_id($rows->ipid_opid)->sub_ward_id)->name.' / '. get_ipd_consultations_by_id($rows->ipid_opid)->bed_name;
                    $refer_doctor = get_member_by_code(get_ipd_service_cart_row_by_order_id($results[0]->service_order_id)->doctor_code)->first_name.' '.get_member_by_code(get_ipd_service_cart_row_by_order_id($results[0]->service_order_id)->doctor_code)->middle_name.' '.get_member_by_code(get_ipd_service_cart_row_by_order_id($results[0]->service_order_id)->doctor_code)->last_name;
                    $serviceBookingDate = get_ipd_service_cart_row_by_order_id($results[0]->service_order_id)->created_at;
                }
                $sample_type = get_lab_sample_collection_cart_by_collection_order_id($results[0]->collection_order_id)->sample_type_name;
                $sample_collection_date = get_lab_sample_collection_cart_by_collection_order_id($results[0]->collection_order_id)->created_at;

            ?>
            <tr>
                <td width="20%" ><strong>Consultant Dr</strong><td>
                <td width="30%" >: Dr. {{@$consult_doctor}}<td>
                <td width="20%" ><strong>Department</strong><td>
                <td width="30%" >: {{@$rows->department_name}}<td>
            </tr>
            <tr>
                <td width="20%"><strong>Referring Dr</strong><td>
                <td width="30%">: {{$refer_doctor}} <td>
                <td width="20%"><strong>Ward/Bed</strong><td>
                <td width="30%">: 
                    {{$ward_bed}}
                <td>
            </tr>
            <tr>
                <td width="20%" ><strong>Order No</strong><td>
                <td width="30%" >: {{@$rows->request_id}}<td>
                <td width="20%" ><strong>Order Date</strong><td>
                <td width="30%" >: {{date('d-m-Y H:i:s',strtotime(@$serviceBookingDate))}}<td>
            </tr>
            <tr>
                <td width="20%"><strong>Sample Type	</strong><td>
                <td width="30%">: {{$sample_type}}<td>
                <td width="20%"><strong>Sample Collection Date</strong><td>
                <td width="30%">: {{date('d-m-Y H:i:s',strtotime(@$sample_collection_date))}}<td>
            </tr>
            <tr>
                <td width="20%"><strong>	</strong><td>
                <td width="30%"><td>
                <td width="20%"><strong>Reported On</strong><td>
                <td width="30%">: {{date('d-m-Y H:i:s',strtotime($rows->created_at))}}<td>
            </tr>
        </tbody>
    </table>
    <table style=" width:100%; cellspacing:0; border:1px solid #000000;">
        <!-- <tr><td colspan="7" style="border-right: 1px solid; border-bottom: 2px solid;">Payments Details</td></tr> -->
        <tr>
            <td width="30%"><strong>Test Name</strong> </td>
            <td width="45%"><strong>Result</strong></td>
            <td width="10%"><strong>Comment</strong></td>
            <td width="15%"><strong>Bio. Ref. Interval</strong></td>
        </tr>
        <?php 
            // $lab_value_range_array = '';
            $i=0; $NewtestCodes = [];
           
            $selectedTestCode = explode('_',str_replace('-','/',$testCode));
             //print_r($checkTestCode);
            foreach($results as $result){
            $test_subgroups = DB::table('lab_report_tests')->where(['service_master_code'=>$result->service_master_code,'request_id'=>$new_req_id,'receipt_no'=>$rows->receipt_no])->orderBy('test_order_by')->groupBy('test_sub_group_id')->get();
            if($testCode)
            {
                $profileCondition = in_array($result->test_code,$selectedTestCode);
            }
            else
            {
                $profileCondition = true;
            }
            if($profileCondition) {

        ?>
        <tr>
            <td>
                <strong> Profile Name: {{get_service_master_code($result->service_master_code)->service_name}}</strong>
            </td>
        </tr>
        <tr>
            <td colspan="4">
                <table class="table">
                    <tbody>
                        <?php $i=0;
                            foreach($test_subgroups as $test_subgroup){
                                $tests = DB::table('lab_report_tests')->where(['service_master_code'=>$result->service_master_code,'request_id'=>$new_req_id,'test_sub_group_id'=>$test_subgroup->test_sub_group_id,'receipt_no'=>$rows->receipt_no])->groupBy('test_code')->orderBy('test_order_by','ASC')->get();
                    
                        ?>
                        <tr>
                            <td><strong style="margin-left:10px;">{{$test_subgroup->test_sub_group_name}}</strong></td>
                        </tr>
                        <tr>
                            <td>
                                <table class="table">
                                    <tbody>
                                        <?php 
                                            
                                            foreach($tests as $test){
                                                $checkTestCode = explode('_',$testCode);
                                                if($testCode)
                                                {
                                                    $testCondtion = in_array(str_replace('/','-',$test->test_code),$checkTestCode);
                                                }
                                                else
                                                {
                                                    $testCondtion = true;
                                                }
                                                
                                                if($testCondtion)
                                                {
                                                    $NewtestCodes[] = $test->test_code;
                                            $labTestDetails = DB::table('lab_test_details')->where(['test_code'=>$test->test_code])->get();
                                            $lab_test = DB::table('lab_test_masters')->where(['test_code'=>$test->test_code])->first();
                                            foreach($labTestDetails as $labTestDetail)
                                            {
                                                if($labTestDetail->gender_id=='' || $labTestDetail->gender_id==NULL)
                                                {
                                                    if(substr($result->age,0,2) >= $labTestDetail->age_from_number && substr($result->age,0,2) <= $labTestDetail->age_to_number)
                                                    {
                                                        $lab_value_range = $labTestDetail->normal_value_range;
                                                    }
                                                }else{
                                                    if($labTestDetail->gender_id==1)
                                                    {
                                                        if(substr($result->age,0,2) >= $labTestDetail->age_from_number && substr($result->age,0,2) <= $labTestDetail->age_to_number)
                                                        {
                                                            $lab_value_range = $labTestDetail->normal_value_range;
                                                        }
                                                    }
                                                    if($labTestDetail->gender_id==2)
                                                    {
                                                        if(substr($result->age,0,2) >= $labTestDetail->age_from_number && substr($result->age,0,2) <= $labTestDetail->age_to_number)
                                                        {
                                                            $lab_value_range = $labTestDetail->normal_value_range;
                                                        }
                                                    }
                                                    if($labTestDetail->gender_id==3)
                                                    {
                                                        if(substr($result->age,0,2) >= $labTestDetail->age_from_number && substr($result->age,0,2) <= $labTestDetail->age_to_number)
                                                        {
                                                            $lab_value_range = $labTestDetail->normal_value_range;
                                                        }
                                                    }
                                                    if($labTestDetail->gender_id==4)
                                                    {
                                                        if(substr($result->age,0,2) >= $labTestDetail->age_from_number && substr($result->age,0,2) <= $labTestDetail->age_to_number)
                                                        {
                                                            $lab_value_range = $labTestDetail->normal_value_range;
                                                        }
                                                    }
                                                }
                                                $lab_value_range_array = explode('-', $labTestDetail->normal_value_range);
                                                $miniRange = $lab_value_range_array[0];
                                                $maxRange = $lab_value_range_array[1];
                                                
                                            }
                                        ?>
                                         <tr>
                                            <td width="30%"> <span style="margin-left:10px">
                                                <?php //echo $test->test_order_by;?>
                                                {{get_lab_test_master_by_code($test->test_code)->test_name}}</span>
                                            </td>
                                            <td width="45%">
                                                <span>   {!! $test->test_result !!}  {{$lab_test->lab_unit_name}} </span>
                                            </td>
                                            <td width="10%">
                                                <small>  {{$test->test_remarks}} </small>
                                            </td>
                                            <td width="15%">
                                                {{$lab_value_range}} {{$lab_test->lab_unit_name}}
                                            </td>
                                        </tr>
                                        <?php } $i++; }  ?>
                                    </tbody>
                                    </table>
                            </td>
                        </tr>
                        <?php }  ?>
                    </tbody>
                </table>
            </td>
        </tr>
        
        <?php }  }
        if(count($NewtestCodes)>0){
        ?>
        <tr>
            <td colspan="4" align="center">
                <strong>Please Correlate Clinically</strong>
            </td>
        </tr>
        <?php $testOrder=0;
                for($testOrder=0; $testOrder<count($NewtestCodes); $testOrder++){
                $lab_test_master = DB::table('lab_test_masters')->select('test_code','interpretation','test_name')->where(['test_code'=>$NewtestCodes[$testOrder]])->first();
                if($lab_test_master->interpretation=='<p><br></p>' || $lab_test_master->interpretation=='<p>&nbsp;</p>' || $lab_test_master->interpretation=='<br><p><br></p>' || $lab_test_master->interpretation=='<br>')
                {
                    $interpretation = '';
                }
                else
                {
                    $interpretation = $lab_test_master->interpretation;
                }
                if($interpretation==''){echo '';}else{
            ?>
            <tr>
                <td colspan="4">
                    
                    <!--<p><strong>{{$lab_test_master->test_name}}</strong></p>-->
                    <p>{!! $interpretation !!}</p>
                </td>
            </tr>
            <?php } }?>
        <?php }?>
    </table>
    
    <table style=" width:100%; cellspacing:0; margin-top:30px;">
        <tbody>
            <tr>
                <td width="33%" align="center" >
                     Report Checked By: <strong>{{strtoupper($rows->user_name)}} </strong>
                <td>
                <td width="33%" align="center">
                    
                <td>
                <td width="33%" align="center" >
                    User: <strong>{{strtoupper(Auth()->User()->name)}} </strong>
                <td>
            </tr>
        </tbody>
    </table>
    <hr>
    <div style="text-align:center;"><small>(The test report shall not be reproduced except in full without written approval of the laboratory)
    This is a provisional report, yet to be reviewed by the pathologist.</small></div>
@endsection()