@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title btn_title"><?php echo @$page_data['page_title'];?> <?php if(@$id){ echo "Update";}else{ echo  'List';}?></div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active previous_btn"><?php echo @$page_data['page_title'];?> List</li>
                    <?php if(@$id){ ?>
                    <li class="active previous_btn"> > <?php echo @$page_data['page_title'];?> Update</li>
                    <?php }?>
                    <li  class="btn_append"></li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <?php if(!@$id){?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="row table-padding">
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group">
                                    <div class="btn_title" style="font-size:20px;"><?php echo @$page_data['page_title'];?> List</div>
                                </div>
                            </div>
                            <div class="col-md-6 col-sm-6 col-xs-6">
                                <div class="btn-group pull-right">
                                    <a href="javascript:void(0)" id="addRow"
                                        class="btn btn-info btn-circle add_btn" data-add_data="Add New <?php echo @$page_data['page_title'];?>" >
                                        Add New <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable">
                            <table class="table table-hover table-checkable order-column full-width"
                                id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Name </th>
                                        <th> Employee Code </th>
                                        <th> Email ID </th>
                                        <th> Mobile No. </th>
                                        <th> Status </th>
                                        <th> Create At </th>
                                        <!-- <th> Status </th> -->
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                    ?>
                                    <tr class="odd gradeX">
                                        <td>{{@$i++}}</td>
                                        <td>{{@$result->sir_name.' '.@strtoupper($result->name)}}</td>
                                        <td>{{@$result->employee_code}}</td>
                                        <td>{{@$result->email}}</td>
                                        <td>{{@$result->mobile}}</td>
                                        <td>
                                            <a href="{{url('hr-payroll/employee/employee-master-status/'.@$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td>{{@$result->created_at}}</td>
                                        <td>
                                            <a href="{{url('hr-payroll/employee/employee-master-update/'.@$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('hr-payroll/employee/employee-master-delete/'.@$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
                                                <i class="fa fa-trash-o "></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } }else{?>
                                    <tr>
                                        <td colspan="11"><span>No Data Added Yet!!!</span></td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <div class="row pagination" >
                            {{ $results->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php }?>
        <!-- open form here -->
        
        <div class="row <?php if(@$id){echo "";}else{echo 'btn_form';}?> ">
        
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ ?>{{url($page_data['store_url'])}} <?php }?>" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Category Code <span class="required_asterisk">*</span></label>
                                    <select class="form-control" id="category_code_id" name="category_code_id" required>
                                        <option value="">~~ Select Category Code ~~</option>
                                        <?php 
                                            $category_codes = DB::table('category_codes')->where('status',1)->get();
                                            foreach($category_codes as $category_code){
                                        ?>
                                        <option value="{{$category_code->id}}" <?php if(@$row->category_id==$category_code->id){echo 'selected';}?> >{{$category_code->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Employee Code  <span class="required_asterisk">*</span></label>
                                    <input type="text" class="form-control" name="employee_code" id="employee_code" placeholder="Employee Code" readonly required="required" value="{{($row->employee_code) ? $row->employee_code : time()}}">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Department <span class="required_asterisk">*</span></label>
                                    <select class="form-control" id="role_id" name="role_id" required>
                                        <option value="">~~ Select Department ~~</option>
                                        <?php 
                                            $roles = DB::table('roles')->where('status',1)->get();
                                            foreach($roles as $role){
                                        ?>
                                        <option value="{{$role->id}}" <?php if(@$row->role_id==$role->id){echo 'selected';}?> >{{$role->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Designation <span class="required_asterisk">*</span></label>
                                    <select class="form-control" id="designation_id" name="designation_id" required>
                                        <option value="">~~ Select Designation ~~</option>
                                        <?php 
                                            $designations = DB::table('designation_masters')->where('status',1)->get();
                                            foreach($designations as $designation){
                                        ?>
                                        <option value="{{$designation->id}}" <?php if(@$row->designation_id==$designation->id){echo 'selected';}?> >{{$designation->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <label>Title <span class="required_asterisk">*</span></label>
                                    <select class="form-control" id="sir_name" name="sir_name" required>
                                        <option value="Mr.">Mr.</option>
                                        <option value="Mrs.">Mrs.</option>
                                        <option value="Miss.">Miss.</option>
                                        <option value="Ms.">Ms.</option>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Name  <span class="required_asterisk">*</span></label>
                                    <input type="text" class="form-control" id="name"  name="name" placeholder="Employee name " required="required"  value="{{@$row->name}}">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Date of Birth <span class="required_asterisk">*</span></label>
                                    <input type="date" class="form-control" id="dob" name="dob" placeholder="Employee DOB " required="required"  value="{{@$row->dob}}">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Age <span class="required_asterisk">*</span></label>
                                    <input type="text" class="form-control" id="age" name="age" placeholder="Employee Age " required="required"  value="{{@$row->age}}">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Select Gender <span class="required_asterisk">*</span></label>
                                    <select class="form-control" id="gnder_id" name="gnder_id" required>
                                        <option value="">~~ Select Gender ~~</option>
                                        <?php 
                                            $genders = DB::table('genders')->where('status',1)->get();
                                            foreach($genders as $gender){
                                        ?>
                                        <option value="{{$gender->id}}" <?php if(@$row->gnder_id==$gender->id){echo 'selected';}?> >{{$gender->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Marital Status  <span class="required_asterisk">*</span></label>
                                    <select class="form-control" id="marital_id" name="marital_id" required>
                                        <?php 
                                            $maritals = DB::table('maritals')->where('status',1)->get();
                                            foreach($maritals as $marital){
                                        ?>
                                        <option value="{{$marital->id}}" <?php if(@$row->marital_id==$marital->id){echo 'selected';}?> >{{$marital->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <label>Title <span class="required_asterisk">*</span></label>
                                    <select class="form-control" id="guardian_of" name="guardian_of" required>
                                        <option value="S/O" <?php if(@$row->guardian_of=='S/O'){ echo 'Selected';}?> >S/O</option>
                                        <option value="D/O" <?php if(@$row->guardian_of=='D/O'){ echo 'Selected';}?> >D/O</option>
                                        <option value="C/O" <?php if(@$row->guardian_of=='C/O'){ echo 'Selected';}?> >C/O</option>
                                        <option value="W/O" <?php if(@$row->guardian_of=='W/O'){ echo 'Selected';}?> >W/O</option>
                                    </select>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Guardian Name  <span class="required_asterisk">*</span></label>
                                    <input type="text" class="form-control" id="guardian_name" name="guardian_name" placeholder="Guardian Name" required="required" value="{{@$row->guardian_name}}">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Joining Date <span class="required_asterisk">*</span></label>
                                    <input type="date" class="form-control" id="joining_date" name="joining_date" placeholder="Joining Date " required="required" value="{{@$row->joining_date}}">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-2">
                                    <label>Religion <span class="required_asterisk">*</span></label>
                                    <select class="form-control" id="religion_id" name="religion_id" required>
                                        <?php 
                                            $religions = DB::table('religions')->where('status',1)->get();
                                            foreach($religions as $religion){
                                        ?>
                                        <option value="{{$religion->id}}" <?php if(@$row->religion_id==$religion->id){echo 'selected';}?> >{{$religion->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Email ID <span class="required_asterisk">*</span></label>
                                    <input type="text" class="form-control" id="email" name="email" placeholder="Enter Email ID" required="required" value="{{@$row->email}}">
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <label>Year <span class="required_asterisk">*</span></label>
                                    <input type="text" class="form-control" id="experience_year" name="experience_year" placeholder="Experience Year " required="required" value="{{@$row->experience_year}}">
                                </div>
                                <div class="col-lg-1 col-md-1 col-sm-1 col-xs-1">
                                    <label>Month <span class="required_asterisk">*</span></label>
                                    <input type="text" class="form-control" id="experience_month" name="experience_month" placeholder="Experience Month " required="required" value="{{@$row->experience_month}}">
                                </div>
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Mobile Number</label>
                                    <input type="text" class="form-control" id="mobile" name="mobile" placeholder="Mobile Number" required="required" value="{{@$row->mobile}}" >
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>ESIC Number</label>
                                    <input type="text" class="form-control" id="esic_no" name="esic_no" placeholder="ESIC Number" required="required" value="{{@$row->esic_no}}" >
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Pan Number</label>
                                    <input type="text" class="form-control" id="pan_no" name="pan_no" placeholder="Pan Number" required="required" value="{{@$row->pan_no}}" >
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Ext. Number</label>
                                    <input type="text" class="form-control" id="ext_no" name="ext_no" placeholder="Ext. Number" required="required" value="{{@$row->ext_no}}" >
                                </div>
                                
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Reporting To</label>
                                    <select class="form-control" id="report_to" name="report_to" required>
                                        <?php 
                                            $users = DB::table('users')->where('status',1)->get();
                                            foreach($users as $user){
                                        ?>
                                        <option value="{{$user->id}}" <?php if(@$row->report_to==$user->id){echo 'selected';}?> >{{$user->name}}</option>
                                        <?php }?>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Emr. Contact Person</label>
                                    <input type="text" class="form-control" id="emr_contact_person" name="emr_contact_person" placeholder="Emr. Contact Person" value="{{@$row->emr_contact_person}}">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Emr. Contact No</label>
                                    <input type="text" class="form-control" id="emr_contact_mobile" name="emr_contact_mobile" placeholder="Emr. Contact No" value="{{@$row->emr_contact_mobile}}">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Nature of Emp <span class="required_asterisk">*</span></label>
                                    <select class="form-control" id="nature_of_emp" name="nature_of_emp" required>
                                        <option value="Temporary" <?php if(@$row->nature_of_emp=='Temporary'){echo 'selected';}?> >Temporary</option>
                                        <option value="Contract" <?php if(@$row->nature_of_emp=='Contract'){echo 'selected';}?> >Contract</option>
                                        <option value="Permanent" <?php if(@$row->nature_of_emp=='Permanent'){echo 'selected';}?> >Permanent</option>
                                    </select>
                                </div>
                                
                            </div>
                        </div>
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Medical Insurance No</label>
                                    <input type="text" class="form-control" id="medical_insurance_no" name="medical_insurance_no" placeholder="Medical Insurance No" value="{{@$row->medical_insurance_no}}">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Nominee Name</label>
                                    <input type="text" class="form-control" id="nominee_name" name="nominee_name" placeholder="Nominee Name" value="{{@$row->nominee_name}}">
                                </div>
                                <div class="col-lg-3 col-md-3 col-sm-3 col-xs-3">
                                    <label>Nominee Relation</label>
                                    <input type="text" class="form-control" id="nominee_relation" name="nominee_relation" placeholder="Nominee Relation" value="{{@$row->nominee_relation}}">
                                </div>
                                
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                <div class="form-group">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                        <a href="{{url($page_data['page_url'])}}" class="btn btn-default">Back</a>
                                    </div>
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