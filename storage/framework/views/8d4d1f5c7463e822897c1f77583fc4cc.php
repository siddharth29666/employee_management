<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome CSS for modern icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Custom UI Enhancements */
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }
        .action-btns .btn {
            margin-right: 4px;
        }
        .card {
            border: none;
            border-radius: 0.5rem;
        }
        .card-header {
            border-bottom: 1px solid rgba(0,0,0,.125);
        }
        .form-label {
            font-weight: 600;
            color: #495057;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Responsive Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo e(route('employees.index')); ?>">
                <i class="fa-solid fa-users me-2 text-primary"></i>Employee Manager
            </a>
            
            <!-- Hamburger Menu for Mobile -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <?php if(auth()->guard()->check()): ?>
                        <li class="nav-item me-lg-3 mb-2 mb-lg-0 mt-3 mt-lg-0 text-center text-lg-start">
                            <span class="text-light">
                                <i class="fa-solid fa-circle-user me-1"></i>Hello, <strong><?php echo e(auth()->user()->name); ?></strong>
                            </span>
                        </li>
                        <li class="nav-item text-center text-lg-start">
                            <form action="<?php echo e(route('logout')); ?>" method="POST" class="m-0">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                                    <i class="fa-solid fa-right-from-bracket me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <!-- Display Global Success Messages -->
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i><?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <!-- Individual Page Content -->
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <!-- Bootstrap 5 JS Bundle (includes Popper for Tooltips) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Global Script to Initialize Tooltips -->
    <script>
        $(document).ready(function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?> 
</body>
</html>
<?php /**PATH C:\Users\User\Desktop\employee_management\resources\views/layouts/app.blade.php ENDPATH**/ ?>