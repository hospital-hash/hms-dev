<?php

namespace App\Models\IPD;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\IPD\IPD_Consultation;
use App\Models\User;

class IpdManualService extends Model
{
    use HasFactory;

    use HasFactory;

    protected $fillable = [
        'ipd_consult_id',
        'status',
        'created_by',
        'approved_by',
    ];

    public function ipdConsultation()
    {
        return $this->belongsTo(IPD_Consultation::class, 'ipd_consult_id');
    }

    public function carts()
    {
        return $this->hasMany(IpdManualServiceCart::class, 'ipd_manual_service_id');
    }
    public function getActiveCarts()
    {
        return $this->hasMany(IpdManualServiceCart::class, 'ipd_manual_service_id')->where('status', 1);
    }
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    static function getCartitemByipid($id)
    {
        $query = IpdManualService::join('ipd_manual_service_carts','ipd_manual_services.id','=','ipd_manual_service_carts.ipd_manual_service_id')
                 ->where(['ipd_manual_services.ipd_consult_id'=>$id,'ipd_manual_services.status'=>1])
                 ->select(
                    'ipd_manual_service_carts.*',
                    'ipd_manual_services.ipd_consult_id',
                )
                ->get();
        return $query;
    }
    static function getActiveServicesWithCartsByIpid($id)
    {
        return self::with(['getActiveCarts','ipdConsultation'])->where(['status'=>1,'ipd_consult_id'=>$id])->get();
    }
    

    /**
     * Reusable Query: Count all manual service bills by patient
     * Joins through ipd_consultations to get patient
     * Count ALL statuses (no filter)
     * 
     * @param string $patientCode
     * @return int
     */
    public static function countBillsByPatient($patientCode)
    {
        return self::join('ipd_consultations', 'ipd_manual_services.ipd_consult_id', '=', 'ipd_consultations.id')
            ->where('ipd_consultations.member_code', $patientCode)
            ->count();
    }
    
    /**
     * Reusable Query: Count manual services by status
     * For future use when filtering by status
     * 
     * @param string $patientCode
     * @param mixed $status - Single status or array of statuses
     * @return int
     */
    public static function countByStatus($patientCode, $status)
    {
        $query = self::join('ipd_consultations', 'ipd_manual_services.ipd_consult_id', '=', 'ipd_consultations.id')
            ->where('ipd_consultations.member_code', $patientCode);
        
        if (is_array($status)) {
            $query->whereIn('ipd_manual_services.status', $status);
        } else {
            $query->where('ipd_manual_services.status', $status);
        }
        
        return $query->count();
    }
    
    /**
     * Reusable Query: Count approved manual services
     * For future use
     * 
     * @param string $patientCode
     * @return int
     */
    public static function countApprovedByPatient($patientCode)
    {
        return self::join('ipd_consultations', 'ipd_manual_services.ipd_consult_id', '=', 'ipd_consultations.id')
            ->where('ipd_consultations.member_code', $patientCode)
            ->where('ipd_manual_services.status', 1)
            ->count();
    }
    
    /**
     * Reusable Query: Count cancelled manual services
     * For future use
     * 
     * @param string $patientCode
     * @return int
     */
    public static function countCancelledByPatient($patientCode)
    {
        return self::join('ipd_consultations', 'ipd_manual_services.ipd_consult_id', '=', 'ipd_consultations.id')
            ->where('ipd_consultations.member_code', $patientCode)
            ->where('ipd_manual_services.status', 3)
            ->count();
    }
    
    /**
     * Reusable Query: Get all manual services by patient
     * 
     * @param string $patientCode
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getByPatient($patientCode)
    {
        return self::join('ipd_consultations', 'ipd_manual_services.ipd_consult_id', '=', 'ipd_consultations.id')
            ->where('ipd_consultations.member_code', $patientCode)
            ->select('ipd_manual_services.*')
            ->orderBy('ipd_manual_services.created_at', 'desc')
            ->get();
    }
    
    /**
     * Reusable Query: Get paginated manual services by patient
     * 
     * @param string $patientCode
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public static function getPaginatedByPatient($patientCode, $perPage = 10)
    {
        return self::join('ipd_consultations', 'ipd_manual_services.ipd_consult_id', '=', 'ipd_consultations.id')
            ->where('ipd_consultations.member_code', $patientCode)
            ->select('ipd_manual_services.*')
            ->orderBy('ipd_manual_services.created_at', 'desc')
            ->paginate($perPage);
    }
    
    /**
     * Reusable Query: Get manual services with cart items
     * Future use: For listing service details
     * 
     * @param string $patientCode
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getWithCartItems($patientCode)
    {
        return self::join('ipd_consultations', 'ipd_manual_services.ipd_consult_id', '=', 'ipd_consultations.id')
            ->where('ipd_consultations.member_code', $patientCode)
            ->with('manualServiceCarts')
            ->select('ipd_manual_services.*')
            ->orderBy('ipd_manual_services.created_at', 'desc')
            ->get();
    }
    
    /**
     * Reusable Query: Check if patient has manual services
     * 
     * @param string $patientCode
     * @return bool
     */
    public static function hasServices($patientCode)
    {
        return self::join('ipd_consultations', 'ipd_manual_services.ipd_consult_id', '=', 'ipd_consultations.id')
            ->where('ipd_consultations.member_code', $patientCode)
            ->exists();
    }
    


}
