<!DOCTYPE html>
<html>
<head>
    <title>Students Presence</title>
</head>
<body>

<h2>Class Call – Morning</h2>


<form method="POST" action="/students">
    @csrf

    <input type="text" name="full_name" placeholder="Student full name" required>

    <label>
        <input type="checkbox" name="is_present">
        Present
    </label>

    <button type="submit">Add Student</button>
</form>

<br>

<table border="1" cellpadding="8">
    <tr>
        <th>Full Name</th>
        <th>Presence</th>
        <th>Action</th>
    </tr>

    @foreach ($students as $student)
        <tr>
            <td>{{ $student->full_name }}</td>
            <td>
                {{ $student->is_present ? 'Present' : 'Absent' }}
            </td>
            <td>
                <form method="POST" action="/students/{{ $student->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>

</body>
</html>
