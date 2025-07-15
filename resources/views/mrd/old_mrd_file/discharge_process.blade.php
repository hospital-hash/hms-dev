@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-12" style="border:1px solid;">
                <div>
                <?php 
                    $session_type =  Session::get('mrd_patient_type');
                    $mrd_session_id = Session::get('mrd_patient_id');
                    if($session_type=='ipd')
                    {
                        $rows = DB::table('ipd_consultations')->where(['ip_id'=>$mrd_session_id])->first();
                    }
                    if($session_type=='opd')
                    {
                        $rows = DB::table('opd_consultations')->where(['op_id'=>$mrd_session_id])->first();
                    }
                ?>
                <form method="post" action="" autocomplete="off">
                @csrf
                    @include('mrd.global_patient_details_for_mrd')
                    @if($session_type && $mrd_session_id)
                    <div> 
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">UHID  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control search_member_code" name="member_code"  id="search_member_code" readonly placeholder="UHID " required="required" value="" autocomplete="off">
                                <div class="patient_list"></div>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">OPID  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control opid" name="opid" readonly="readonly" id="opid" placeholder="OPID" readonly value="">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Receipt No </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control receipt_no"  id="receipt_no" placeholder="Receipt Number" readonly value="<?php echo 'OP/REC/NO/'.time();?>">
                            </div>
                            
                        </div>
                        <div class="form-group row">
                            
                            <label class="col-lg-2 col-md-2 control-label">Patient Name  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control patient_name" name="patient_name"  id="patient_name" placeholder="Patient Name " readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Select Gender</label>
                            <div class="col-lg-2 col-md-2">
                                <select class="form-control gender_id" id="gender_id"  readonly>
                                    <option value="">~~ Select Gender ~~</option>
                                    <?php 
                                        $genders = DB::table('genders')->where('status',1)->get();
                                        foreach($genders as $gender){
                                    ?>
                                    <option value="{{$gender->id}}" <?php if(@$row->gender_id==$gender->id){echo 'selected';}?> >{{$gender->name}}</option>
                                    <?php }?>
                                </select>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Age </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control age" name="age" id="age" placeholder="age" readonly>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Department </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control department_id" id="department" name="department" readonly>
                                
                                <!-- <select class="form-control department_id" id="department_id" name="department_id" required readonly>
                                    <option value="">~~ Select Department ~~</option>
                                    <?php 
                                        $departments = DB::table('hospital_sub_departments')->select('id','name')->where('status',1)->get();
                                        foreach($departments as $department){
                                    ?>
                                    <option value="{{$department->id}}"  >{{$department->name}}</option>
                                    <?php }?>
                                </select> -->
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Company </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control company_name" id="company_name" name="company_name" readonly>
                                <!-- <select class="form-control company_id" id="company_id" name="company_id" required readonly>
                                    <option value="">~~ Select Company ~~</option>
                                    <?php 
                                        $companys = DB::table('tpa_masters')->select('id','credit_compay')->where('status',1)->get();
                                        foreach($companys as $company){
                                    ?>
                                    <option value="{{$company->id}}"  >{{$company->credit_compay}}</option>
                                    <?php }?>
                                </select> -->
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">Payment Mode </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control payment_mode" name="payment_mode" id="payment_mode" placeholder=" payment_mode "readonly>
                            </div>
                            
                        </div>  
                   </div>    
                   @endif   
                </form>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
  
@endsection()
