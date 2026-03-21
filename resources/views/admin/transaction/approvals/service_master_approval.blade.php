@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar"></div>
        @include('return_response_msessage')        
        <div class="row">
            <?php error_reporting(0);?>
            <div class="col-md-12 col-sm-12">
                <form method="post" action="" enctype='multipart/form-data'>
                    @csrf
                    <div class="card card-box">
                        <div class="card-body" id="bar-parent10">

                            {{-- Top Row: Select Service + Requested By + Requested At --}}
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Select Service</label>
                                <div class="col-lg-2 col-md-2">
                                    <select class="form-control" name="service_select" onchange="location = this.value;">
                                        <option value="">~~ Select One ~~</option>
                                        @foreach($results as $result)
                                        <option value="{{url('admin/transaction/approval/'.$result->id.'/service-master-approval/'.$result->uuid)}}" <?php if(@$row->id==$result->id){echo 'selected';}?>>{{ 'SMA-'.$result->id ?? 'N/A' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Requested By</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{ucfirst(@$row->requested_by_name)}}">
                                </div>
                                <label class="col-lg-2 col-md-2 control-label">Requested At</label>
                                <div class="col-lg-2 col-md-2">
                                    <input type="text" class="form-control" readonly value="{{@$row->created_at}}">
                                </div>
                            </div>

                            @if(@$row)

                            {{-- Action Badge --}}
                            <div class="form-group row">
                                <label class="col-lg-2 col-md-2 control-label">Action Type</label>
                                <div class="col-lg-2 col-md-2">
                                    <span class="badge {{ $row->action == 'store' ? 'badge-success' : ($row->action == 'update' ? 'badge-warning' : 'badge-danger') }}" style="font-size:14px;padding:6px 12px;">
                                        {{ strtoupper($row->action) }}
                                    </span>
                                </div>
                            </div>

                            {{-- Service Master Info --}}
                            @if($row->action == 'update')
                                {{-- UPDATE: Show Old vs New --}}
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover full-width">
                                        <thead>
                                            <tr class="theade_tr_style">
                                                <th>Field</th>
                                                <th>Old Value</th>
                                                <th>New Value</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $old = $row->old_service_master ?? [];
                                                $new = $row->new_service_master ?? [];
                                                $fields = [
                                                    'service_name'     => 'Service Name',
                                                    'sm_code'          => 'SM Code',
                                                    'service_head_id'  => 'Service Head ID',
                                                    'sample_type_id'   => 'Sample Type ID',
                                                    'hospital_cost'    => 'Hospital Cost',
                                                    'grade'            => 'Grade',
                                                    'inseration_mode'  => 'Insertion Mode',
                                                    'source'           => 'Source',
                                                ];
                                            @endphp
                                            @foreach($fields as $key => $label)
                                            @php
                                                $oldVal = $old[$key] ?? '-';
                                                $newVal = $new[$key] ?? '-';
                                                $changed = $oldVal != $newVal;
                                            @endphp
                                            <tr style="{{ $changed ? 'background:#fff8e1;' : '' }}">
                                                <td><strong>{{ $label }}</strong></td>
                                                <td style="{{ $changed ? 'color:red;' : '' }}">{{ $oldVal }}</td>
                                                <td style="{{ $changed ? 'color:green;font-weight:bold;' : '' }}">{{ $newVal }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                            @else
                                {{-- STORE: Show New Data Only --}}
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Service Name</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly value="{{@$row->new_service_master['service_name']}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">SM Code</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly value="{{@$row->new_service_master['sm_code']}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Service Head ID</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly value="{{@$row->new_service_master['service_head_id']}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Sample Type ID</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly value="{{@$row->new_service_master['sample_type_id']}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Hospital Cost</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly value="{{@$row->new_service_master['hospital_cost']}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Grade</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly value="{{@$row->new_service_master['grade']}}">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">Insertion Mode</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly value="{{@$row->new_service_master['inseration_mode']}}">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Source</label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control" readonly value="{{@$row->new_service_master['source']}}">
                                    </div>
                                </div>
                            @endif

                            @endif

                        </div>
                    </div>
                </form>
            </div>  
        </div>

        @if(@$row)

        {{-- SOC Services Table --}}
        @if(!empty($row->new_soc_services))
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-scrollable">
                            @php
                                $newGrouped = $socData->groupBy('company_id');
                                $oldGrouped = isset($oldSocData) ? $oldSocData->groupBy('company_id') : collect();
                            @endphp

                            <table class="table table-striped table-hover full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th rowspan="{{ $row->action == 'update' ? 2 : 1 }}">Sr No</th>
                                        <th rowspan="{{ $row->action == 'update' ? 2 : 1 }}">Company Name</th>
                                        <th rowspan="{{ $row->action == 'update' ? 2 : 1 }}">Code</th>
                                        @foreach($wards as $ward)
                                            @if($row->action == 'update')
                                                <th colspan="2" class="text-center">{{ strtoupper($ward->name) }}</th>
                                            @else
                                                <th>{{ strtoupper($ward->name) }}</th>
                                            @endif
                                        @endforeach
                                    </tr>
                                    @if($row->action == 'update')
                                    <tr>
                                        @foreach($wards as $ward)
                                            <th style="color:red;">Old</th>
                                            <th style="color:green;">New</th>
                                        @endforeach
                                    </tr>
                                    @endif
                                </thead>
                                <tbody>
                                    @foreach($companies as $key => $company)
                                        @if($newGrouped->has($company->id))
                                        @php
                                            $companyCode = collect($newGrouped->get($company->id, []))->first()['code'] ?? '-';
                                        @endphp
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $company->credit_compay }}</td>
                                            <td>{{ $companyCode }}</td>
                                            @foreach($wards as $ward)
                                                @php
                                                    $newCharge = collect($newGrouped->get($company->id, []))->firstWhere('ward_id', $ward->id);
                                                @endphp
                                                @if($row->action == 'update')
                                                    @php
                                                        $oldCharge = collect($oldGrouped->get($company->id, []))->firstWhere('ward_id', $ward->id);
                                                        $oldVal    = $oldCharge ? $oldCharge['soc_charge'] : '-';
                                                        $newVal    = $newCharge ? $newCharge['soc_charge'] : '-';
                                                        $changed   = $oldVal != $newVal;
                                                    @endphp
                                                    <td style="{{ $changed ? 'color:red;' : '' }}">{{ $oldVal }}</td>
                                                    <td style="{{ $changed ? 'color:green;font-weight:bold;' : '' }}">{{ $newVal }}</td>
                                                @else
                                                    <td>{{ $newCharge ? $newCharge['soc_charge'] : '-' }}</td>
                                                @endif
                                            @endforeach
                                        </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Accept / Reject Form --}}
                    <form method="post" action="{{url('admin/transaction/approval/service-master-approval/store')}}" enctype='multipart/form-data'>
                        @csrf
                        <input type="hidden" name="id" value="{{$row->id}}">
                        <input type="hidden" name="uuid" value="{{$row->uuid}}">
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-lg-1 col-md-1 control-label"></label>
                                <label class="col-lg-1 col-md-1 control-label">Status: </label>
                                <div class="col-lg-3 col-md-3">
                                    <span style="color:orange;font-weight:bold;">Pending</span>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-4 col-md-4"></div>
                                <div class="col-lg-4 col-md-4"></div>
                                <label class="col-lg-2 col-md-2 control-label">Remarks <span style="color:red;">*</span></label>
                                <div class="col-lg-2 col-md-2">
                                    <textarea name="remarks" required class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-lg-8 col-md-8"></div>
                                <label class="col-lg-2 col-md-2 control-label"></label>
                                <div class="col-lg-2 col-md-2">
                                    <button type="submit" class="btn btn-info m-r-20" name="submit" value="accept">Accept</button>&nbsp;&nbsp;
                                    <button type="submit" class="btn btn-info m-r-20" name="submit" value="reject">Reject</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        @endif

    </div>
</div>
<br><br><br><br>
@endsection