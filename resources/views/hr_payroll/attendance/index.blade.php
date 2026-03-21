@extends('layouts/app')

@section('body_container')

<style>
    .u-layout-container {
        background-color: #f5f7fa;
        min-height: 100vh;
        padding: 20px;
    }

    .attendance-header {
        background: white;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .stats-row {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .stat-card {
        flex: 1;
        min-width: 150px;
        background: white;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border-left: 4px solid #4CAF50;
    }

    .stat-card.absent {
        border-left-color: #e74c3c;
    }

    .stat-card.late {
        border-left-color: #f39c12;
    }

    .stat-card.half-day {
        border-left-color: #3498db;
    }

    .stat-card h4 {
        margin: 0;
        font-size: 24px;
        color: #2c3e50;
    }

    .stat-card p {
        margin: 5px 0 0 0;
        color: #7f8c8d;
        font-size: 13px;
    }

    .calendar-container {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }

    .calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .calendar-header h3 {
        margin: 0;
        color: #2c3e50;
    }

    .calendar-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .month-selector {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 14px;
    }

    .btn {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-success {
        background: #4CAF50;
        color: white;
    }

    .btn-success:hover {
        background: #45a049;
    }

    .btn-primary {
        background: #3498db;
        color: white;
    }

    .btn-primary:hover {
        background: #2980b9;
    }

    .btn-warning {
        background: #f39c12;
        color: white;
    }

    .btn-warning:hover {
        background: #e67e22;
    }

    .calendar-table {
        width: 100%;
        border-collapse: collapse;
    }

    .calendar-table th {
        background: #f8f9fa;
        padding: 12px;
        text-align: center;
        font-weight: 600;
        color: #2c3e50;
        border: 1px solid #e0e0e0;
    }

    .calendar-table td {
        border: 1px solid #e0e0e0;
        padding: 0;
        height: 100px;
        vertical-align: top;
        position: relative;
    }

    .calendar-table td.empty {
        background: #f8f9fa;
    }

    .calendar-day {
        padding: 8px;
        min-height: 100px;
        cursor: pointer;
        transition: background 0.2s;
    }

    .calendar-day:hover {
        background: #f0f7ff;
    }

    .day-number {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 5px;
    }

    .day-info {
        font-size: 11px;
        line-height: 1.4;
    }

    .status-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 500;
        margin-bottom: 3px;
    }
    .status-P, .status-present {
        background: #d4edda;
        color: #155724;
    }

    .status-A, .status-absent {
        background: #f8d7da;
        color: #721c24;
    }

    .status-WO {
        background: #e2e3e5;
        color: #383d41;
    }

    .status-PH {
        background: #cce5ff;
        color: #004085;
    }

    .status-CL, .status-EL, .status-ML, .status-on_leave {
        background: #fff3cd;
        color: #856404;
    }

    .status-OD {
        background: #d1ecf1;
        color: #0c5460;
    }

    .status-LOP {
        background: #f5c6cb;
        color: #721c24;
    }

    .status-HD, .status-half_day {
        background: #d1ecf1;
        color: #0c5460;
    }

    .status-late {
        background: #fff3cd;
        color: #856404;
    }

    .status-holiday {
        background: #cce5ff;
        color: #004085;
    }

    .week-off-day {
        background: #f8f9fa;
    }
    .time-info {
        color: #666;
        font-size: 11px;
    }

    .modal-content {
        border-radius: 8px;
    }

    .modal-header {
        background: #f8f9fa;
        border-bottom: 2px solid #4CAF50;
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

    @media (max-width: 768px) {
        .stats-row {
            flex-direction: column;
        }

        .calendar-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .calendar-table td {
            height: 80px;
        }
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
                    <li class="active previous_btn">Attendance Management</li>
                </ol>
            </div>
        </div>

        @include('return_response_msessage')

        <!-- Statistics Row -->
        <div class="stats-row">
            <div class="stat-card">
                <h4>{{ $stats['total_present'] }}</h4>
                <p>Present Days</p>
            </div>
            <div class="stat-card absent">
                <h4>{{ $stats['total_absent'] }}</h4>
                <p>Absent Days</p>
            </div>
            <div class="stat-card late">
                <h4>{{ $stats['total_late'] }}</h4>
                <p>Late Arrivals</p>
            </div>
            <div class="stat-card">
                <h4>{{ $stats['total_week_off'] }}</h4>
                <p>Week Offs</p>
            </div>
            <div class="stat-card">
                <h4>{{ $stats['total_leave'] }}</h4>
                <p>On Leave</p>
            </div>
            <div class="stat-card half-day">
                <h4>{{ $stats['total_half_day'] }}</h4>
                <p>Half Days</p>
            </div>
            <div class="stat-card">
                <h4>{{ $stats['total_working_hours'] }}</h4>
                <p>Total Hours</p>
            </div>
        </div>

        <!-- Calendar Container -->
        <div class="calendar-container">
            <div class="calendar-header">
                <h3>Attendance Calendar</h3>
                <div class="calendar-actions">
                    <select class="month-selector" id="monthSelector">
                        @foreach($monthOptions as $option)
                            <option value="{{ $option['value'] }}-{{ $option['year'] }}" 
                                    {{ $option['selected'] ? 'selected' : '' }}>
                                {{ $option['label'] }}
                            </option>
                        @endforeach
                    </select>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#attendanceModal">
                        <i class="fa fa-plus"></i> Add Attendance
                    </button>
                    {{-- <button class="btn btn-primary" onclick="exportAttendance()">
                        <i class="fa fa-download"></i> Export
                    </button>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fa fa-upload"></i> Import
                    </button>
                    <button class="btn btn-secondary" onclick="autoMarkWeekOffs()">
                        <i class="fa fa-calendar-check-o"></i> Auto Mark Week Offs
                    </button> --}}
                </div>
            </div>

            <!-- Calendar Table -->
            <table class="calendar-table">
                <thead>
                    <tr>
                        <th>Sunday</th>
                        <th>Monday</th>
                        <th>Tuesday</th>
                        <th>Wednesday</th>
                        <th>Thursday</th>
                        <th>Friday</th>
                        <th>Saturday</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($calendar as $week)
                        <tr>
                            @foreach($week as $day)
                                @if($day === null)
                                    <td class="empty"></td>
                                @else
                                    <td class="{{ $day['is_week_off'] && !$day['attendance'] ? 'week-off-day' : '' }}">
                                        <div class="calendar-day" 
                                             onclick="openAttendanceModal('{{ $day['date']->format('Y-m-d') }}', {{ $day['attendance'] ? $day['attendance']->id : 'null' }})">
                                            <div class="day-number">{{ $day['date']->format('d') }}</div>
                                            @if($day['attendance'])
                                                <div class="day-info">
                                                    <span class="status-badge status-{{ $day['attendance']->status }}">
                                                        {{ $day['attendance']->status }}
                                                    </span>
                                                    <br>
                                                    <span class="time-info">
                                                        In: {{ $day['attendance']->check_in_time ?? '-' }}
                                                    </span>
                                                    <br>
                                                    <span class="time-info">
                                                        Out: {{ $day['attendance']->check_out_time ?? '-' }}
                                                    </span>
                                                    @if($day['attendance']->working_hours)
                                                        <br>
                                                        <span class="time-info">
                                                            <strong>{{ $day['attendance']->working_hours }}h</strong>
                                                        </span>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="day-info" style="color: #999;">
                                                    No record
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add/Edit Attendance Modal -->
    <div class="modal fade" id="attendanceModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="attendanceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="attendanceModalLabel">Add Attendance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="attendanceForm" method="POST" action="{{ route('employee.attendance.store', [$userid, $employee_code]) }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST" id="attendance_method">
                    <input type="hidden" name="attendance_id" id="attendance_id">
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-custom">
                                    <label>Date <span class="required_asterisk">*</span></label>
                                    <input type="text" name="attendance_date" id="attendance_date" 
                                           class="form-control-custom" required placeholder="dd-mm-yyyy">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-custom">
                                    <label>Status <span class="required_asterisk">*</span></label>
                                    <select name="status" id="status" class="form-control-custom" required>
                                        <option value="P">P - Present</option>
                                        <option value="A">A - Absent</option>
                                        <option value="WO">WO - Week Off</option>
                                        <option value="PH">PH - Public Holiday</option>
                                        <option value="CL">CL - Casual Leave</option>
                                        <option value="EL">EL - Earned Leave</option>
                                        <option value="ML">ML - Medical Leave</option>
                                        <option value="OD">OD - On Duty</option>
                                        <option value="LOP">LOP - Loss of Pay</option>
                                        <option value="HD">HD - Half Day</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-custom">
                                    <label>Check-in Time <span class="required_asterisk">*</span></label>
                                    <input type="time" name="check_in_time" id="check_in_time" 
                                           class="form-control-custom" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-custom">
                                    <label>Check-out Time</label>
                                    <input type="time" name="check_out_time" id="check_out_time" 
                                           class="form-control-custom">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group-custom">
                                    <label>Remarks</label>
                                    <textarea name="remarks" id="remarks" class="form-control-custom" 
                                              rows="3" placeholder="Enter remarks (optional)"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="deleteButtonRow" style="display: none;">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-danger" onclick="deleteAttendance()">
                                    <i class="fa fa-trash"></i> Delete Attendance
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn-submit">Save Attendance</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Import Modal -->
    <div class="modal fade" id="importModal" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import Attendance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="importForm" method="POST" action="{{ route('employee.attendance.import', [$userid, $employee_code]) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group-custom">
                            <label>Select Excel File <span class="required_asterisk">*</span></label>
                            <input type="file" name="import_file" id="import_file" 
                                   class="form-control-custom" accept=".xlsx,.xls,.csv" required>
                            <small class="text-muted">Accepted: XLSX, XLS, CSV (Max 2MB)</small>
                        </div>

                        <div class="alert alert-info mt-3">
                            <strong>Import Format:</strong>
                            <ul class="mb-0">
                                <li>Date (dd-mm-yyyy)</li>
                                <li>Day (optional)</li>
                                <li>Check-in Time (HH:mm)</li>
                                <li>Check-out Time (HH:mm)</li>
                                <li>Working Hours (optional)</li>
                                <li>Status</li>
                                <li>Late Minutes (optional)</li>
                                <li>Early Out Minutes (optional)</li>
                                <li>Overtime Minutes (optional)</li>
                                <li>Remarks (optional)</li>
                            </ul>
                        </div>

                        <a href="#" onclick="downloadTemplate()" class="btn btn-sm btn-primary">
                            <i class="fa fa-download"></i> Download Sample Template
                        </a>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn-submit">Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize datepicker for attendance_date
    $('#attendance_date').datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true,
        todayHighlight: true,
        endDate: new Date(), // Disable future dates
        orientation: 'bottom auto'
    });

    // Month selector change
    $('#monthSelector').on('change', function() {
        let value = $(this).val().split('-');
        let month = value[0];
        let year = value[1];
        
        window.location.href = '{{ url("hr-payroll/employee/employee-master/{$userid}/user-attendance/{$employee_code}") }}?month=' + month + '&year=' + year;
    });

    // Reset modal on close
    $('#attendanceModal').on('hidden.bs.modal', function() {
        $('#attendanceForm')[0].reset();
        $('#attendance_method').val('POST');
        $('#attendance_id').val('');
        $('#attendanceModalLabel').text('Add Attendance');
        $('#attendanceForm').attr('action', '{{ route("employee.attendance.store", [$userid, $employee_code]) }}');
        $('#deleteButtonRow').hide();
    });

    // Form submission with validation
    $('#attendanceForm').on('submit', function(e) {
        let checkIn = $('#check_in_time').val();
        let checkOut = $('#check_out_time').val();

        if (checkOut && checkOut <= checkIn) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Invalid Time',
                text: 'Check-out time must be after check-in time'
            });
            return false;
        }
    });
});

// Auto mark week offs
    function autoMarkWeekOffs() {
        alert('hello');
        Swal.fire({
            title: 'Auto Mark Week Offs?',
            text: 'This will automatically mark all week off days for this month',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4CAF50',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, mark them',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                let month = '{{ $selectedMonth }}';
                let year = '{{ $selectedYear }}';
                
                window.location.href = '{{ url("hr-payroll/employee/employee-master/{$userid}/user-attendance/{$employee_code}/auto-mark-week-offs") }}?month=' + month + '&year=' + year;
            }
        });
    }

    // Update status change handler to show/hide time fields
    $('#status').on('change', function() {
        let status = $(this).val();
        let requiresTime = ['P', 'HD', 'OD', 'LOP'].includes(status);
        
        if (requiresTime) {
            $('#check_in_time').prop('required', true).closest('.form-group-custom').show();
            $('#check_out_time').closest('.form-group-custom').show();
        } else {
            $('#check_in_time').prop('required', false).closest('.form-group-custom').hide();
            $('#check_out_time').closest('.form-group-custom').hide();
        }
    });
// Open attendance modal for specific date
function openAttendanceModal(date, attendanceId) {
    if (attendanceId) {
        // Edit mode - fetch attendance details
        $.ajax({
            url: '{{ url("hr-payroll/employee/employee-master/{$userid}/user-attendance/{$employee_code}") }}/' + attendanceId + '/edit',
            type: 'GET',
            success: function(response) {
                $('#attendanceModalLabel').text('Edit Attendance');
                $('#attendance_method').val('PUT');
                $('#attendance_id').val(attendanceId);
                $('#attendanceForm').attr('action', '{{ url("hr-payroll/employee/employee-master/{$userid}/user-attendance/{$employee_code}") }}/' + attendanceId + '/update');
                
                // Populate form
                $('#attendance_date').val(response.attendance_date);
                $('#check_in_time').val(response.check_in_time);
                $('#check_out_time').val(response.check_out_time);
                $('#status').val(response.status);
                $('#remarks').val(response.remarks);
                
                $('#deleteButtonRow').show();
                $('#attendanceModal').modal('show');
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to fetch attendance details'
                });
            }
        });
    } else {
        // Add mode - just set the date
        let dateObj = new Date(date);
        let formattedDate = ('0' + dateObj.getDate()).slice(-2) + '-' + 
                           ('0' + (dateObj.getMonth() + 1)).slice(-2) + '-' + 
                           dateObj.getFullYear();
        $('#attendance_date').val(formattedDate);
        $('#attendanceModal').modal('show');
    }
}

// Delete attendance
function deleteAttendance() {
    let attendanceId = $('#attendance_id').val();
    
    Swal.fire({
        title: 'Are you sure?',
        text: "This attendance record will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ url("hr-payroll/employee/employee-master/{$userid}/user-attendance/{$employee_code}") }}/' + attendanceId + '/delete',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    _method: 'DELETE'
                },
                success: function(response) {
                    Swal.fire(
                        'Deleted!',
                        'Attendance record deleted successfully.',
                        'success'
                    ).then(() => {
                        location.reload();
                    });
                },
                error: function() {
                    Swal.fire(
                        'Error!',
                        'Unable to delete attendance record.',
                        'error'
                    );
                }
            });
        }
    });
}

// Export attendance
function exportAttendance() {
    let month = '{{ $selectedMonth }}';
    let year = '{{ $selectedYear }}';
    window.location.href = '{{ url("hr-payroll/employee/employee-master/{$userid}/user-attendance/{$employee_code}/export") }}?month=' + month + '&year=' + year;
}

// Download template
function downloadTemplate() {
    // Create sample data
    let csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "Date,Day,Check-in Time,Check-out Time,Working Hours,Status,Late Minutes,Early Out Minutes,Overtime Minutes,Remarks\n";
    csvContent += "01-02-2026,Monday,09:00,18:00,9,present,0,0,0,Sample entry\n";
    csvContent += "02-02-2026,Tuesday,09:15,18:30,9.25,late,15,0,30,Sample late entry\n";
    
    let encodedUri = encodeURI(csvContent);
    let link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "attendance_template.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>
@endpush

@endsection