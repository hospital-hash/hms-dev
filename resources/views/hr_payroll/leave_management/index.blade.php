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
                    <li><i class="fa fa-users"></i>&nbsp;<a class="parent-item" href="{{url('admin/dashboard')}}">Hr Payroll</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-exchange"></i>&nbsp;<a class="parent-item" href="#">Transaction</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-clock-o"></i>&nbsp;<a class="parent-item" href="#">TimeSheets</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li class="active previous_btn">Leave Management</li>
                </ol>
            </div>
        </div>
        @include('return_response_msessage')
        <!-- Leave Balance Cards -->
        <div class="row mb-4">
            <div class="col-md-12">
                <h4 class="mb-3">Leave Balance</h4>
            </div>
            @forelse($user_leaves as $balance)
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card" style="border-left: 4px solid {{ $balance->remaining_days > 0 ? '#1a8052' : '#e74c3c' }};">
                    <div class="card-body">
                        <h6 class="text-muted mb-2">{{ $balance->leaveType->title ?? 'N/A' }}</h6>
                        <h3 class="mb-1">{{ $balance->remaining_days }} <small>/ {{ $balance->allocated_days }}</small></h3>
                        <small class="text-muted">Days Remaining</small>
                        <div class="mt-2">
                            <small class="text-muted">Used: {{ $balance->used_days }} days</small>
                        </div>
                        {{-- @if($balance->valid_from && $balance->valid_to)
                        <div class="mt-1">
                            <small class="text-muted">Valid: {{ \Carbon\Carbon::parse($balance->valid_from)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($balance->valid_to)->format('d-m-Y') }}</small>
                        </div>
                        @endif --}}
                    </div>
                </div>
            </div>
            @empty
            <div class="col-md-12">
                <div class="alert alert-warning">
                    <i class="fa fa-exclamation-triangle"></i> No leave balance allocated. Please contact HR.
                </div>
            </div>
            @endforelse
        </div>

        <!-- Leave Requests Table -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">My Leave Requests</h4>
                        @if($user_leaves->count() > 0)
                        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#leaveRequestModal">
                            <i class="fa fa-plus"></i> Apply Leave
                        </button>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Leave Type</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Days</th>
                                        <th>Reason</th>
                                        <th>Status</th>
                                        <th>Applied On</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($leave_requests as $key => $request)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $request->leaveType->title ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($request->start_date)->format('d-m-Y') }}</td>
                                        <td>{{ \Carbon\Carbon::parse($request->end_date)->format('d-m-Y') }}</td>
                                        <td>{{ $request->total_days }}</td>
                                        <td>
                                            <span data-bs-toggle="tooltip" title="{{ $request->reason }}">
                                                {{ Str::limit($request->reason, 30) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($request->status == 'pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @elseif($request->status == 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @elseif($request->status == 'rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                            @elseif($request->status == 'cancelled')
                                                <span class="badge bg-secondary">Cancelled</span>
                                            @endif
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($request->created_at)->format('d-m-Y h:i A') }}</td>
                                        <td>
                                            @if($request->status == 'pending')
                                                <button class="btn btn-primary btn-xs edit-leave-request" 
                                                        data-id="{{ $request->id }}" title="Edit Leave"
                                                        data-leave-type="{{ $request->leave_type_id }}"
                                                        data-start-date="{{ \Carbon\Carbon::parse($request->start_date)->format('d-m-Y') }}"
                                                        data-end-date="{{ \Carbon\Carbon::parse($request->end_date)->format('d-m-Y') }}"
                                                        data-total-days="{{ $request->total_days }}"
                                                        data-reason="{{ $request->reason }}"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#leaveRequestModal">
                                                    <i class="fa fa-pencil"></i>
                                                </button>
                                                <button class="btn btn-danger btn-xs delete-leave-request" title="Delete Leave"
                                                        data-id="{{ $request->id }}">
                                                    <i class="fa fa-trash-o"></i>
                                                </button>
                                                <button class="btn btn-secondary btn-xs cancel-leave-request" title="Cancel Leave"
                                                        data-id="{{ $request->id }}">
                                                    <i class="fa fa-ban"></i>
                                                </button>
                                            @endif
                                            
                                            @if($request->attachment_path)
                                                <a href="{{ asset('storage/' . $request->attachment_path) }}" 
                                                   target="_blank" 
                                                   class="btn btn-info btn-xs"
                                                   title="View Attachment">
                                                    <i class="fa fa-paperclip"></i>
                                                </a>
                                            @endif

                                            @if($request->status == 'rejected' && $request->rejection_reason)
                                                <button class="btn btn-warning btn-xs" 
                                                        data-bs-toggle="tooltip" 
                                                        title="{{ $request->rejection_reason }}">
                                                    <i class="fa fa-info-circle"></i>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center text-muted">No leave requests yet</td>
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

    <!-- Leave Request Modal -->
    <div class="modal fade" id="leaveRequestModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="leaveRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="leaveRequestModalLabel">Apply for Leave</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="leaveRequestForm" method="POST" action="{{ route('leave.requests.store', [$userid, $employee_code]) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="leave_method">
                    <input type="hidden" name="leave_id" id="leave_id">
                    <input type="hidden" name="total_days" id="total_days_hidden" value="1">
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Leave Type <span class="required_asterisk">*</span></label>
                                    <select name="leave_type_id" id="leave_type_id" class="form-control-custom" required>
                                        <option value="">~~ Select Leave Type ~~</option>
                                        @foreach($user_leaves as $leave)
                                            @if($leave->remaining_days > 0)
                                            <option value="{{ $leave->leave_type_id }}" 
                                                    data-remaining="{{ $leave->remaining_days }}">
                                                {{ $leave->leaveType->title }} ({{ $leave->remaining_days }} days remaining)
                                            </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group-custom">
                                    <label>Start Date <span class="required_asterisk">*</span></label>
                                    <input type="text" name="start_date" id="date" 
                                                    value="{{ 
                                                        !empty($userSalary['effective_from'])
                                                        ? \Carbon\Carbon::parse($userSalary['effective_from'])->format('d-m-Y')
                                                        : now()->format('d-m-Y')
                                                    }}" class="form-control-custom start_date" required placeholder="dd-mm-yyyy">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-custom">
                                    <label>End Date <span class="required_asterisk">*</span></label>
                                    <input type="text" name="end_date" id="date" 
                                                    value="{{ 
                                                        !empty($userSalary['effective_from'])
                                                        ? \Carbon\Carbon::parse($userSalary['effective_from'])->format('d-m-Y')
                                                        : now()->format('d-m-Y')
                                                    }}"class="form-control-custom end_date" required placeholder="dd-mm-yyyy">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group-custom">
                                    <label>
                                        <br><br>
                                        <input type="checkbox" name="is_half_day" id="is_half_day" value="1">
                                        &nbsp;Half Day Leave
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- <div class="row"> --}}
                            
                            {{-- <div class="col-md-6">
                                <div class="form-group-custom">
                                    <label>Total Days</label>
                                    <input type="text" id="total_days_display" class="form-control-custom" readonly value="0">
                                    <small class="text-muted">Auto-calculated based on dates</small>
                                </div>
                            </div> --}}
                        {{-- </div> --}}

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Reason</label>
                                    <textarea name="reason" id="reason" class="form-control-custom" rows="3" placeholder="Enter reason for leave"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Attachment (Optional)</label>
                                    <input type="file" name="attachment" id="attachment" class="form-control-custom" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted">Accepted: PDF, JPG, PNG (Max 2MB)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn-submit">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



@push('scripts')
<script>
$(document).ready(function() {
   
    // Reset modal on close
    $('#leaveRequestModal').on('hidden.bs.modal', function() {
        $('#leaveRequestForm')[0].reset();
        $('#leave_method').val('POST');
        $('#leave_id').val('');
        $('#leaveRequestModalLabel').text('Apply for Leave');
        $('#leaveRequestForm').attr('action', '{{ route("leave.requests.store", [$userid, $employee_code]) }}');
        $('#total_days_display').val('0');
        $('#total_days_hidden').val('1');
    });

    // Edit leave request
    $('.edit-leave-request').on('click', function() {
        let id = $(this).data('id');
        let leaveType = $(this).data('leave-type');
        let startDate = $(this).data('start-date');
        let endDate = $(this).data('end-date');
        let totalDays = $(this).data('total-days');
        let reason = $(this).data('reason');
        console.log(`${id} - ${leaveType} - ${startDate} - ${endDate} - ${totalDays} - ${reason}`)
        $('#leave_id').val(id);
        $('#leave_type_id').val(leaveType);
        $('.start_date').val(startDate);
        $('.end_date').val(endDate);
        $('#total_days_display').val(totalDays);
        $('#total_days_hidden').val(totalDays);
        $('#reason').val(reason);

        $('#leave_method').val('PUT');
        $('#leaveRequestModalLabel').text('Edit Leave Request');
        $('#leaveRequestForm').attr('action', '{{ url("hr-payroll/employee/employee-master") }}/' + '{{ $userid }}' + '/leave-management/' + '{{ $employee_code }}/' + id + '/update');
    });

    // Delete leave request
    $('.delete-leave-request').on('click', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This leave request will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("hr-payroll/employee/employee-master") }}/{{ $userid }}/leave-management/{{ $employee_code }}/' + id + '/delete',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        _method: 'DELETE'
                    },
                    success: function (response) {
                        Swal.fire(
                            'Deleted!',
                            'Leave request deleted successfully.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    },
                    error: function () {
                        Swal.fire(
                            'Error!',
                            'Unable to delete leave request. Please try again.',
                            'error'
                        );
                    }
                });
            }
        });
    });


    // Cancel leave request
    $('.cancel-leave-request').on('click', function () {
        let id = $(this).data('id');

        Swal.fire({
            title: 'Cancel Leave Request?',
            text: "You can reapply later if needed.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#f39c12',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, cancel it',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("hr-payroll/employee/employee-master") }}/{{ $userid }}/leave-management/{{ $employee_code }}/' + id + '/cancel',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        Swal.fire(
                            'Cancelled!',
                            'Leave request cancelled successfully.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    },
                    error: function () {
                        Swal.fire(
                            'Error!',
                            'Unable to cancel leave request.',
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

@endsection