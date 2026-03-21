@extends('layouts/app')

@section('body_container')

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            
        </div>
        @include('return_response_msessage')
        <?php error_reporting(0);?>
        <!-- <div id="loading" style="display:none; text-align:center; padding:10px;">
            <img src="{{url('assets/loader/Spinner.gif')}}" alt="Loading..." width="32">  
            <span>Processing, please wait...</span>
        </div> -->
        <div id="loader" style="
            display:none;
            position:fixed;
            top:0; left:0;
            width:100%; height:100%;
            background:rgba(255,255,255,0.8);
            z-index:9999;
            justify-content:center;
            align-items:center;
        ">
            <div class="spinner-border text-primary" role="status" style="width:3rem; height:3rem;">
                <span class="sr-only">Loading...</span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body ">
                        <form method="post" action="{{url('admin/transaction/manage-opd/bulk-patient-admission')}}" id="save_grn_purchase_cart">
                            @csrf
                            <div class="row">
                                <div class="form-group row">
                                    <label class="col-lg-2 col-md-2 control-label">From Date </label>
                                    <div class="col-lg-2 col-md-2">
                                        <input type="text" class="form-control mdl-textfield__input" readonly name="current_Date"  id="dateXXX" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Department</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control department_id" id="department_id" name="department_id">
                                            <option value="">~~ Select Department ~~</option>
                                            <?php 
                                                foreach($page_data['department'] as $department){
                                            ?>
                                            <option value="{{$department->id}}" <?php if(@  $post_data['department_id']==$department->id){echo 'selected';}?> >{{$department->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                    <label class="col-lg-2 col-md-2 control-label">Doctor</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control member_code" id="member_code" name="doctor_code">
                                            <option value="">~~ Select Doctor ~~</option>
                                            <?php 
                                                foreach($page_data['doctor'] as $doctor){
                                            ?>
                                            <option value="{{$doctor->member_code}}" <?php if(@  $post_data['doctor_id']==$doctor->member_code){echo 'selected';}?> >{{$doctor->first_name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                </div>  
                                <div class="form-group row">  
                                    <label class="col-lg-2 col-md-2 control-label">Doctor Unit  </label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control doctor_unit_id" id="doctor_unit_id" name="doctor_unit_id">
                                            <option value="">~~ Select One ~~</option>
                                        </select>
                                    </div>                        
                                    <label class="col-lg-2 col-md-2 control-label">Consultation Type</label>
                                    <div class="col-lg-2 col-md-2">
                                        <select class="form-control" id="consultation_type_id" name="consultation_type_id">
                                            <option value="">~~ Select Type ~~</option>
                                            <?php 
                                                foreach($page_data['Consultation_type'] as $Consultation_type){
                                            ?>
                                            <option value="{{$Consultation_type->id}}" <?php if(@  $post_data['consultation_type_id']==$Consultation_type->id){echo 'selected';}?> >{{$Consultation_type->name}}</option>
                                            <?php }?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group row">
                                    <div class="col-lg-6 col-md-6">
                                        <div class="card shadow-lg border-0 rounded-4">
                                            <!-- Header -->
                                            <div class="card-header text-center border-0 rounded-top-4" style="background-color:#007d9e !important; color:#fff;">
                                                <h5 class="fw-bold  mb-0">New Patients</h5>
                                            </div>
                                            <div class="card-body p-4"></div>
                                            <!-- Body -->
                                            <div class="card-body p-4">
                                                <!-- Available -->
                                                <div class="form-group row align-items-center mb-4">
                                                    <div class="col-lg-2 col-md-2 fw-bold text-secondary">
                                                        <br>Available:
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">Male</label>
                                                        <input type="text" class="form-control shadow-sm avl_new_male" id="avl_new_male" name="avl_new_male" readonly value="{{($page_data['patient']->male_count) ? $page_data['patient']->male_count : 0}}">
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">Female</label>
                                                        <input type="text" class="form-control shadow-sm avl_new_female" id="avl_new_female" name="avl_new_female" readonly value="{{($page_data['patient']->female_count) ? $page_data['patient']->female_count : 0}}">
                                                    </div>
                                                    <div class="col-lg-1 col-md-1"><br>=</div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">&nbsp;</label>
                                                        <input type="text" class="form-control shadow-sm avl_new_total" id="avl_new_total" name="avl_new_total" readonly value="{{($page_data['patient']->total_patient) ? $page_data['patient']->total_patient : 0}}">
                                                    </div>
                                                </div>

                                                <!-- Request -->
                                                <div class="form-group row align-items-center mb-4">
                                                    <div class="col-lg-2 col-md-2 fw-bold text-secondary">
                                                        <br>Request:
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">Male</label>
                                                        <input type="text" class="form-control shadow-sm new_male" id="new_male" name="new_male" value="0">
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">Female</label>
                                                        <input type="text" class="form-control shadow-sm new_female" id="new_female" name="new_female" value="0">
                                                    </div>
                                                    <div class="col-lg-1 col-md-1"><br>=</div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">&nbsp;</label>
                                                        <input type="text" class="form-control shadow-sm new_total" id="new_total" name="new_total" value="0">
                                                    </div>
                                                </div>

                                                <!-- Total -->
                                                <div class="form-group row align-items-center">
                                                    <div class="col-lg-9 col-md-9"></div>
                                                    <div class="col-lg-3 col-md-3 fw-bold text-secondary">
                                                        <label class="form-label small fw-semibold">Total</label>
                                                        <input type="text" class="form-control shadow-sm new_all_total" id="new_all_total" name="new_all_total" value="0">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-6">
                                        <div class="card shadow-lg border-0 rounded-4">
                                            <!-- Header -->
                                            <div class="card-header text-center border-0 rounded-top-4" style="background-color:#007d9e !important; color:#fff;">
                                                <h5 class="fw-bold mb-0">Old Patients</h5>
                                            </div>

                                            <!-- Body -->
                                            <div class="card-body p-4">
                                                <div class="form-group row align-items-center mb-4">
                                                    <div class="col-lg-2 col-md-2 fw-bold text-secondary">
                                                        From
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <input type="text" class="form-control mdl-textfield__input patient_from_date" name="from_date"  id="date" value="<?php if(@$post_data['from_date']){echo @$post_data['from_date'];}else{echo date('d-m-Y',time());}?>">
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 fw-bold text-secondary">
                                                        To
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <input type="text" class="form-control mdl-textfield__input patient_to_date" name="to_date" id="date" value="<?php if(@$post_data['to_date']){echo @$post_data['to_date'];}else{echo date('d-m-Y',time());}?>">
                                                    </div>
                                                </div>
                                                <!-- Available -->
                                                <div class="form-group row align-items-center mb-4">
                                                    <div class="col-lg-2 col-md-2 fw-bold text-secondary">
                                                        <br>Available:
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">Male</label>
                                                        <input type="text" readonly class="form-control req_old_male" name="req_old_male" id="total_males" value="0">
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">Female</label>
                                                        <input type="text" readonly class="form-control readonly req_old_male" name="req_old_male" id="total_females"  value="0">
                                                    </div>
                                                    <div class="col-lg-1 col-md-1"><br>=</div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">&nbsp;</label>
                                                        <input type="text" readonly class="form-control req_old_total" name="req_old_total" id="total_patients"   value="0">
                                                    </div>
                                                </div>

                                                <!-- Request -->
                                                <div class="form-group row align-items-center mb-4">
                                                    <div class="col-lg-2 col-md-2 fw-bold text-secondary">
                                                        <br>Request:
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">Male</label>
                                                        <input type="text" class="form-control shadow-sm old_male" id="old_male" name="old_male" value="0">
                                                    </div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">Female</label>
                                                        <input type="text" class="form-control shadow-sm old_female" id="old_female" name="old_female" value="0">
                                                    </div>
                                                    <div class="col-lg-1 col-md-1"><br>=</div>
                                                    <div class="col-lg-3 col-md-3">
                                                        <label class="form-label small fw-semibold">&nbsp;</label>
                                                        <input type="text" class="form-control shadow-sm old_total" id="old_total" name="old_total" value="0">
                                                    </div>
                                                </div>

                                                <!-- Total -->
                                                <div class="form-group row align-items-center">
                                                    <div class="col-lg-9 col-md-9"></div>
                                                    <div class="col-lg-3 col-md-3 fw-bold text-secondary">
                                                        <label class="form-label small fw-semibold">Total</label>
                                                        <input type="text" class="form-control shadow-sm old_all_total" id="old_all_total" name="old_all_total" value="0">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col text-end">
                                            <button type="submit" class="btn btn-info">Add</button>
                                        </div>
                                    </div>



                                </div>
                            </div>
                            <br>
                            <div class="table-scrollable">
                                <table class="table table-striped table-hover full-width" id="admissionTable">
                                    <thead>
                                        <tr class="theade_tr_style">
                                            <th>Date</th>
                                            <th>Department</th>
                                            <th>Doctor</th>
                                            <th>Doctor Unit</th>
                                            <th>Consultation Type</th>
                                            <th>Avl.</th>
                                            <th>Male</th>
                                            <th>Female</th>
                                            <th>Avl. Old</th>
                                            <th>Male</th>
                                            <th>Female</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <!-- Rows will be added dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </form>
                        <br>
                        <div class="row" id="finalSubmitWrapper">
                            <div class="col text-end">
                                <button type="submit" id="finalSubmit" onclick="finalSubmit()" class="btn btn-info">Submit All</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Toastr CSS -->



<script>
function renderTable() {
    let saved = JSON.parse(localStorage.getItem("admissionData")) || [];
    let tbody = document.querySelector("#admissionTable tbody");
    tbody.innerHTML = "";

    let submitWrapper = document.getElementById("finalSubmitWrapper");
    if (saved.length === 0) {
        submitWrapper.style.display = "none";
        return; // stop here, no data
    } else {
        submitWrapper.style.display = "block";
    }

    // Totals
    let sumOldMale = 0, sumOldFemale = 0, sumNewMale = 0, sumNewFemale = 0;

    saved.forEach((item, index) => {
        let oldMale = Number(item.old_male || 0);
        let oldFemale = Number(item.old_female || 0);
        let oldTotal = oldMale + oldFemale;
        let newMale = Number(item.new_male || 0);
        let newFemale = Number(item.new_female || 0);
        let newTotal = newFemale + newMale;

        let oldAllTotal = oldTotal + oldMale + oldFemale;
        let newAllTotal = newTotal + newMale + newFemale;
        let rowTotal = oldAllTotal + newTotal;

        sumOldMale += oldMale;
        sumOldFemale += oldFemale;
        sumNewMale += newMale;
        sumNewFemale += newFemale;

        let row = `
            <tr>
                <td>${item.current_Date || ''}</td>
                <td>${item.department_name || item.department_id || ''}</td>
                <td>${item.doctor_name || item.doctor_code || ''}</td>
                <td>${item.doctor_unit_id || ''}</td>
                <td>${item.consultation_name || item.consultation_type_id || ''}</td>
                <td>${newTotal}</td>
                <td>${newMale}</td>
                <td>${newFemale}</td>
                <td>${oldTotal}</td>
                <td>${oldMale}</td>
                <td>${oldFemale}</td>
                <td><button onclick="deleteRow(${index})" class="btn btn-info">Delete</button></td>
            </tr>
        `;
        tbody.innerHTML += row;
    });

    // Grand Totals
    let sumOldTotal = sumOldMale + sumOldFemale;
    let sumNewTotal = sumNewMale + sumNewFemale;
    let sumGrand = sumOldTotal + sumNewTotal;

    document.getElementById("sumOldMale").textContent = sumOldMale;
    document.getElementById("sumOldFemale").textContent = sumOldFemale;
    document.getElementById("sumOldTotal").textContent = sumOldTotal;
    document.getElementById("sumNewMale").textContent = sumNewMale;
    document.getElementById("sumNewFemale").textContent = sumNewFemale;
    document.getElementById("sumNewTotal").textContent = sumNewTotal;
    document.getElementById("sumGrand").textContent = sumGrand;
}

function deleteRow(index) {
    let saved = JSON.parse(localStorage.getItem("admissionData")) || [];
    saved.splice(index, 1);
    localStorage.setItem("admissionData", JSON.stringify(saved));
    toastr.info("Row deleted!");
    renderTable();
}

document.getElementById("save_grn_purchase_cart").addEventListener("submit", function (e) {
    e.preventDefault();

    const date          = document.getElementById("dateXXX").value.trim();
    const department    = document.getElementById("department_id");
    const doctor        = document.getElementById("member_code");
    const doctor_unit   = document.getElementById("doctor_unit_id");
    const consultation  = document.getElementById("consultation_type_id");

    const oldMale       = Number(document.getElementById("old_male").value.trim() || 0);
    const oldFemale     = Number(document.getElementById("old_female").value.trim() || 0);
    const newMale       = Number(document.getElementById("new_male").value.trim() || 0);
    const newFemale     = Number(document.getElementById("new_female").value.trim() || 0);

    // Validation
    if (!department.value) { toastr.warning("Please select a Department"); return; }
    if (!doctor.value) { toastr.warning("Please select a Doctor"); return; }
    if (!consultation.value) { toastr.warning("Please select a Consultation Type"); return; }

    let saved = JSON.parse(localStorage.getItem("admissionData")) || [];

    // Duplicate check
    let exists = saved.some(item => 
        item.department_id === department.value && item.consultation_type_id === consultation.value
    );
    if (exists) {
        toastr.error("This Department and Consultation Type already exist!");
        return;
    }

    const formData = new FormData(this);
    const data = {};
    formData.forEach((value, key) => {
        data[key] = value;
    });

    // Store both id & text for display
    data.department_id = department.value;
    data.department_name = department.options[department.selectedIndex].text;
    data.doctor_code = doctor.value;
    data.doctor_name = doctor.options[doctor.selectedIndex].text;
    data.consultation_type_id = consultation.value;
    data.consultation_name = consultation.options[consultation.selectedIndex].text;

    data.old_male = oldMale;
    data.old_female = oldFemale;
    data.new_male = newMale;
    data.new_female = newFemale;

    saved.push(data);
    localStorage.setItem("admissionData", JSON.stringify(saved));

    toastr.success("Patient admission added successfully!");
    this.reset();

    document.getElementById("dateXXX").value = date; // keep date
    renderTable();
});

document.addEventListener("DOMContentLoaded", renderTable);

//////////////////////////////////////////////////////////
    const saveUrl = "{{ url('admin/transaction/manage-opd/bulk-patient-admission') }}";

    function finalSubmit() {
        let saved = JSON.parse(localStorage.getItem("admissionData")) || [];
        if (saved.length === 0) {
            toastr.warning("No data to submit!");
            return;
        }

        document.getElementById("loader").style.display = "flex";
        fetch(saveUrl, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}" // Laravel security
            },
            body: JSON.stringify({ data: saved })
        })
        .then(res => res.json())
        .then(response => {
            console.log(response);
            toastr.success("Data saved successfully!");
            localStorage.removeItem("admissionData");
            renderTable();
        })
        .catch(err => {
            toastr.error("Something went wrong!");
            console.error(err);
        })
        .finally(() => {
            // Hide loader always (success or error)
            document.getElementById("loader").style.display = "none";
        });
    }
</script>






<!-- <script>
document.getElementById("save_grn_purchase_cart").addEventListener("submit", function (e) {
    e.preventDefault();

    const department    = document.getElementById("department_id").value.trim();
    const doctor        = document.getElementById("member_code").value.trim();
    const consultation  = document.getElementById("consultation_type_id").value.trim();

    // Validation
    if (!department) {
        toastr.warning("Please select a Department");
        return;
    }
    if (!doctor) {
        toastr.warning("Please select a Doctor");
        return;
    }
    if (!consultation) {
        toastr.warning("Please select a Consultation Type");
        return;
    }

    let saved = JSON.parse(localStorage.getItem("admissionData")) || [];

    // Duplicate check
    let exists = saved.some(item => 
        item.department_id === department && item.consultation_type_id === consultation
    );

    if (exists) {
        toastr.error("This Department and Consultation Type already exist!");
        return;
    }

    // Collect form data
    const formData = new FormData(this);
    const data = {};
    formData.forEach((value, key) => {
        data[key] = value;
    });

    saved.push(data);
    localStorage.setItem("admissionData", JSON.stringify(saved));

    toastr.success("Patient admission added successfully!");

    // Optionally reset form
    // this.reset();
});
</script> -->


<script>


// document.addEventListener("DOMContentLoaded", function () {
    
//     const form = document.getElementById("save_grn_purchase_cart");
//     const loading = document.getElementById("loading");

//     form.addEventListener("submit", function (e) {
//         e.preventDefault(); // stop form from submitting

//         // Show loading spinner
//         loading.style.display = "block";

//         // Disable buttons to avoid double click
//         form.querySelectorAll("button").forEach(btn => btn.disabled = true);

//         // You can run your own AJAX here if needed...
//         // setTimeout just simulates a delay
//         setTimeout(() => {
//             loading.style.display = "none";
//             form.querySelectorAll("button").forEach(btn => btn.disabled = false);
//             alert("Department Item Added Successfully.");
//         }, 2000);
//     });
// });



document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".allow_only_mobile_number.genders").forEach(function (input) {

        input.addEventListener("input", function () {
            // Remove anything that's not a digit
            let value = this.value.replace(/\D/g, '');
            this.value = value;

            // Check numeric value
            if (value !== '' && parseInt(value, 50) > 50) {
                alert("You can't enter a number greater than 50");
                this.value = ''; // clear
            }
        });

    });
});
</script>

@endsection()