@extends('layouts/app')

@section('body_container')
<?php error_reporting(0);?>
<style>
  .nowrap-table th,
  .nowrap-table td {
    white-space: nowrap;
  }
</style>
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
                                        @include('search_filters.doctors_with_input')
                                        <div class="col-lg-3 col-md-3">
                                            <button type="submit" class="btn btn-info m-r-20">Submit</button>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="print_function('sale_print_receipt')">Print</a>
                                            <a href="javascript:void(0)" class="btn btn-info m-r-20 print_btn" onClick="excel_export_function('<?php echo $page_data['page_title'].date('d/m/Y : h:i:A');?>')">Excel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="table-scrollable" id="sale_print_receipt" style="width: 100%; height: 500px;  overflow: scroll;">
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
                                        <th colspan="17">Personal Information</th>
                                        <th colspan="13">Qualification & Experience</th>
                                        <th colspan="7" >Address</th>
                                        <th colspan="9" >Contact Information</th>
                                        <th colspan="2" >Images & Signature</th>
                                        <th colspan="7" >Salary & Commissions</th>
                                    </tr>
                                    <tr class="theade_tr_style" style="font-size: 12px;">
                                        <th>Sr.No.</th>
                                        <th>Doctor Type</th>
                                        <th>Doctor Code</th>
                                        <th>First Name</th>
                                        <th>Middle Name</th>
                                        <th>Last Name</th>
                                        <th>Email ID</th>
                                        <th>Mobile Number</th>
                                        <th>Date of Birth</th>
                                        <th>Age</th>
                                        <th>Select Gender</th>
                                        <th>Marital Status</th>
                                        <th>Title</th>
                                        <th>Guardian Name</th>
                                        <th>Joining Date</th>
                                        <th>Religion</th>
                                        <th>Month</th>
                                        <th>Year</th>
                                        <th>Reg. No.</th>
                                        <th>License No.</th>
                                        <th>Doctor Specialty</th>
                                        <th>Department</th>
                                        <th>Designation</th>
                                        <th>Last Employer</th>
                                        <th>Last Designation</th>
                                        <th>Last Salary</th>
                                        <th>Basic Salary</th>
                                        <th>PF No</th>
                                        <th>Qualification</th>
                                        <th>ID Type</th>
                                        <th>Web Site</th>
                                        <th>Device Id</th>
                                        <th>Designation Detail</th>
                                        <th>Contact Address</th>
                                        <th>Country</th>
                                        <th>State</th>
                                        <th>City</th>
                                        <th>Area</th>
                                        <th>Pin Code</th>
                                        <th>Other Mobile</th>
                                        <th>Blood Group</th>
                                        <th>Height{cm}</th>
                                        <th>No.of Son</th>
                                        <th>No.of Daughter</th>
                                        <th>Birth Mark</th>
                                        <th>Report Verify</th>
                                        <!-- <th>OPD</th>
                                        <th>Admitted Doctor</th>
                                        <th>Operative</th> -->
                                        <th>Dr. Photo</th>
                                        <th>Dr. Signature</th>
                                        <th>Salary</th>
                                        <th>IPD Incentive %</th>
                                        <th>OPD Incentive %</th>
                                        <th>OT Hospital Incentive %</th>
                                        <th>OT Pharmacy Incentive %</th>
                                        <th>Personal Incentive %</th>
                                        <th>Inter Department Incentive %</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($results as $result)
                                    <tr>
                                        <td>{{++$i}}</td>
                                        <td>{{ $result->member_type }}</td>
                                        <td>{{ $result->member_code }}</td>
                                        <td>{{ $result->first_name }}</td>
                                        <td>{{ $result->middle_name }}</td>
                                        <td>{{ $result->last_name }}</td>
                                        <td>{{ $result->email }}</td>
                                        <td>{{ $result->mobile }}</td>
                                        <td>{{ $result->dob }}</td>
                                        <td>{{ $result->age }}</td>
                                        <td>{{ $result->gender_id == 1 ? 'Male' : 'Female' }}</td>
                                        <td>{{ $result->marital_id==1 ? 'Married' : 'Unmarried' }}</td>
                                        <td>{{ $result->title }}</td>
                                        <td>{{ $result->memberDetail->guardian_name }}</td>
                                        <td>{{ $result->memberDetail->joining_date }}</td>
                                        <td>{{ $result->memberDetail->religion_id }}</td>
                                        <td>{{ $result->memberDetail->experience_month }}</td>
                                        <td>{{ $result->memberDetail->experience_year }}</td>
                                        <td>{{ $result->memberDetail->reg_no }}</td>
                                        <td>{{ $result->memberDetail->dr_license_no }}</td>
                                        <td>{{ $result->dr_specialty_id }}</td>
                                        <td>{{ $result->department_id }}</td>
                                        <td>{{ $result->designation_id }}</td>
                                        <td>{{ $result->memberDetail->last_employer }}</td>
                                        <td>{{ $result->memberDetail->last_designation }}</td>
                                        <td>{{ $result->memberDetail->last_salary }}</td>
                                        <td>{{ $result->memberDetail->basic_salary }}</td>
                                        <td>{{ $result->memberDetail->pf_no }}</td>
                                        <td>{{ $result->memberDetail->last_qualification }}</td>
                                        <td>{{ $result->memberDetail->id_type }}</td>
                                        <td>{{ $result->website }}</td>
                                        <td>{{ $result->device_id }}</td>
                                        <td>{{ $result->designation_detail }}</td>
                                        <td>{{ $result->memberDetail->local_address }}</td>
                                        <td>{{ $result->memberDetail->country_id }}</td>
                                        <td>{{ $result->memberDetail->state_id }}</td>
                                        <td>{{ $result->memberDetail->city_id }}</td>
                                        <td>{{ $result->memberDetail->area }}</td>
                                        <td>{{ $result->memberDetail->pin_code }}</td>
                                        <td>{{ $result->other_mobile }}</td>
                                        <td>{{ $result->memberDetail->blood_group_id }}</td>
                                        <td>{{ $result->memberDetail->height }}</td>
                                        <td>{{ $result->memberDetail->number_of_son }}</td>
                                        <td>{{ $result->memberDetail->number_of_daughter }}</td>
                                        <td>{{ $result->memberDetail->birth_mark }}</td>
                                        <td>{{ $result->memberDetail->report_varify }}</td>
                                        <td>Img</td>
                                        <td>Sig</td>
                                        <td>{{ $result->current_salary }}</td>
                                        <td>{{ $result->incentive_percent }} %</td>
                                        <td>{{ $result->memberDetail->opd_incentive_percent }} %</td>
                                        <td>{{ $result->memberDetail->ot_hospital_incentive_percent }} %</td>
                                        <td>{{ $result->memberDetail->ot_pharmacy_incentive_percent }} %</td>
                                        <td>{{ $result->memberDetail->personal_incentive_percent }} %</td>
                                        <td>{{ $result->memberDetail->inter_department_incentive_percent }} %</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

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
