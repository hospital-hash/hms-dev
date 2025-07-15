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
                                    <a href="{{url('tpa-bulk-upload-export')}}" id="addRow"
                                        class="btn btn-info btn-circle" >
                                        Bulk Upload <i class="fa fa-file-excel-o" aria-hidden="true"></i>
                                    </a>&nbsp;
                                    <a href="javascript:void(0)" class="btn btn-info btn-circle print_btn" onClick="print_function('sale_print_receipt')">Print</a>&nbsp;
                                    <a href="javascript:void(0)" class="btn btn-info btn-circle" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>&nbsp;

                                    <a href="javascript:void(0)" id="addRow"
                                        class="btn btn-info btn-circle add_btn" data-add_data="Add New <?php echo @$page_data['page_title'];?>" >
                                        Add New <i class="fa fa-plus"></i>
                                    </a>

                                </div>
                            </div>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt">
                            <table class="table table-striped table-hover full-width"
                            id="excel_export_data" >
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th> Type </th>
                                        <th> Company name  </th>
                                        <th> Address </th>
                                        <th> Person </th>
                                        <th> Email </th>
                                        <th> Phone</th>
                                        <th> Mobile </th>
                                        <th> Status </th>
                                        <th> Create At </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $type = DB::table('tpa_types')->where('id',@$result->type)->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap>{{@$i++}}</td>
                                        <td nowrap>{{@$type->name}}</td>
                                        <td nowrap>{{@$result->credit_compay}}</td>
                                        <td nowrap>{{@$result->address}}</td>
                                        <td nowrap>{{@$result->contact_person}}</td>
                                        <td nowrap>{{@$result->email_id}}</td>
                                        <td nowrap>{{@$result->phone_no}}</td>
                                        <td nowrap>{{@$result->mobile_no}}</td>
                                        <td nowrap>
                                            <a href="{{url('admin/tpa-master/status/'.$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td nowrap>{{@$result->created_at}}</td>
                                        <td nowrap>
                                            <a href="{{url('admin/tpa-master/update/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('admin/tpa-master/delete/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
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
                <div class="card card-box">
                    <!-- <div class="card-head">
                        <header>Website Setting</header>
                    </div> -->
                    <form method="post" action="<?php if(@$id){?>{{url('admin/tpa-master/update/'.@$id)}}<?php }else{ echo '';}?>" enctype='multipart/form-data'>
                    @csrf
                        <div class="card-body " id="bar-parent5">
                            <div class="row">
                                <div class="row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-2 control-label">Type</label>
                                            <div class="col-sm-8">
                                                <?php 
                                                    $tpa_types = DB::table('tpa_types')->where(['status'=>1])->get();
                                                    foreach($tpa_types as $tpa_type){
                                                ?>
                                                <input type="radio" required="required" name="tpa_type_id" id="tpa_type_id" value="<?php echo $tpa_type->id;?>" <?php if(@$row->type==$tpa_type->id){echo "checked";}?> >
                                                {{$tpa_type->name}} &nbsp;&nbsp;
                                                <?php }?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalForm"
                                                class="col-sm-4 control-label">Credit Company  </label>
                                            <div class="col-sm-8">
                                                <input type="text" class="form-control" id="credit_company" name="credit_company"  placeholder="Enter Credit Company" value="{{@$row->credit_compay}}" required="required">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">Address</label>
                                            <div class="col-sm-8">
                                                <input type="text"  class="form-control" id="address" name="address" placeholder="Company Address" required="required" value="{{$row->address}}" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">Country </label>
                                            <div class="col-sm-8">
                                                <select name="country_id" class="form-control select_country">
                                                    <?php $countries = DB::table('countries')->get();?>
                                                    <option value="">~~ Select Country ~~</option>
                                                    <?php foreach($countries as $country){?>
                                                    <option value="<?php echo $country->id;?>" <?php if($row->country_id==$country->id){ echo 'selected';} ?> ><?php echo $country->name;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">State</label>
                                            <div class="col-sm-8">
                                                <select class="form-control select_state" name="state_id" id="state-dropdown">
                                                <?php 
                                                    $state_qry = DB::table('states')->where('id',$row->state_id)->first();
                                                    if($state_qry){
                                                ?>
                                                    <option value="<?php echo $state_qry->id;?>"><?php echo $state_qry->name;?></option>
                                                    <?php }else{?>
                                                    <option value="">~~ Select State ~~</option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">City </label>
                                            <div class="col-sm-8">
                                                <select class="form-control select_city" name="city_id" id="city-dropdown">
                                                    <?php 
                                                    $city_qry = DB::table('cities')->where('id',$row->city_id)->first();
                                                    if($city_qry){
                                                    ?>
                                                    <option value="<?php echo $city_qry->id;?>"><?php echo $city_qry->name;?></option>
                                                    <?php }else{?>
                                                    <option value="">~~ Select City ~~</option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">Fax </label>
                                            <div class="col-sm-8">
                                                <input type="text"  class="form-control" id="fax" name="fax" placeholder="Company Fax" value="{{@$row->fax_number}}"></input>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">Email </label>
                                            <div class="col-sm-8">
                                                <input type="text"  class="form-control" id="email_id" name="email_id" placeholder="Enter Email ID" required="required" value="{{$row->email_id}}"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">Contact Person</label>
                                            <div class="col-sm-8">
                                                <input type="text"  class="form-control" id="contact_person" name="contact_person" placeholder="Contact Person" required="required" value="{{$row->contact_person}}" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">Phone </label>
                                            <div class="col-sm-8">
                                                <input type="number"  class="form-control" id="phone" name="phone" placeholder="Enter Phone Number" value="{{$row->phone_no}}" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalFormcurrent_address"
                                                class="col-sm-4 control-label">Mobile </label>
                                            <div class="col-sm-8">
                                                <input type="number" class="form-control" id="mobile" name="mobile" placeholder="Company Mobile Number" required="required"  value="{{$row->mobile_no}}" />                                            
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                        <div class="form-group row">
                                            <label for="horizontalBusinessalertnet_email"
                                                class="col-sm-4 control-label">Dependent </label>
                                            <div class="col-sm-8">
                                                <select name="dependent" class="form-control">
                                                    <option value="">~~ Select Dependent ~~</option>
                                                    <?php 
                                                        $companys = DB::table('tpa_masters')->whereIn('status',[0,1])->orderBy('id','DESC')->get();
                                                        foreach($companys as $company){?>
                                                    <option value="<?php echo $company->id;?>" <?php if($row->dependent==$company->id){ echo 'selected';} ?> ><?php echo $company->credit_compay;?></option>
                                                    <?php }?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="form-group row">
                                        <label for="discharge_on_due_amt" class="col-sm-2 control-label">Discharge on Due Amt </label>
                                        <div class="col-sm-1">
                                            <input type="checkbox" <?php if(@$row->discharge_on_due_amt=='true'){ echo 'checked';}?> name="discharge_on_due_amt" id="discharge_on_due_amt" value="true">
                                        </div>
                                        <label for="opd_consultation" class="col-sm-2 control-label">Opd Consultation </label>
                                        <div class="col-sm-1">
                                            <input type="checkbox" <?php if(@$row->opd_consultation=='true'){ echo 'checked';}?> name="opd_consultation" id="opd_consultation" value="true" >
                                        </div>
                                        <label for="opd_service" class="col-sm-2 control-label">Opd Service </label>
                                        <div class="col-sm-1">
                                            <input type="checkbox" <?php if(@$row->opd_service=='true'){ echo 'checked';}?> name="opd_service" id="opd_service" value="true" >
                                        </div>
                                        <label for="opd_service" class="col-sm-2 control-label">Mediclaim </label>
                                        <div class="col-sm-1">
                                            <input type="checkbox" <?php if(@$row->mediclaim_status=='true'){ echo 'checked';}?> name="mediclaim_status" id="mediclaim_status" value="true" >
                                        </div>
                                        <label for="opd_service" class="col-sm-2 control-label">Opd Service Discount </label>
                                        <div class="col-sm-1">
                                            <input type="checkbox" <?php if(@$row->opd_service_discount=='true'){ echo 'checked';}?> name="opd_service_discount" id="opd_service_discount" value="true" >
                                        </div>
                                    </div>
                                </div>
                                </div>
                                <hr>
                                <h3>Note: </h3>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                    <div class="col-sm-12">
                                        <small style="color:#007d9e"><strong>Discharge on Due Amount: </strong> If Checked Then Patient discharge Successfully. If Not Checked Then Patient Not Discharge on Due Amount.</small>
                                    </div>
                                    <div class="col-sm-12">
                                        <small style="color:#007d9e"><strong>Opd Consultation: </strong> If Checked Then OPD Consultation Not Allowed On Balance Amount. If Not Checked Then Consultation Allowed On Balance Amount.</small>
                                    </div>
                                    <div class="col-sm-12">
                                        <small style="color:#007d9e"><strong>Mediclaim: </strong> If Checked Mediclaim Need Approval Amount. If Not Checked Then Mediclaim Not Needed.</small>
                                    </div>
                                    <div class="col-sm-12">
                                        <small style="color:#007d9e"><strong>Opd Service Discount: </strong> If Checked Then OPD Service Booked with Balance Amount. If Not Checked Then OPD Service booked with Discount Amount (Bill Amount - Paid Amount - Discount Amount == 0).</small>
                                    </div>
                                </div>
                                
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
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- close form here -->
    </div>
</div>
@endsection()