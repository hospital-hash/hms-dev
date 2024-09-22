@extends('layouts/pharmacy_invoice_master')
@section('title', $page_data['page_title'])
@section('body_container')
@section('headerTitle', 'Grn Purchase')
<?php $qr_code_path = url(website_setting()->assets.'/qr_code/grn_purchase/'.$result->qr_code);?>
@section('qr_code_path', $qr_code_path)
<?php error_reporting(0); 
    $tcs_tax_amt = (($result->payable_amount - $result->tax_amount) * $result->tcs_percent) /100;

?>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000; " >
        <tbody>
            <tr>
                <td width="20%" ><td>
                <td width="30%" ><td>
                <td width="20%" ><td>
                <td width="30%" ><td>
            </tr>
            <tr>
                <td width="20%" ><td>
                <td width="30%" ><td>
                <td width="20%" ><td>
                <td width="30%" ><td>
            </tr>
            <tr>
                <td width="20%" ><strong>GRN No</strong>.<td>
                <td width="30%" >: {{@$result->grn_no}}<td>
                <td width="20%" ><td>
                <td width="30%" ><td>
            </tr>
            <tr>
                <td width="20%" ><strong>Party Name</strong><td>
                <td width="30%" >: {{ucfirst(@get_ph_vendor_master($result->vendor_id)->name)}}<td>
                <td width="20%" ><strong>Date &</strong> Time<td>
                <?php date_default_timezone_set("Asia/Kolkata");   ?>
                <td width="30%" >: {{date("d-m-Y h:i:s A", @$result->timestamp)}}<td>
            </tr>
            <tr>
                <td width="20%" ><strong>Party Address</strong><td>
                <td width="30%" >: {{@get_ph_vendor_master($result->vendor_id)->address}}<td>
                <td width="20%" ><strong>Party GST</strong><td>
                <td width="30%" >: {{@get_ph_vendor_master($result->vendor_id)->gst_no}}<td>
            </tr>
            <tr>
                <td width="20%" ><strong>Bill No</strong><td>
                <td width="30%" >: {{@$result->invoice_number}}<td>
                <td width="20%" ><strong>Bill Date</strong><td>
                <td width="30%" >: {{@$result->invoice_date}}<td>
            </tr>
            <tr>
                <td width="20%" ><strong>PO Type</strong><td>
                <td width="30%" >: <strong>PO</strong><td>
                <td width="20%" ><strong>Due Date</strong><td>
                <td width="30%" >: {{@$result->due_date}} <td>
            </tr>
            <tr>
                <td width="20%" ><td>
                <td width="30%" ><td>
                <td width="20%" ><td>
                <td width="30%" ><td>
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
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Item / HSN Code	 </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Manufacturer's Name </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> UOM </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Category </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Batch </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Exp Date </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;">MRP </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Sale Rs. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> L Qty </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Fr Qty </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> PTR </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Dis% </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> Base </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> SGST Rs.</th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> SGT Amt. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> CGST Rs. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> CGST Amt. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> IGST Rs. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> IGST Amt. </th>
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
                $grn_carts = DB::table('ph_grn_purchase_carts')->where('receipt_no',$result->receipt_no)->get();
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
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{@$grn_cart->item_name}}<br>{{@get_ph_item_master($grn_cart->item_id)->hns_code}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{@get_ph_company_masters($company_id)->company_name}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">1x{{@get_ph_item_master($grn_cart->item_id)->unit}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_category}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->batch_no}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->exp_date}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_mrp}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_sale_rs}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_grn_qty}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_fr_qty}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_ptr}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;"> {{$grn_cart->discount_percent}}%</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_base, 2)}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_sgst}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_tax_amt/2, 2)}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_cgst}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_tax_amt/2, 2)}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_igst,2)}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_tax_amt,2)}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{round($grn_cart->item_amount,2)}}</td>
            </tr>
            <?php }?>
        </tbody>
    <table>
    <br><br>
    <!-- <table class="table" style=" width:40%;">
        <thead>
            <tr class="">
                <th style="border-left:1px solid #000000;border-right:1px solid #000000; border-bottom:1px solid #000000; border-top:1px solid #000000;"> Sr. No. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000; border-top:1px solid #000000;"> SGST%</th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000; border-top:1px solid #000000;"> CGGT% </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000; border-top:1px solid #000000;"> IGST% </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000; border-top:1px solid #000000;"> BASE </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000; border-top:1px solid #000000;"> SGST Rs. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000; border-top:1px solid #000000;"> CGST Rs. </th>
                <th style="border-right:1px solid #000000; border-bottom:1px solid #000000; border-top:1px solid #000000;"> IGST Rs. </th>
            </tr>
        </thead>
        <tbody>
            
            <tr class="odd gradeX">
                <td style="border-left:1px solid #000000; border-right:1px solid #000000; border-bottom:1px solid #000000;">1</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_sgst}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_tax_amt/2}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_cgst}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_tax_amt/2}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_igst}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_tax_amt}}</td>
                <td style="border-right:1px solid #000000; border-bottom:1px solid #000000;">{{$grn_cart->item_amount}}</td>
            </tr>
        </tbody>
    <table> -->
    <table class="table" style=" width:30%; float:right;">
        <tbody>
            <tr>
                <td><strong>Amount</strong></td>
                <td style="float:right;">: {{number_format($result->payable_amount,2)}}</td>
            </tr>
            <tr>
                <td><strong>Tax Amount</strong></td>
                <td style="float:right;">: {{$result->tax_amount}}</td>
            </tr>
            <tr>
                <td><strong>Line Item Discount Amount</strong></td>
                <td style="float:right;">: 0.00</td>
            </tr>
            <tr>
                <td><strong>Net Amount</strong></td>
                <td style="float:right;">: {{number_format($result->payable_amount,2)}}</td>
            </tr>
            <tr>
                <td><strong>TCS Tax</strong></td>
                <td style="float:right;">: {{number_format($tcs_tax_amt,2)}}</td>
            </tr>
            <tr>
                <td><strong>On Bill Discount Amount</strong></td>
                <td style="float:right;">: {{number_format($result->after_bill_discount_amt,2)}}</td>
            </tr>
            <tr>
                <td><strong>Other Amount</strong></td>
                <td style="float:right;">: {{number_format($result->other_amount,2)}}</td>
            </tr>
            <tr>
                <td><strong>Round Off Amount </strong></td>
                <td style="float:right;">: {{number_format($result->round_of,2)}}</td>
            </tr>
            <tr>
                <td><strong>Credit Note </strong></td>
                <td style="float:right;">: 0.00</td>
            </tr>
            <tr>
                <td><strong>Total Amount </strong></td>
                <td style="float:right;">: {{number_format(($result->payable_amount + $tcs_tax_amt + $result->other_amount - $result->after_bill_discount_amt),2)}}</td>
            </tr>
        </tbody>
    <table>
@endsection()