<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Employee Export</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .details, .history { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details td, .details th, .history td, .history th { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .details th, .history th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Employee details</h1>
    </div>
    <table class="details">
        <tr><th>Employee number</th><td>{{ $employee->emp_no }}</td></tr>
        <tr><th>First name</th><td>{{ $employee->first_name }}</td></tr>
        <tr><th>Last name</th><td>{{ $employee->last_name }}</td></tr>
        <tr><th>Gender</th><td>{{ $employee->gender }}</td></tr>
        <tr><th>Status</th><td>{{ $employee->is_current ? 'Current' : 'Former' }}</td></tr>
        <tr><th>Department</th><td>{{ $employee->department_name ?? '-' }}</td></tr>
        <tr><th>Title</th><td>{{ $employee->title_name ?? '-' }}</td></tr>
        <tr><th>Current salary</th><td>@include('employees.salary')</td></tr>
        <tr><th>Total of all salaries</th><td>{{ $totalSalaries }}</td></tr>
    </table>

    @include('employees.history', ['class' => 'history'])
</body>
</html>
