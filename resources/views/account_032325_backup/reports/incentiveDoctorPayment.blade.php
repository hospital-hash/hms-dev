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
                            <form method="post" action="{{url($page_data['page_url'])}}" autocomplete="off">
                                @csrf
                                <div class="row">
                                    <div class="form-group row">
                                        @include('search_filters.from_date')
                                        @include('search_filters.to_date')
                                        @include('search_filters.doctors_with_input')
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
