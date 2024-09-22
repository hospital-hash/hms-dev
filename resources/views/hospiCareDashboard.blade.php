@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class=" pull-left">
                    <div class="page-title">Dashboard</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item"
                            href="#">Home</a>&nbsp;<i class="fa fa-angle-right"></i>
                    </li>
                    <li class="active">Dashboard</li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <!-- start widget -->
        <div class="state-overview">
            <div class="row">
                <?php 
                $user_id = Auth()->User()->id;
                $box_color_code = array(
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success',
                    'bg-blue','bg-orange','bg-purple','bg-success'
                );
               
                $i=0; $j=0;
                $roles = DB::table('roles')->where('status','=',1)->get();
                    foreach($roles as $role){
                        $role_management = DB::table('user_role_permissions')->where(['member_id'=>$user_id,'role_id'=>$role->id])->first();
                        if($role_management){
                            $i++;
                ?>
                <div class="col-xl-1 col-md-4 col-4">
                    <form action="{{url('manage-role')}}" method="post">
                    @csrf
                        <input type="hidden" value='{{$role->id}}' name="role_id">
                        <button type="submit" class="" style="border:none;line-height: normal;box-shadow: none; background-color: #f1f4f7;">
                            <div class="info-box {{$box_color_code[2]}}" style="box-shadow: none; min-height: 110px !important; height:3px; background-color:#007d9e;">
                                <!-- <span class="info-box-icon push-bottom"><i class="material-icons">group</i></span> -->
                                <img src="{{url('assets/img/admin/'.$role->role_image)}}" class="dashboard_images">
                                <div class="">
                                    <span class="info-box-text" style="color:white; font-size:12px">
                                    <br>
                                        <strong>{{$role->name}} </strong>
                                        <?php //if($i==5){$j=0; }?> 
                                    </span>
                                   
                                    <!-- <div class="progress">
                                        <div class="progress-bar" style="width: 100%; margin-left:10px;"></div>
                                    </div> -->
                                    <span class="info-box-number">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php //echo strtoupper(website_setting()->assets);?></span>
                                </div>
                            </div>
                        </button>
                    </form>
                </div>
                <?php } }?>
                <!-- /.col -->
            </div>
        </div>
        </div>
</div>
@endsection()