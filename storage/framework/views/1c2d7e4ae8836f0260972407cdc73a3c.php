<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <h2 class="mb-3 mb-md-0 fw-bold text-dark">Employees List</h2>
        <a href="<?php echo e(route('employees.create')); ?>" class="btn btn-primary shadow-sm">
            <i class="fa-solid fa-user-plus me-1"></i> Add New Employee
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-end">
            <!-- Search Form aligned to the right on desktop -->
            <form action="<?php echo e(route('employees.index')); ?>" method="GET" class="d-flex w-100 w-md-50 w-lg-30">
                <!-- Keep sorting parameters when searching -->
                <?php if(request()->has('sort')): ?>
                    <input type="hidden" name="sort" value="<?php echo e(request('sort')); ?>">
                    <input type="hidden" name="direction" value="<?php echo e(request('direction')); ?>">
                <?php endif; ?>
                
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search name, email, position..."
                        value="<?php echo e(request('search')); ?>">
                    <button type="submit" class="btn btn-secondary px-4">Search</button>
                </div>
            </form>
        </div>

        <?php
            // Helper functions for clean Blade logic (fetch from request to avoid IDE unassigned variable warnings)
            $sortBy = function($column) {
                $currentCol = request('sort', 'created_at');
                $currentDir = request('direction', 'desc');
                $direction = ($currentCol == $column && $currentDir == 'asc') ? 'desc' : 'asc';
                // fullUrlWithQuery correctly merges new parameters while keeping search/page queries intact
                return request()->fullUrlWithQuery(['sort' => $column, 'direction' => $direction]);
            };
            
            $sortIcon = function($column) {
                $currentCol = request('sort', 'created_at');
                $currentDir = request('direction', 'desc');
                if ($currentCol == $column) {
                    return $currentDir == 'asc' 
                        ? '<i class="fa-solid fa-sort-up ms-1 text-primary"></i>' 
                        : '<i class="fa-solid fa-sort-down ms-1 text-primary"></i>';
                }
                return '<i class="fa-solid fa-sort ms-1 text-muted opacity-50"></i>';
            };
        ?>

        <div class="card-body p-0">
            <!-- table-responsive makes it scrollable on mobile -->
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">
                                <a href="<?php echo e($sortBy('id')); ?>" class="text-dark text-decoration-none d-flex align-items-center">
                                    ID <?php echo $sortIcon('id'); ?>

                                </a>
                            </th>
                            <th>
                                <a href="<?php echo e($sortBy('name')); ?>" class="text-dark text-decoration-none d-flex align-items-center">
                                    Employee Details <?php echo $sortIcon('name'); ?>

                                </a>
                            </th>
                            <th>
                                <a href="<?php echo e($sortBy('position')); ?>" class="text-dark text-decoration-none d-flex align-items-center">
                                    Position <?php echo $sortIcon('position'); ?>

                                </a>
                            </th>
                            <th>
                                <a href="<?php echo e($sortBy('salary')); ?>" class="text-dark text-decoration-none d-flex align-items-center">
                                    Salary <?php echo $sortIcon('salary'); ?>

                                </a>
                            </th>
                            <th>
                                <a href="<?php echo e($sortBy('created_at')); ?>" class="text-dark text-decoration-none d-flex align-items-center">
                                    Added On <?php echo $sortIcon('created_at'); ?>

                                </a>
                            </th>
                            <th class="text-center pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="ps-4 text-muted fw-bold">#<?php echo e($employee->id); ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-3 shadow-sm flex-shrink-0" style="width: 45px; height: 45px; font-weight: bold; font-size: 1.2rem;">
                                            <?php echo e(strtoupper(substr($employee->name, 0, 1))); ?>

                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark fs-6"><?php echo e($employee->name); ?></div>
                                            <div class="text-muted small"><i class="fa-regular fa-envelope me-1"></i><?php echo e($employee->email); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-info text-dark rounded-pill px-3 py-2 shadow-sm"><?php echo e($employee->position); ?></span></td>
                                <td class="fw-bold text-success">$<?php echo e(number_format($employee->salary, 2)); ?></td>
                                <td class="text-muted"><?php echo e($employee->created_at->format('M d, Y')); ?></td>
                                <td class="text-center pe-4 action-btns">
                                    <a href="<?php echo e(route('employees.show', $employee->id)); ?>"
                                        class="btn btn-sm btn-secondary shadow-sm" data-bs-toggle="tooltip" title="View Addresses">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('employees.edit', $employee->id)); ?>" 
                                        class="btn btn-sm btn-primary shadow-sm" data-bs-toggle="tooltip" title="Edit Employee">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <form action="<?php echo e(route('employees.destroy', $employee->id)); ?>" method="POST" class="d-inline delete-form">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger shadow-sm" data-bs-toggle="tooltip" title="Delete Employee">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-folder-open fs-1 mb-3 text-secondary"></i>
                                    <p class="mb-0 fs-5">No employees found.</p>
                                    <small>Click 'Add New Employee' to get started!</small>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="p-3 border-top bg-light">
                <?php echo e($employees->withQueryString()->links('pagination::bootstrap-5')); ?>

            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function() {
        // Handle Delete Form Submission with SweetAlert2
        $('.delete-form').on('submit', function(e) {
            e.preventDefault(); // Prevent native form submission
            let form = this;
            
            Swal.fire({
                title: 'Are you sure?',
                text: "This will delete the employee and all their addresses. This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fa-solid fa-trash me-1"></i> Yes, delete it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true // Puts primary action on the right
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Submit the form if user confirms
                }
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\User\Desktop\employee_management\resources\views/employees/index.blade.php ENDPATH**/ ?>