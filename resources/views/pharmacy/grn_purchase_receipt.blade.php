<!DOCTYPE html>
<html>
<title>{{website_setting()->title}} || {{$page_data['page_title']}}</title>
<style>
    body
    {
        font-size:12px;
    }
/* table, 
{
    border:1px solid #000000";
    cellspacing:0;
    width:100%
} */
</style>
<body>
    <table class="table" style=" width:100%; cellspacing:0; border:1px solid #000000"; " >
        <tbody>
            <tr>
                
                <td style="width:30%;">
                    <div class="logo-sec">
                        <img src="{{ url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png"  style="height: 70px; width: auto; margin-top: 5px;">
                    </div>
                </td>
                <td style="width:10%;"></td>
                <td style="width:10%;"></td>
                <td style="width:30%;">
                    <div class="logo-sec">
                        <img src="{{ url(website_setting()->assets.'/qr_code/grn_purchase/'.$result->qr_code)}}"  style="height: 70px; width: auto; margin-top: 5px;">
                    </div>
                </td>
                <td style="width:20%;"></td>
                
            </tr>
        
            <tr>
                <td width="10%">Date From : {{$result->invoice_date}}</td>
                <td width="10%"></td>
                
                <td width="60%"><h3>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;GST Purchase & Return Report</h3></td>
                <td width="20%">Date To : {{$result->due_date}}</td>
            </tr>
        </tbody>
    </table>
    <table class="table table table-bordered" style=" width:100%; cellspacing:0; border:1px solid #000000;" id="example4">
        <thead>
            <tr class="">
                <th style="border-right:1px solid #000000;"> Sr. No	 </th>
                <th style="border-right:1px solid #000000;"> Receipt No	 </th>
                <th style="border-right:1px solid #000000;"> Purchase Date </th>
                <th style="border-right:1px solid #000000;"> Particulars </th>
                <th style="border-right:1px solid #000000;"> UOM </th>
                <th style="border-right:1px solid #000000;"> Description </th>
                <th style="border-right:1px solid #000000;"> Invoice No </th>
                <th style="border-right:1px solid #000000;">Invoice Date </th>
                <th style="border-right:1px solid #000000;"> Vendor </th>
                <th style="border-right:1px solid #000000;"> Vendor GST No </th>
                <th style="border-right:1px solid #000000;"> HSN Code </th>
                <th style="border-right:1px solid #000000;"> Batch No </th>
                <th style="border-right:1px solid #000000;"> Expiry </th>
                <th style="border-right:1px solid #000000;"> Qty </th>
                <th style="border-right:1px solid #000000;"> PTR ₹</th>
                <th style="border-right:1px solid #000000;"> Rate </th>
                <th style="border-right:1px solid #000000;"> Total </th>
                <th style="border-right:1px solid #000000;"> Discount </th>
                <th style="border-right:1px solid #000000;"> Taxable </th>
                <th style="border-right:1px solid #000000;"> CGST Rate % </th>
                <th style="border-right:1px solid #000000;"> Amount ₹ </th>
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
            ?>
            <tr class="odd gradeX">
                <td>{{$i++}}</td>
                <td>{{$grn_cart->receipt_no}}</td>
                <td>{{$grn_cart->created_at}}</td>
                <td>{{$grn_cart->item_name}}</td>
                <td>1x{{get_ph_item_master(@$grn_cart->id)->unit}}</td>
                <td>{{@get_ph_packageing_master(@$grn_cart->item_category)->name}}</td>
                <td>{{$result->invoice_number}}</td>
                <td>{{$result->invoice_date}}</td>
                <td>{{get_ph_vendor_master($result->vendor_id)->name}}</td>
                <td>{{get_ph_vendor_master($result->vendor_id)->gst_no}}</td>
                <td>{{get_ph_item_master($grn_cart->id)->hns_code}}</td>
                <td>{{$grn_cart->batch_no}}</td>
                <td>{{$grn_cart->exp_date}}</td>
                <td>{{$grn_cart->item_grn_qty}}</td>
                <td>{{$grn_cart->item_ptr}}</td>
                <td>{{$grn_cart->item_ptr}}</td>
                <td>{{$grn_cart->item_amount}}</td>
                <td>{{$grn_cart->discount_amount}}</td>
                <td>{{$grn_cart->item_amount}}</td>
                <td>{{$grn_cart->item_cgst}}</td>
                <td>{{$base_price * $grn_cart->item_cgst /100}}</td>
            </tr>
            <?php }?>
            <tr class="odd gradeX">
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>{{$ptr}}</td>
                <td>{{$total}}</td>
                <td>{{$discount}}</td>
                <td>{{$tax_amt}}</td>
                <td></td>
                <td>{{$cgst_amt}}</td>
            </tr>
        </tbody>
    <table>
</body>
</html>