@extends('layouts/app')

@section('body_container')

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
        <div class="row">
            <?php error_reporting(0);?>
            <form method="post" action="{{url('pharmacy/transaction/intra-store/'.$result_row->id.'/store-pharmacy-receive/'.$result_row->request_no)}}" enctype='multipart/form-data'>
                @csrf
            <div class="col-md-12 col-sm-12">
                <div class="card card-box">
                    <div class="card-body " id="bar-parent10">
                        <div class="form-group row">                    
                            <label class="col-lg-2 col-md-2 control-label">Issue No  
                            </label>
                            <div class="col-lg-2 col-md-2">
                                <select class="form-control" name="request_no"  id="request_no" onchange="location = this.value;">
                                    <option value="">~~ Select One ~~</option>
                                    <?php foreach($results as $result){?>
                                    <option value="{{url('pharmacy/transaction/intra-store/'.$result->id.'/pharmacy-receive/'.$result->request_no)}}" <?php if(@$result_row->id==$result->id){echo 'selected';}?> >{{$result->request_no}}</option>
                                    <?php }?>
                                </select>
                            </div>
                            
                            <label class="col-lg-6 col-md-6 control-label">  </label>
                            <div class="col-lg-2 col-md-2">
                                <a href="{{url('pharmacy/transaction/intra-store/intra-store-return-report')}}" class="btn btn-info m-r-20" style="float:right;">Search</a>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-lg-2 col-md-2 control-label">Issue Date  </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" readonly value="{{@$result_row->created_at}}">
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">From Department </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" value="{{@$result_row->store_name}}" readonly>
                            </div>
                            <label class="col-lg-2 col-md-2 control-label">To Department </label>
                            <div class="col-lg-2 col-md-2">
                                <input type="text" class="form-control" value="Pharmacy" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- close form here -->
        <!-- open charge here -->
        <?php if($result_row){?>
        <div class="row ">
            <div class="col-md-12">
                <div class="card" >
                    <div class="card-body">
                        <div class="table-scrollable">
                            <table class="table table-striped table-hover full-width">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th> Sr.	 </th>
                                        <th> Item Name </th>
                                        <th> Unit</th>
                                        <th> Batch </th>
                                        <th> Pack Qty </th>
                                        <th> Exp </th>
                                        <th> MRP</th>
                                        <th> Total Amt </th>
                                        
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i=1;  foreach($carts as $cart){?>
                                    <tr>
                                        <td>
                                            {{$i++}}
                                            <input type="hidden" name="cart_id[]" value="{{$cart->id}}">
                                        </td>
                                        <td>{{$cart->item_name}}</td>
                                        <td>{{$cart->item_unit}}</td>
                                        <td>{{$cart->batch_no}}</td>
                                        <td>{{$cart->return_pack_quantity}}</td>
                                        <td>{{$cart->exp_date}}</td>
                                        <td>{{$cart->item_mrp}}</td>
                                        <td>{{$cart->sale_item_amount}}</td>
                                    </tr>
                                    <?php }?>
                                   
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="form-group row">                    
                   <label class="col-lg-10 col-md-10 control-label">  </label>
                    <div class="col-lg-2 col-md-2">
                        <button type="submit" class="btn btn-info m-r-20" style="float:right;">Submit</button>
                    </div>
                </div>
                <!-- session services close -->
            </div>
        </div>
        <?php }?>
        </form>

        <!-- close charge here -->
    </div>
</div>
<br><br>
<br><br>
<br><br>
@endsection()