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
            <!-- LEFT: Form Section -->
            <div class="col-md-4 col-sm-12">
                <form method="POST" action="{{ isset($editComponent) ? route('salary.components.update', $editComponent->id) : route('salary.components.store') }}">
                    @csrf
                    @if(isset($editComponent))
                        @method('PUT')
                    @endif
                    
                    <div class="u-layout-row">
                        <div class="u-layout-left">
                            <div class="section-card">
                                <h3 class="section-title">{{ isset($editComponent) ? 'Edit' : 'Add' }} Component</h3>
                            
                                <!-- Component Selection -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group-custom">
                                            <label>Salary Structure <span class="required_asterisk">*</span></label>
                                            <select name="salary_structure_id" id="salary_structure_id" class="form-control-custom" required>
                                                <option value="">~~ Select Structure ~~</option>
                                                @foreach($structures as $structure)
                                                    <option value="{{ $structure->id }}" 
                                                            {{ old('salary_structure_id', @$editComponent->salary_structure_id) == $structure->id ? 'selected' : '' }}>
                                                        {{ $structure->title }}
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
                                            <label>Payment Type <span class="required_asterisk">*</span></label>
                                            <select name="component_id" id="component_id" class="form-control-custom" required>
                                                <option value="">~~ Select Component ~~</option>
                                                @foreach($paymentTypes as $type)
                                                    <option value="{{ $type->id }}" 
                                                            data-type="{{ $type->type }}"
                                                            {{ old('component_id', @$editComponent->component_id) == $type->id ? 'selected' : '' }}>
                                                        {{ $type->title }} ({{ ucfirst($type->type) }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('component_id')
                                                <small style="color: #e74c3c;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Calculation Type -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group-custom">
                                            <label>Calculation Type <span class="required_asterisk">*</span></label>
                                            <select name="calculation_type" id="calculation_type" class="form-control-custom" required>
                                                <option value="">~~ Select Type ~~</option>
                                                <option value="fixed" {{ old('calculation_type', @$editComponent->calculation_type) == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                                <option value="percentage" {{ old('calculation_type', @$editComponent->calculation_type) == 'percentage' ? 'selected' : '' }}>Percentage</option>
                                            </select>
                                            @error('calculation_type')
                                                <small style="color: #e74c3c;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Value -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group-custom">
                                            <label>Value <span class="required_asterisk">*</span> <small id="value-hint"></small></label>
                                            <input type="number" step="0.01" min="0" name="value" id="value" class="form-control-custom allow_only_mobile_number" required value="{{ old('value', @$editComponent->value) }}" placeholder="Enter value">
                                            @error('value')
                                                <small style="color: #e74c3c;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Based On -->
                                <div class="row" id="based-on-row" style="display:none;">
                                    <div class="col-md-12">
                                        <div class="form-group-custom">
                                            <label>Based On <span class="required_asterisk">*</span></label>
                                            <select name="based_on" id="based_on" class="form-control-custom">
                                                <option value="none" {{ old('based_on', @$editComponent->based_on) == 'none' ? 'selected' : '' }}>None</option>
                                                <option value="basic_pay" {{ old('based_on', @$editComponent->based_on) == 'basic_pay' ? 'selected' : '' }}>Basic Pay</option>
                                                <option value="gross" {{ old('based_on', @$editComponent->based_on) == 'gross' ? 'selected' : '' }}>Gross Salary</option>
                                            </select>
                                            @error('based_on')
                                                <small style="color: #e74c3c;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Sort Order -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group-custom">
                                            <label>Sort Order</label>
                                            <input type="number" name="sort_order" class="form-control-custom allow_only_mobile_number" value="{{ old('sort_order', @$editComponent->sort_order ?? 0) }}">
                                        </div>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group-custom">
                                            <label>Status <span class="required_asterisk">*</span></label>
                                            <select name="status" class="form-control-custom" required>
                                                <option value="">~~ Select Status ~~</option>
                                                <option value="active" {{ old('status', @$editComponent->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ old('status', @$editComponent->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            @error('status')
                                                <small style="color: #e74c3c;">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="action-buttons">
                                    @if(isset($editComponent))
                                        <a href="{{ route('salary.components.index') }}" class="btn-cancel">Cancel</a>
                                    @else
                                        <button type="reset" class="btn-cancel">Reset</button>
                                    @endif
                                    <button type="submit" class="btn-submit">{{ isset($editComponent) ? 'Update' : 'Submit' }}</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- RIGHT: List Section -->
            <div class="col-md-8 col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="section-title">Components List</h3>
                        
                        <div class="table-scrollable">
                            <table class="table table-hover table-checkable order-column full-width">
                                <thead>
                                    <tr class="theade_tr_style">
                                        <th>#</th>
                                        <th>Structure</th>
                                        <th>Payment Type</th>
                                        <th>Calculation</th>
                                        <th>Value</th>
                                        <th>Based On</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp
                                    @if(count($components) > 0)
                                        @foreach($components as $comp)
                                        <tr>
                                            <td nowrap>{{ $i++ }}</td>
                                            <td nowrap>
                                                {{ $comp->structure->title ?? 'N/A' }}
                                            </td>
                                            <td nowrap>{{ $comp->component->title ?? 'N/A' }} -
                                                @if($comp->component->type == 'allowance')
                                                    <span class="label label-success">Allowance</span>
                                                @elseif($comp->component->type == 'deduction')
                                                    <span class="label label-danger">Deduction</span>
                                                @else
                                                    <span class="label label-info">Bonus</span>
                                                @endif
                                            </td>
                                            
                                            <td nowrap>{{ ucfirst($comp->calculation_type) }}</td>
                                            <td nowrap>{{ $comp->getFormattedValue() }}</td>
                                            <td nowrap>{{ $comp->based_on != 'none' ? ucfirst(str_replace('_', ' ', $comp->based_on)) : '-' }}</td>
                                            <td nowrap>
                                                @if($comp->status == 'active')
                                                    <span class="label label-success">Active</span>
                                                @else
                                                    <span class="label label-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td nowrap>
                                                <a href="{{ route('salary.components.edit',  $comp->id) }}" class="btn btn-primary btn-xs">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <form action="{{ route('salary.components.destroy' , $comp->id) }}" method="POST" style="display:inline" class="delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-xs delete-component" data-title="{{ $comp->component->title ?? 'this component' }}">
                                                        <i class="fa fa-trash-o"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="8" class="text-center"><span>No Components Added Yet!!!</span></td>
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
document.addEventListener('DOMContentLoaded', function() {
    const calculationType = document.getElementById('calculation_type');
    const basedOnRow = document.getElementById('based-on-row');
    const basedOnSelect = document.getElementById('based_on');
    const valueInput = document.getElementById('value');
    const valueHint = document.getElementById('value-hint');

    // Show/hide based_on field based on calculation_type
    function toggleBasedOn() {
        if (calculationType.value === 'percentage') {
            basedOnRow.style.display = 'block';
            basedOnSelect.required = true;
            valueHint.textContent = '(Enter percentage value, e.g., 40 for 40%)';
        } else {
            basedOnRow.style.display = 'none';
            basedOnSelect.required = false;
            basedOnSelect.value = 'none';
            valueHint.textContent = '(Enter fixed amount, e.g., 5000)';
        }
    }

    // Trigger on page load
    toggleBasedOn();

    // Trigger on change
    calculationType.addEventListener('change', toggleBasedOn);

    // Delete confirmation
    document.querySelectorAll('.delete-component').forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const form = this.closest('form');
            const title = this.getAttribute('data-title');

            Swal.fire({
                title: 'Are you sure?',
                html: 'You are about to delete <strong>"' + title + '"</strong>.<br>This action cannot be undone.',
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
                    form.submit();
                }
            });
        });
    });
});
</script>
@endpush

@endsection

