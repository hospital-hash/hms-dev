<?php

namespace App\Http\Controllers\HR_Payroll;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserLeave;
use App\Models\HR_Payroll\{
    UserLeaveRequest, UserLeaveApproval, HrMaster
};


use App\Http\Requests\StoreLeaveRequest;
use App\Http\Requests\UpdateLeaveRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class LeaveRequestController extends Controller
{
    /**
     * Display employee's leave requests
     */
    public function index($id='', $employee_code='')
    {
        try {
            $id = ($id==true) ? $id : Auth()->User()->id;
            $user = User::where('id', $id)
                ->firstOrFail();
            $employee_code = $user->employee_code;
            
            // Get user's leave balances
            $user_leaves = UserLeave::where('user_id', $id)
                ->where('status', 'active')
                ->with('leaveType')
                ->get();
          
            // Get user's leave requests
            $leave_requests = UserLeaveRequest::where('user_id', $id)
                // ->with(['leaveType', 'approvals.approver'])
                ->orderBy('created_at', 'desc')
                ->get();
            // Get leave types for dropdown (only those allocated to user)
            $leave_types = $user_leaves->pluck('leaveType')->unique('id');

            $page_title = "Leave Management - {$user->name}";
            $userid = $id;
            return view('hr_payroll.leave_management.index', compact(
                'user',
                'user_leaves',
                'leave_requests',
                'leave_types',
                'page_title',
                'userid',
                'employee_code'
            ));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Employee not found');
        }
    }

    /**
     * Store a newly created leave request
     */
    public function store(StoreLeaveRequest $request, $id, $employee_code)
    {
        DB::beginTransaction();
        try {
            // Get user leave balance
            $userLeave = UserLeave::where('user_id', $id)
                ->where('leave_type_id', $request->leave_type_id)
                ->where('status', 'active')
                ->first();

            if (!$userLeave) {
                return redirect()->back()->with('error', 'This leave type is not allocated to you');
            }

            // Check remaining balance
            if ($userLeave->remaining_days < $request->total_days) {
                return redirect()->back()->with('error', "Insufficient leave balance. Available: {$userLeave->remaining_days} days");
            }

            // Check date validity
            // $currentDate = Carbon::now()->format('Y-m-d');
            // if ($userLeave->valid_from && $userLeave->valid_to) {
            //     if ($currentDate < $userLeave->valid_from || $currentDate > $userLeave->valid_to) {
            //         return redirect()->back()->with('error', 'Leave allocation period has expired');
            //     }
            // }

            // Check for overlapping leaves
            $overlapping = UserLeaveRequest::where('user_id', $id)
                ->whereIn('status', ['pending', 'approved'])
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                        ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                        ->orWhere(function ($q) use ($request) {
                            $q->where('start_date', '<=', $request->start_date)
                                ->where('end_date', '>=', $request->end_date);
                        });
                })
                ->exists();

            if ($overlapping) {
                return redirect()->back()->with('error', 'You already have a leave request for these dates');
            }

            // Calculate total days (server-side calculation)
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
            
            // Calculate days including both start and end date
            $totalDays = $startDate->diffInDays($endDate) + 1;
            
            // Handle half day (only if start and end dates are same)
            if ($request->is_half_day && $startDate->eq($endDate)) {
                $totalDays = 0.5;
            }

            // Re-check remaining balance with calculated days
            if ($userLeave->remaining_days < $totalDays) {
                return redirect()->back()->with('error', "Insufficient leave balance. Available: {$userLeave->remaining_days} days, Requested: {$totalDays} days");
            }

            // Handle file upload
            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $attachmentPath = $request->file('attachment')->store('leave_attachments', 'public');
            }

            // Create leave request
            $leaveRequest = UserLeaveRequest::create([
                'user_id' => $id,
                'leave_type_id' => $request->leave_type_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_days' => $totalDays, // Use server-calculated value
                'reason' => $request->reason,
                'status' => 'pending',
                'current_approval_level' => 1,
                'attachment_path' => $attachmentPath,
                'created_by_id' => Auth::id(),
            ]);

            // Create approval record (Level 1 - single approval)
            UserLeaveApproval::create([
                'leave_request_id' => $leaveRequest->id,
                'approver_id' => Auth::id(), // Will be updated by actual approver
                'approval_level' => 1,
                'status' => 'pending',
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Leave request submitted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to submit leave request: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource
     */
    public function edit($id, $employee_code, $leave_id)
    {
        try {
            $leaveRequest = UserLeaveRequest::where('id', $leave_id)
                ->where('user_id', $id)
                ->where('status', 'pending')
                ->firstOrFail();

            $user = User::findOrFail($id);
            $user_leaves = UserLeave::where('user_id', $id)
                ->where('status', 'active')
                ->with('leaveType')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $leaveRequest,
                'user_leaves' => $user_leaves
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Leave request not found or cannot be edited'
            ], 404);
        }
    }

    /**
     * Update the specified leave request
     */
    public function update(UpdateLeaveRequest $request, $id, $employee_code, $leave_id)
    {
        DB::beginTransaction();
        try {
            $leaveRequest = UserLeaveRequest::where('id', $leave_id)
                ->where('user_id', $id)
                ->where('status', 'pending')
                ->firstOrFail();

            // Get user leave balance
            $userLeave = UserLeave::where('user_id', $id)
                ->where('leave_type_id', $request->leave_type_id)
                ->where('status', 'active')
                ->first();

            if (!$userLeave) {
                return redirect()->back()->with('error', 'This leave type is not allocated to you');
            }

            // Check for overlapping leaves (excluding current request)
            $overlapping = UserLeaveRequest::where('user_id', $id)
                ->where('id', '!=', $leave_id)
                ->whereIn('status', ['pending', 'approved'])
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                        ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                        ->orWhere(function ($q) use ($request) {
                            $q->where('start_date', '<=', $request->start_date)
                                ->where('end_date', '>=', $request->end_date);
                        });
                })
                ->exists();

            if ($overlapping) {
                return redirect()->back()->with('error', 'You already have a leave request for these dates');
            }

            // Calculate total days (server-side calculation)
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
            
            // Calculate days including both start and end date
            $totalDays = $startDate->diffInDays($endDate) + 1;
            
            // Handle half day (only if start and end dates are same)
            if ($request->is_half_day && $startDate->eq($endDate)) {
                $totalDays = 0.5;
            }

            // Re-check remaining balance with calculated days
            if ($userLeave->remaining_days < $totalDays) {
                return redirect()->back()->with('error', "Insufficient leave balance. Available: {$userLeave->remaining_days} days, Requested: {$totalDays} days");
            }

            // Handle file upload
            if ($request->hasFile('attachment')) {
                // Delete old file if exists
                if ($leaveRequest->attachment_path) {
                    Storage::disk('public')->delete($leaveRequest->attachment_path);
                }
                $leaveRequest->attachment_path = $request->file('attachment')->store('leave_attachments', 'public');
            }

            // Update leave request
            $leaveRequest->update([
                'leave_type_id' => $request->leave_type_id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_days' => $totalDays, // Use server-calculated value
                'reason' => $request->reason,
                'updated_by_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Leave request updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to update leave request: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified leave request
     */
    public function destroy($id, $employee_code, $leave_id)
    {
        DB::beginTransaction();
        try {
            $leaveRequest = UserLeaveRequest::where('id', $leave_id)
                ->where('user_id', $id)
                ->where('status', 'pending')
                ->firstOrFail();

            // Delete attachment if exists
            if ($leaveRequest->attachment_path) {
                Storage::disk('public')->delete($leaveRequest->attachment_path);
            }

            // Delete approval records
            UserLeaveApproval::where('leave_request_id', $leave_id)->delete();

            // Delete leave request
            $leaveRequest->delete();

            DB::commit();
            return redirect()->back()->with('success', 'Leave request deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to delete leave request: ' . $e->getMessage());
        }
    }

    /**
     * Cancel a pending leave request
     */
    public function cancel($id, $employee_code, $leave_id)
    {
        DB::beginTransaction();
        try {
            $leaveRequest = UserLeaveRequest::where('id', $leave_id)
                ->where('user_id', $id)
                ->where('status', 'pending')
                ->firstOrFail();

            $leaveRequest->update([
                'status' => 'cancelled',
                'updated_by_id' => Auth()->User()->id,
            ]);

            // Update approval records
            UserLeaveApproval::where('leave_request_id', $leave_id)
                ->update(['status' => 'cancelled']);

            DB::commit();
            return redirect()->back()->with('success', 'Leave request cancelled successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to cancel leave request: ' . $e->getMessage());
        }
    }

    /**
     * Display all pending leave requests for approval
     */
    public function approvalIndex(Request $request)
    {
        $query = UserLeaveRequest::with(['user', 'leaveType'])
            ->where('status', 'pending');

        // If user_id is provided, filter by specific user
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        $leave_requests = $query->orderBy('created_at', 'desc')->get();
        $page_title = "Leave Approvals";

        return view('hr_payroll.leave_management.leave_approvals', compact('leave_requests', 'page_title'));
    }

    /**
     * Approve a leave request
     */
    public function approve(Request $request, $id, $employee_code, $leave_id)
    {
        $request->validate([
            'comments' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $leaveRequest = UserLeaveRequest::where('id', $leave_id)
                ->where('status', 'pending')
                ->firstOrFail();

            // Get approval record
            $approval = UserLeaveApproval::where('leave_request_id', $leave_id)
                ->where('approval_level', 1)
                ->where('status', 'pending')
                ->first();

            if (!$approval) {
                return redirect()->back()->with('error', 'Approval record not found');
            }

            // Update approval record
            $approval->update([
                'approver_id' => Auth()->User()->id,
                'status' => 'approved',
                'comments' => $request->comments,
                'approved_at' => now(),
            ]);

            // Update leave request
            $leaveRequest->update([
                'status' => 'approved',
                'approved_at' => now(),
                'updated_by_id' => Auth()->User()->id,
            ]);

            // Update user leave balance
            $userLeave = UserLeave::where('user_id', $leaveRequest->user_id)
                ->where('leave_type_id', $leaveRequest->leave_type_id)
                ->where('status', 'active')
                ->first();

            if ($userLeave) {
                $userLeave->update([
                    'used_days' => $userLeave->used_days + $leaveRequest->total_days,
                    'remaining_days' => $userLeave->remaining_days - $leaveRequest->total_days,
                    'updated_by_id' => Auth()->User()->id,
                ]);
            }

            DB::commit();
            return redirect()->back()->with('success', 'Leave request approved successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to approve leave request: ' . $e->getMessage());
        }
    }

    /**
     * Reject a leave request
     */
    public function reject(Request $request, $id, $employee_code, $leave_id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $leaveRequest = UserLeaveRequest::where('id', $leave_id)
                ->where('status', 'pending')
                ->firstOrFail();

            // Get approval record
            $approval = UserLeaveApproval::where('leave_request_id', $leave_id)
                ->where('approval_level', 1)
                ->where('status', 'pending')
                ->first();

            if (!$approval) {
                return redirect()->back()->with('error', 'Approval record not found');
            }

            // Update approval record
            $approval->update([
                'approver_id' => Auth()->User()->id,
                'status' => 'rejected',
                'comments' => $request->rejection_reason,
                'approved_at' => now(),
            ]);

            // Update leave request
            $leaveRequest->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
                'updated_by_id' => Auth()->User()->id,
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Leave request rejected');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to reject leave request: ' . $e->getMessage());
        }
    }

    /**
     * Calculate total days between two dates
     */
    public function calculateDays(Request $request)
    {
        try {
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->end_date);
            
            // Add 1 to include both start and end dates
            $totalDays = $startDate->diffInDays($endDate) + 1;
            
            // Handle half day
            if ($request->is_half_day) {
                $totalDays = 0.5;
            }

            return response()->json([
                'success' => true,
                'total_days' => $totalDays
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid dates'
            ], 400);
        }
    }
}