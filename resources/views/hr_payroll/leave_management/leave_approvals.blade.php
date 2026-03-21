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
                    <li><i class="fa fa-calendar-check-o"></i>&nbsp;<a class="parent-item" href="#">HR & Payroll</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li class="active previous_btn">{{ $page_title }}</li>
                </ol>
            </div>
        </div>

        @include('return_response_msessage')

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="stats-card bg-warning">
                    <div class="stats-icon">
                        <i class="fa fa-clock-o"></i>
                    </div>
                    <div class="stats-content">
                        <h3>{{ $leave_requests->count() }}</h3>
                        <p>Pending Approvals</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6">
                <div class="stats-card bg-success">
                    <div class="stats-icon">
                        <i class="fa fa-check-circle"></i>
                    </div>
                    <div class="stats-content">
                        @php
                            $approvedToday = \App\Models\HR_Payroll\UserLeaveRequest::where('status', 'approved')
                                ->whereDate('approved_at', today())
                                ->count();
                        @endphp
                        <h3>{{ $approvedToday }}</h3>
                        <p>Approved Today</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="stats-card bg-danger">
                    <div class="stats-icon">
                        <i class="fa fa-times-circle"></i>
                    </div>
                    <div class="stats-content">
                        @php
                            $rejectedToday = \App\Models\HR_Payroll\UserLeaveRequest::where('status', 'rejected')
                                ->whereDate('updated_at', today())
                                ->count();
                        @endphp
                        <h3>{{ $rejectedToday }}</h3>
                        <p>Rejected Today</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6">
                <div class="stats-card bg-info">
                    <div class="stats-icon">
                        <i class="fa fa-users"></i>
                    </div>
                    <div class="stats-content">
                        @php
                            $uniqueEmployees = $leave_requests->unique('user_id')->count();
                        @endphp
                        <h3>{{ $uniqueEmployees }}</h3>
                        <p>Employees</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Approvals Table -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fa fa-clock-o"></i> Pending Leave Approvals 
                            <span class="badge bg-warning text-dark">{{ $leave_requests->count() }}</span>
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped" id="approvalTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Employee</th>
                                        <th>Leave Type</th>
                                        <th>Duration</th>
                                        <th>Days</th>
                                        <th>Reason</th>
                                        <th>Applied On</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($leave_requests as $key => $request)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            <div class="employee-info">
                                                <div class="employee-avatar">
                                                    {{ strtoupper(substr($request->user->name ?? 'U', 0, 1)) }}
                                                </div>
                                                <div class="employee-details">
                                                    <strong>{{ $request->user->name ?? 'N/A' }}</strong>
                                                    <small class="text-muted d-block">{{ $request->user->employee_code ?? 'N/A' }}</small>
                                                    @if($request->user->department ?? false)
                                                        <small class="text-muted">{{ $request->user->department }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $request->leaveType->title ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ \Carbon\Carbon::parse($request->start_date)->format('d M Y') }}</strong>
                                            <br>
                                            <small class="text-muted">to</small>
                                            <br>
                                            <strong>{{ \Carbon\Carbon::parse($request->end_date)->format('d M Y') }}</strong>
                                        </td>
                                        <td>
                                            <span class="days-badge">{{ $request->total_days }}</span>
                                        </td>
                                        <td>
                                            @if($request->reason)
                                                <button class="btn btn-sm btn-link p-0" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#reasonModal{{ $request->id }}">
                                                    <i class="fa fa-eye"></i> View
                                                </button>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>{{ \Carbon\Carbon::parse($request->created_at)->format('d-m-Y') }}</small>
                                            <br>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($request->created_at)->format('h:i A') }}</small>
                                        </td>
                                        <td>
                                            <div class="btn-group-vertical" role="group">
                                                <button class="btn btn-success btn-xs approve-leave" 
                                                        data-id="{{ $request->id }}"
                                                        data-employee="{{ $request->user->name }}"
                                                        data-employee-id="{{ $request->user_id }}"
                                                        data-employee-code="{{ $request->user->employee_code }}"
                                                        data-leave-type="{{ $request->leaveType->title ?? 'N/A' }}"
                                                        data-duration="{{ \Carbon\Carbon::parse($request->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($request->end_date)->format('d-m-Y') }}"
                                                        data-days="{{ $request->total_days }}"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#approveModal">
                                                    <i class="fa fa-check"></i> Approve
                                                </button>
                                                <button class="btn btn-danger btn-xs reject-leave" 
                                                        data-id="{{ $request->id }}"
                                                        data-employee="{{ $request->user->name }}"
                                                        data-employee-id="{{ $request->user_id }}"
                                                        data-employee-code="{{ $request->user->employee_code }}"
                                                        data-leave-type="{{ $request->leaveType->title ?? 'N/A' }}"
                                                        data-duration="{{ \Carbon\Carbon::parse($request->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($request->end_date)->format('d-m-Y') }}"
                                                        data-days="{{ $request->total_days }}"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#rejectModal">
                                                    <i class="fa fa-times"></i> Reject
                                                </button>
                                                @if($request->attachment_path)
                                                    <a href="{{ asset('storage/' . $request->attachment_path) }}" 
                                                       target="_blank" 
                                                       class="btn btn-info btn-xs"
                                                       title="View Attachment">
                                                        <i class="fa fa-paperclip"></i> Attachment
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Reason Modal -->
                                    @if($request->reason)
                                    <div class="modal fade" id="reasonModal{{ $request->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Leave Reason</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="leave-details">
                                                        <p><strong>Employee:</strong> {{ $request->user->name }}</p>
                                                        <p><strong>Employee Code:</strong> {{ $request->user->employee_code }}</p>
                                                        <p><strong>Leave Type:</strong> <span class="badge bg-info">{{ $request->leaveType->title }}</span></p>
                                                        <p><strong>Duration:</strong> {{ \Carbon\Carbon::parse($request->start_date)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($request->end_date)->format('d-m-Y') }}</p>
                                                        <p><strong>Total Days:</strong> {{ $request->total_days }}</p>
                                                    </div>
                                                    <hr>
                                                    <p><strong>Reason:</strong></p>
                                                    <div class="reason-box">
                                                        {{ $request->reason }}
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <div class="no-data">
                                                <i class="fa fa-inbox fa-4x text-muted mb-3"></i>
                                                <h5>No Pending Approvals</h5>
                                                <p class="text-muted">All leave requests have been processed</p>
                                            </div>
                                        </td>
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

    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="approveModalLabel">
                        <i class="fa fa-check-circle"></i> Approve Leave Request
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="approveForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="leave_request_id" id="approve_leave_id">
                    
                    <div class="modal-body">
                        <div class="alert alert-success">
                            <i class="fa fa-info-circle"></i> 
                            You are about to <strong>APPROVE</strong> the following leave request:
                        </div>

                        <div class="approval-details">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">Employee</th>
                                    <td><strong id="approve_employee_name"></strong></td>
                                </tr>
                                <tr>
                                    <th>Leave Type</th>
                                    <td><span id="approve_leave_type" class="badge bg-info"></span></td>
                                </tr>
                                <tr>
                                    <th>Duration</th>
                                    <td id="approve_duration"></td>
                                </tr>
                                <tr>
                                    <th>Total Days</th>
                                    <td><strong id="approve_days"></strong> days</td>
                                </tr>
                            </table>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Comments (Optional)</label>
                                    <textarea name="comments" id="approve_comments" class="form-control-custom" rows="3" placeholder="Add any comments (e.g., 'Approved - Enjoy your vacation')"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-3">
                            <i class="fa fa-exclamation-triangle"></i> 
                            <strong>Note:</strong> Once approved, the leave balance will be automatically deducted.
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                            <i class="fa fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fa fa-check"></i> Approve Leave
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="rejectModalLabel">
                        <i class="fa fa-times-circle"></i> Reject Leave Request
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="rejectForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="leave_request_id" id="reject_leave_id">
                    
                    <div class="modal-body">
                        <div class="alert alert-danger">
                            <i class="fa fa-exclamation-triangle"></i> 
                            You are about to <strong>REJECT</strong> the following leave request:
                        </div>

                        <div class="approval-details">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">Employee</th>
                                    <td><strong id="reject_employee_name"></strong></td>
                                </tr>
                                <tr>
                                    <th>Leave Type</th>
                                    <td><span id="reject_leave_type" class="badge bg-info"></span></td>
                                </tr>
                                <tr>
                                    <th>Duration</th>
                                    <td id="reject_duration"></td>
                                </tr>
                                <tr>
                                    <th>Total Days</th>
                                    <td><strong id="reject_days"></strong> days</td>
                                </tr>
                            </table>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Rejection Reason <span class="required_asterisk">*</span></label>
                                    <textarea name="rejection_reason" id="rejection_reason" class="form-control-custom" rows="4" placeholder="Please provide a clear reason for rejection (e.g., 'Insufficient staff during this period')" required></textarea>
                                    <small class="text-muted">The employee will see this reason.</small>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-3">
                            <i class="fa fa-info-circle"></i> 
                            <strong>Note:</strong> Leave balance will NOT be deducted after rejection.
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                            <i class="fa fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-danger btn-lg">
                            <i class="fa fa-ban"></i> Reject Leave
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



@push('scripts')
<script>
// Approve leave
$(document).on('click', '.approve-leave', function() {
    let id = $(this).data('id');
    let employeeName = $(this).data('employee');
    let employeeId = $(this).data('employee-id');
    let employeeCode = $(this).data('employee-code');
    let leaveType = $(this).data('leave-type');
    let duration = $(this).data('duration');
    let days = $(this).data('days');

    console.log('Leave Request Data:', {
        id: id,
        employeeName: employeeName,
        employeeId: employeeId,
        employeeCode: employeeCode,
        leaveType: leaveType,
        duration: duration,
        days: days
    });
    $('#approve_leave_id').val(id);
    $('#approve_employee_name').text(employeeName);
    $('#approve_leave_type').text(leaveType);
    $('#approve_duration').text(duration);
    $('#approve_days').text(days);
    
    let actionUrl = '{{ url("hr-payroll/employee/employee-master") }}/' + employeeId + '/leave-management/' + employeeCode + '/' + id + '/approve';
    $('#approveForm').attr('action', actionUrl);
});

 // Reject leave
$(document).on('click', '.reject-leave', function() {
// $('.reject-leave').on('click', function() {
    let id = $(this).data('id');
    let employeeName = $(this).data('employee');
    let employeeId = $(this).data('employee-id');
    let employeeCode = $(this).data('employee-code');
    let leaveType = $(this).data('leave-type');
    let duration = $(this).data('duration');
    let days = $(this).data('days');

    $('#reject_leave_id').val(id);
    $('#reject_employee_name').text(employeeName);
    $('#reject_leave_type').text(leaveType);
    $('#reject_duration').text(duration);
    $('#reject_days').text(days);
    
    let actionUrl = '{{ url("hr-payroll/employee/employee-master") }}/' + employeeId + '/leave-management/' + employeeCode + '/' + id + '/reject';
    $('#rejectForm').attr('action', actionUrl);
});

$(document).ready(function() {
    // Initialize DataTable
    $('#approvalTable').DataTable({
        "order": [[6, "desc"]], // Sort by applied date
        "pageLength": 25,
        "language": {
            "emptyTable": "No pending leave approvals"
        },
        "columnDefs": [
            { "orderable": false, "targets": 7 } // Disable sorting on Actions column
        ]
    });

    
    

   

    // Reset modals on close
    $('#approveModal').on('hidden.bs.modal', function() {
        $('#approveForm')[0].reset();
    });

    $('#rejectModal').on('hidden.bs.modal', function() {
        $('#rejectForm')[0].reset();
    });

    // Form validation for reject
    $('#rejectForm').on('submit', function(e) {
        let reason = $('#rejection_reason').val().trim();
        if (reason.length < 10) {
            e.preventDefault();
            alert('Please provide a detailed rejection reason (minimum 10 characters)');
            return false;
        }
    });
});
</script>
@endpush
@endsection