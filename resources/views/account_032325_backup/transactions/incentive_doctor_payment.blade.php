@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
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
        <div class="row btn_list">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url($page_data['search_url'])}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        <label class="col-lg-2 col-md-2 control-label">Order Number</label>
                                        <div class="col-lg-2 col-md-2">
                                            <select class="form-control" name="member_code"  id="member_code" onchange="location = this.value;">
                                                <option value="">~~ Select One ~~</option>
                                                <?php 
                                                    foreach($page_data['results'] as $result){
                                                ?>
                                                <option value="{{url('account/transaction/'.$result->uid.'/incentive-doctor-payment/'.$result->time_stamps)}}" <?php if(@$page_data['row']->id==$result->id){echo 'selected';}?> >{{$result->receipt_no}}</option>
                                                <?php  } ?>
                                            </select>
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control" value="Dr. {{$page_data['row']->doctor_name}}">
                                        </div>
                                        <label class="col-lg-2 col-md-2 control-label">Date</label>
                                        <div class="col-lg-2 col-md-2">
                                            <input type="text" readonly="readonly" class="form-control" value="{{$page_data['row']->created_at}}">
                                        </div>

                                    </div>
                                </div>
                            </form>
                        </div>
                        @if($page_data['row'])
                        <form method="post" action="{{url('account/transaction/'.$page_data['row']->uid.'/store-incentive-doctor-payment/'.$page_data['row']->time_stamps)}}" class="submit_form" autocomplete="off">
                            @csrf
                        <div class="table-scrollable" id="sale_print_receipt">
                            <div class="form-group row report_header" >
                                <div class="col-lg-4 col-md-4">
                                   <strong style="font-size:25px;"> {{@$page_data['page_title']}}</strong>
                                </div>
                                <div class="col-lg-8 col-md-8">
                                    <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png">
                                </div>
                            </div>
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap>Sr No	</th>
                                        <th nowrap>Order No </th>
                                        <th nowrap>Doctor </th>
                                        <th nowrap>Department </th>
                                        <!--<th nowrap>Hospi Amt </th>-->
                                        <!--<th nowrap>Phar Amt </th>-->
                                        <!--<th nowrap>Implt Amt </th>-->
                                        <th nowrap>Incent Amt </th>
                                        <th nowrap>TDS % </th>
                                        <th nowrap>Net Incent Amt </th>
                                        <th nowrap>User</th>
                                        <th nowrap>Created At</th>
                                        <th nowrap>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td nowrap>1</td>
                                        <td nowrap>{{$page_data['row']->receipt_no}}</td>
                                        <td nowrap>{{$page_data['row']->doctor_name}}</td>
                                        <td nowrap>{{$page_data['row']->department_name}}</td>
                                        <!--<td nowrap>{{number_format($page_data['row']->total_hospital_amt,2)}}</td>-->
                                        <!--<td nowrap>{{number_format($page_data['row']->total_pharmacy_amt,2)}}</td>-->
                                        <!--<td nowrap>{{number_format($page_data['row']->total_implant_amt,2)}}</td>-->
                                        <td nowrap>{{round($page_data['row']->total_commission_amount + ($page_data['row']->total_free_patient_commission_amt - $page_data['row']->other_commission_amount))}}.00</td>
                                        <td nowrap>
                                            <input type="hidden" id="total_commission_amount" value="{{round($page_data['row']->total_commission_amount + ($page_data['row']->total_free_patient_commission_amt - $page_data['row']->other_commission_amount))}}">
                                            <input type="text" name="incentive_tds_percent" id="incentive_tds_percent" style="width:100px" class="form-control allow_only_mobile_number">
                                        </td>
                                        <td nowrap>
                                            
                                            <input type="text" name="net_incentive_amount" id="net_incentive_amount" readonly style="width:100px" class="form-control" value="{{round($page_data['row']->total_commission_amount + ($page_data['row']->total_free_patient_commission_amt - $page_data['row']->other_commission_amount))}}.00">
                                        </td>
                                        <td nowrap>{{$page_data['row']->created_by_name}}</td>
                                        <td nowrap>{{$page_data['row']->created_at}}</td>
                                        <td nowrap>
                                            <a target="_blank" class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{url('incentive/transaction/'.$page_data['row']->uid.'/doctor-incentive-invoice/'.$page_data['row']->time_stamps)}}">Print</a>
                                            
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <div class="row">
                            <div class="form-group row">
                                @include('modules.paymentMode')
                            </div>
                            <div class="form-group row">
                                <label class="col-lg-8 col-md-8 control-label"></label>
                                <label class="col-lg-2 col-md-2 control-label">Remarks</label>
                                <div class="col-lg-2 col-md-2">
                                    <textarea name="remarks" class="form-control" required></textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-info m-r-20" style="float:right;">Submit</button>
                        </from>
                        @endif()
                    </div>
                </div>
                <div class="card-body ">
                        <div class="card-body " id="bar-parent5">
                            <form method="post" action="{{url('account/reports/incentive-doctor-payment')}}" autocomplete="off">
                                @csrf
                                <input type="hidden" name="search_from" value="transaction">
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.doctors')
                                    </div>
                                    <div class="form-group row">
                                        <!-- @include('search_filters.hospital_sub_departments') -->
                                        <label class="col-lg-10 col-md-10 control-label">	  </label>
                                        <div class="col-lg-2 col-md-2">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
                            @include('printModule.reportPrintHeader')
                            @include('printModule.postHeaderData')
                            <table class="table table-striped table-hover full-width"  id="excel_export_data">
                                <thead>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th nowrap> Sr No	 </th>
                                        <th nowrap>Order No	</th>
                                        <th nowrap>Doctor Name </th>
                                        <th nowrap> Incentive Amt </th>
                                        <th nowrap> TDS Amt.	</th>
                                        <th nowrap> Net Incentive Amt </th>
                                        <th nowrap> Payment Mode </th>
                                        <th nowrap> Bank Name </th>
                                        <th nowrap> Check Date </th>
                                        <th nowrap> Check No. </th>
                                        <th nowrap> User </th>
                                        <th nowrap> Create At	</th>
                                        <th nowrap> Action	</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $i=1; 
                                        if(count($results)>0)
                                        {
                                            foreach($results as $result)
                                            {
                                                $net_incentive_amount = $result->total_commission_amount + $result->total_free_patient_commission_amt;
                                                $tds_amount_on_net_incentive = ($net_incentive_amount * $result->tds_percent) /100;
                                    ?>
                                    <tr>
                                        <td nowrap>{{$i++}}</td>
                                        <td nowrap>
                                            <a target="_blank" href="{{url('incentive/transaction/'.$result->uid.'/doctor-incentive-invoice/'.$result->time_stamps)}}">{{$result->receipt_no}}</a>
                                        </td>
                                        <td nowrap>{{$result->doctor_name}}</td>
                                        <td nowrap align="right"><strong>{{round($net_incentive_amount)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($tds_amount_on_net_incentive)}}.00</strong></td>
                                        <td nowrap align="right"><strong>{{round($net_incentive_amount - $tds_amount_on_net_incentive)}}.00</strong></td>
                                        <td nowrap >{{$result->payment_mode}}</td>
                                        <td nowrap >{{get_bank_master_by_id($result->bank_id)->name}}</td>
                                        <td nowrap >{{$result->cheque_date}}</td>
                                        <td nowrap >{{$result->check_number}}</td>
                                        <td nowrap>{{$result->account_user_name}}</td>
                                        <td nowrap>{{date('Y-m-d h:i:s',$result->account_time_stmp)}}</td>
                                        <td><a target="_blank"  class="btn btn-xs btn-circle btn-info dropdown-toggle no-margin" href="{{url('account/transaction/'.$result->uid.'/account-incentive-voucher/'.$result->time_stamps)}}">Print</a></td>
                                    </tr>
                                    <?php } ?>
                                    <tr>
                                        <td>&nbsp;</td>
                                    </tr>
                                    <tr>
                                        <td colspan="10"></td>
                                        <td nowrap align="right">Incentive Amount</td>
                                        <td nowrap align="right"><strong>{{number_format($net_incentive_amount)}}.00</strong></td>
                                    </tr>
                                    <tr>
                                        <td colspan="10"></td>
                                        <td nowrap align="right">TDS Amount</td>
                                        <td nowrap align="right"><strong>{{number_format($tds_amount_on_net_incentive)}}.00</strong></td>
                                    </tr>
                                    <tr>
                                        <td colspan="10"></td>
                                        <td nowrap align="right">Total Incentive Amount</td>
                                        <td nowrap align="right"><strong>{{number_format($net_incentive_amount - $tds_amount_on_net_incentive)}}.00</strong></td>
                                    </tr>
                                    <?php }else{?>
                                    <tr>
                                        <td colspan="13" align="center">No Data Found!</td>
                                    </tr>
                                    <?php }?>
                                </tbody>
                            </table>
                        </div>
                        <br>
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
