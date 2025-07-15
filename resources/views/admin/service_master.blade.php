@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0); ?>
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="<?php if(@$id){?>{{url($page_data['update_url'])}}<?php }else{ echo '';}?>" enctype='multipart/form-data'>
                        @csrf
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Service Code  </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" id="service_code" name="service_code"  placeholder="Service Heade name" value="<?php if($row->sm_code){ echo $row->sm_code;}else{echo time();}?>" readonly="readonly" required="required">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Service Name  </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" id="service_name" name="service_name"  placeholder="Service name" value="{{@$row->service_name}}" required="required">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Service Head</label>
                                                <div class="col-sm-8">
                                                    <select name="service_head_id" class="form-control" required="">
                                                        <option value="">~~ Select Head ~~</option> 
                                                    <?php 
                                                        $view_results = DB::table('service_heads')->where(['status'=>1])->get();
                                                        foreach($view_results as $view_result){
                                                    ?>
                                                        <option value="<?php echo $view_result->id;?>" <?php if($row->service_head_id==$view_result->id){ echo 'selected';} ?> ><?php echo $view_result->name;?></option> 
                                                    <?php }?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Samle Type</label>
                                                <div class="col-sm-8">
                                                    <select name="sample_type_id" id="sample_type_id" class="form-control">
                                                        <option value="">~~ Select Sample Type ~~</option> 
                                                    <?php 
                                                        $view_results1 = DB::table('service_smple_types')->where(['status'=>1])->get();
                                                        foreach($view_results1 as $view_result1){
                                                    ?>
                                                        <option value="<?php echo $view_result1->id;?>" <?php if($row->sample_type_id==$view_result1->id){ echo 'selected';} ?> ><?php echo $view_result1->name;?></option> 
                                                    <?php }?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Hospital Cost  </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" id="hospital_cost" name="hospital_cost"  placeholder="Hospital Cost" value="{{@$row->hospital_cost}}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Grade</label>
                                                <div class="col-sm-8">
                                                    <select name="grade" id="grade" class="form-control">
                                                        <option value="">~~ Select One ~~</option> 
                                                        <option value="A" <?php if($row->grade=='A'){ echo 'selected';} ?> >A</option> 
                                                        <option value="B" <?php if($row->grade=='B'){ echo 'selected';} ?> >B</option>
                                                        <option value="C" <?php if($row->grade=='C'){ echo 'selected';} ?> >C</option>
                                                        <option value="D" <?php if($row->grade=='D'){ echo 'selected';} ?> >D</option>
                                                        <option value="E" <?php if($row->grade=='E'){ echo 'selected';} ?> >E</option>
                                                        <option value="S" <?php if($row->grade=='S'){ echo 'selected';} ?> >S</option>
                                                        <option value="none" <?php if($row->grade=='none'){ echo 'selected';} ?> >None</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Select Inseration</label>
                                                <div class="col-sm-8">
                                                    <select name="inseration_mode" id="inseration_mode" class="form-control">
                                                        <option value="multiple" <?php if($row->inseration_mode=='multiple'){ echo 'selected';} ?> >Multiple</option>
                                                        <option value="single" <?php if($row->inseration_mode=='single'){ echo 'selected';} ?> >Single</option> 
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label">Source</label>
                                                <div class="col-sm-8">
                                                    <select name="source" required id="source" class="form-control">
                                                        <option value="">~~ Select One ~~</option> 
                                                        <option value="InSource" <?php if($row->source=='InSource'){ echo 'selected';} ?> >InSource</option> 
                                                        <option value="OutSource" <?php if($row->source=='OutSource'){ echo 'selected';} ?> >OutSource</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                            <div class="form-group row">
                                                <label for="horizontalForm"
                                                    class="col-sm-4 control-label"></label>
                                                <div class="col-sm-8">
                                                    <a href="{{url($page_data['page_url'])}}" style="float:rigth;" class="btn btn-default">Back</a>
                                                    <button type="submit" style="float:rigth;" class="btn btn-info m-r-20">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-scrollable" style="width: 100%; height: 500px;  overflow: scroll;">
                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th></th>
                                        <th> Code </th>
                                        <th> Name </th>
                                        <th> Service Head </th>
                                        <th> Sample Type </th>
                                        <th> Grade </th>
                                        <th> Ins Mode </th>
                                        <th> Source </th>
                                        <th> Create At </th>
                                        <th> Status </th>
                                        <th> Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; if(count($results)>0){foreach($results as $result){
                                        $row = DB::table('service_heads')->where('id',@$result->service_head_id)->first();
                                        $row1 = DB::table('service_smple_types')->where('id',@$result->sample_type_id)->first();
                                    ?>
                                    <tr class="odd gradeX">
                                        <td nowrap="nowrap">{{@$i++}}</td>
                                        <td nowrap="nowrap">{{@$result->sm_code}}</td>
                                        <td nowrap="nowrap">{{@$result->service_name}}</td>
                                        <td nowrap="nowrap">{{@$row->name}}</td>
                                        <td nowrap="nowrap">{{@$row1->name}}</td>
                                        <td nowrap="nowrap">{{@$result->grade}}</td>
                                        <td nowrap="nowrap">{{@$result->inseration_mode}}</td>
                                        <td nowrap="nowrap">{{@$result->source}}</td>
                                        <td nowrap="nowrap">{{@$result->created_at}}</td>
                                        <td nowrap="nowrap">
                                            <a href="{{url('/admin/service-master/status/'.$result->id)}}">
                                                <?php if(@$result->status==1){echo '<span class="label label-sm label-success ">Active</span>';}else{echo '<span class="label label-sm label-danger">Inactive</span>';}?>
                                            </a>
                                        </td>
                                        <td nowrap="nowrap">
                                            <a href="{{url('admin/service-master/update/'.$result->id)}}" onClick="return confirm('want to update!')" class="btn btn-primary btn-xs">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{url('admin/service-master/delete/'.$result->id)}}" class="btn btn-danger btn-xs" onClick="return confirm('want to delete!')">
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
                    </div>
                </div>
            </div>
        </div>
        <?php ?>
    </div>
</div>
@endsection()