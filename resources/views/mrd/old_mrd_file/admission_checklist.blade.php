@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <div class="row">
            <div class="col-md-12">
                <form method="post" action="" autocomplete="off">
                @csrf
                    <div class="card">
                        <div class="card-body">
                            <input type="hidden" class="form-control" name="form_type"  id="form_type" value="done_service" readonly>
                            <div class="card-body " id="bar-parent5">
                                <div class="row">
                                    <div class="form-group row">
                                        <div class="col-lg-2 col-md-2">
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20" style="float:left;" >Patient History</a>
                                        </div>
                                        <div class="col-lg-8 col-md-8"></div>
                                        <div class="col-lg-2 col-md-2">
                                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#largeModel" class="btn btn-info m-r-20" style="float:right;" >Patient</a>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Date </label>
                                        <div class="col-lg-2 col-md-2">
                                            <span class="date"></span>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">UHID </label>
                                        <div class="col-lg-2 col-md-2">
                                            <span class="uhid"></span>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">ID </label>
                                        <div class="col-lg-2 col-md-2">
                                            <span class="ipid_opid"></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Patient </label>
                                        <div class="col-lg-2 col-md-2">
                                            <span class="patient_name"></span>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Age/Gender </label>
                                        <div class="col-lg-2 col-md-2">
                                            <span class="age_gender"></span>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Company </label>
                                        <div class="col-lg-2 col-md-2">
                                            <span class="company"></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Doctor </label>
                                        <div class="col-lg-2 col-md-2">
                                            <span class="doctor_name"></span>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Department </label>
                                        <div class="col-lg-2 col-md-2">
                                            <span class="department"></span>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Ward/Bed </label>
                                        <div class="col-lg-2 col-md-2">
                                            <span class="ward_bed"></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Address </label>
                                        <div class="col-lg-2 col-md-2">
                                            <span class="address"></span>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <div class="col-lg-2 col-md-2">
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20" style="float:left;" >Patient File</a>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
  <!-- open model for Patient -->
  <div class="modal fade" id="largeModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background-color:#007d9e;">
                <!-- <h4 class="modal-title" id="exampleModalLabel">Modal title</h4> -->
                <button type="button" class="btn-close" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="card-body " id="bar-parent5">
                    <div class="row">
                        <div class="panel tab-border">
                            <header class="panel-heading panel-heading-gray custom-tab" style="background:none;">
                                <ul class="nav nav-tabs">
                                    &nbsp;&nbsp;&nbsp;
                                    <li class="nav-item btn btn-info m-r-20" style="height: 30px; width: 333px; color: white; font-size: 18px;">
                                        <a href="#opd" data-bs-toggle="tab" style="color:white; margin-top: -10px;">OPD</a>
                                    </li>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    <li class="nav-item btn btn-info m-r-20" style="height: 30px; width: 333px; color: white; font-size: 18px;">
                                        <a href="#ipd" data-bs-toggle="tab" style="color:white; margin-top: -10px;">IPD</a>
                                    </li>
                                </ul>
                            </header>
                            <div class="panel-body">
                                <div class="tab-content">
                                    <div class="tab-pane" id="opd">
                                        <div class="form-group row">
                                            <label class="col-lg-3 col-md-3 control-label">OPD Department </label>
                                            <div class="col-lg-5 col-md-5">
                                                <select name="service_department" class="form-control service_department">
                                                    <option value="">~~ Select One ~~</option>
                                                    @foreach($page_data['service_head'] as $department)
                                                    <option value="{{$department->id}}">{{$department->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>                                            
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="ipd">
                                            <div class="form-group row">
                                                <label class="col-lg-3 col-md-3 control-label">IPD Ward </label>
                                                <div class="col-lg-5 col-md-5">
                                                    <select name="service_department" class="form-control service_department">
                                                        <option value="">~~ Select One ~~</option>
                                                        @foreach($page_data['service_head'] as $department)
                                                        <option value="{{$department->id}}">{{$department->name}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>                                            
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-scrollable" id="sale_print_receipt">
                    <table class="table table-striped table-hover full-width"  id="example4">
                        <thead>
                            <tr class="theade_tr_style" style="font-size: 12px;">
                                <th nowrap> ID		</th>
                                <th nowrap> Request No	 </th>
                                <th nowrap> Patient </th>
                                <th nowrap> Type </th>
                                <th nowrap> Status	 </th>
                            </tr>
                        </thead>
                        <tbody class="lab_response_data">
                            
                            
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
  <!-- close model for Patient -->
@endsection()
