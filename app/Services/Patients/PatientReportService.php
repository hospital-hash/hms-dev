<?php

namespace App\Services\Patients;

use App\Models\Patient;
use App\Models\OPD\{
    OPD_Consultation,
    OPD_Service,
    OpdPackage,
    OPD_transaction
};
use App\Models\IPD\{
    IPD_Consultation,
    IpdManualService,
    IPD_service,
    IpdTpaPackage
};
use App\Models\OT\Ot_charge_post;

use App\Models\Laboratory\Lab_report_authorized;
use App\Models\Diagnostic\Diagnostic_reporting;

use App\Models\Pharmacy\{
    Ph_sales_cart,
    Ph_intra_store_issue_to_patient_cart
};
use App\Models\MRD\NursingCareIpdPharmacyCart;

class PatientReportService
{
    /**
     * Get patient basic info and all department counts
     * 
     * @param string $uhid - Patient UHID (patient_code)
     * @return array
     */
    public function getPatientCounts($uhid)
    {
        // Get patient using reusable model method
        $patient = Patient::findByUhid($uhid);
        
        if (!$patient) {
            return [
                'success' => false,
                'message' => 'Patient not found'
            ];
        }
        
        // Get patient_code for queries
        $patientCode = $patient->patient_code;
        
        // ==========================================
        // DEPARTMENT COUNTS
        // ==========================================
        $opdCount = OPD_Consultation::countByPatient($patientCode);
        $ipdCount = IPD_Consultation::countByPatient($patientCode);
        $wardCount = IPD_Consultation::countWardsByPatient($patientCode);
        $labCount = Lab_report_authorized::countByPatient($patientCode);
        $diagnosticCount = Diagnostic_reporting::countByPatient($patientCode);

        // Pharmacy Count (combine 3 tables) - Like Bills
        $pharmacySalesCount = Ph_sales_cart::countByPatient($patientCode);
        $pharmacyIntraStoreCount = Ph_intra_store_issue_to_patient_cart::countByPatient($patientCode);
        $pharmacyNursingCount = NursingCareIpdPharmacyCart::countByPatient($patientCode);
        $pharmacyCount = $pharmacySalesCount + $pharmacyIntraStoreCount + $pharmacyNursingCount;
        
        
        // ==========================================
        // OPD BILLING COUNTS
        // ==========================================
        $opdConsultationCount = $opdCount;
        $opdServiceCount = OPD_Service::countBillsByPatient($patientCode);
        $opdPackageCount = OpdPackage::countBillsByPatient($patientCode);
        
        // Total OPD Bills
        $totalOpdBills = $opdConsultationCount + $opdServiceCount + $opdPackageCount;
        
        // ==========================================
        // IPD BILLING COUNTS
        // ==========================================
        $ipdManualServiceCount = IpdManualService::countBillsByPatient($patientCode);
        $otChargeCount = Ot_charge_post::countBillsByPatient($patientCode);
        $ipdServiceCount = IPD_Service::countBillsByPatient($patientCode);
        $ipdTpaPackageCount = IpdTpaPackage::countBillsByPatient($patientCode);
        
        // Total IPD Bills (NOT including ipd_consultations)
        $totalIpdBills = $ipdManualServiceCount + $otChargeCount + $ipdServiceCount + $ipdTpaPackageCount;
        
        // ==========================================
        // TOTAL BILLS (OPD + IPD)
        // ==========================================
        $totalBills = $totalOpdBills + $totalIpdBills;
        
        // ==========================================
        // TRANSACTION SUMMARY (OPD)
        // ==========================================
        $transactionSummary = OPD_Transaction::getTransactionSummaryByPatient($patientCode);
        
        // ==========================================
        // FORMAT AND RETURN
        // ==========================================
        return [
            'success' => true,
            'patient' => [
                'uhid' => $patient->patient_code,
                'name' => $patient->fullName(),
                'age' => $patient->age ?? '-',
                'gender' => $patient->gender_id ?? '-',
                'mobile' => $patient->mobile ?? '-',
                'city' => $patient->city_id ?? '-'
            ],
            'counts' => [
                'opd' => $opdCount,
                'ipd' => $ipdCount,
                'ward' => $wardCount,
                'bills' => $totalBills,  // OPD + IPD combined
                'lab' => $labCount,           
                'diagnostic' => $diagnosticCount,   
                'pharmacy' => $pharmacyCount       // sale + intra store issue + nursing issue
            ],
            'opd_billing' => [
                'consultations' => $opdConsultationCount,
                'services' => $opdServiceCount,
                'packages' => $opdPackageCount,
                'total' => $totalOpdBills
            ],
            'ipd_billing' => [
                'manual_services' => $ipdManualServiceCount,
                'ot_charges' => $otChargeCount,
                'services' => $ipdServiceCount,
                'tpa_packages' => $ipdTpaPackageCount,
                'total' => $totalIpdBills
            ],
            'billing_summary' => [
                'total_opd_bills' => $totalOpdBills,
                'total_ipd_bills' => $totalIpdBills,
                'grand_total' => $totalBills
            ],
            'transactions' => [
                'payment_count' => $transactionSummary['payment_count'],
                'refund_count' => $transactionSummary['refund_count'],
                'total_transactions' => $transactionSummary['total_transactions'],
                'total_payment_amount' => number_format($transactionSummary['total_payment_amount'], 2, '.', ''),
                'total_refund_amount' => number_format($transactionSummary['total_refund_amount'], 2, '.', ''),
                'net_amount' => number_format($transactionSummary['net_amount'], 2, '.', '')
            ]
        ];
    }
    
    /**
     * Get specific department details
     * 
     * @param string $uhid
     * @param string $department
     * @return array
     */
    public function getDepartmentData($uhid, $department)
    {
        // Verify patient exists
        if (!Patient::existsByUhid($uhid)) {
            return [
                'success' => false,
                'message' => 'Patient not found'
            ];
        }
        
        // Get patient
        $patient = Patient::findByUhid($uhid);
        $patientCode = $patient->patient_code;
        
        // Get department specific data
        switch($department) {
            case 'opd':
                $data = OPD_Consultation::getPaginatedByPatient($patientCode, 10);
                break;
                
            case 'ipd':
                $data = IPD_Consultation::getPaginatedByPatient($patientCode, 10);
                break;
                
            case 'ward':
                $data = IPD_Consultation::getPaginatedByPatient($patientCode, 10);
                break;
                
            case 'bills':
                // Get all billing data (OPD + IPD)
                $data = [
                    'opd' => [
                        'consultations' => OPD_Consultation::getPaginatedByPatient($patientCode, 10),
                        'services' => OPD_Service::getPaginatedByPatient($patientCode, 10),
                        'packages' => OpdPackage::getPaginatedByPatient($patientCode, 10)
                    ],
                    'ipd' => [
                        'manual_services' => IpdManualService::getPaginatedByPatient($patientCode, 10),
                        'ot_charges' => Ot_charge_post::getPaginatedByPatient($patientCode, 10),
                        'services' => IPD_Service::getPaginatedByPatient($patientCode, 10),
                        'tpa_packages' => IpdTpaPackage::getPaginatedByPatient($patientCode, 10)
                    ],
                    'transactions' => [
                        'payments' => OPD_Transaction::getPaginatedPaymentsByPatient($patientCode, 10),
                        'refunds' => OPD_Transaction::getPaginatedRefundsByPatient($patientCode, 10)
                    ]
                ];
                break;

            case 'lab':  // ← ADD THIS
                $data = Lab_report_authorized::getPaginatedByPatient($patientCode, 10);
                break;

            case 'diagnostic':  // ← ADD THIS
                $data = Diagnostic_reporting::getPaginatedByPatient($patientCode, 10);
                break;

            case 'pharmacy':  // ← ADD THIS (like bills structure)
                $data = [
                    'sales' => Ph_sales_cart::getPaginatedByPatient($patientCode, 10),
                    'intra_store' => Ph_intra_store_issue_to_patient_cart::getPaginatedByPatient($patientCode, 10),
                    'nursing' => NursingCareIpdPharmacyCart::getPaginatedByPatient($patientCode, 10),
                    // Summary for display
                    'summary' => [
                        'sales_count' => Ph_sales_cart::countByPatient($patientCode),
                        'sales_amount' => Ph_sales_cart::getTotalAmountByPatient($patientCode),
                        'sales_discount' => Ph_sales_cart::getTotalDiscountByPatient($patientCode),
                        'intra_store_count' => Ph_intra_store_issue_to_patient_cart::countByPatient($patientCode),
                        'intra_store_amount' => Ph_intra_store_issue_to_patient_cart::getTotalAmountByPatient($patientCode),
                        'nursing_count' => NursingCareIpdPharmacyCart::countByPatient($patientCode)
                    ]
                ];
                break;
                
            default:
                $data = [];
        }
        return [
            'success' => true,
            'department' => $department,
            'uhid' => $uhid,
            'data' => $data
        ];
    }
}