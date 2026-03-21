<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Carbon\Carbon;

class StoreLeaveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'leave_type_id' => 'required|exists:hr_masters,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'total_days' => 'required|numeric|min:0.5|max:365',
            'reason' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'is_half_day' => 'nullable|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'leave_type_id.required' => 'Please select a leave type',
            'leave_type_id.exists' => 'Invalid leave type selected',
            'start_date.required' => 'Start date is required',
            'start_date.date' => 'Start date must be a valid date',
            'end_date.required' => 'End date is required',
            'end_date.date' => 'End date must be a valid date',
            'end_date.after_or_equal' => 'End date must be same as or after start date',
            'total_days.required' => 'Total days is required',
            'total_days.min' => 'Minimum leave duration is 0.5 days',
            'total_days.max' => 'Maximum leave duration is 365 days',
            'attachment.mimes' => 'Attachment must be a PDF, JPG, JPEG or PNG file',
            'attachment.max' => 'Attachment size must not exceed 2MB',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        // Convert dates to Y-m-d format if they're in d-m-Y format
        if ($this->start_date && strpos($this->start_date, '-') !== false) {
            $parts = explode('-', $this->start_date);
            if (count($parts) === 3 && strlen($parts[2]) === 4) {
                // Format is d-m-Y, convert to Y-m-d
                $this->merge([
                    'start_date' => $parts[2] . '-' . $parts[1] . '-' . $parts[0]
                ]);
            }
        }

        if ($this->end_date && strpos($this->end_date, '-') !== false) {
            $parts = explode('-', $this->end_date);
            if (count($parts) === 3 && strlen($parts[2]) === 4) {
                // Format is d-m-Y, convert to Y-m-d
                $this->merge([
                    'end_date' => $parts[2] . '-' . $parts[1] . '-' . $parts[0]
                ]);
            }
        }
    }
}