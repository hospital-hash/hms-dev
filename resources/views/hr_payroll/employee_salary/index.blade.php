@extends('layouts/app')

@section('body_container')

<style>
    .u-layout-container {
        background-color: #f5f7fa;
        min-height: 100vh;
        padding: 20px;
    }
    .form-header {
        background: white;
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .breadcrumb-custom {
        background: transparent;
        padding: 0;
        margin: 0;
    }
    .breadcrumb-custom li {
        display: inline;
        color: #666;
    }
    .breadcrumb-custom li + li:before {
        content: "›";
        padding: 0 8px;
        color: #999;
    }
    .section-card {
        background: white;
        border-radius: 8px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        min-height: 400px;
    }
    .section-title {
        font-size: 16px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-left: 4px solid #4CAF50;
        padding-left: 12px;
    }
    .form-group-custom {
        margin-bottom: 20px;
    }
    .form-group-custom label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: #555;
        margin-bottom: 6px;
    }
    .form-control-custom {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s;
    }
    .form-control-custom:focus {
        outline: none;
        border-color: #4CAF50;
        box-shadow: 0 0 0 3px rgba(76,175,80,0.1);
    }
    .required_asterisk {
        color: #e74c3c;
        margin-left: 2px;
    }
    .btn-submit {
        background: #4CAF50;
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-submit:hover {
        background: #45a049;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(76,175,80,0.3);
    }
    .btn-cancel {
        background: #6c757d;
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s;
    }
    .btn-cancel:hover {
        background: #5a6268;
        color: white;
        text-decoration: none;
    }
    .action-buttons {
        text-align: right;
        padding: 20px;
    }
    .u-layout-row {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }
    .u-layout-left {
        flex: 1;
    }
    .u-layout-right {
        flex: 1;
    }
    .bottom-section {
        display: flex;
        gap: 20px;
    }
    @media (max-width: 768px) {
        .u-layout-row, .bottom-section {
            flex-direction: column;
        }
    }
    .list-section {
        background: white;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .btn-add {
        background: #4CAF50;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .btn-add:hover {
        background: #45a049;
        color: white;
        text-decoration: none;
    }

    .searchable-select-holder{
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s;
    }
</style>

<div class="page-content-wrapper">
    <div class="page-content">
        <div class="page-bar">
            <div class="page-title-breadcrumb">
                <div class="pull-left">
                    <div class="page-title btn_title">Salary {{ strtoupper($user->name) }}</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-users"></i>&nbsp;<a class="parent-item" href="{{url('admin/dashboard')}}">Hr Payroll</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-money"></i>&nbsp;<a class="parent-item" href="#">Salary Structures</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li class="active previous_btn">Employee Salary</li>
                </ol>
            </div>
        </div>

        @include('return_response_msessage')
        
        <div class="row">
            <!-- Employee Salary Card -->
            <div class="col-md-6 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-header section-title d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Employee Salary</h4>
                        @if($employee_code)
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#employeeSalaryModal">
                            <i class="fa fa-plus"></i>
                        </button>
                        @endif
                    </div>
                    <div class="card-body">
                        @if($userSalary)
                            <div class="row">
                                <div class="col-6">
                                    <p><strong>Payslip Type:</strong></p>
                                    <p>{{ $userSalary['payslipType']->title ?? 'N/A' }}</p>
                                </div>
                                <div class="col-6">
                                    <p><strong>Salary:</strong></p>
                                    <p>{{ number_format($userSalary['basic_pay'] ?? 0, 2) }}</p>
                                </div>
                                <div class="col-6">
                                    <p><strong>Salary Structure:</strong></p>
                                    <p>{{ $userSalary['salary_structure']->title ?? 'N/A' }}</p>
                                </div>
                                
                                @foreach ($userSalary['components'] as $component)
                                <div class="col-6">
                                    <p><strong>{{ $component['component_name'] }} - ({{ $component['component_type']  }}):</strong></p>
                                    <p>{{ number_format($component['calculated_amount'] ?? 0,2) ?? 'N/A' }}</p>
                                </div>
                                @endforeach
                                <div class="col-6">
                                    <p><strong>Total Deduction:</strong></p>
                                    <p>{{ number_format($user_salary['total_deductions'] ?? 0,2) ?? 'N/A' }}</p>
                                </div>
                                <div class="col-6">
                                    <p><strong>Gross Salary:</strong></p>
                                    <p>{{ number_format($user_salary['gross_salary'] ?? 0,2) ?? 'N/A' }}</p>
                                </div>
                                
                                <div class="col-6">
                                    <p><strong>Net Salary:</strong></p>
                                    <p>{{ number_format($user_salary['net_salary'] ?? 0,2) ?? 'N/A' }}</p>
                                </div>
                                <div class="col-6">
                                    <p><strong>Effective From:</strong></p>
                                    <p>{{ substr($user_salary['effective_from'],0,10) ?? 'N/A' }}</p>
                                </div>
                                <div class="col-6">
                                    <p><strong>Effective To:</strong></p>
                                    <p>{{ substr($user_salary['effective_to'],0,10) ?? 'N/A' }}</p>
                                </div>
                            </div>
                        @else
                            <p class="text-center text-muted">No salary information set</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Allowance Card -->
            <div class="col-md-6 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Allowance</h4>
                        @if($employee_code)
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#allowanceModal">
                            <i class="fa fa-plus"></i>
                        </button>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th nowrap>Allowance Option</th>
                                        <th nowrap>Title</th>
                                        <th nowrap>Type</th>
                                        <th nowrap>Amount</th>
                                        <th nowrap>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($allowance as $item)
                                    <tr>
                                        <td nowrap>{{ $item->allowanceOption->title ?? 'N/A' }}</td>
                                        <td nowrap>{{ $item->title ?? 'N/A' }}</td>
                                        <td nowrap>{{ ucfirst($item->type ?? 'N/A') }}</td>
                                        <td nowrap>{{ number_format($item->amount ?? 0, 2) }}</td>
                                        <td nowrap>
                                            @if($employee_code)
                                            <button class="btn btn-primary btn-xs edit-allowance" 
                                                    data-id="{{ $item->id }}" 
                                                    data-allowance-option="{{ $item->allowance_option_id }}"
                                                    data-title="{{ $item->title }}"
                                                    data-type="{{ $item->type }}"
                                                    data-amount="{{ $item->amount }}"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#allowanceModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-allowance" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
                                            @else
                                            N/A
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No allowances added yet</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Commission Card -->
            <div class="col-md-6 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Commission</h4>
                        @if($employee_code)
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#commissionModal">
                            <i class="fa fa-plus"></i>
                        </button>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th nowrap>Title</th>
                                        <th nowrap>Amount</th>
                                        <th nowrap>Type</th>
                                        <th nowrap>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($commission as $item)
                                    <tr>
                                        <td nowrap>{{ $item->title ?? 'N/A' }}</td>
                                        <td nowrap>{{ number_format($item->amount ?? 0, 2) }}</td>
                                        <td nowrap>{{ ucfirst($item->type ?? 'N/A') }}</td>
                                        <td nowrap>
                                            @if($employee_code)
                                            <button class="btn btn-primary btn-xs edit-commission" 
                                                    data-id="{{ $item->id }}"
                                                    data-title="{{ $item->title }}"
                                                    data-type="{{ $item->type }}"
                                                    data-amount="{{ $item->amount }}"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#commissionModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-commission" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
                                            @else
                                            N/A
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No commissions added yet</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loan Card -->
            <div class="col-md-6 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Loan</h4>
                        @if($employee_code)
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#loanModal">
                            <i class="fa fa-plus"></i>
                        </button>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Loan Options</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Loan Amount</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($loan as $item)
                                    <tr>
                                        <td>{{ $item->loanOption->title ?? 'N/A' }}</td>
                                        <td>{{ $item->title ?? 'N/A' }}</td>
                                        <td>{{ ucfirst($item->type ?? 'N/A') }}</td>
                                        <td>{{ number_format($item->amount ?? 0, 2) }}</td>
                                        <td>
                                            @if($employee_code)
                                            <button class="btn btn-primary btn-xs edit-loan" 
                                                    data-id="{{ $item->id }}"
                                                    data-loan-option="{{ $item->loan_option_id }}"
                                                    data-title="{{ $item->title }}"
                                                    data-type="{{ $item->type }}"
                                                    data-amount="{{ $item->amount }}"
                                                    data-reason="{{ $item->reason }}"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#loanModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-loan" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
                                            @else
                                            N/A
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No loans added yet</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Saturation Deduction Card -->
            <div class="col-md-6 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Saturation Deduction</h4>
                        @if($employee_code)
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#saturationDeductionModal">
                            <i class="fa fa-plus"></i>
                        </button>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th nowrap>Deduction Option</th>
                                        <th nowrap>Title</th>
                                        <th nowrap>Amount</th>
                                        <th nowrap>Type</th>
                                        
                                        <th nowrap>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($saturation_deduction as $item)
                                    <tr>
                                        <td nowrap>{{ $item->deductionOption->title ?? 'N/A' }}</td>
                                        <td nowrap>{{ ucfirst($item->type ?? 'N/A') }}</td>
                                        <td nowrap>{{ $item->title ?? 'N/A' }}</td>
                                        <td nowrap>{{ number_format($item->amount ?? 0, 2) }}</td>
                                        <td nowrap>
                                            @if($employee_code)
                                            <button class="btn btn-primary btn-xs edit-deduction" 
                                                    data-id="{{ $item->id }}"
                                                    data-deduction-option="{{ $item->deduction_option_id }}"
                                                    data-title="{{ $item->title }}"
                                                    data-type="{{ $item->type }}"
                                                    data-amount="{{ $item->amount }}"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#saturationDeductionModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-deduction" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
                                            @else
                                            N/A
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No deductions added yet</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other Payment Card -->
            <div class="col-md-6 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Other Payment</h4>
                        @if($employee_code)
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#otherPaymentModal">
                            <i class="fa fa-plus"></i>
                        </button>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Amount</th>
                                        <th>Type</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($other_payment as $item)
                                    <tr>
                                        <td>{{ $item->title ?? 'N/A' }}</td>
                                        <td>{{ number_format($item->amount ?? 0, 2) }}</td>
                                        <td>{{ ucfirst($item->type ?? 'N/A') }}</td>
                                        <td>
                                        @if($employee_code)
                                            <button class="btn btn-primary btn-xs edit-other-payment" 
                                                    data-id="{{ $item->id }}"
                                                    data-title="{{ $item->title }}"
                                                    data-type="{{ $item->type }}"
                                                    data-amount="{{ $item->amount }}"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#otherPaymentModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-other-payment" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
                                            @else
                                            N/A
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No other payments added yet</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Overtime Card -->
            <div class="col-md-6 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Overtime</h4>
                        @if($employee_code)
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#overtimeModal">
                            <i class="fa fa-plus"></i>
                        </button>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Overtime Title</th>
                                        <th>Number of Days</th>
                                        <th>Hours</th>
                                        <th>Rate</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($overtime as $item)
                                    <tr>
                                        <td>{{ $item->title ?? 'N/A' }}</td>
                                        <td>{{ $item->number_of_days ?? 0 }}</td>
                                        <td>{{ $item->hours ?? 0 }}</td>
                                        <td>{{ number_format($item->rate ?? 0, 2) }}</td>
                                        <td>
                                        @if($employee_code)
                                            <button class="btn btn-primary btn-xs edit-overtime" 
                                                    data-id="{{ $item->id }}"
                                                    data-title="{{ $item->title }}"
                                                    data-number-of-days="{{ $item->number_of_days }}"
                                                    data-hours="{{ $item->hours }}"
                                                    data-rate="{{ $item->rate }}"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#overtimeModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-overtime" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
                                            @else
                                            N/A
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No overtime added yet</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee Salary Modal -->
    <div class="modal fade" id="employeeSalaryModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="employeeSalaryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employeeSalaryModalLabel">Set Salary</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12 col-sm-12">
                        <form method="POST" action="{{  route('user-salaries.store',[$userid,$employee_code]) }}">
                            @csrf
                            @if(isset($editComponent))
                                @method('PUT')
                            @endif
                            <input type="hidden" name="user_id" value="{{ $userid }}">
                            <div class="u-layout-row">
                                <div class="u-layout-left">
                                    <div class="section-card">
                                        <!-- Component Selection -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group-custom">
                                                    <label class="d-flex align-items-center justify-content-between">
                                                        <span>PaySlip Type <span class="required_asterisk">*</span></span>
                                                        <a target="blank" href="{{ url('hr-payroll/master/system-setup/payslip_types') }}" id="addPayslipType" title="Add Payslip Type">
                                                            <i class="fa fa-plus-circle" style="font-size:18px; color:#1a8052;"></i>
                                                        </a>
                                                    </label>
                                                    <select name="payslip_type_id" id="payslip_type_id" class="form-control-custom" required>
                                                        <option value="">~~ Select Type ~~</option>
                                                        @foreach($payslip_types as $payslip_type)
                                                            <option value="{{ $payslip_type->id }}" 
                                                                    {{ old('payslip_type_id', $userSalary['payslipType']->id ?? '') == $payslip_type->id ? 'selected' : '' }}>
                                                                {{ $payslip_type->title }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('component_id')
                                                        <small style="color: #e74c3c;">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group-custom">
                                                    <label>Salary <span class="required_asterisk">*</span> <small id="value-hint"></small></label>
                                                    <input type="number" step="0.01" min="0" name="basic_pay" id="basic_pay" class="form-control-custom allow_only_mobile_number" required value="{{ old('basic_pay', $userSalary['basic_pay'] ?? '') }}" placeholder="Enter Salary Amount">
                                                    @error('value')
                                                        <small style="color: #e74c3c;">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group-custom">
                                                    <label class="d-flex align-items-center justify-content-between">
                                                        <span>Salary Structure  <span class="required_asterisk">*</span></span>
                                                        <a target="blank" href="{{ url('hr-payroll/master/system-setup/salary_structures') }}" id="addSalaryStructure" title="Add Salary Structure">
                                                            <i class="fa fa-plus-circle" style="font-size:18px; color:#1a8052;"></i>
                                                        </a>
                                                    </label>
                                                    <select name="salary_structure_id" id="salary_structure_id" class="form-control-custom" required>
                                                        <option value="">~~ Select Structure ~~</option>
                                                        @foreach($salary_structures as $structure)
                                                            <option value="{{ $structure->id }}" 
                                                                    {{ old('salary_structure_id', $userSalary['salary_structure']->id ?? '') == $structure->id ? 'selected' : '' }}>
                                                                {{ $structure->title }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('salary_structure_id')
                                                        <small style="color: #e74c3c;">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group-custom">
                                                    <label>Effective From</label>
                                                    <input type="text" class="form-control-custom" name="effective_from" id="date" 
                                                    value="{{ 
                                                        !empty($userSalary['effective_from'])
                                                        ? \Carbon\Carbon::parse($userSalary['effective_from'])->format('d-m-Y')
                                                        : now()->format('d-m-Y')
                                                    }}">
                                               </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group-custom">
                                                    <label>Effective To</label>
                                                    <input type="text" class="form-control-custom" name="effective_to" id="date" 
                                                    value="{{ 
                                                        !empty($userSalary['effective_to'])
                                                        ? \Carbon\Carbon::parse($userSalary['effective_to'])->format('d-m-Y')
                                                        : now()->format('d-m-Y')
                                                    }}">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Action Buttons -->
                                        <div class="action-buttons">
                                            <button type="submit" class="btn-submit">{{ isset($editComponent) ? 'Update' : 'Submit' }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Allowance Modal -->
    <div class="modal fade" id="allowanceModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="allowanceModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="allowanceModalLabel">Add/Edit Allowance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="allowanceForm" method="POST" action="{{ route('allowances.store') }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="allowance_method">
                    <input type="hidden" name="id" id="allowance_id">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label class="d-flex align-items-center justify-content-between">
                                        <span>Allowance Option <span class="required_asterisk">*</span></span>
                                        <a target="blank" href="{{ url('hr-payroll/master/system-setup/allowance_types') }}" id="addAllowanceOption" title="Add Allowance Type">
                                            <i class="fa fa-plus-circle" style="font-size:18px; color:#1a8052;"></i>
                                        </a>
                                    </label>
                                    <select name="allowance_option_id" id="allowance_option_id" class="form-control-custom" required>
                                        <option value="">~~ Select Option ~~</option>
                                        @foreach($allowances as $allowance)
                                            <option value="{{ $allowance->id }}" 
                                                    {{ old('allowance_option_id', $userSalary['allowance_option_id']->id ?? '') == $allowance->id ? 'selected' : '' }}>
                                                {{ $allowance->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Title <span class="required_asterisk">*</span></label>
                                    <input type="text" name="title" id="allowance_title" class="form-control-custom" required placeholder="Enter Title">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Type <span class="required_asterisk">*</span></label>
                                    <select name="type" id="allowance_type" class="form-control-custom" required>
                                        <option value="">~~ Select Type ~~</option>
                                        <option value="fixed">Fixed</option>
                                        <option value="percentage">Percentage</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Amount <span class="required_asterisk">*</span></label>
                                    <input type="number" name="amount" id="allowance_amount" class="form-control-custom allow_only_mobile_number" step="0.01" required placeholder="Enter Amount">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn-submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Commission Modal -->
    <div class="modal fade" id="commissionModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="commissionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="commissionModalLabel">Add/Edit Commission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="commissionForm" method="POST" action="{{ route('commissions.store') }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="commission_method">
                    <input type="hidden" name="id" id="commission_id">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    
                    <div class="modal-body">
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Title <span class="required_asterisk">*</span></label>
                                    <input type="text" name="title" id="commission_title" class="form-control-custom" required placeholder="Enter Title">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Type <span class="required_asterisk">*</span></label>
                                    <select name="type" id="commission_type" class="form-control-custom" required>
                                        <option value="">~~ Select Type ~~</option>
                                        <option value="fixed">Fixed</option>
                                        <option value="percentage">Percentage</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Amount <span class="required_asterisk">*</span></label>
                                    <input type="number" name="amount" id="commission_amount" class="form-control-custom" step="0.01" required placeholder="Enter Amount">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn-submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Loan Modal -->
    <div class="modal fade" id="loanModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="loanModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loanModalLabel">Add/Edit Loan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="loanForm" method="POST" action="{{ route('loans.store') }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="loan_method">
                    <input type="hidden" name="id" id="loan_id">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label class="d-flex align-items-center justify-content-between">
                                        <span>Loan Option  <span class="required_asterisk">*</span></span>
                                        <a target="blank" href="{{ url('hr-payroll/master/system-setup/loan_types') }}" id="addLoanType" title="Add Loan Type">
                                            <i class="fa fa-plus-circle" style="font-size:18px; color:#1a8052;"></i>
                                        </a>
                                    </label>
                                    <select name="loan_option_id" id="loan_option_id" class="form-control-custom" required>
                                        <option value="">~~ Select Option ~~</option>
                                        @foreach($loans as $loan)
                                            <option value="{{ $loan->id }}" 
                                                    {{ old('loan_option_id', $userSalary['loan_option_id']->id ?? '') == $loan->id ? 'selected' : '' }}>
                                                {{ $loan->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Title <span class="required_asterisk">*</span></label>
                                    <input type="text" name="title" id="loan_title" class="form-control-custom" required placeholder="Enter Title">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Type <span class="required_asterisk">*</span></label>
                                    <select name="type" id="loan_type" class="form-control-custom" required>
                                        <option value="">~~ Select Type ~~</option>
                                        <option value="fixed">Fixed</option>
                                        <option value="percentage">Percentage</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Loan Amount <span class="required_asterisk">*</span></label>
                                    <input type="number" name="amount" id="loan_amount" class="form-control-custom" step="0.01" required placeholder="Enter Loan Amount">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Reason <span class="required_asterisk">*</span></label>
                                    <textarea type="number" name="reason" id="loan_reason" class="form-control-custom"  required placeholder="Enter Loan Reason"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn-submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Saturation Deduction Modal -->
    <div class="modal fade" id="saturationDeductionModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="saturationDeductionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="saturationDeductionModalLabel">Add/Edit Saturation Deduction</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="saturationDeductionForm" method="POST" action="{{ route('saturation.deductions.store') }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="deduction_method">
                    <input type="hidden" name="id" id="deduction_id">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label class="d-flex align-items-center justify-content-between">
                                        <span>Deduction Option  <span class="required_asterisk">*</span></span>
                                        <a target="blank" href="{{ url('hr-payroll/master/system-setup/deduction_types') }}" id="addDeductionOption" title="Add Deduction Option">
                                            <i class="fa fa-plus-circle" style="font-size:18px; color:#1a8052;"></i>
                                        </a>
                                    </label>
                                    <select name="deduction_option_id" id="deduction_option_id" class="form-control-custom" required>
                                        <option value="">~~ Select Option ~~</option>
                                        @foreach($deductions as $deduction)
                                            <option value="{{ $deduction->id }}" 
                                                    {{ old('deduction_option_id', $userSalary['deduction_option_id']->id ?? '') == $deduction->id ? 'selected' : '' }}>
                                                {{ $deduction->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Title <span class="required_asterisk">*</span></label>
                                    <input type="text" name="title" id="deduction_title" class="form-control-custom" required placeholder="Enter Title">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Type <span class="required_asterisk">*</span></label>
                                    <select name="type" id="deduction_type" class="form-control-custom" required>
                                        <option value="">~~ Select Type ~~</option>
                                        <option value="fixed">Fixed</option>
                                        <option value="percentage">Percentage</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Amount <span class="required_asterisk">*</span></label>
                                    <input type="number" name="amount" id="deduction_amount" class="form-control-custom" step="0.01" required placeholder="Enter Amount">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn-submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Other Payment Modal -->
    <div class="modal fade" id="otherPaymentModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="otherPaymentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="otherPaymentModalLabel">Add/Edit Other Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="otherPaymentForm" method="POST" action="{{ route('other.payments.store') }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="other_payment_method">
                    <input type="hidden" name="id" id="other_payment_id">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Title <span class="required_asterisk">*</span></label>
                                    <input type="text" name="title" id="other_payment_title" class="form-control-custom" required placeholder="Enter Title">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Type <span class="required_asterisk">*</span></label>
                                    <select name="type" id="other_payment_type" class="form-control-custom" required>
                                        <option value="">~~ Select Type ~~</option>
                                        <option value="fixed">Fixed</option>
                                        <option value="percentage">Percentage</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Amount <span class="required_asterisk">*</span></label>
                                    <input type="number" name="amount" id="other_payment_amount" class="form-control-custom" step="0.01" required placeholder="Enter Amount">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn-submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Overtime Modal -->
    <div class="modal fade" id="overtimeModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="overtimeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="overtimeModalLabel">Add/Edit Overtime</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="overtimeForm" method="POST" action="{{ route('overtime.store') }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="overtime_method">
                    <input type="hidden" name="id" id="overtime_id">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Overtime Title <span class="required_asterisk">*</span></label>
                                    <input type="text" name="title" id="overtime_title" class="form-control-custom" required placeholder="Enter Overtime Title">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Number of Days <span class="required_asterisk">*</span></label>
                                    <input type="number" name="number_of_days" id="overtime_number_of_days" class="form-control-custom" required placeholder="Enter Number of Days">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Hours <span class="required_asterisk">*</span></label>
                                    <input type="number" name="hours" id="overtime_hours" class="form-control-custom" step="0.01" required placeholder="Enter Hours">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Rate <span class="required_asterisk">*</span></label>
                                    <input type="number" name="rate" id="overtime_rate" class="form-control-custom" step="0.01" required placeholder="Enter Rate">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn-submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    $(document).ready(function() {
        var user_id = '{{ $userid }}';
        // ============ ALLOWANCE MODAL ============
        const allowanceModal = document.getElementById('allowanceModal');
        allowanceModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const form = document.getElementById('allowanceForm');
            
            if (button.classList.contains('edit-allowance')) {
                // Edit mode
                const id = button.getAttribute('data-id');
                const allowanceOption = button.getAttribute('data-allowance-option');
                const title = button.getAttribute('data-title');
                const type = button.getAttribute('data-type');
                const amount = button.getAttribute('data-amount');
                
                document.getElementById('allowance_method').value = 'PUT';
                document.getElementById('allowance_id').value = id;
                document.getElementById('allowance_option_id').value = allowanceOption;
                document.getElementById('allowance_title').value = title;
                document.getElementById('allowance_type').value = type;
                document.getElementById('allowance_amount').value = amount;
                form.setAttribute('action', '{{ route("allowances.update", ":id") }}'.replace(':id', id));
            } else {
                // Add mode
                document.getElementById('allowance_method').value = 'POST';
                document.getElementById('allowance_id').value = '';
                document.getElementById('allowance_option_id').value = '';
                document.getElementById('allowance_title').value = '';
                document.getElementById('allowance_type').value = '';
                document.getElementById('allowance_amount').value = '';
                form.setAttribute('action', '{{ route("allowances.store") }}');
            }
        });

        // ============ COMMISSION MODAL ============
        const commissionModal = document.getElementById('commissionModal');
        commissionModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const form = document.getElementById('commissionForm');
            
            if (button.classList.contains('edit-commission')) {
                // Edit mode
                const id = button.getAttribute('data-id');
                const title = button.getAttribute('data-title');
                const type = button.getAttribute('data-type');
                const amount = button.getAttribute('data-amount');
                
                document.getElementById('commission_method').value = 'PUT';
                document.getElementById('commission_id').value = id;
                document.getElementById('commission_title').value = title;
                document.getElementById('commission_type').value = type;
                document.getElementById('commission_amount').value = amount;
                form.setAttribute('action', '{{ route("commissions.update", ":id") }}'.replace(':id', id));
            } else {
                // Add mode
                document.getElementById('commission_method').value = 'POST';
                document.getElementById('commission_id').value = '';
                document.getElementById('commission_title').value = '';
                document.getElementById('commission_type').value = '';
                document.getElementById('commission_amount').value = '';
                form.setAttribute('action', '{{ route("commissions.store") }}');
            }
        });

        // ============ LOAN MODAL ============
        const loanModal = document.getElementById('loanModal');
        loanModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const form = document.getElementById('loanForm');
            
            if (button.classList.contains('edit-loan')) {
                // Edit mode
                const id = button.getAttribute('data-id');
                const loanOption = button.getAttribute('data-loan-option');
                const title = button.getAttribute('data-title');
                const type = button.getAttribute('data-type');
                const amount = button.getAttribute('data-amount');
                const reason = button.getAttribute('data-reason');
                
                document.getElementById('loan_method').value = 'PUT';
                document.getElementById('loan_id').value = id;
                document.getElementById('loan_option_id').value = loanOption;
                document.getElementById('loan_title').value = title;
                document.getElementById('loan_type').value = type;
                document.getElementById('loan_amount').value = amount
                document.getElementById('loan_reason').value = reason;
                form.setAttribute('action', '{{ route("loans.update", ":id") }}'.replace(':id', id));
            } else {
                // Add mode
                document.getElementById('loan_method').value = 'POST';
                document.getElementById('loan_id').value = '';
                document.getElementById('loan_option_id').value = '';
                document.getElementById('loan_title').value = '';
                document.getElementById('loan_type').value = '';
                document.getElementById('loan_amount').value = '';
                form.setAttribute('action', '{{ route("loans.store") }}');
            }
        });

        // ============ SATURATION DEDUCTION MODAL ============
        const deductionModal = document.getElementById('saturationDeductionModal');
        deductionModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const form = document.getElementById('saturationDeductionForm');
            
            if (button.classList.contains('edit-deduction')) {
                // Edit mode
                const id = button.getAttribute('data-id');
                const deductionOption = button.getAttribute('data-deduction-option');
                const title = button.getAttribute('data-title');
                const type = button.getAttribute('data-type');
                const amount = button.getAttribute('data-amount');
                
                document.getElementById('deduction_method').value = 'PUT';
                document.getElementById('deduction_id').value = id;
                document.getElementById('deduction_option_id').value = deductionOption;
                document.getElementById('deduction_title').value = title;
                document.getElementById('deduction_type').value = type;
                document.getElementById('deduction_amount').value = amount;
                form.setAttribute('action', '{{ route("saturation.deductions.update", ":id") }}'.replace(':id', id));
            } else {
                // Add mode
                document.getElementById('deduction_method').value = 'POST';
                document.getElementById('deduction_id').value = '';
                document.getElementById('deduction_option_id').value = '';
                document.getElementById('deduction_title').value = '';
                document.getElementById('deduction_type').value = '';
                document.getElementById('deduction_amount').value = '';
                form.setAttribute('action', '{{ route("saturation.deductions.store") }}');
            }
        });

        // ============ OTHER PAYMENT MODAL ============
        const otherPaymentModal = document.getElementById('otherPaymentModal');
        otherPaymentModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const form = document.getElementById('otherPaymentForm');
            
            if (button.classList.contains('edit-other-payment')) {
                // Edit mode
                const id = button.getAttribute('data-id');
                const title = button.getAttribute('data-title');
                const type = button.getAttribute('data-type');
                const amount = button.getAttribute('data-amount');
                
                document.getElementById('other_payment_method').value = 'PUT';
                document.getElementById('other_payment_id').value = id;
                document.getElementById('other_payment_title').value = title;
                document.getElementById('other_payment_type').value = type;
                document.getElementById('other_payment_amount').value = amount;
                form.setAttribute('action', '{{ route("other.payments.update", ":id") }}'.replace(':id', id));
            } else {
                // Add mode
                document.getElementById('other_payment_method').value = 'POST';
                document.getElementById('other_payment_id').value = '';
                document.getElementById('other_payment_title').value = '';
                document.getElementById('other_payment_type').value = '';
                document.getElementById('other_payment_amount').value = '';
                form.setAttribute('action', '{{ route("other.payments.store") }}');
            }
        });

        // ============ OVERTIME MODAL ============
        const overtimeModal = document.getElementById('overtimeModal');
        overtimeModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const form = document.getElementById('overtimeForm');
            
            if (button.classList.contains('edit-overtime')) {
                // Edit mode
                const id = button.getAttribute('data-id');
                const title = button.getAttribute('data-title');
                const numberOfDays = button.getAttribute('data-number-of-days');
                const hours = button.getAttribute('data-hours');
                const rate = button.getAttribute('data-rate');
                
                document.getElementById('overtime_method').value = 'PUT';
                document.getElementById('overtime_id').value = id;
                document.getElementById('overtime_title').value = title;
                document.getElementById('overtime_number_of_days').value = numberOfDays;
                document.getElementById('overtime_hours').value = hours;
                document.getElementById('overtime_rate').value = rate;
                form.setAttribute('action', '{{ route("overtime.update", ":id") }}'.replace(':id', id));
            } else {
                // Add mode
                document.getElementById('overtime_method').value = 'POST';
                document.getElementById('overtime_id').value = '';
                document.getElementById('overtime_title').value = '';
                document.getElementById('overtime_number_of_days').value = '';
                document.getElementById('overtime_hours').value = '';
                document.getElementById('overtime_rate').value = '';
                form.setAttribute('action', '{{ route("overtime.store") }}');
            }
        });

        // ============ DELETE HANDLERS ============
        $('.delete-allowance').click(function() {
            var id = $(this).data('id');
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("allowances.destroy", ":id") }}'.replace(':id', id),
                        type: 'POST', // Your route uses POST
                        data: {
                            _token: '{{ csrf_token() }}',
                            user_id: user_id
                        },
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'Allowance has been deleted successfully.',
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Error deleting allowance. Please try again.',
                                'error'
                            );
                        }
                    });
                }
            });
        });

        // Delete Commission
        $('.delete-commission').click(function() {
            var id = $(this).data('id');
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("commissions.destroy", ":id") }}'.replace(':id', id),
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            user_id: user_id
                        },
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'Commission has been deleted successfully.',
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Error deleting commission. Please try again.',
                                'error'
                            );
                        }
                    });
                }
            });
        });

        // Delete Loan
        $('.delete-loan').click(function() {
            var id = $(this).data('id');
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("loans.destroy", ":id") }}'.replace(':id', id),
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            user_id: user_id
                        },
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'Loan has been deleted successfully.',
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Error deleting loan. Please try again.',
                                'error'
                            );
                        }
                    });
                }
            });
        });

        // Delete Deduction
        $('.delete-deduction').click(function() {
            var id = $(this).data('id');
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("saturation.deductions.destroy", ":id") }}'.replace(':id', id),
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            user_id: user_id
                        },
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'Deduction has been deleted successfully.',
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Error deleting deduction. Please try again.',
                                'error'
                            );
                        }
                    });
                }
            });
        });

        // Delete Other Payment
        $('.delete-other-payment').click(function() {
            var id = $(this).data('id');
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("other.payments.destroy", ":id") }}'.replace(':id', id),
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            user_id: user_id
                        },
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'Payment has been deleted successfully.',
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Error deleting payment. Please try again.',
                                'error'
                            );
                        }
                    });
                }
            });
        });

        // Delete Overtime
        $('.delete-overtime').click(function() {
            var id = $(this).data('id');
            
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("overtime.destroy", ":id") }}'.replace(':id', id),
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            user_id: user_id
                        },
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'Overtime has been deleted successfully.',
                                'success'
                            ).then(() => {
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire(
                                'Error!',
                                'Error deleting overtime. Please try again.',
                                'error'
                            );
                        }
                    });
                }
            });
        });
    });
    </script>
    @endpush
</div>

@endsection