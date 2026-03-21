@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0);?>
        <div id="loading" style="display:none; text-align:center; padding:10px;">
            <img src="{{url('assets/loader/Spinner.gif')}}" alt="Loading..." width="32">  
            <span>Processing, please wait...</span>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="{{url('admin/transaction/manage-opd/bulk-patient-admission')}}" id="save_grn_purchase_cart_XXX">
                        @csrf
                        <div class="row">
                            <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mdl-textfield__input patient_from_date" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">To Date
                                </label>
                                <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control mdl-textfield__input patient_to_date" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="first_name">Total Patient</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly id="total_patients">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="first_name">Total Male</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly id="total_males">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="first_name">Total Female</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly id="total_females">
                                </div>
                                
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label" for="first_name">Male</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control allow_only_mobile_number genders" name="male" id="male">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label" for="middle_name">Female</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control allow_only_mobile_number genders" name="female" id="female">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Department</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control department_id" id="department_id" name="department_id">
                                        <option value="">~~ Select Department ~~</option>
                                        <?php 
                                            foreach($page_data['department'] as $department){
                                        ?>
                                        <option value="{{$department->id}}" <?php if(@  $post_data['department_id']==$department->id){echo 'selected';}?> >{{$department->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control member_code" id="member_code" name="doctor_code">
                                        <option value="">~~ Select Doctor ~~</option>
                                        <?php 
                                            foreach($page_data['doctor'] as $doctor){
                                        ?>
                                        <option value="{{$doctor->member_code}}" <?php if(@  $post_data['doctor_id']==$doctor->member_code){echo 'selected';}?> >{{$doctor->first_name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Doctor Unit  </label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control doctor_unit_id" id="doctor_unit_id" name="doctor_unit_id">
                                        <option value="">~~ Select One ~~</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group row">                          
                                <label class="col-lg-2 col-md-2 control-label">Consultation Type</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" id="consultation_type_id" name="consultation_type_id">
                                        <option value="">~~ Select Type ~~</option>
                                        <?php 
                                            foreach($page_data['Consultation_type'] as $Consultation_type){
                                        ?>
                                        <option value="{{$Consultation_type->id}}" <?php if(@  $post_data['consultation_type_id']==$Consultation_type->id){echo 'selected';}?> >{{$Consultation_type->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Consultation Date</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control mdl-textfield__input" name="consultation_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-10 col-md-10 control-label">
                                </label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                    <button type="reset" class="btn btn-info m-r-20">Reset</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>


document.addEventListener("DOMContentLoaded", function () {
    
    const form = document.getElementById("save_grn_purchase_cart");
    const loading = document.getElementById("loading");

    form.addEventListener("submit", function (e) {
        e.preventDefault(); // stop form from submitting

        // Show loading spinner
        loading.style.display = "block";

        // Disable buttons to avoid double click
        form.querySelectorAll("button").forEach(btn => btn.disabled = true);

        // You can run your own AJAX here if needed...
        // setTimeout just simulates a delay
        // setTimeout(() => {
        //     loading.style.display = "none";
        //     form.querySelectorAll("button").forEach(btn => btn.disabled = false);
        //     alert("Loading finished (form not submitted)");
        // }, 2000);
    });
});

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".allow_only_mobile_number.genders").forEach(function (input) {

        input.addEventListener("input", function () {
            // Remove anything that's not a digit
            let value = this.value.replace(/\D/g, '');
            this.value = value;

            // Check numeric value
            if (value !== '' && parseInt(value, 50) > 50) {
                alert("You can't enter a number greater than 50");
                this.value = ''; // clear
            }
        });

    });
});
</script>

@endsection()