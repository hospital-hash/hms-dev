<?php

namespace App\Http\Controllers\HR_Payroll;

use App\Http\Controllers\Controller;
use App\Models\HR_Payroll\HrSalaryComponent;
use App\Models\HR_Payroll\HrMaster;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use DB;
use Log;

class SalaryComponentController extends Controller
{
    public function index()
    {
        // Get salary structure
        $structures = HrMaster::where('table_for', 'salary_structures')
                             ->where('status', 'active')
                             ->orderBy('title')
                             ->get();
        // Get components for this structure
        $components = HrSalaryComponent::with(['component', 'structure','createdBy'])
                                     ->orderBy('id')
                                     ->get();
             
        // Get available payment types
        $paymentTypes = HrMaster::where('table_for', 'payment_types')
                                ->where('status', 'active')
                                ->orderBy('title')
                                ->get();
                               
        return view('hr_payroll.salary_component.index', [
            'structures' => $structures,
            'components' => $components,
            'paymentTypes' => $paymentTypes,
            'page_title' => 'Salary Components'
        ]);
    }

    public function store(Request $request)
    {
        $structureId = $request->salary_structure_id;
        // Validate structure exists
        $structure = HrMaster::where('table_for', 'salary_structures')
                             ->findOrFail($structureId);

        $validated = $request->validate([
            'component_id' => [
                'required',
                'exists:hr_masters,id',
                // Prevent duplicate component in same structure
                Rule::unique('hr_salary_components', 'component_id')
                    ->where('salary_structure_id', $structureId)
                    ->whereNull('deleted_at')
            ],
            'calculation_type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'based_on' => 'required|in:basic_pay,gross,none',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive'
        ], [
            'component_id.unique' => 'This component is already added to this salary structure.'
        ]);

        try {
            DB::beginTransaction();

            HrSalaryComponent::create([
                'salary_structure_id' => $structureId,
                'component_id' => $validated['component_id'],
                'calculation_type' => $validated['calculation_type'],
                'value' => $validated['value'],
                'based_on' => $validated['based_on'],
                'sort_order' => $validated['sort_order'] ?? 0,
                'status' => $validated['status']
            ]);

            DB::commit();

            return redirect()->route('salary.components.index')
                           ->with('success', 'Salary component added successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Salary component creation failed', ['error' => $e->getMessage()]);
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to add component. Please try again.');
        }
    }

    public function edit( $id)
    {
        $structures = HrMaster::where('table_for', 'salary_structures')
                             ->where('status', 'active')
                             ->orderBy('title')
                             ->get();

        $component = HrSalaryComponent::findOrFail($id);

        $components = HrSalaryComponent::with(['component'])
                                     ->orderBy('id')
                                     ->get();

        $paymentTypes = HrMaster::where('table_for', 'payment_types')
                                ->where('status', 'active')
                                ->orderBy('title')
                                ->get();

        return view('hr_payroll.salary_component.index', [
            'structures' => $structures,
            'components' => $components,
            'paymentTypes' => $paymentTypes,
            'editComponent' => $component,
            'page_title' => 'Edit Salary Component'
        ]);
    }

    public function update(Request $request, $id)
    {
        $structureId = $request->salary_structure_id;
        $structure = HrMaster::where('table_for', 'salary_structures')
                             ->findOrFail($structureId);
        $component = HrSalaryComponent::findOrFail($id);

        $validated = $request->validate([
            'salary_structure_id' => 'required',
            'component_id' => [
                'required',
                'exists:hr_masters,id',
                Rule::unique('hr_salary_components', 'component_id')
                    ->where('salary_structure_id', $structureId)
                    ->ignore($id)
                    ->whereNull('deleted_at')
            ],
            'calculation_type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:0',
            'based_on' => 'required|in:basic_pay,gross,none',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive'
        ]);

        try {
            DB::beginTransaction();

            $component->update($validated);

            DB::commit();

            return redirect()->route('salary.components.index')
                           ->with('success', 'Salary component updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Salary component update failed', ['error' => $e->getMessage()]);
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'Failed to update component. Please try again.');
        }
    }

    public function destroy( $id)
    {
        try {
            $component = HrSalaryComponent::findOrFail($id);
            
            $component->delete();

            return redirect()->route('salary.components.index')
                           ->with('success', 'Salary component deleted successfully!');

        } catch (\Exception $e) {
            Log::error('Salary component deletion failed', ['error' => $e->getMessage()]);
            return redirect()->back()
                           ->with('error', 'Failed to delete component. Please try again.');
        }
    }
}