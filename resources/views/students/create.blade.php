<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <div>
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" required>
    </div>
    <div>
        <label for="middle_name">Middle Name:</label>
        <input type="text" id="middle_name" name="middle_name">
    </div>
    <div>
        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" required>
    </div>
    <div>
        <label for="gender">Gender:</label>
        <select id="gender" name="gender" required>
            <option value="">Select Gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
        </select>
    </div>
    <div>
        <label for="date_of_birth">Date of Birth:</label>
        <input type="date" id="date_of_birth" name="date_of_birth" required>
    </div>
    <div>
        <label for="guardian_id">Guardian:</label>
        <select id="guardian_id" name="guardian_id" required>
            <option value="">Select Guardian</option>
            @foreach($guardians as $guardian)
                <option value="{{ $guardian->id }}">{{ $guardian->first_name }} {{ $guardian->last_name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" required>
    </div>
    <button type="submit">Create Student</button>
</form>