@extends('layouts.app')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <h2 class="mb-3 mb-md-0 fw-bold text-dark">Edit Employee</h2>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary shadow-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to List
    </a>
</div>

<form action="{{ route('employees.update', $employee->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-warning text-dark py-3">
            <h5 class="mb-0 fw-bold"><i class="fa-solid fa-id-badge me-2"></i>Employee Details</h5>
        </div>
        <div class="card-body p-4 row g-3">
            
            <div class="col-md-6">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-user text-muted"></i></span>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $employee->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            
            <div class="col-md-6">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $employee->email) }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-phone text-muted"></i></span>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $employee->phone) }}">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Position <span class="text-danger">*</span></label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-briefcase text-muted"></i></span>
                    <input type="text" name="position" class="form-control @error('position') is-invalid @enderror" value="{{ old('position', $employee->position) }}" required>
                    @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label">Salary <span class="text-danger">*</span></label>
                <div class="input-group shadow-sm">
                    <span class="input-group-text bg-light"><i class="fa-solid fa-dollar-sign text-muted"></i></span>
                    <input type="number" step="0.01" name="salary" class="form-control @error('salary') is-invalid @enderror" value="{{ old('salary', $employee->salary) }}" required>
                    @error('salary') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                        @foreach($employee->addresses as $index => $address)
                        <tr>
                            <td class="ps-4">
                                <input type="text" name="addresses[{{ $index }}][address_line]" class="form-control shadow-sm" value="{{ $address->address_line }}" required>
                            </td>
                            <td>
                                <input type="text" name="addresses[{{ $index }}][city]" class="form-control shadow-sm" value="{{ $address->city }}" required>
                            </td>
                            <td>
                                <input type="text" name="addresses[{{ $index }}][state]" class="form-control shadow-sm" value="{{ $address->state }}" required>
                            </td>
                            <td>
                                <input type="text" name="addresses[{{ $index }}][zip_code]" class="form-control shadow-sm" value="{{ $address->zip_code }}" required>
                            </td>
                            <td class="text-center pe-4">
                                @if($index == 0)
                                    <span class="badge bg-primary px-3 py-2 shadow-sm"><i class="fa-solid fa-star me-1"></i>Primary</span>
                                @else
                                    <button type="button" class="btn btn-danger btn-sm shadow-sm remove-address-btn" data-bs-toggle="tooltip" title="Remove Address">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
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
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Start index at the total count of existing addresses so we don't overwrite them
        let addressIndex = {{ count($employee->addresses) }};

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
@endpush
