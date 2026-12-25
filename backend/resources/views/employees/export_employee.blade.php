{{-- The record of one person as a PDF file. dompdf knows only old CSS, so this stays plain tables. --}}
@php
    $day = fn (string $date) => $date === \App\Models\Employee::STILL ? 'now' : \App\Support\Timeline::day($date);
    $histories = [
        'Positions' => $employee->titles->sortBy('from_date')->map(fn ($row) => [$row->from_date, $row->to_date, $row->title]),
        'Departments' => $employee->deptEmps->sortBy('from_date')->map(fn ($row) => [$row->from_date, $row->to_date, $row->department->dept_name]),
        'Pay' => $employee->salaries->sortBy('from_date')->map(fn ($row) => [$row->from_date, $row->to_date, number_format($row->salary)]),
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $employee->full_name }}</title>
    <style>
        @page { margin: 40px 48px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #13201a; }
        h1 { margin: 0 0 2px; font-size: 24px; color: #0f3d2e; }
        h2 { margin: 20px 0 4px; font-size: 14px; color: #0f3d2e; }
        p { margin: 0 0 14px; color: #51605a; }
        table { width: 100%; border-collapse: collapse; }
        th, td { width: 33%; border-bottom: 1px solid #d5ddd9; padding: 5px 0; text-align: left; font-weight: normal; }
        thead th { border-bottom: 1px solid #0f3d2e; font-weight: bold; }
        .facts td { font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ $employee->full_name }}</h1>
    <p>{{ $employee->title_name ?? 'No position' }}, {{ $employee->department_name ?? 'no department' }}. Pay is per year. @if (config('demo.enabled'))Sample data: this person is made up.@endif</p>
    <table class="facts">
        <tr><th>Employee number</th><td>{{ $employee->emp_no }}</td></tr>
        <tr><th>Gender</th><td>{{ $employee->gender === 'F' ? 'Female' : 'Male' }}</td></tr>
        <tr><th>Status</th><td>{{ $employee->is_current ? 'Working' : 'Left on '.$day($employee->left_on) }}</td></tr>
        <tr><th>Joined</th><td>{{ $day($employee->hire_date) }}</td></tr>
        <tr><th>{{ $employee->is_current ? 'Pay now' : 'Last pay' }}</th><td>{{ $employee->last_salary ? number_format($employee->last_salary->salary) : '-' }}</td></tr>
        <tr><th>Total of all salaries</th><td>{{ number_format($employee->total_salaries) }}</td></tr>
    </table>
    @foreach ($histories as $heading => $rows)
        <h2>{{ $heading }}</h2>
        <table>
            <thead><tr><th>From</th><th>To</th><th>{{ $heading === 'Pay' ? 'A year' : str($heading)->singular() }}</th></tr></thead>
            <tbody>
                @foreach ($rows as [$from, $to, $value])
                    <tr><td>{{ $day($from) }}</td><td>{{ $day($to) }}</td><td>{{ $value }}</td></tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
</body>
</html>
