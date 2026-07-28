<?php

namespace App\Services;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Jobs\SendLeaveAppliedMailJob;
use App\Jobs\SendLeaveApprovedMailJob;
use App\Jobs\SendLeaveRejectedMailJob;
use App\Services\NotificationService;

class LeaveRequestService
{


private MailService $mailService;
public function __construct(
        MailService $mailService,
        private NotificationService $notificationService
    ) {
        $this->mailService = $mailService;
        $this->notificationService=$notificationService;
    }

/**
 * Get active employee by ID.
 *
 * @param int $employeeId
 * @return object
 * @throws Exception
 */
private function getEmployee(
    int $employeeId
): object {

    $employee = DB::table('employees')
        ->where('id', $employeeId)
        ->where('status', true)
        ->first();

    if (!$employee) {

        throw new Exception(
            'Employee not found or inactive.'
        );

    }

    return $employee;

}

/**
 * Get active leave type by ID.
 *
 * @param int $leaveTypeId
 * @return object
 * @throws Exception
 */
private function getLeaveType(
    int $leaveTypeId
): object
{
    $leaveType = DB::table('leave_types')
        ->where('id', $leaveTypeId)
        ->where('status', true)
        ->first();

    if (!$leaveType) {

        throw new Exception(
            'Leave type not found or inactive.'
        );

    }

    return $leaveType;
}

/**
 * Check if employee already has a leave request
 * that overlaps with the requested period.
 *
 * @param int $employeeId
 * @param string $startDate
 * @param string $endDate
 * @return void
 * @throws Exception
 */
private function checkOverlappingLeave(
    int $employeeId,
    string $startDate,
    string $endDate
): void {

    $overlappingLeave = DB::table('leave_requests')
        ->where('employee_id', $employeeId)
        ->whereIn('status', [
            'PENDING',
            'APPROVED'
        ])
        ->where(function ($query) use ($startDate, $endDate) {

            $query->where('start_date', '<=', $endDate)
                  ->where('end_date', '>=', $startDate);

        })
        ->first();

    if ($overlappingLeave) {

        throw new Exception(
            'You already have a leave request for the selected dates.'
        );

    }

}

private function calculateLeaveDays(
    string $startDate,
    string $endDate,
    bool $isHalfDay
): float {

    $period = CarbonPeriod::create(
        $startDate,
        $endDate
    );

    $leaveDays = 0;

    $holidays = DB::table('holidays')
        ->where('status', true)
        ->pluck('holiday_date')
        ->toArray();

    foreach ($period as $date) {

        if ($date->isSaturday()) {

            continue;

        }

        if ($date->isSunday()) {

            continue;

        }

        if (in_array(
            $date->format('Y-m-d'),
            $holidays
        )) {

            continue;

        }

        $leaveDays++;

    }

    if ($isHalfDay) {

        return 0.5;

    }

    return $leaveDays;

}

/**
 * Validate calculated leave days.
 *
 * @param float $leaveDays
 * @return void
 * @throws Exception
 */
private function validateLeaveDays(
    float $leaveDays
): void {

    if ($leaveDays <= 0) {

        throw new Exception(
            'No working days found in the selected leave period.'
        );

    }

}

/**
 * Validate medical certificate requirement.
 *
 * @param object $leaveType
 * @param array $data
 * @return void
 * @throws Exception
 */
private function validateMedicalCertificate(
    object $leaveType,
    array $data
): void {

    if (!$leaveType->requires_medical_certificate) {
        return;
    }

    if (empty($data['medical_certificate'])) {
        throw new Exception(
            'Medical certificate is required for this leave type.'
        );
    }

    $file = $data['medical_certificate'];

    if (!$file->isValid()) {
        throw new Exception(
            'Medical certificate upload failed.'
        );
    }

    $allowedExtensions = [
        'pdf',
        'jpg',
        'jpeg',
        'png'
    ];

    if (!in_array(
        strtolower($file->getClientOriginalExtension()),
        $allowedExtensions
    )) {

        throw new Exception(
            'Only PDF, JPG, JPEG and PNG files are allowed.'
        );

    }

    if ($file->getSize() > (2 * 1024 * 1024)) {

        throw new Exception(
            'Medical certificate must not exceed 2 MB.'
        );

    }

}

//uploading medical certificate(new)
private function uploadMedicalCertificate(
    array $data
): ?string
{

    if (empty($data['medical_certificate'])) {
        return null;
    }

    return $data['medical_certificate']->store(
        'medical-certificates',
        'public'
    );

}

/**
 * Validate employee leave balance.
 *
 * @param int $employeeId
 * @param int $leaveTypeId
 * @param float $leaveDays
 * @return void
 * @throws Exception
 */
private function validateLeaveBalance(
    int $employeeId,
    int $leaveTypeId,
    float $leaveDays
): void {

    $leaveBalance = DB::table('employee_leave_balances')
        ->where('employee_id', $employeeId)
        ->where('leave_type_id', $leaveTypeId)
        ->where('year', now()->year)
        ->first();

    if (!$leaveBalance) {

        throw new Exception(
            'Leave balance not found for the selected leave type.'
        );

    }

    if ($leaveBalance->available_days < $leaveDays) {

        throw new Exception(
            'Insufficient leave balance.'
        );

    }

}

/**
 * Apply for leave.
 *
 * @param int $employeeId
 * @param array $data
 * @return array
 */

public function applyLeave(
    int $employeeId,
    array $data
): array {

    DB::beginTransaction();

    try {

    // Validate Employee
        $employee = $this->getEmployee(
    $employeeId
);
//Validate Leave Type
$leaveType = $this->getLeaveType(
    $data['leave_type_id']
);
// Check Overlapping Leave
$this->checkOverlappingLeave(
    $employeeId,
    $data['start_date'],
    $data['end_date']
);

if (($data['is_half_day'] ?? false) && $data['start_date'] !== $data['end_date']) {
    throw new Exception("Half day leaves can only be applied for a single date.");
}

// Calculate Leave Days

$leaveDays = $this->calculateLeaveDays(
    $data['start_date'],
    $data['end_date'],
    $data['is_half_day'] ?? false
);
//Validate Leave Days
$this->validateLeaveDays(
    $leaveDays
);
//Validate Medical Certificate
$this->validateMedicalCertificate(
    $leaveType,
    $data
);


//upload medical certificate
$medicalCertificate = $this->uploadMedicalCertificate($data);
//Validate Leave Balance

if ($leaveType->is_paid) {

$this->validateLeaveBalance(
    $employeeId,
    $data['leave_type_id'],
    $leaveDays
);}

/*$medicalCertificate = null;

if (!empty($data['medical_certificate'])) {

    $medicalCertificate = $data['medical_certificate']->store(
        'medical-certificates',
        'public'
    );



}*/

$leaveRequestId = DB::table('leave_requests')
    ->insertGetId([

        'employee_id'          => $employeeId,

        'leave_type_id'        => $data['leave_type_id'],

        'start_date'           => $data['start_date'],

        'end_date'             => $data['end_date'],

        'is_half_day'          => $data['is_half_day'] ?? false,

        'total_leave_days'     => $leaveDays,

        'reason'               => $data['reason'],

        'medical_certificate'  => $medicalCertificate,

        'status'               => 'PENDING',

        'created_at'           => now(),

        'updated_at'           => now(),

    ]);

   DB::commit();
//for feching hr employeees for notification sending process
   $hrEmployees = DB::table('employees')
    ->where('role_id', 1)
    ->select('id')
    ->get();
//notification
    foreach ($hrEmployees as $hr) {

    $this->notificationService->create(

        $hr->id,

        'New Leave Request',

        "{$employee->full_name} has applied for leave.",

        'leave'

    );

}

//for the sakke of email sending..leave applying
   $leave = DB::table('leave_requests as lr')
    ->join('employees as e', 'e.id', '=', 'lr.employee_id')
    ->join('leave_types as lt', 'lt.id', '=', 'lr.leave_type_id')
    ->select(
        'e.full_name as employee_name',
        'e.employee_code',
        'lt.leave_name as leave_type',
        'lr.start_date',
        'lr.end_date',
        'lr.total_leave_days',
        'lr.reason'
    )
    ->where('lr.id', $leaveRequestId)
    ->first();




//changed because of queue implementation

    SendLeaveAppliedMailJob::dispatch($leave);


   // $this->mailService->sendLeaveAppliedMail($leave);
    


return [

    'success' => true,

    'message' => 'Leave request submitted successfully.',

    'data' => [
        'leave_request_id' => $leaveRequestId
    ]

];


    } catch (Exception $exception) {

        DB::rollBack();

        return [

            'success' => false,

            'message' => $exception->getMessage()

        ];

    }

}

/**
 * Get all leave requests.
 *
 * @return array
 */

//for reading the medical certificate
public function getAllLeaveRequests(): array
{

    $leaveRequests = DB::table('leave_requests as lr')

        ->join(
            'employees as e',
            'lr.employee_id',
            '=',
            'e.id'
        )

        ->join(
            'leave_types as lt',
            'lr.leave_type_id',
            '=',
            'lt.id'
        )

        ->select(

            'lr.id',

            'e.employee_code',

            'e.full_name',

            'lt.leave_name',

            'lr.start_date',

            'lr.end_date',

            'lr.total_leave_days',

            'lr.status',

            'lr.created_at',

            'lr.medical_certificate'

        )

        ->orderByDesc('lr.created_at')

        ->get();

    // Convert file path to public URL
    $leaveRequests->transform(function ($leave) {

        if ($leave->medical_certificate) {

            $leave->medical_certificate = Storage::url(
                $leave->medical_certificate
            );

        }

        return $leave;

    });

    return [

        'success' => true,

        'message' => 'Leave requests fetched successfully.',

        'data' => $leaveRequests

    ];

}
/**
 * Get leave request by ID.
 *
 * @param int $leaveRequestId
 * @return array
 */
public function getLeaveRequestById(
    int $leaveRequestId
): array
{

    $leaveRequest = DB::table('leave_requests as lr')

        ->join(
            'employees as e',
            'lr.employee_id',
            '=',
            'e.id'
        )

        ->join(
            'leave_types as lt',
            'lr.leave_type_id',
            '=',
            'lt.id'
        )

        ->select(

            'lr.id',

            'e.employee_code',

            'e.full_name',

            'lt.leave_name',

            'lr.start_date',

            'lr.end_date',

            'lr.total_leave_days',

            'lr.reason',

            'lr.medical_certificate',

            'lr.status',

            'lr.processed_by',

            'lr.processed_at',

            'lr.rejection_reason',

            'lr.created_at',

            'lr.updated_at'

        )

        ->where('lr.id', $leaveRequestId)

        ->first();

    if (!$leaveRequest) {

        return [

            'success' => false,

            'message' => 'Leave request not found.'

        ];

    }
//newly added ,so that the medical certificate can be obtained by the hr.
    if ($leaveRequest->medical_certificate) {

    $leaveRequest->medical_certificate = Storage::url(
        $leaveRequest->medical_certificate
    );

}

    return [

        'success' => true,

        'message' => 'Leave request fetched successfully.',

        'data' => $leaveRequest

    ];

}

public function approveLeaveRequest(
    int $leaveRequestId,
    int $processedBy
): array {

    DB::beginTransaction();

    try {

        $leaveRequest = DB::table('leave_requests')
            ->where('id', $leaveRequestId)
            ->lockForUpdate()
            ->first();

        if (!$leaveRequest) {

            throw new Exception(
                'Leave request not found.'
            );

        }

        if ($leaveRequest->status !== 'PENDING') {

            throw new Exception(
                'Only pending leave requests can be approved.'
            );

        }
//newlwy added for unpaid approval
        $leaveType = $this->getLeaveType(
    $leaveRequest->leave_type_id
);

if ($leaveType->is_paid) {

        $leaveBalance = DB::table('employee_leave_balances')
            ->where('employee_id', $leaveRequest->employee_id)
            ->where('leave_type_id', $leaveRequest->leave_type_id)
            ->where('year', now()->year)
            ->lockForUpdate()
            ->first();

        if (!$leaveBalance) {

            throw new Exception(
                'Employee leave balance not found.'
            );

        }

        if ($leaveBalance->available_days < $leaveRequest->total_leave_days) {

            throw new Exception(
                'Insufficient leave balance.'
            );

        }

        DB::table('employee_leave_balances')
            ->where('id', $leaveBalance->id)
            ->update([

                'used_days' => $leaveBalance->used_days + $leaveRequest->total_leave_days,

                'available_days' => $leaveBalance->available_days - $leaveRequest->total_leave_days,

                'updated_at' => now()

            ]);}

        DB::table('leave_requests')
            ->where('id', $leaveRequest->id)
            ->update([

                'status' => 'APPROVED',

                'processed_by' => $processedBy,

                'processed_at' => now(),

                'updated_at' => now()

            ]);

        DB::commit();

//notification
        $this->notificationService->create(

    $leaveRequest->employee_id,

    'Leave Approved',

    'Your leave request has been approved.',

    'leave'

);

//fetch leave details
        $leave = DB::table('leave_requests as lr')
    ->join('employees as e', 'e.id', '=', 'lr.employee_id')
    ->join('leave_types as lt', 'lt.id', '=', 'lr.leave_type_id')
    ->select(
        'e.full_name as employee_name',
        'e.official_email',
        'lt.leave_name as leave_type',
        'lr.start_date',
        'lr.end_date',
        'lr.total_leave_days'
    )
    ->where('lr.id', $leaveRequest->id)
    ->first();

    /*$this->mailService->sendLeaveApprovedMail(
    $leave->official_email,
    $leave);*/

    SendLeaveApprovedMailJob::dispatch(
    $leave->official_email,
    $leave   );



        return [

            'success' => true,

            'message' => 'Leave request approved successfully.'

        ];

    } catch (Exception $exception) {

        DB::rollBack();

        return [

            'success' => false,

            'message' => $exception->getMessage()

        ];

    }

}

public function rejectLeaveRequest(
    int $leaveRequestId,
    int $processedBy,
    string $reason
): array {

    DB::beginTransaction();

    try {

        $leaveRequest = DB::table('leave_requests')
            ->where('id', $leaveRequestId)
            ->lockForUpdate()
            ->first();

        if (!$leaveRequest) {

            throw new Exception(
                'Leave request not found.'
            );

        }

        if ($leaveRequest->status !== 'PENDING') {

            throw new Exception(
                'Only pending leave requests can be rejected.'
            );

        }

        DB::table('leave_requests')
            ->where('id', $leaveRequest->id)
            ->update([

                'status' => 'REJECTED',

                'processed_by' => $processedBy,

                'processed_at' => now(),

                'rejection_reason' => $reason,

                'updated_at' => now()

            ]);

        DB::commit();

//notification for leeave rejectoion
        $this->notificationService->create(

    $leaveRequest->employee_id,

    'Leave Rejected',

    'Your leave request has been rejected.',

    'leave'

);
//fetching leave details
        $leave = DB::table('leave_requests as lr')
    ->join('employees as e', 'e.id', '=', 'lr.employee_id')
    ->join('leave_types as lt', 'lt.id', '=', 'lr.leave_type_id')
    ->select(
        'e.full_name as employee_name',
        'e.official_email',
        'lt.leave_name as leave_type',
        'lr.start_date',
        'lr.end_date',
        'lr.total_leave_days',
        'lr.rejection_reason'
    )
    ->where('lr.id', $leaveRequest->id)
    ->first();

   /* $this->mailService->sendLeaveRejectedMail(
        $leave->official_email,
        $leave  );  */

        SendLeaveRejectedMailJob::dispatch(
            $leave->official_email,
            $leave  );

        

        
    

        return [

            'success' => true,

            'message' => 'Leave request rejected successfully.'

        ];

    } catch (Exception $exception) {

        DB::rollBack();

        return [

            'success' => false,

            'message' => $exception->getMessage()

        ];

    }

}





}