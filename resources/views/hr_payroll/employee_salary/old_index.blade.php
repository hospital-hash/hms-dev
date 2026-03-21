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
                    <div class="page-title btn_title">{{ $page_title }}</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-money"></i>&nbsp;<a class="parent-item" href="{{url('hr-payroll/master/system-setup/salary_structure')}}">Salary Structures</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li class="active previous_btn">{{ $page_title }}</li>
                </ol>
            </div>
        </div>

        @include('return_response_msessage')
        {{--  @include('hr_payroll.includes.masterNavbar') --}}
        
        <div class="row">
            <!-- Employee Salary Card -->
            <div class="col-md-6 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-header section-title d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Employee Salary</h4>
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#employeeSalaryModal">
                            <i class="fa fa-plus"></i>
                        </button>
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
                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#allowanceModal">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Employee Name</th>
                                        <th>Allowance Option</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($allowance as $item)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $item->allowance_option ?? 'N/A' }}</td>
                                        <td>{{ $item->title ?? 'N/A' }}</td>
                                        <td>{{ ucfirst($item->type ?? 'N/A') }}</td>
                                        <td>${{ number_format($item->amount ?? 0, 2) }}</td>
                                        <td>
                                            <button class="btn btn-primary btn-xs edit-allowance" data-id="{{ $item->id }}" data-toggle="modal" data-target="#allowanceModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-allowance" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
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
                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#commissionModal">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Employee Name</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($commission as $item)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $item->title ?? 'N/A' }}</td>
                                        <td>{{ ucfirst($item->type ?? 'N/A') }}</td>
                                        <td>${{ number_format($item->amount ?? 0, 2) }}</td>
                                        <td>
                                            <button class="btn btn-primary btn-xs edit-commission" data-id="{{ $item->id }}" data-toggle="modal" data-target="#commissionModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-commission" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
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
                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#loanModal">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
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
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $item->loan_option ?? 'N/A' }}</td>
                                        <td>{{ $item->title ?? 'N/A' }}</td>
                                        <td>{{ ucfirst($item->type ?? 'N/A') }}</td>
                                        <td>${{ number_format($item->amount ?? 0, 2) }}</td>
                                        <td>
                                            <button class="btn btn-primary btn-xs edit-loan" data-id="{{ $item->id }}" data-toggle="modal" data-target="#loanModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-loan" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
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
                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#saturationDeductionModal">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Employee Name</th>
                                        <th>Deduction Option</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($saturation_deduction as $item)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $item->deduction_option ?? 'N/A' }}</td>
                                        <td>{{ $item->title ?? 'N/A' }}</td>
                                        <td>{{ ucfirst($item->type ?? 'N/A') }}</td>
                                        <td>${{ number_format($item->amount ?? 0, 2) }}</td>
                                        <td>
                                            <button class="btn btn-primary btn-xs edit-deduction" data-id="{{ $item->id }}" data-toggle="modal" data-target="#saturationDeductionModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-deduction" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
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
                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#otherPaymentModal">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($other_payment as $item)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $item->title ?? 'N/A' }}</td>
                                        <td>{{ ucfirst($item->type ?? 'N/A') }}</td>
                                        <td>${{ number_format($item->amount ?? 0, 2) }}</td>
                                        <td>
                                            <button class="btn btn-primary btn-xs edit-other-payment" data-id="{{ $item->id }}" data-toggle="modal" data-target="#otherPaymentModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-other-payment" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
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
                        <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#overtimeModal">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Employee Name</th>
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
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $item->title ?? 'N/A' }}</td>
                                        <td>{{ $item->number_of_days ?? 0 }}</td>
                                        <td>{{ $item->hours ?? 0 }}</td>
                                        <td>${{ number_format($item->rate ?? 0, 2) }}</td>
                                        <td>
                                            <button class="btn btn-primary btn-xs edit-overtime" data-id="{{ $item->id }}" data-toggle="modal" data-target="#overtimeModal">
                                                <i class="fa fa-pencil"></i>
                                            </button>
                                            <button class="btn btn-danger btn-xs delete-overtime" data-id="{{ $item->id }}">
                                                <i class="fa fa-trash-o"></i>
                                            </button>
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
                                                                    {{ old('payslip_type_id', $userSalary['payslipType']->id) == $payslip_type->id ? 'selected' : '' }}>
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
                                                    <input type="number" step="0.01" min="0" name="basic_pay" id="basic_pay" class="form-control-custom allow_only_mobile_number" required value="{{ old('basic_pay', $userSalary['basic_pay']) }}" placeholder="Enter Salary Amount">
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
                                                        <a target="blank" href="{{ url('hr-payroll/master/system-setup/salary_structures') }}" id="addPayslipType" title="Add Salary Structure">
                                                            <i class="fa fa-plus-circle" style="font-size:18px; color:#1a8052;"></i>
                                                        </a>
                                                    </label>
                                                    <select name="salary_structure_id" id="salary_structure_id" class="form-control-custom" required>
                                                        <option value="">~~ Select Structure ~~</option>
                                                        @foreach($salary_structures as $structure)
                                                            <option value="{{ $structure->id }}" 
                                                                    {{ old('salary_structure_id', $userSalary['salary_structure']->id) == $structure->id ? 'selected' : '' }}>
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
                                                    <input type="text" class="form-control-custom" name="effective_to"id="date" 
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
    <div class="modal fade" id="allowanceModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Allowance</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="allowanceForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="allowance_method">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Allowance Option <span class="text-danger">*</span></label>
                            <select name="allowance_option" class="form-control" required>
                                <option value="">Select Option</option>
                                <option value="allowance">Allowance</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="fixed">Fixed</option>
                                <option value="percentage">Percentage</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Amount <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Commission Modal -->
    <div class="modal fade" id="commissionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Commission</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="commissionForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="commission_method">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="fixed">Fixed</option>
                                <option value="percentage">Percentage</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Amount <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Loan Modal -->
    <div class="modal fade" id="loanModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Loan</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="loanForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="loan_method">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Loan Option <span class="text-danger">*</span></label>
                            <select name="loan_option" class="form-control" required>
                                <option value="">Select Option</option>
                                <option value="home">Home</option>
                                <option value="personal">Personal</option>
                                <option value="car">Car</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="fixed">Fixed</option>
                                <option value="percentage">Percentage</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Loan Amount <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Saturation Deduction Modal -->
    <div class="modal fade" id="saturationDeductionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Saturation Deduction</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="saturationDeductionForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="deduction_method">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Deduction Option <span class="text-danger">*</span></label>
                            <select name="deduction_option" class="form-control" required>
                                <option value="">Select Option</option>
                                <option value="tax">Tax</option>
                                <option value="insurance">Insurance</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="fixed">Fixed</option>
                                <option value="percentage">Percentage</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Amount <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Other Payment Modal -->
    <div class="modal fade" id="otherPaymentModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Other Payment</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="otherPaymentForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="other_payment_method">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="fixed">Fixed</option>
                                <option value="percentage">Percentage</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Amount <span class="text-danger">*</span></label>
                            <input type="number" name="amount" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Overtime Modal -->
    <div class="modal fade" id="overtimeModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Overtime</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="overtimeForm" method="POST">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="overtime_method">
                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Overtime Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Number of Days <span class="text-danger">*</span></label>
                            <input type="number" name="number_of_days" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Hours <span class="text-danger">*</span></label>
                            <input type="number" name="hours" class="form-control" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label>Rate <span class="text-danger">*</span></label>
                            <input type="number" name="rate" class="form-control" step="0.01" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    $(document).ready(function() {
        // Allowance CRUD
        $('#allowanceModal').on('show.bs.modal', function(e) {
            var button = $(e.relatedTarget);
            if (button.hasClass('edit-allowance')) {
                var id = button.data('id');
                $('#allowance_method').val('PUT');
                $('#allowanceForm').attr('action', '/hr/allowance/' + id);
                // Load data via AJAX
                $.get('/hr/allowance/' + id + '/edit', function(data) {
                    $('input[name="title"]', '#allowanceForm').val(data.title);
                    $('select[name="allowance_option"]', '#allowanceForm').val(data.allowance_option);
                    $('select[name="type"]', '#allowanceForm').val(data.type);
                    $('input[name="amount"]', '#allowanceForm').val(data.amount);
                });
            } else {
                $('#allowance_method').val('POST');
                $('#allowanceForm').attr('action', '/hr/allowance');
                $('#allowanceForm')[0].reset();
            }
        });

        // Commission CRUD
        $('#commissionModal').on('show.bs.modal', function(e) {
            var button = $(e.relatedTarget);
            if (button.hasClass('edit-commission')) {
                var id = button.data('id');
                $('#commission_method').val('PUT');
                $('#commissionForm').attr('action', '/hr/commission/' + id);
                $.get('/hr/commission/' + id + '/edit', function(data) {
                    $('input[name="title"]', '#commissionForm').val(data.title);
                    $('select[name="type"]', '#commissionForm').val(data.type);
                    $('input[name="amount"]', '#commissionForm').val(data.amount);
                });
            } else {
                $('#commission_method').val('POST');
                $('#commissionForm').attr('action', '/hr/commission');
                $('#commissionForm')[0].reset();
            }
        });

        // Loan CRUD
        $('#loanModal').on('show.bs.modal', function(e) {
            var button = $(e.relatedTarget);
            if (button.hasClass('edit-loan')) {
                var id = button.data('id');
                $('#loan_method').val('PUT');
                $('#loanForm').attr('action', '/hr/loan/' + id);
                $.get('/hr/loan/' + id + '/edit', function(data) {
                    $('select[name="loan_option"]', '#loanForm').val(data.loan_option);
                    $('input[name="title"]', '#loanForm').val(data.title);
                    $('select[name="type"]', '#loanForm').val(data.type);
                    $('input[name="amount"]', '#loanForm').val(data.amount);
                });
            } else {
                $('#loan_method').val('POST');
                $('#loanForm').attr('action', '/hr/loan');
                $('#loanForm')[0].reset();
            }
        });

        // Saturation Deduction CRUD
        $('#saturationDeductionModal').on('show.bs.modal', function(e) {
            var button = $(e.relatedTarget);
            if (button.hasClass('edit-deduction')) {
                var id = button.data('id');
                $('#deduction_method').val('PUT');
                $('#saturationDeductionForm').attr('action', '/hr/saturation-deduction/' + id);
                $.get('/hr/saturation-deduction/' + id + '/edit', function(data) {
                    $('select[name="deduction_option"]', '#saturationDeductionForm').val(data.deduction_option);
                    $('input[name="title"]', '#saturationDeductionForm').val(data.title);
                    $('select[name="type"]', '#saturationDeductionForm').val(data.type);
                    $('input[name="amount"]', '#saturationDeductionForm').val(data.amount);
                });
            } else {
                $('#deduction_method').val('POST');
                $('#saturationDeductionForm').attr('action', '/hr/saturation-deduction');
                $('#saturationDeductionForm')[0].reset();
            }
        });

        // Other Payment CRUD
        $('#otherPaymentModal').on('show.bs.modal', function(e) {
            var button = $(e.relatedTarget);
            if (button.hasClass('edit-other-payment')) {
                var id = button.data('id');
                $('#other_payment_method').val('PUT');
                $('#otherPaymentForm').attr('action', '/hr/other-payment/' + id);
                $.get('/hr/other-payment/' + id + '/edit', function(data) {
                    $('input[name="title"]', '#otherPaymentForm').val(data.title);
                    $('select[name="type"]', '#otherPaymentForm').val(data.type);
                    $('input[name="amount"]', '#otherPaymentForm').val(data.amount);
                });
            } else {
                $('#other_payment_method').val('POST');
                $('#otherPaymentForm').attr('action', '/hr/other-payment');
                $('#otherPaymentForm')[0].reset();
            }
        });

        // Overtime CRUD
        $('#overtimeModal').on('show.bs.modal', function(e) {
            var button = $(e.relatedTarget);
            if (button.hasClass('edit-overtime')) {
                var id = button.data('id');
                $('#overtime_method').val('PUT');
                $('#overtimeForm').attr('action', '/hr/overtime/' + id);
                $.get('/hr/overtime/' + id + '/edit', function(data) {
                    $('input[name="title"]', '#overtimeForm').val(data.title);
                    $('input[name="number_of_days"]', '#overtimeForm').val(data.number_of_days);
                    $('input[name="hours"]', '#overtimeForm').val(data.hours);
                    $('input[name="rate"]', '#overtimeForm').val(data.rate);
                });
            } else {
                $('#overtime_method').val('POST');
                $('#overtimeForm').attr('action', '/hr/overtime');
                $('#overtimeForm')[0].reset();
            }
        });

        // Delete handlers
        $('.delete-allowance').click(function() {
            if (confirm('Are you sure you want to delete this allowance?')) {
                var id = $(this).data('id');
                $.ajax({
                    url: '/hr/allowance/' + id,
                    type: 'DELETE',
                    data: {_token: '{{ csrf_token() }}'},
                    success: function() {
                        location.reload();
                    }
                });
            }
        });

        $('.delete-commission').click(function() {
            if (confirm('Are you sure you want to delete this commission?')) {
                var id = $(this).data('id');
                $.ajax({
                    url: '/hr/commission/' + id,
                    type: 'DELETE',
                    data: {_token: '{{ csrf_token() }}'},
                    success: function() {
                        location.reload();
                    }
                });
            }
        });

        $('.delete-loan').click(function() {
            if (confirm('Are you sure you want to delete this loan?')) {
                var id = $(this).data('id');
                $.ajax({
                    url: '/hr/loan/' + id,
                    type: 'DELETE',
                    data: {_token: '{{ csrf_token() }}'},
                    success: function() {
                        location.reload();
                    }
                });
            }
        });

        $('.delete-deduction').click(function() {
            if (confirm('Are you sure you want to delete this deduction?')) {
                var id = $(this).data('id');
                $.ajax({
                    url: '/hr/saturation-deduction/' + id,
                    type: 'DELETE',
                    data: {_token: '{{ csrf_token() }}'},
                    success: function() {
                        location.reload();
                    }
                });
            }
        });

        $('.delete-other-payment').click(function() {
            if (confirm('Are you sure you want to delete this payment?')) {
                var id = $(this).data('id');
                $.ajax({
                    url: '/hr/other-payment/' + id,
                    type: 'DELETE',
                    data: {_token: '{{ csrf_token() }}'},
                    success: function() {
                        location.reload();
                    }
                });
            }
        });

        $('.delete-overtime').click(function() {
            if (confirm('Are you sure you want to delete this overtime?')) {
                var id = $(this).data('id');
                $.ajax({
                    url: '/hr/overtime/' + id,
                    type: 'DELETE',
                    data: {_token: '{{ csrf_token() }}'},
                    success: function() {
                        location.reload();
                    }
                });
            }
        });
    });
    </script>
    @endpush


@endsection

