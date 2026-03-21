<?php

namespace App\Http\Controllers\Admin\Transactions;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Admin\{
    ServiceMasterApproval,
    TPA_Master,
    Service_master,
};
use App\Models\{
    ExpenseHead,
};
use App\Models\IPD\Ward_master;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApprovalController extends Controller
{
    function service_master_approval($id='',$uuid='')
    {
        $page_data = get_current_page_data();
        $page_data['results'] = ServiceMasterApproval::where(['status'=>0])->get();
        if(($id!='') & ($uuid!=''))
        {
            $page_data['row'] = ServiceMasterApproval::where(['status'=>0,'uuid'=>$uuid])->first();
            $page_data['wards']    = Ward_master::where('status', 1)->get();    // columns
            $page_data['companies'] = TPA_Master::where('status', 1)->get();    // rows
            $newSocServices = $page_data['row']->new_soc_services;

            $page_data['socData'] = collect(
                is_array($newSocServices)
                    ? $newSocServices
                    : json_decode($newSocServices, true) ?? []
            );
            $oldSocServices = $page_data['row']->old_soc_services;

            $page_data['oldSocData'] = collect(
                is_array($oldSocServices)
                    ? $oldSocServices
                    : json_decode($oldSocServices, true) ?? []
            );
        }
        return view('admin/transaction/approvals/service_master_approval',$page_data);
    }

    function service_master_approval_store(Request $request)
    {
        $rules = [
            'id'      => 'required|integer',
            'uuid'    => 'required|string',
            'remarks' => 'required|string',
            'submit'  => 'required|in:accept,reject',
        ];

        $request->validate($rules);

        DB::beginTransaction();

        try {
            // ─── Fetch Approval Record ────────────────────────────────
            $approval = ServiceMasterApproval::where([
                'id'     => $request->id,
                'uuid'   => $request->uuid,
                'status' => ServiceMasterApproval::STATUS_PENDING,
            ])->first();

            if (!$approval) {
                return redirect()->back()->with('error', 'Approval record not found or already processed!');
            }

            // ─── Common approval meta ─────────────────────────────────
            $approvalMeta = [
                'approved_by_id'   => auth()->id(),
                'approved_by_name' => auth()->user()->name,
                'approved_at'      => now(),
                'remarks'          => $request->remarks,
            ];

            // ─── Route to correct action handler ─────────────────────
            if ($approval->action === ServiceMasterApproval::ACTION_STORE) {

                // =====================================================
                // INSERT ACTION
                // =====================================================
                if ($request->submit == 'accept') {

                    // 1. Update service_master status to active
                    Service_master::where('service_master_approval_id', $approval->id)
                        ->update(['status' => 1]);

                    // 2. Update soc_services status to active
                    DB::table('soc_services')
                        ->where('service_master_approval_id', $approval->id)
                        ->update(['status' => 1]);

                    // 3. Update approval record
                    $approval->update(array_merge($approvalMeta, [
                        'status' => ServiceMasterApproval::STATUS_APPROVED,
                    ]));

                    DB::commit();
                    return redirect('admin/transaction/approval/service-master-approval')
                        ->with('success', 'Service Master Approved Successfully!');

                } else {

                    // 1. Delete soc_services first (child records)
                    DB::table('soc_services')
                        ->where('service_master_approval_id', $approval->id)
                        ->delete();

                    // 2. Delete service_master records
                    Service_master::where('service_master_approval_id', $approval->id)
                        ->delete();

                    // 3. Update approval record
                    $approval->update(array_merge($approvalMeta, [
                        'status' => ServiceMasterApproval::STATUS_REJECTED,
                    ]));

                    DB::commit();
                    return redirect('admin/transaction/approval/service-master-approval')
                        ->with('success', 'Service Master Rejected & Records Deleted Successfully!');
                }

            } elseif ($approval->action === ServiceMasterApproval::ACTION_UPDATE) {

                // =====================================================
                // UPDATE ACTION — coming soon
                // =====================================================

            } elseif ($approval->action === ServiceMasterApproval::ACTION_DELETE) {

                // =====================================================
                // DELETE ACTION — coming soon
                // =====================================================

            } else {
                return redirect()->back()->with('error', 'Invalid action type!');
            }

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Service Master Approval Error: ' . $e->getMessage(), [
                'id'    => $request->id,
                'uuid'  => $request->uuid,
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->with('error', 'Error processing approval: ' . $e->getMessage());
        }
    }
}
