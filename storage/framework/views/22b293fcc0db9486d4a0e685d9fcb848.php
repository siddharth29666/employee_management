<?php $__env->startSection('content'); ?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <h2 class="mb-3 mb-md-0 fw-bold text-dark">Edit Employee</h2>
    <a href="<?php echo e(route('employees.index')); ?>" class="btn btn-secondary shadow-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<form action="<?php echo e(route('employees.update', $employee->id)); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-warning text-dark py-3">
            <h5 class="mb-0 fw-bold"><i class="fa-solid fa-id-badge me-2"></i>Employee Details</h5>
        </div>
        <div class="card-body p-4 row g-3">
            
            <div class="col-md-6">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-user text-muted"></i></span>
                    <input type="text" name="name" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('name', $employee->name)); ?>" required>
                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
            
            <div class="col-md-6">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('email', $employee->email)); ?>" required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-phone text-muted"></i></span>
                    <input type="text" name="phone" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('phone', $employee->phone)); ?>">
                    <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Position <span class="text-danger">*</span></label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-briefcase text-muted"></i></span>
                    <input type="text" name="position" class="form-control <?php $__errorArgs = ['position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('position', $employee->position)); ?>" required>
                    <?php $__errorArgs = ['position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Salary <span class="text-danger">*</span></label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-dollar-sign text-muted"></i></span>
                    <input type="number" step="0.01" name="salary" class="form-control <?php $__errorArgs = ['salary'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('salary', $employee->salary)); ?>" required>
                    <?php $__errorArgs = ['salary'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

        </div>
    </div>

    <!-- ADDRESSES SECTION -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-secondary text-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center">
            <h5 class="mb-3 mb-sm-0"><i class="fa-solid fa-map-location-dot me-2"></i>Employee Addresses</h5>
            <button type="button" class="btn btn-sm btn-light text-dark fw-bold shadow-sm" id="add-address-btn">
                <i class="fa-solid fa-plus me-1"></i> Add More Address
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Address Line <span class="text-danger">*</span></th>
                            <th>City <span class="text-danger">*</span></th>
                            <th>State <span class="text-danger">*</span></th>
                            <th>Zip Code <span class="text-danger">*</span></th>
                            <th class="text-center pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody id="address-container">
                        <!-- Loop through existing addresses -->
                        <?php $__currentLoopData = $employee->addresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $address): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td class="ps-4">
                                <input type="text" name="addresses[<?php echo e($index); ?>][address_line]" class="form-control shadow-sm" value="<?php echo e($address->address_line); ?>" required>
                            </td>
                            <td>
                                <input type="text" name="addresses[<?php echo e($index); ?>][city]" class="form-control shadow-sm" value="<?php echo e($address->city); ?>" required>
                            </td>
                            <td>
                                <input type="text" name="addresses[<?php echo e($index); ?>][state]" class="form-control shadow-sm" value="<?php echo e($address->state); ?>" required>
                            </td>
                            <td>
                                <input type="text" name="addresses[<?php echo e($index); ?>][zip_code]" class="form-control shadow-sm" value="<?php echo e($address->zip_code); ?>" required>
                            </td>
                            <td class="text-center pe-4">
                                <?php if($index == 0): ?>
                                    <span class="badge bg-primary px-3 py-2 shadow-sm"><i class="fa-solid fa-star me-1"></i>Primary</span>
                                <?php else: ?>
                                    <button type="button" class="btn btn-danger btn-sm shadow-sm remove-address-btn" data-bs-toggle="tooltip" title="Remove Address">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-end mb-5">
        <button type="submit" class="btn btn-warning btn-lg shadow-sm fw-bold px-5">
            <i class="fa-solid fa-floppy-disk me-2"></i>Update Employee
        </button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function() {
        // Start index at the total count of existing addresses so we don't overwrite them
        let addressIndex = <?php echo e(count($employee->addresses)); ?>;

        // When "Add More Address" is clicked
        $('#add-address-btn').click(function() {
            let newRow = `
                <tr>
                    <td class="ps-4">
                        <input type="text" name="addresses[${addressIndex}][address_line]" class="form-control shadow-sm" placeholder="Apt 4B..." required>
                    </td>
                    <td>
                        <input type="text" name="addresses[${addressIndex}][city]" class="form-control shadow-sm" placeholder="City..." required>
                    </td>
                    <td>
                        <input type="text" name="addresses[${addressIndex}][state]" class="form-control shadow-sm" placeholder="State..." required>
                    </td>
                    <td>
                        <input type="text" name="addresses[${addressIndex}][zip_code]" class="form-control shadow-sm" placeholder="Zip..." required>
                    </td>
                    <td class="text-center pe-4">
                        <button type="button" class="btn btn-danger btn-sm shadow-sm remove-address-btn" data-bs-toggle="tooltip" title="Remove Address">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $('#address-container').append(newRow);
            
            // Initialize tooltips on the new dynamically added button
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            addressIndex++;
        });

        // Event Delegation for remove buttons
        $(document).on('click', '.remove-address-btn', function() {
            // Hide the tooltip before removing to prevent ghost tooltips
            var tooltip = bootstrap.Tooltip.getInstance(this);
            if (tooltip) {
                tooltip.hide();
            }
            $(this).closest('tr').remove();
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\User\Desktop\employee_management\resources\views/employees/edit.blade.php ENDPATH**/ ?>