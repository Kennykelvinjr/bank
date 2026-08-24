@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h2>All Students</h2>
            <p class="text-muted" style="margin-bottom: 0; font-size: 0.875rem;">Manage and view registered student profiles</p>
        </div>
        <div>
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Add Student</span>
            </a>
        </div>
    </div>

    <div class="card-body" style="padding: 0;">
        @if (isset($students) && $students->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Full Name</th>
                            <th>Gender</th>
                            <th>Date of Birth</th>
                            <th>Guardian</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($students as $student)
                            <tr>
                                <td>{{ $student->id }}</td>
                                <td>
                                    <strong>{{ $student->first_name }} {{ $student->middle_name ? $student->middle_name . ' ' : '' }}{{ $student->last_name }}</strong>
                                </td>
                                <td>
                                    <span class="badge {{ strtolower($student->gender) === 'female' ? 'badge-secondary' : 'badge-primary' }}">
                                        {{ ucfirst($student->gender) }}
                                    </span>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($student->date_of_birth)->format('M d, Y') }}</td>
                                <td>
                                    @if ($student->guardian)
                                        {{ $student->guardian->first_name }} {{ $student->guardian->last_name }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ $student->address }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto 1rem; color: var(--color-secondary);">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <line x1="17" y1="8" x2="23" y2="8"/>
                </svg>
                <h3>No Students Found</h3>
                <p>There are currently no students registered in the system.</p>
                <a href="{{ route('students.create') }}" class="btn btn-primary">Add Your First Student</a>
            </div>
        @endif
    </div>
</div>
@endsection