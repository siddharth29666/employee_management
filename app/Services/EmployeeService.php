<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Log;

class EmployeeService
{
    /**
     * Create a new employee with multiple addresses.
     */
    public function createEmployee(array $data)
    {

        try {
            // We use a Database Transaction here.
            return DB::transaction(function () use ($data) {

                // 1. Create the Employee
                $employee = Employee::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'position' => $data['position'],
                    'salary' => $data['salary'],
                ]);


                // 2. Create the related addresses if they exist
                // $data['addresses'] will come from our dynamic jQuery form later
                if (isset($data['addresses']) && is_array($data['addresses'])) {
                    // Laravel's createMany() automatically attaches the employee_id for us!
                    $employee->addresses()->createMany($data['addresses']);
                }

                return $employee;
            });
        } catch (Exception $e) {
            Log::error($e->getMessage());
            throw $e;
        }
    }

        /**
     * Update an existing employee and sync their addresses.
     */
    public function updateEmployee(Employee $employee, array $data)
    {
        return DB::transaction(function () use ($employee, $data) {
            
            // 1. Update Core Details
            $employee->update([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'phone'    => $data['phone'] ?? null,
                'position' => $data['position'],
                'salary'   => $data['salary'],
            ]);

            // 2. Sync Addresses (Delete old, insert new)
            // This is a tradeoff: It's extremely clean code, but changes Address IDs. 
            // Fine for standard data without dependent child tables.
            $employee->addresses()->delete();
            
            if (isset($data['addresses']) && is_array($data['addresses'])) {
                $employee->addresses()->createMany($data['addresses']);
            }

            return $employee;
        });
    }

}
