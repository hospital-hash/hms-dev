@extends('layouts/pharmacy_invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Pharmacy Invoice')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/grn_sale/'.$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0); 

if($result->member_type=='uhid_member_OPD')
{
    $uhid = get_opd_consultations_by_id($result->opid_ipid)->member_code;
    // $patient_name = get_opd_consultations_by_id($result->opid_ipid)->first_name.' '.get_opd_consultations_by_id($result->opid_ipid)->middle_name.' '.get_opd_consultations_by_id($result->opid_ipid)->last_name;
    $patient_name = get_patlent_selected_rows_by_patient_code($uhid)->first_name.' '.get_patlent_selected_rows_by_patient_code($uhid)->middle_name.' '.get_patlent_selected_rows_by_patient_code($uhid)->last_name;
    $age_gender = @get_patient_by_patient_code(@$result->member_code)->age.'/ '.@get_gender_by_id(get_patient_by_patient_code(@$result->member_code)->gender_id)->name;
}
else if($result->member_type=='uhid_member_IPD')
{
    $uhid = get_ipd_consultations_selected_row_by_ipid($result->opid_ipid)->member_code;
    // $patient_name = get_ipd_consultations_selected_row_by_ipid($result->opid_ipid)->patient_full_name;
    $patient_name = get_patlent_selected_rows_by_patient_code($uhid)->first_name.' '.get_patlent_selected_rows_by_patient_code($uhid)->middle_name.' '.get_patlent_selected_rows_by_patient_code($uhid)->last_name;
    $age_gender = @get_patient_by_patient_code(@$result->member_code)->age.'/ '.@get_gender_by_id(get_patient_by_patient_code(@$result->member_code)->gender_id)->name;
}
else
{
    $patient_name = $result->patient_name;
    $age_gender = '';
}

?>
        <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
            <tbody>
                <tr>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                    <td width="20%" >Date & Time<td>
                    <?php date_default_timezone_set("Asia/Kolkata");   ?>
                    <td width="30%" >: {{@$result->created_at}}<td>
                </tr>
                <tr>
                    <td width="20%" >Bill No.<td>
                    <td width="30%" >: 
                        <?php if(substr($result->timestamp,0,4)=='UNIB'){ echo substr($result->timestamp,0,11).$result->id; }else{echo $result->timestamp;}?>
                    <td>
                    <td width="20%" >Receipt No.<td>
                    <?php date_default_timezone_set("Asia/Kolkata");   ?>
                    <td width="30%" >: {{substr($result->receipt_no,0,9).$result->id}}    
                    <td>
                </tr>
                <tr>
                    <td width="20%" >Patient Name<td>
                    <td width="30%" >: 
                        {{ucfirst($patient_name)}}
                    <td>
                    <td width="20%" >ID<td>
                    <?php date_default_timezone_set("Asia/Kolkata");   ?>
                    <td width="30%" >: {{@$result->opid_ipid}}<td>
                </tr>
                <tr>
                    <td width="20%" >Doctor<td>
                    <td width="30%" >: Dr. <?php if($result->doctor_code!="SELF"){?>{{ucwords(get_member_by_code(@$result->doctor_code)->first_name.' '.get_member_by_code(@$result->doctor_code)->middle_name.' '.get_member_by_code(@$result->doctor_code)->last_name)}}<?php }else{echo 'SELF';}?><td>
                    <td width="20%" >Mobile<td>
                    <td width="30%" >: +91-{{ucfirst(@$result->mobile_no)}}<td>
                </tr>
                <tr>
                    <td width="20%" >Address<td>
                    <td width="30%" >: {{ucfirst(@$result->address)}}<td>
                    <td width="20%" >Credit Company<td>
                    <td width="30%" >: {{@get_company_by_id(get_opd_consultations_selected_row_by_opid(@$result->opid_ipid)->company_id)->credit_compay}}
                                       {{@get_company_by_id(get_ipd_consultations_selected_row_by_ipid(@$result->opid_ipid)->company_id)->credit_compay}}
                    <td>
                </tr>
                <tr>
                    <td width="20%" >Age/ Sex<td>
                    <td width="30%" >: {{$age_gender}}<td>
                    <td width="20%" >Credit By<td>
                    <td width="30%" >: {{ucfirst(@$result->created_by_name)}} <td>
                </tr>
                <tr>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                    <td width="20%" >Remarks<td>
                    <td width="30%" >: {{ucfirst(@$result->remarks)}}<td>
                </tr>
                <tr>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                    <td width="20%" ><td>
                    <td width="30%" ><td>
                </tr>
        
            </tbody>
        </table>
        <table class="table" style=" width:100%;">
            <thead>
                <tr class="">
                    <th style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;"> Sr. No	 </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Item - UOM - Manufacturer </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> HSN Code </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Batch </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Exp Date </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;">Qty </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Rate </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Total </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Discount </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> TAX Amt. </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> SGST%</th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> SGT Amt. </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> CGST% </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> CGST Amt. </th>
                    <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Amount₹ </th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $i=1;
                    $ptr = 0;
                    $total = 0;
                    $discount = 0;
                    $tax_amt = 0;
                    $cgst_amt = 0;
                    $grn_carts = DB::table('ph_sales_carts')->where(['receipt_no'=>$result->receipt_no,'patient_id'=>$result->member_code,'status'=>1])->get();
                    foreach($grn_carts as $grn_cart){
                    $base_price = $grn_cart->item_ptr * $grn_cart->item_grn_qty;
                    $ptr += $grn_cart->item_ptr;
                    $total += $grn_cart->item_amount;
                    $discount += $grn_cart->discount_amount;
                    $tax_amt += $grn_cart->item_amount;
                    $cgst_amt += $base_price * $grn_cart->item_cgst /100;
                    $company_id = @get_ph_item_master($grn_cart->item_id)->company_id;
                ?>
                <tr class="odd gradeX">
                    <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$i++}}</td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">
                    {{@get_ph_item_master($grn_cart->item_id)->name}} - 
                    1x{{@get_ph_item_master($grn_cart->item_id)->unit}} - 
                    {{@get_ph_company_masters($company_id)->company_name}}
                    </td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{@get_ph_item_master($grn_cart->item_id)->hns_code}}</span></td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{$grn_cart->batch_no}}</span></td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{$grn_cart->exp_date}}</span></td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right"><?php  echo $grn_cart->loose_quantity;?></span> </td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{$grn_cart->item_mrp}}</span></td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{$grn_cart->sale_item_amount}}</span></td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{$grn_cart->discount_amount}}</span></td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{$grn_cart->sale_tax_amt}}</span></td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{$grn_cart->item_sgst}}</span></td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{$grn_cart->sale_tax_amt/2}}</span></td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{$grn_cart->item_cgst}}</span></td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{$grn_cart->sale_tax_amt/2}}</span></td>
                    <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"><span style="float:right">{{number_format($grn_cart->sale_item_amount,2)}}</span></td>
                </tr>
                <?php }?>
            </tbody>
        </table>
        <br><br>
        <table class="table" style="width:100%; float:right;">
            <tbody>
                <tr>
                    <td style="width:150px;"><strong>Bill Status</strong> : </td>
                    <td>Paid</td>
                    <td style="width:900px;"></td>
                    <td style="width:150px;"><strong>Gross Amount</strong></td>
                    <td style="float:right; width:100px;">: 
                        <span style="float:right;">{{$gross_amt = number_format($result->base_price,2)}}</span>
                    </td>
                </tr>
                <tr>
                    <td style="width:150px;"><strong>Amount in Words</strong> : </td>
                    <?php $net_amt = $result->payable_amount + $result->tax_amount;?>
                    <td  style="width:400px;">{{convertnumberTowords($result->paid_amt)}} RUPEES ONLY.</td>
                    <td style="width:400px;"></td>
                    <td style="width:150px;"><strong>Tax Amount</strong></td>
                    <td style="float:right; width:100px;">:<span style="float:right;"> {{number_format($result->tax_amount,2)}}</span></td>
                    
                </tr>
                <tr>
                    <td style="width:150px;"><strong>User Name</strong> : </td>
                    <td>{{ucfirst(Auth()->User()->name)}}</td>
                    <td style="width:900px;"></td>
                    <td style="width:150px;"><strong> Discount Amount</strong></td>
                    <td style="float:right; width:100px;">: <span style="float:right;">{{number_format($result->discount_amt,2)}}</span></td>
                </tr>
                <tr>
                    <td style="width:150px;">
                        <!-- <strong><?php if(@$result->remarks){?>Remarks</strong> : <?php }?> -->
                    </td>
                    <td>
                        <!-- <?php if(@$result->remarks){?>{{$result->remarks}}<?php }?> -->
                    </td>
                    <td style="width:900px;"></td>
                    <td style="width:150px;"><strong> Round Off Amount</strong></td>
                    <td style="float:right; width:100px;">: <span style="float:right;"> 
                    <?php if($total_base - intval($total_base)>0.49){ echo '+';}else{echo '';}?>{{$gross_amt - $gross_amt}}</span></td>
                </tr>
                <tr>
                    <td style="width:150px;">
                        <!-- <strong>Location</strong> :  -->
                    </td>
                    <td>
                        <!-- Pharmacy 1 -->
                    </td>
                    <td style="width:900px;"></td>
                    <td style="width:150px;"><strong>Net Amount</strong></td>
                    <td style="float:right; width:100px;">:<span style="float:right;"> {{ number_format($result->collect_amt,2)}}</span></td>
                </tr>
                <tr>
                    <td style="width:150px;"><strong>Bill Type</strong> : </td>
                    <td>{{$result->payment_mode}}</td>
                    <td style="width:900px;"></td>
                    <td style="width:150px;"><strong>Received Amount</strong></td>
                    <td style="float:right; width:100px;">:<span style="float:right;"> {{number_format($result->paid_amt,2)}}</span></td>
                </tr>
                <tr>
                    <td colspan="3" style="width:900px;"><strong>AFTER FINAL BILL GENERATION NO PHARMACY ITEM WILL BE RETURNED.</strong></td>
                    <!-- <td></td>
                    <td style="width:900px;"></td> -->
                    <td style="width:150px;">Due Amount</td>
                    <td style="float:right; width:100px;">:<span style="float:right;"> 0.00</span></td>
                </tr>
                <tr><td><p><br></p></td></tr>
                <tr>
                    <td colspan="3" style="width:900px;"></td>
                    <td colspan="2"><strong>Print on : {{date("d-m-Y h:i:s A")}}</strong></td>
                </tr>
            </tbody>
        </table>

@endsection()
