@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        @if (session()->has('other_url'))
            <script>
                window.open("{{ session('other_url') }}", "_blank");
            </script>
        @endif
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form_XXX';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?><?php }else{ ?><?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent10">
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">
                                    <input type="text" class="form-control mdl-textfield__input" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <a href="javascript:void(0)" class="btn btn-info m-r-20">Go</a>
                                </div>
                                <label class="col-lg-1 col-md-1 control-label">  </label>
                                <div class="col-lg-3 col-md-3">
                                    <a href="{{url($page_data['page_url'])}}" class="btn btn-info m-r-20">Patient Search</a>
                                    <a href="javascript:void(0)" id="walk_in_patient" class="btn btn-info m-r-20">Walk-in Patient</a>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Date & Time  
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" name=""  id="" readonly placeholder=""  value="<?php echo date('d-m-Y h:i:s',time());?> ">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">  </label>
                                <div class="col-lg-2 col-md-2">
                                    
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"></label>
                                <div class="col-lg-2 col-md-2">
                                    
                                </div>
                                
                            </div>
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
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control member_code" id="member_code" name="doctor_code" required>
                                        <option value="">~~ Select Doctor ~~</option>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Outsider Doctor</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control outsider_doctor" id="outsider_doctor" placeholder="Outside Doctor"readonly>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Referred Type </label>
                                <div class="col-lg-2 col-md-2">
                                    <!-- <input type="text" readonly class="form-control referral_type_id" id="referral_type_id" name="referral_type_id"> -->
                                    <select class="form-control referral_type_id" id="referral_type_id" name="referral_type_id" required>
                                        <option value="">~~ Select Type ~~</option>
                                        <?php 
                                            $referral_types = DB::table('referral_types')->select('id','name')->where('status',1)->get();
                                            foreach($referral_types as $referral_type){
                                        ?>
                                        <option value="{{$referral_type->id}}">{{$referral_type->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Referred By </label>
                                <div class="col-lg-2 col-md-2">
                                    <!-- <input type="text" readonly class="form-control referred_by_master_name" id="referred_by_master_name" name="referred_by_master_name"> -->
                                    <select class="form-control referred_by_master_id" id="referred_by_master_id" name="referred_by_master_id" required>
                                        <option value="">~~ Referred By ~~</option>
                                        
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label"> </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Charge</button>
                                    <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Patient</a>
                                </div>
                            </div>
                        </div>
                    </div>
               </form>
            </div>
        </div>
                                                
        
        <!-- close form here -->
        
    </div>
</div>
@endsection()