@extends('layouts.app')

@section('title', 'Add New Student')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header">
        <div>
            <h2>Create New Student</h2>
            <p class="text-muted" style="margin-bottom: 0; font-size: 0.875rem;">Fill in the information below to enroll a student</p>
        </div>
        <div>
            <a href="{{ route('students.index') }}" class="btn btn-outline btn-sm">
                &larr; Back to Students
            </a>
        </div>
    </div>

    <div class="card-body">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <div class="grid grid-3">
                <div class="form-group">
                    <label for="first_name">First Name <span class="text-danger">*</span></label>
                    <input 
                        type="text" 
                        id="first_name" 
                        name="first_name" 
                        value="{{ old('first_name') }}" 
                        class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}" 
                        placeholder="e.g. John" 
                        required
                    >
                    @error('first_name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="middle_name">Middle Name</label>
                    <input 
                        type="text" 
                        id="middle_name" 
                        name="middle_name" 
                        value="{{ old('middle_name') }}" 
                        class="{{ $errors->has('middle_name') ? 'is-invalid' : '' }}" 
                        placeholder="Optional"
                    >
                    @error('middle_name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="last_name">Last Name <span class="text-danger">*</span></label>
                    <input 
                        type="text" 
                        id="last_name" 
                        name="last_name" 
                        value="{{ old('last_name') }}" 
                        class="{{ $errors->has('last_name') ? 'is-invalid' : '' }}" 
                        placeholder="e.g. Doe" 
                        required
                    >
                    @error('last_name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid grid-2">
                <div class="form-group">
                    <label for="gender">Gender <span class="text-danger">*</span></label>
                    <select 
                        id="gender" 
                        name="gender" 
                        class="{{ $errors->has('gender') ? 'is-invalid' : '' }}" 
                        required
                    >
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="date_of_birth">Date of Birth <span class="text-danger">*</span></label>
                    <input 
                        type="date" 
                        id="date_of_birth" 
                        name="date_of_birth" 
                        value="{{ old('date_of_birth') }}" 
                        class="{{ $errors->has('date_of_birth') ? 'is-invalid' : '' }}" 
                        required
                    >
                    @error('date_of_birth')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="guardian_id">Guardian <span class="text-danger">*</span></label>
                <select 
                    id="guardian_id" 
                    name="guardian_id" 
                    class="{{ $errors->has('guardian_id') ? 'is-invalid' : '' }}" 
                    required
                >
                    <option value="">Select Guardian</option>
                    @if (isset($guardians))
                        @foreach ($guardians as $guardian)
                            <option value="{{ $guardian->id }}" {{ old('guardian_id') == $guardian->id ? 'selected' : '' }}>
                                {{ $guardian->first_name }} {{ $guardian->last_name }}
                            </option>
                        @endforeach
                    @endif
                </select>
                @error('guardian_id')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="address">Address <span class="text-danger">*</span></label>
                <input 
                    type="text" 
                    id="address" 
                    name="address" 
                    value="{{ old('address') }}" 
                    class="{{ $errors->has('address') ? 'is-invalid' : '' }}" 
                    placeholder="Enter physical address" 
                    required
                >
                @error('address')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="d-flex justify-end gap-2 mt-4">
                <a href="{{ route('students.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Student</button>
            </div>
        </form>
    </div>
</div>
@endsection