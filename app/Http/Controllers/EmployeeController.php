<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use App\Services\EmployeeService;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    protected $employeeService;
    /**
     * Dependency Injection: Laravel automatically injects our Service here.
     */
    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }
    /**
     * Show the dashboard/list of employees.
     */

    public function index(Request $request)
    {
        $query = Employee::query();

        // 1. Search Functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        // 2. Sorting Functionality
        $sortColumn = $request->get('sort', 'created_at'); // default column
        $sortDirection = $request->get('direction', 'desc'); // default direction

        // Validate sort columns to prevent SQL injection
        $allowedSortColumns = ['name', 'email', 'created_at', 'id', 'position', 'salary'];
        if (in_array($sortColumn, $allowedSortColumns)) {
            $query->orderBy($sortColumn, $sortDirection);
        } else {
            $query->latest(); // fallback
        }

        // Paginate and retain query string parameters
        $employees = $query->paginate(10);

        return view('employees.index', compact('employees', 'sortColumn', 'sortDirection'));
    }
    /**
     * Show the form to add a new employee.
     */
    public function create()
    {
        return view('employees.create');
    }
    /**
     * Store the new employee in the database.
     */
    public function store(Request $request)
    {
        // 1. Validate the Request
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable|string|max:15',
            'position' => 'required|string|max:100',
            'salary' => 'required|numeric|min:0',

            // Validate the dynamic addresses array (we will build this in Step 8)
            'addresses' => 'nullable|array',
            'addresses.*.address_line' => 'required_with:addresses|string',
            'addresses.*.city' => 'required_with:addresses|string',
            'addresses.*.state' => 'required_with:addresses|string',
            'addresses.*.zip_code' => 'required_with:addresses|string',
        ]);
        // 2. Send the validated data to our Service Layer
        $this->employeeService->createEmployee($validatedData);
        
        // 3. Return a Response
        return redirect()->route('employees.index')->with('success', 'Employee created successfully!');
    }

    /**
     * Show the addresses of a specific employee.
     */
    public function show(Employee $employee)
    {
        // Eager load the addresses to prevent N+1 queries
        $employee->load('addresses');
        return view('employees.show', compact('employee'));
    }

    /**
     * Delete the employee from the database.
     */
    public function destroy(Employee $employee)
    {
        // Because of our onDelete('cascade') in the migration, 
        // this will automatically delete all their addresses too!
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully!');
    }
    public function edit(Employee $employee)
    {
        $employee->load('addresses');
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id, // Ignore current employee's email for unique check
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:100',
            'salary' => 'required|numeric|min:0',
            'addresses' => 'nullable|array',
            'addresses.*.address_line' => 'required_with:addresses|string',
            'addresses.*.city' => 'required_with:addresses|string',
            'addresses.*.state' => 'required_with:addresses|string',
            'addresses.*.zip_code' => 'required_with:addresses|string',
        ]);

        $this->employeeService->updateEmployee($employee, $validatedData);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully!');
    }


}
