public function activate(int $employeeId): array
{
    if (!$this->employeeExists($employeeId)) {

        return [
            'success' => false,
            'message' => 'Employee not found.'
        ];
    }

    DB::table('employees')
        ->where('id', $employeeId)
        ->update([
            'status' => 'active',
            'updated_at' => now()
        ]);

    return [
        'success' => true,
        'message' => 'Employee activated successfully.'
    ];
}