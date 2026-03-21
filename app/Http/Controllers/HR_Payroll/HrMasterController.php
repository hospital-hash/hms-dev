<?php

namespace App\Http\Controllers\HR_Payroll;

use App\Http\Controllers\Controller;
use App\Models\HR_Payroll\HrMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HrMasterController extends Controller
{
    // Define allowed types
    private $allowedTypes = [
        'batch'=>'Batch',
        'leave_types' => 'Leave Type',
        'document_types' => 'document Type',
        'payslip_types' => 'Payslip Type',
        'allowance_types' => 'Allowance Type',
        'loan_types' => 'Loan Type',
        'deduction_types' => 'Deduction Type',
        'gole_types' => 'Gole Type',
        'training_types' => 'Training Type',
        'income_types' => 'Income Type',
        'payment_types' => 'Payment Type',
        'salary_structures' => 'Salary Structure',
        'contract_types' => 'Contract Type',
    ];

    // Define which types use which fields
    private function getFieldsForType($type)
    {
        $fields = [
            'leave_types' => ['days'],
            'document_types' => ['is_required'],
            'payment_types' => ['component_type'],
            // Add more mappings as needed
        ];

        return $fields[$type] ?? [];
    }
    public function index($type)
    {
        $this->validateType($type);
        
        $masters = HrMaster::where('table_for', $type)
                           ->orderBy('sort_order')
                           ->orderBy('title')
                           ->get();
        
        return view('hr_payroll.master.hr_master', [
            'results' => $masters,
            'type' => $type,
            'title' => $this->allowedTypes[$type],
            'allowedTypes' => $this->allowedTypes,
            'master' => null,
            'typeFields' => $this->getFieldsForType($type)
        ]);
    }

    public function create($type)
    {
        $this->validateType($type);
        
        return view('hr_payroll.masters.form', [
            'type' => $type,
            'title' => $this->allowedTypes[$type],
            'master' => null
        ]);
    }

    public function store(Request $request, $type)
    {
        // $this->validateType($type);
        
        // $validated = $request->validate([
        //     'title' => [
        //         'required',
        //         'string',
        //         'max:100',
        //         // Check for duplicate title in same type
        //         Rule::unique('hr_masters', 'title')
        //             ->where('table_for', $type)
        //             ->whereNull('deleted_at')
        //     ],
        //     'status' => 'required|in:active,inactive',
        // ], [
        //     'title.unique' => 'This ' . strtolower($this->allowedTypes[$type]) . ' already exists.'
        // ]);
        $this->validateType($type);
        
        $rules = [
            'title' => [
                'required',
                'string',
                'max:100',
                Rule::unique('hr_masters', 'title')
                    ->where('table_for', $type)
                    ->whereNull('deleted_at')
            ],
            'status' => 'required|in:active,inactive',
        ];

        // Add conditional validation based on type
        $typeFields = $this->getFieldsForType($type);
        
        if (in_array('days', $typeFields)) {
            $rules['days'] = 'required|integer|min:1|max:365';
        }
        
        if (in_array('is_required', $typeFields)) {
            $rules['is_required'] = 'required|boolean';
        }

        $validated = $request->validate($rules, [
            'title.unique' => 'This ' . strtolower($this->allowedTypes[$type]) . ' already exists.'
        ]);
        HrMaster::create([
            'table_for' => $type,
            'title' => $validated['title'],
            'status' => $validated['status'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'meta_data' => $validated['meta_data'] ?? null,
            'days' => $validated['days'] ?? null,
            'is_required' => $validated['is_required'] ?? null,
            'type' => $request->request_type ?? null,
            // created_by_id and updated_by_id auto-filled by model boot method
        ]);

        return redirect()->route('hr.masters.index', $type)
                        ->with('success', $this->allowedTypes[$type] . ' created successfully!');
    }


    public function toggleStatus($type, $id)
    {
        $this->validateType($type);
        
        $master = HrMaster::where('table_for', $type)->findOrFail($id);
        $master->status = $master->status == 'active' ? 'inactive' : 'active';
        $master->save();
        
        return redirect()->route('hr.masters.index', $type)
                        ->with('success', 'Status updated successfully!');
    }

    public function edit($type, $id)
    {
        $this->validateType($type);
        
        $master = HrMaster::where('table_for', $type)->findOrFail($id);
        $masters = HrMaster::where('table_for', $type)
                        ->orderBy('sort_order')
                        ->orderBy('title')
                        ->get();
                     
        return view('hr_payroll.master.hr_master', [
            'results' => $masters,
            'type' => $type,
            'title' => $this->allowedTypes[$type],
            'allowedTypes' => $this->allowedTypes,
            'master' => $master,
            'typeFields' => $this->getFieldsForType($type)
        ]);
    }

    public function update(Request $request, $type, $id)
    {
        $this->validateType($type);
        
        $master = HrMaster::where('table_for', $type)->findOrFail($id);
        
        $rules = [
            'title' => [
                'required',
                'string',
                'max:100',
                Rule::unique('hr_masters', 'title')
                    ->where('table_for', $type)
                    ->ignore($id)
                    ->whereNull('deleted_at')
            ],
            'status' => 'required|in:active,inactive',
        ];

        // Add conditional validation based on type
        $typeFields = $this->getFieldsForType($type);
        
        if (in_array('days', $typeFields)) {
            $rules['days'] = 'required|integer|min:1|max:365';
        }
        
        if (in_array('is_required', $typeFields)) {
            $rules['is_required'] = 'required|boolean';
        }

        $validated = $request->validate($rules, [
            'title.unique' => 'This ' . strtolower($this->allowedTypes[$type]) . ' already exists.'
        ]);

        $master->update([
            'title' => $validated['title'],
            'status' => $validated['status'],
            'sort_order' => $validated['sort_order'] ?? 0,
            'days' => $validated['days'] ?? null,
            'is_required' => $validated['is_required'] ?? null,
            'type' => $request->request_type ?? null,
        ]);
        // updated_by_id auto-filled by model boot method

        return redirect()->route('hr.masters.index', $type)
                        ->with('success', $this->allowedTypes[$type] . ' updated successfully!');
    }

    public function destroy($type, $id)
    {
        $this->validateType($type);
        
        $master = HrMaster::where('table_for', $type)->findOrFail($id);
        $master->delete();

        return redirect()->route('hr.masters.index', $type)
                         ->with('success', $this->allowedTypes[$type] . ' deleted successfully!');
    }

    private function validateType($type)
    {
        if (!array_key_exists($type, $this->allowedTypes)) {
            abort(404, 'Invalid master type');
        }
    }
    // Function for deleted records
    public function trashedRecords($type)
    {
        $this->validateType($type);
        
        $trashed = HrMaster::onlyTrashed()
                        ->where('table_for', $type)
                        ->with(['deletedBy'])
                        ->get();
        
        return view('hr_payroll.master.trashed', [
            'results' => $trashed,
            'type' => $type,
            'title' => 'Deleted ' . $this->allowedTypes[$type]
        ]);
    }
}