@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
        </div>
        @include('return_response_msessage')
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" id="save_grn_purchase_cart" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.company')
                                        <div class="col-lg-2 col-md-2">
                                            @include('modules.buttons.submit')
                                            @include('modules.buttons.print')
                                            @include('modules.buttons.excel')
                                        </div>
                                    </div>
                                    
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            <?php if($post_data){?>
                            <div class="row">
                                <div class="form-group row">
                                    <?php
                                        foreach($post_data as $key => $data){
                                            if($key!='_token' && $data!=''){
                                    ?>
                                    <label class="col-lg-2 col-md-2 control-label">{{strtoupper(str_replace('_',' ',$key))}}</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control"  value="{{$data}}" readonly>
                                    </div> 
                                        <?php } } ?>
                                </div>
                            </div>
                            <?php }?>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data" style="display:none">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap>Sr No	</th>
                                        <th nowrap>Company	 </th>
                                        <th nowrap>Total Patient </th>
                                        <th nowrap>Total Billing</th>
                                        <th nowrap>Total Discount</th>
                                        <th nowrap>Total Receive</th>
                                        <th nowrap>Total OutStanding</th>
                                        <th nowrap>Total Write Off	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php  
                                        foreach($page_data['results'] as $result){
                                            $total_patient += $result['total_patient'];
                                            $total_bill += $result['total_bill'];
                                            $total_discount += $result['total_discount'];
                                            $total_paid += $result['total_paid'];
                                            $total_out_standing += $result['total_out_standing'];
                                            $total_write_off += $result['total_write_off'];

                                    ?>
                                    <tr>
                                      <td nowrap>{{++$i}}</td>
                                      <td nowrap>{{$result['company']}}</td>
                                      <td nowrap>{{$result['total_patient']}}</td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_bill'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_discount'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_paid'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_out_standing'],2)}}</strong></td>
                                      <td nowrap align="right"><strong>{{number_format($result['total_write_off'],2)}}</strong></td>
                                    <?php } ?>
                                    <tr style="font-size: 15px; font-weight: 700; border-top: 1px solid;">
                                        <td colspan="1"></td>
                                        <td><span style="float:right;">Total</span></td>
                                        <td><span style="float:right;">{{number_format($total_patient,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_bill,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_discount,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_paid,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_out_standing,2)}}</span></td>
                                        <td><span style="float:right;">{{number_format($total_write_off,2)}}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th colspan="9">Company Details </th>
                                        <th colspan="4">Marketing Company Wise Commission</th>
                                        <th colspan="5">Incentive Company Wise Incentive</th>
                                    </tr>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th>Sr.No.</th>
                                        <!-- <th>Type</th> -->
                                        <th>Company name</th>
                                        <th>Address</th>
                                        <th>Person</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Mobile</th>
                                        <th>Status</th>
                                        <th>Create At</th>
                                        <th>Medicine</th>
                                        <th>Implant</th>
                                        <th>Free/ Paid</th>
                                        <th>Commission Amount Or Percent %</th>
                                        <th>Pharmacy</th>
                                        <th>Implant</th>
                                        <th>Free/ Paid</th>
                                        <th>Check Settlement</th>
                                        <th>Incentive Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($results as $result)
                                    <?php 
                                        $commission = DB::table('marketing_company_wise_doctor_commissions')->where(['tpa_master_id'=>$result->id])->first();
                                        $incentives = DB::table('incentive_incentive_masters')->where(['company_id'=>$result->id])->get();
                                    ?>
                                    <tr>
                                        <td>{{++$i}}</td>
                                        <!-- <td>{{$result->type}}</td> -->
                                        <td nowrap>{{$result->credit_compay}}</td>
                                        <td nowrap>{{$result->address}}</td>
                                        <td nowrap>{{$result->contact_person}}</td>
                                        <td nowrap>{{$result->email_id}}</td>
                                        <td nowrap>{{$result->phone_no}}</td>
                                        <td nowrap>{{$result->mobile_no}}</td>
                                        <td nowrap>{{$result->status==1 ? 'Active' : 'Inactive' }}</td>
                                        <td nowrap>{{$result->created_at}}</td>
                                        <td nowrap>{{($commission->medicine) ? 'checked' : 'unchecked'}}</td>
                                        <td nowrap>{{($commission->implant) ? 'checked' : 'unchecked'}}</td>
                                        <td nowrap>{{$commission->paid_free_status}}</td>
                                        <td nowrap>{{$commission->commission_percent}} %</td>
                                        <td nowrap>
                                            <?php 
                                                if(count($incentives)>0)
                                                {
                                                    if($incentives[1]->incentive_for=='pharmacy' && $incentives[1]->permission_status=='1'){echo "checked";}else{echo "unchecked";}
                                                }
                                            ?> 
                                        </td>
                                        <td nowrap>
                                            <?php 
                                                if(count($incentives)>0)
                                                {
                                                    if($incentives[2]->incentive_for=='implant' && $incentives[2]->permission_status=='1'){echo "checked";}else{echo "unchecked";}
                                                }
                                            ?> 
                                        </td>
                                        <td nowrap>
                                            <?php 
                                                if(count($incentives)>0)
                                                {
                                                    if($incentives[3]->incentive_for=='free_paid' && $incentives[3]->permission_status=='1'){echo "Paid  ";}else{echo "Free  ";}
                                                }
                                            ?> 
                                        </td>
                                        <td nowrap>
                                            <?php 
                                                if(count($incentives)>0)
                                                {
                                                    if($incentives[4]->incentive_for=='checkSettlement' && $incentives[4]->permission_status=='1'){echo "Checked  ";}else{echo "Unchecked";}
                                                }
                                            ?> 
                                        </td>
                                        <td nowrap>{{$incentives[5]->permission_status}}</td>

                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <br><br><br>
                            <h4 class="mb-4 font-weight-bold text-primary">Marketing Company WIse Commission</h4>
                            <div class="table-scrollable">
                                <table class="table table-hover table-checkable order-column full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th></th>
                                            <th> Service For </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="odd gradeX">
                                            <td>1</td>
                                            <td>Medicine
                                                <small style="float:right; color:#0d6efd">if check then Medicine Incentive Deduction Active</small>
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td>2</td>
                                            <td>Implant
                                            <small style="float:right; color:#0d6efd">if check then Implant Incentive Ddeduction Active</small>
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td>3</td>
                                            <td>Free/ Paid
                                            <small style="float:right; color:#0d6efd">if check then Paid, if uncheck then unpaid</small>
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td>4</td>
                                            <td>Commission Amount Or Percent %
                                            <small style="float:right; color:#0d6efd">Commission Amount will be Calculate as per Free (Amount) and Paid (%) Status</small>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p><br></p>
                            <h4 class="mb-4 font-weight-bold text-primary">Incentive Company WIse Incentive</h4>
                            <div class="table-scrollable">
                                <table class="table table-hover table-checkable order-column full-width"
                                    id="example4">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th></th>
                                            <th> Service For </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <input type="hidden" name="incentive_for[]" value="hospital">
                                        <input type="hidden" name="hospital_service_0" >
                                        <tr class="odd gradeX">
                                            <td>1</td>
                                            <td>Pharmacy
                                                <small style="float:right; color:#0d6efd">if check then Pharmacy Incentive Active</small>
                                            </td>
                                           
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td>2</td>
                                            <td>Implant
                                            <small style="float:right; color:#0d6efd">if check then Implant Incentive Active</small>
                                            </td>
                                    
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td>3</td>
                                            <td>Free/ Paid
                                            <small style="float:right; color:#0d6efd">if check then Paid, if uncheck then unpaid</small>
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX">
                                            <td>4</td>
                                            <td>Check Settlement
                                            <!-- <small style="float:right; color:#0d6efd">To be paid after collection ( from ipd bill clearance and tpa payment received)	</small> -->
                                            <small style="float:right; color:#0d6efd">If checked then settle amount will be not calculate, if unchecked then settle amount will be calculated in incentive.	</small>
                                            </td>
                                        </tr>
                                        <tr class="odd gradeX" >
                                            <td>5</td>
                                            <td>Incentive Amount
                                            <small style="float:right; color:#0d6efd">If Status is free then Enter The Fix Incentive Amount</small>
                                            </td>
                                            <td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- open form here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
<br><br>
@endsection()
