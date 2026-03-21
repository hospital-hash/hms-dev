<?php

namespace App\Http\Controllers\HR_Payroll;

use App\Http\Controllers\Controller;
use App\Models\HR_Payroll\HrSalaryComponent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Exception;
use Carbon\Carbon;

use App\Models\HR_Payroll\{
    Hospital_sub_department,
    Hospital_department,
    Doctor_specialty,
    Designation_master,
    HrMaster,
    Clinical_master,
    HrAllowance,
    HrCommission,
    HrLoan,
    HrSaturationDeduction,
    HrOtherPayment,
    HrOvertime,
    UserSalary,
    UserPayslip,
    UserPayslipComponent
    
};

class UserSalaryController extends Controller
{
    /**
     * Display a listing of user salaries.
     */
    public function index()
    {
        try {
            $salaries = UserSalary::with(['employee', 'salaryStructure', 'createdBy', 'updatedBy'])
                ->orderBy('created_at', 'desc')
                ->get();

            return view('hr_payroll.user_salaries.index', compact('salaries'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to retrieve user salaries: ' . $e->getMessage());
        }
    }

    /**
     * Store a new user salary or update if exists.
     * Main function: Check if user_id exists, if not insert, else update
     * Auto-calculates gross_salary, total_deductions, and net_salary based on salary structure components
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|exists:users,id',
                'salary_structure_id' => 'required|exists:hr_masters,id',
                'basic_pay' => 'required|numeric|min:0',
                'effective_from' => 'required|date',
                'effective_to' => 'nullable|date|after_or_equal:effective_from',
                'status' => 'nullable|in:active,inactive',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            // Calculate salary components
            $calculations = $this->calculateSalaryComponents(
                $request->salary_structure_id,
                $request->basic_pay
            );

            // Check if user_id exists
            $existingSalary = UserSalary::where('user_id', $request->user_id)->first();

            $data = [
                'payslip_type_id' => $request->payslip_type_id,
                'salary_structure_id' => $request->salary_structure_id,
                'basic_pay' => $request->basic_pay,
                'gross_salary' => $calculations['gross_salary'],
                'total_deductions' => $calculations['total_deductions'],
                'net_salary' => $calculations['net_salary'],
                'effective_from' => Carbon::createFromFormat('d-m-Y', $request->effective_from)->format('Y-m-d'),
                'effective_to' => $request->effective_to
                    ? Carbon::createFromFormat('d-m-Y', $request->effective_to)->format('Y-m-d')
                    : null,
                'status' => $request->status ?? 'active',
            ];

            if ($existingSalary) {
                // Update existing record
                $data['updated_by_id'] = auth()->id();
                $existingSalary->update($data);

                return redirect()->back()->with('success', 'User salary updated successfully');
            } else {
                // Insert new record
                $data['user_id'] = $request->user_id;
                $data['created_by_id'] = auth()->id();

                UserSalary::create($data);

                return redirect()->back()->with('success', 'User salary created successfully');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to save user salary: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified user salary.
     */
    public function show($id)
    {
        try {
            $salary = UserSalary::with(['employee', 'salaryStructure', 'createdBy', 'updatedBy'])
                ->findOrFail($id);

            return view('hr_payroll.user_salaries.show', compact('salary'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'User salary not found');
        }
    }

    /**
     * Get salary by user_id.
     */
    public function getByUserId($userId)
    {
        try {
            $salary = UserSalary::with(['employee', 'salaryStructure', 'createdBy', 'updatedBy'])
                ->where('user_id', $userId)
                ->firstOrFail();

            return view('hr_payroll.user_salaries.show', compact('salary'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'User salary not found');
        }
    }

    /**
     * Update the specified user salary.
     */
    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'salary_structure_id' => 'required|exists:hr_masters,id',
                'basic_pay' => 'required|numeric|min:0',
                'effective_from' => 'required|date',
                'effective_to' => 'nullable|date|after_or_equal:effective_from',
                'status' => 'nullable|in:active,inactive',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $salary = UserSalary::findOrFail($id);

            // Calculate salary components
            $calculations = $this->calculateSalaryComponents(
                $request->salary_structure_id,
                $request->basic_pay
            );

            $data = [
                'salary_structure_id' => $request->salary_structure_id,
                'basic_pay' => $request->basic_pay,
                'gross_salary' => $calculations['gross_salary'],
                'total_deductions' => $calculations['total_deductions'],
                'net_salary' => $calculations['net_salary'],
                'effective_from' => $request->effective_from,
                'effective_to' => $request->effective_to,
                'status' => $request->status ?? 'active',
                'updated_by_id' => auth()->id(),
            ];

            $salary->update($data);

            return redirect()->back()->with('success', 'User salary updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to update user salary: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified user salary (soft delete).
     */
    public function destroy($id)
    {
        try {
            $salary = UserSalary::findOrFail($id);
            
            $salary->update(['deleted_by_id' => auth()->id()]);
            $salary->delete();

            return redirect()->back()->with('success', 'User salary deleted successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete user salary: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted user salary.
     */
    public function restore($id)
    {
        try {
            $salary = UserSalary::withTrashed()->findOrFail($id);

            if (!$salary->trashed()) {
                return redirect()->back()->with('error', 'User salary is not deleted');
            }

            $salary->restore();
            $salary->update(['deleted_by_id' => null]);

            return redirect()->back()->with('success', 'User salary restored successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to restore user salary: ' . $e->getMessage());
        }
    }

    /**
     * Calculate salary components based on salary structure and basic pay
     * 
     * @param int $salaryStructureId
     * @param float $basicPay
     * @return array
     */
    private function calculateSalaryComponents($salaryStructureId, $basicPay)
    {
        // Get all active components for this salary structure
        $components = HrSalaryComponent::with('component')
            ->where('salary_structure_id', $salaryStructureId)
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->get();

        $totalAllowances = 0;
        $totalBonuses = 0;
        $totalDeductions = 0;
        $breakdown = [];

        // First pass: Calculate allowances and bonuses to get gross salary
        foreach ($components as $component) {
            $componentType = $component->component->type ?? null;
            
            // Skip deductions in first pass
            if ($componentType === 'deduction') {
                continue;
            }

            $amount = $this->calculateComponentAmount($component, $basicPay, 0);

            if ($componentType === 'allowance') {
                $totalAllowances += $amount;
            } elseif ($componentType === 'bonus') {
                $totalBonuses += $amount;
            }

            $breakdown[] = [
                'component_name' => $component->component->title ?? 'N/A',
                'component_type' => $componentType,
                'calculation_type' => $component->calculation_type,
                'value' => $component->value,
                'based_on' => $component->based_on,
                'calculated_amount' => round($amount, 2)
            ];
        }

        // Calculate gross salary
        $grossSalary = $basicPay + $totalAllowances + $totalBonuses;

        // Second pass: Calculate deductions (may be based on gross)
        foreach ($components as $component) {
            $componentType = $component->component->type ?? null;
            
            // Only process deductions in second pass
            if ($componentType !== 'deduction') {
                continue;
            }

            $amount = $this->calculateComponentAmount($component, $basicPay, $grossSalary);
            $totalDeductions += $amount;

            $breakdown[] = [
                'component_name' => $component->component->title ?? 'N/A',
                'component_type' => $componentType,
                'calculation_type' => $component->calculation_type,
                'value' => $component->value,
                'based_on' => $component->based_on,
                'calculated_amount' => round($amount, 2)
            ];
        }

        // Calculate net salary
        $netSalary = $grossSalary - $totalDeductions;

        return [
            'gross_salary' => round($grossSalary, 2),
            'total_deductions' => round($totalDeductions, 2),
            'net_salary' => round($netSalary, 2),
            'breakdown' => $breakdown
        ];
    }

    /**
     * Calculate individual component amount
     * 
     * @param HrSalaryComponent $component
     * @param float $basicPay
     * @param float $grossSalary
     * @return float
     */
    private function calculateComponentAmount($component, $basicPay, $grossSalary)
    {
        // If fixed calculation type
        if ($component->calculation_type === 'fixed') {
            return $component->value;
        }

        // If percentage calculation type
        if ($component->calculation_type === 'percentage') {
            $baseAmount = 0;

            // Determine what to calculate percentage on
            switch ($component->based_on) {
                case 'basic_pay':
                    $baseAmount = $basicPay;
                    break;
                case 'gross':
                    $baseAmount = $grossSalary;
                    break;
                case 'none':
                default:
                    // Default to basic_pay when based_on is 'none'
                    $baseAmount = $basicPay;
                    break;
            }

            return ($baseAmount * $component->value) / 100;
        }

        return 0;
    }

    /**
     * Get complete salary breakdown for a user
     * 
     * @param int $userId
     * @return view with complete breakdown
     */
    public function getSalaryBreakdown($userId)
    {
        try {
            // Get user salary record
            $userSalary = UserSalary::with(['employee', 'salaryStructure', 'payslipType'])
                ->where('user_id', $userId)
                ->firstOrFail();

            // Recalculate components to get breakdown
            $calculations = $this->calculateSalaryComponents(
                $userSalary->salary_structure_id,
                $userSalary->basic_pay
            );

            // Prepare data for view
            $breakdownData = [
                'user' => $userSalary->employee,
                'payslipType' => $userSalary->payslipType,
                'salary_structure' => $userSalary->salaryStructure,
                'basic_pay' => $userSalary->basic_pay,
                'gross_salary' => $userSalary->gross_salary,
                'total_deductions' => $userSalary->total_deductions,
                'net_salary' => $userSalary->net_salary,
                'effective_from' => $userSalary->effective_from,
                'effective_to' => $userSalary->effective_to,
                'components' => $calculations['breakdown'], // All allowances, bonuses, deductions
            ];
            return $breakdownData;
        } catch (Exception $e) {
            return ['message'=>'User Salary Not Found'];
            return redirect()->back()->with('error', 'User salary not found');
        }
    }

    // =============================================
    // ALLOWANCES CRUD
    // =============================================
    
    public function getAllowances(Request $request)
    {
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $allowances = HrAllowance::where('user_id', $request->user_id)->get();
        return response()->json($allowances);
    }
    
    public function storeAllowance(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'allowance_option_id' => 'required|exists:hr_masters,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
        ]);
        
        $allowance = HrAllowance::create([
            'user_id' => $request->user_id,
            'allowance_option_id' => $request->allowance_option_id,
            'title' => $request->title,
            'type' => $request->type,
            'amount' => $request->amount,
            'created_by_id' => Auth()->User()->id ?? 1,
        ]);
        
        return redirect()->back()->with('success', 'Allowance created successfully');
    }
    
    public function updateAllowance(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'allowance_option_id' => 'required|exists:hr_masters,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
        ]);
        
        $allowance = HrAllowance::where('user_id', $request->user_id)
                                ->findOrFail($id);
        
        $allowance->update(array_merge(
            $request->only(['allowance_option_id', 'title', 'type', 'amount']),
            ['updated_by_id' => Auth()->User()->id ?? 1]
        ));
        return redirect()->back()->with('success', 'Allowance updated successfully');
    }
    
    public function deleteAllowance(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $allowance = HrAllowance::where('user_id', $request->user_id)
                                ->findOrFail($id);
        $allowance->update(['deleted_by_id' => Auth()->User()->id ?? 1]);
        $allowance->delete(); // Soft delete
        
        return response()->json([
            'message' => 'Allowance deleted successfully'
        ]);
    }
    
    // =============================================
    // COMMISSIONS CRUD
    // =============================================
    
    public function getCommissions(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $commissions = HrCommission::where('user_id', $request->user_id)->get();
        return response()->json($commissions);
    }
    
    public function storeCommission(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'commission_type_id' => 'exists:hr_masters,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
        ]);
        
        $commission = HrCommission::create([
            'user_id' => $request->user_id,
            'commission_type_id' => $request->commission_type_id ?? null,
            'title' => $request->title,
            'type' => $request->type,
            'amount' => $request->amount,
            'created_by_id' => Auth()->User()->id ?? 1,
        ]);
        
        return redirect()->back()->with('success', 'Commission created successfully');
    }
    
    public function updateCommission(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'commission_type_id' => 'exists:hr_masters,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
        ]);
        
        $commission = HrCommission::where('user_id', $request->user_id)
                                  ->findOrFail($id);
        
        $commission->update(array_merge(
            $request->only(['commission_type_id', 'title', 'type', 'amount']),
            ['updated_by_id' => Auth()->User()->id ?? 1]
        ));
        
        return redirect()->back()->with('success', 'Commission Update successfully');
    }
    
    public function deleteCommission(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $commission = HrCommission::where('user_id', $request->user_id)
                                  ->findOrFail($id);
        $commission->update(['deleted_by_id' => Auth()->User()->id ?? 1]);
        $commission->delete();
        
        return response()->json([
            'message' => 'Commission deleted successfully'
        ]);
    }
    
    // =============================================
    // LOANS CRUD
    // =============================================
    
    public function getLoans(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $loans = HrLoan::where('user_id', $request->user_id)->get();
        return response()->json($loans);
    }
    
    public function storeLoan(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'loan_option_id' => 'required|exists:hr_masters,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
            'reason' => 'nullable|string',
        ]);
        
        $loan = HrLoan::create([
            'user_id' => $request->user_id,
            'loan_option_id' => $request->loan_option_id,
            'title' => $request->title,
            'type' => $request->type,
            'amount' => $request->amount,
            'reason' => $request->reason,
            'created_by_id' => Auth()->User()->id ?? 1,
        ]);
        
       return redirect()->back()->with('success', 'Loan created successfully');
    }
    
    public function updateLoan(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'loan_option_id' => 'required|exists:hr_masters,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
            'reason' => 'nullable|string',
        ]);
        
        $loan = HrLoan::where('user_id', $request->user_id)
                      ->findOrFail($id);
        
        $loan->update(array_merge(
            $request->only(['loan_option_id', 'title', 'type', 'amount', 'reason']),
            ['updated_by_id' => Auth()->User()->id ?? 1]
        ));
        
        return redirect()->back()->with('success', 'Loan update successfully');
    }
    
    public function deleteLoan(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $loan = HrLoan::where('user_id', $request->user_id)
                      ->findOrFail($id);
        $loan->update(['deleted_by_id' => Auth()->User()->id ?? 1]);
        $loan->delete();
        
        return response()->json([
            'message' => 'Loan deleted successfully'
        ]);
    }
    
    // =============================================
    // SATURATION DEDUCTIONS CRUD
    // =============================================
    
    public function getSaturationDeductions(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $deductions = HrSaturationDeduction::where('user_id', $request->user_id)->get();
        return response()->json($deductions);
    }
    
    public function storeSaturationDeduction(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'deduction_option_id' => 'required|exists:hr_masters,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
        ]);
        
        $deduction = HrSaturationDeduction::create([
            'user_id' => $request->user_id,
            'deduction_option_id' => $request->deduction_option_id,
            'title' => $request->title,
            'type' => $request->type,
            'amount' => $request->amount,
            'created_by_id' => Auth()->User()->id ?? 1,
        ]);
        
        return redirect()->back()->with('success', 'Saturation deduction created successfully');
    }
    
    public function updateSaturationDeduction(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'deduction_option_id' => 'required|exists:hr_masters,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
        ]);
        
        $deduction = HrSaturationDeduction::where('user_id', $request->user_id)
                                          ->findOrFail($id);
        
        $deduction->update(array_merge(
            $request->only(['deduction_option_id', 'title', 'type', 'amount']),
            ['updated_by_id' => Auth()->User()->id ?? 1]
        ));
        
        return redirect()->back()->with('success', 'Saturation deduction updated successfully');
    }
    
    public function deleteSaturationDeduction(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $deduction = HrSaturationDeduction::where('user_id', $request->user_id)
                                          ->findOrFail($id);
        $deduction->update(['deleted_by_id' => Auth()->User()->id ?? 1]);
        $deduction->delete();
        
        return response()->json([
            'message' => 'Saturation deduction deleted successfully'
        ]);
    }
    
    // =============================================
    // OTHER PAYMENTS CRUD
    // =============================================
    
    public function getOtherPayments(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $payments = HrOtherPayment::where('user_id', $request->user_id)->get();
        return response()->json($payments);
    }
    
    public function storeOtherPayment(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:fixed,percentage',
            'amount' => 'required|numeric|min:0',
        ]);
        
        $payment = HrOtherPayment::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'type' => $request->type,
            'amount' => $request->amount,
            'created_by_id' => Auth()->User()->id ?? 1,
        ]);
        
        return redirect()->back()->with('success', 'Other Payment insert successfully');
    }
    
    public function updateOtherPayment(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'sometimes|string|max:255',
            'type' => 'sometimes|string|in:fixed,percentage',
            'amount' => 'sometimes|numeric|min:0',
        ]);
        
        $payment = HrOtherPayment::where('user_id', $request->user_id)
                                 ->findOrFail($id);
        
        $payment->update(array_merge(
            $request->only(['title', 'type', 'amount']),
            ['updated_by_id' => Auth()->User()->id ?? 1]
        ));
        
        return redirect()->back()->with('success', 'Other Payment updated successfully');
    }
    
    public function deleteOtherPayment(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $payment = HrOtherPayment::where('user_id', $request->user_id)
                                 ->findOrFail($id);
        $payment->update(['deleted_by_id' => Auth()->User()->id ?? 1]);
        $payment->delete();
        
        return response()->json([
            'message' => 'Other payment deleted successfully'
        ]);
    }
    
    // =============================================
    // OVERTIME CRUD
    // =============================================
    
    public function getOvertime(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $overtime = HrOvertime::where('user_id', $request->user_id)->get();
        return response()->json($overtime);
    }
    
    public function storeOvertime(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'number_of_days' => 'required|integer|min:0',
            'hours' => 'required|numeric|min:0',
            'rate' => 'required|numeric|min:0',
        ]);
        
        $overtime = HrOvertime::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'number_of_days' => $request->number_of_days,
            'hours' => $request->hours,
            'rate' => $request->rate,
            'created_by_id' => Auth()->User()->id ?? 1,
        ]);
        
        return redirect()->back()->with('success', 'Overtime created successfully');
    }
    
    public function updateOvertime(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'sometimes|string|max:255',
            'number_of_days' => 'sometimes|integer|min:0',
            'hours' => 'sometimes|numeric|min:0',
            'rate' => 'sometimes|numeric|min:0',
        ]);
        
        $overtime = HrOvertime::where('user_id', $request->user_id)
                              ->findOrFail($id);
        
        $overtime->update(array_merge(
            $request->only(['title', 'number_of_days', 'hours', 'rate']),
            ['updated_by_id' => Auth()->User()->id ?? 1]
        ));
        
        return redirect()->back()->with('success', 'Overtime update successfully');
    }
    
    public function deleteOvertime(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $overtime = HrOvertime::where('user_id', $request->user_id)
                              ->findOrFail($id);
        $overtime->update(['deleted_by_id' => Auth()->User()->id ?? 1]);
        $overtime->delete();
        
        return response()->json([
            'message' => 'Overtime deleted successfully'
        ]);
    }
    
    // =============================================
    // GET ALL SALARY COMPONENTS (Your existing code)
    // =============================================
    
    public function getSalaryComponents(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        
        $userId = $request->user_id;
        
        $data = [];
        $data['allowance']            = HrAllowance::where('user_id', $userId)->get();
        $data['commission']           = HrCommission::where('user_id', $userId)->get();
        $data['loan']                 = HrLoan::where('user_id', $userId)->get();
        $data['saturation_deduction'] = HrSaturationDeduction::where('user_id', $userId)->get();
        $data['other_payment']        = HrOtherPayment::where('user_id', $userId)->get();
        $data['overtime']             = HrOvertime::where('user_id', $userId)->get();
        $data['user_salary']          = UserSalary::where('user_id', $userId)->first();
        $data['payslips']             = UserPayslip::where('user_id', $userId)->get();
        $data['payslip_components']   = UserPayslipComponent::whereIn(
            'payslip_id',
            UserPayslip::where('user_id', $userId)->pluck('id')
        )->get();
        
        return response()->json($data);
    }
    


}