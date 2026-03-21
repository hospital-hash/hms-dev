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
                    <div class="page-title btn_title">{{ $title }}</div>
                </div>
                <ol class="breadcrumb page-breadcrumb pull-right">
                    <li><i class="fa fa-home"></i>&nbsp;<a class="parent-item" href="{{url('admin/dashboard')}}">Home</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li><i class="fa fa-users"></i>&nbsp;<a class="parent-item" href="{{url('admin/dashboard')}}">Hr Payload</a>&nbsp;<i class="fa fa-angle-right"></i></li>
                    <li class="active previous_btn"> {{ $title }}</li>
                    <li class="btn_append"></li>
                </ol>
            </div>
        </div>

        @include('return_response_msessage')
        @include('hr_payroll.includes.masterNavbar')
        <!-- List Section -->
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <form method="post" action="{{ isset($master) ? route('hr.masters.update', [$type, $master->id]) : route('hr.masters.store', $type) }}" enctype='multipart/form-data'>
                @csrf
                @if(isset($master))
                    @method('PUT')
                @endif
                    <div class="u-layout-row">
                        <div class="u-layout-left">
                            <div class="section-card">
                                <h3 class="section-title">{{ $title }}</h3>
                                
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group-custom">
                                            <label>Name <span class="required_asterisk">*</span></label>
                                            <input type="text" class="form-control-custom" id="title" name="title" required value="{{old('title', @$master->title)}}">
                                            @error('title')
                                                <small style="color: #e74c3c;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                 <!-- Days Field (Only for leave_type) -->
                                @if(in_array('days', $typeFields))
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group-custom">
                                            <label>Number of Days <span class="required_asterisk">*</span></label>
                                            <input type="number" class="form-control-custom" id="days" name="days" min="1" max="365" required value="{{old('days', @$master->days)}}">
                                            @error('days')
                                                <small style="color: #e74c3c;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                @endif
                                 <!-- Is Required Field (Only for document_type) -->
                                @if(in_array('is_required', $typeFields))
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group-custom">
                                            <label>Is Required <span class="required_asterisk">*</span></label>
                                            <select class="form-control-custom" id="is_required" name="is_required" required>
                                                <option value="">~~ Select ~~</option>
                                                <option value="1" {{ old('is_required', @$master->is_required) == '1' ? 'selected' : '' }}>Yes</option>
                                                <option value="0" {{ old('is_required', @$master->is_required) == '0' ? 'selected' : '' }}>No</option>
                                            </select>
                                            @error('is_required')
                                                <small style="color: #e74c3c;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                @endif
                                 <!-- Is Required Field (Only for document_type) -->
                                @if(in_array('component_type', $typeFields))
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group-custom">
                                            <label>Allowance/Deduction <span class="required_asterisk">*</span></label>
                                            <select class="form-control-custom" id="request_type" name="request_type" required>
                                                <option value="">~~ Select ~~</option>
                                                <option value="allowance" {{ old('allowance', @$master->type) == 'allowance' ? 'selected' : '' }}>Allowance</option>
                                                <option value="deduction" {{ old('deduction', @$master->type) == 'deduction' ? 'selected' : '' }}>Deduction</option>
                                                <option value="bonus" {{ old('bonus', @$master->type) == 'bonus' ? 'selected' : '' }}>Bonus</option>
                                            </select>
                                            @error('request_type')
                                                <small style="color: #e74c3c;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                @endif
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group-custom">
                                            <label>Status <span class="required_asterisk">*</span></label>
                                            <select class="form-control-custom" id="status" name="status" required>
                                                <option value="">~~ Select Status ~~</option>
                                                <option value="active" {{ old('status', @$master->status) == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ old('status', @$master->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('status')
                                                <small style="color: #e74c3c;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="action-buttons">
                                    @if(isset($master))
                                        <a href="{{ route('hr.masters.index', $type) }}" class="btn-cancel">Cancel</a>
                                    @else
                                        <button type="reset" class="btn-cancel">Reset</button>
                                    @endif
                                    <button type="submit" class="btn-submit">{{ isset($master) ? 'Update' : 'Submit' }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row table-padding">
                        </div>
                        <div class="table-scrollable">
                            <table class="table table-hover table-checkable order-column full-width" id="example4">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th>Created By</th>
                                        <th>Created At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp
                                    @if(count($results) > 0)
                                        @foreach($results as $result)
                                        <tr class="odd gradeX">
                                            <td>{{ $i++ }}</td>
                                            <td>{{ strtoupper($result->title) }}</td>
                                            <td>
                                                <a href="{{ route('hr.masters.status', [$type, $result->id]) }}">
                                                    @if($result->status == 'active')
                                                        <span class="label label-sm label-success">Active</span>
                                                    @else
                                                        <span class="label label-sm label-danger">Inactive</span>
                                                    @endif
                                                </a>
                                            </td>
                                            <td>{{ $result->createdBy->name ?? 'System' }}</td>
                                            <td>{{ $result->created_at->format('d-m-Y') }}</td>
                                            {{-- <td>{{ $result->updatedBy->name ?? 'System' }}</td>
                                            <td>{{ $result->updated_at->format('d-m-Y') }}</td> --}}
                                            

                                            <td>
                                                <a href="{{ route('hr.masters.edit', [$type, $result->id]) }}" class="btn btn-primary btn-xs">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <form action="{{ route('hr.masters.destroy', [$type, $result->id]) }}" method="POST" style="display:inline" class="delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-xs delete-master" data-title="{{ $result->title }}">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="6"><span>No Data Added Yet!!!</span></td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).on('click', '.delete-master', function(e) {
    e.preventDefault();
    
    let button = $(this);
    let form = button.closest('form');
    let title = button.data('title');

    Swal.fire({
        title: 'Are you sure?',
        html: `You are about to delete <strong>"${title}"</strong>.<br>This action cannot be undone.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        allowOutsideClick: false,
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit(); // Submit the form normally
        }
    });
});
</script>
@endpush
@endsection

