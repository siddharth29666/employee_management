<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <h2 class="mb-3 mb-md-0 fw-bold text-dark">
         <?php echo e($employee->name); ?>'s Addresses
    </h2>
    <div>
        <a href="<?php echo e(route('employees.edit', $employee->id)); ?>" class="btn btn-warning shadow-sm me-2">
            <i class="fa-solid fa-pen-to-square me-1"></i> Edit
        </a>
        <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-secondary shadow-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to List
        </a>
    </div>
</div>

<div class="row">
    <!-- Employee Info Card -->
    <div class="col-md-4 mb-4 mb-md-0">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="fa-solid fa-id-card me-2"></i>Profile</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="bg-light text-primary rounded-circle d-inline-flex justify-content-center align-items-center shadow-sm" style="width: 80px; height: 80px; font-size: 2.5rem; font-weight: bold;">
                        <?php echo e(strtoupper(substr($employee->name, 0, 1))); ?>

                    </div>
                    <h4 class="mt-3 mb-1 fw-bold"><?php echo e($employee->name); ?></h4>
                    <span class="badge bg-info text-dark rounded-pill px-3 py-2"><?php echo e($employee->position); ?></span>
                </div>
                <hr>
                <ul class="list-unstyled mb-0">
                    <li class="mb-3">
                        <i class="fa-solid fa-envelope text-muted me-2 w-20"></i> <strong>Email:</strong><br>
                        <span class="ms-4 text-muted"><?php echo e($employee->email); ?></span>
                    </li>
                    <li class="mb-3">
                        <i class="fa-solid fa-phone text-muted me-2 w-20"></i> <strong>Phone:</strong><br>
                        <span class="ms-4 text-muted"><?php echo e($employee->phone ?? 'N/A'); ?></span>
                    </li>
                    <li>
                        <i class="fa-solid fa-sack-dollar text-muted me-2 w-20"></i> <strong>Salary:</strong><br>
                        <span class="ms-4 text-success fw-bold">$<?php echo e(number_format($employee->salary, 2)); ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Addresses Card -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-secondary text-white py-3">
                <h5 class="mb-0"><i class="fa-solid fa-map-location-dot me-2"></i>Registered Addresses</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Address Line</th>
                                <th>City</th>
                                <th>State</th>
                                <th class="pe-4">Zip Code</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $employee->addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $address): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="ps-4">
                                        <?php if($index == 0): ?>
                                            <span class="badge bg-primary me-2 shadow-sm" data-bs-toggle="tooltip" title="Primary Address"><i class="fa-solid fa-star"></i></span>
                                        <?php endif; ?>
                                        <?php echo e($address->address_line); ?>

                                    </td>
                                    <td><?php echo e($address->city); ?></td>
                                    <td><?php echo e($address->state); ?></td>
                                    <td class="pe-4"><?php echo e($address->zip_code); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="fa-solid fa-house-chimney-crack fs-2 mb-3 text-secondary"></i>
                                        <p class="mb-0">No addresses found.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\User\Desktop\employee_management\resources\views/employees/show.blade.php ENDPATH**/ ?>