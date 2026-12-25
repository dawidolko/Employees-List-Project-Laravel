{{-- The list as a PDF file. dompdf knows only old CSS, so this stays a plain table. --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Employee Export</title>
    <style>
        @page { margin: 32px 36px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #13201a; }
        h1 { margin: 0 0 2px; font-size: 20px; color: #0f3d2e; }
        p { margin: 0 0 14px; color: #51605a; }
        table { width: 100%; border-collapse: collapse; }
        th { border-bottom: 1px solid #0f3d2e; padding: 5px 6px; text-align: left; }
        td { border-bottom: 1px solid #d5ddd9; padding: 5px 6px; }
        .num { text-align: right; }
    </style>
</head>
<body>
    <h1>Employees</h1>
    <p>{{ number_format($employees->count()) }} {{ str('person')->plural($employees->count()) }}, exported on {{ now()->format('j M Y') }}. Pay is per year. @if (config('demo.enabled'))Sample data: everybody on this list is made up.@endif</p>
    <table>
        <thead>
            <tr>
                <th>First name</th>
                <th>Last name</th>
                <th>Department</th>
                <th>Position</th>
                <th>Status</th>
                <th class="num">Last pay</th>
                <th class="num">Total of all salaries</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employees as $employee)
                <tr>
                    <td>{{ $employee->first_name }}</td>
                    <td>{{ $employee->last_name }}</td>
                    <td>{{ $employee->department_name ?? '-' }}</td>
                    <td>{{ $employee->title_name ?? '-' }}</td>
                    <td>{{ $employee->is_current ? 'Working' : 'Left '.\App\Support\Timeline::day($employee->left_on) }}</td>
                    <td class="num">{{ $employee->last_salary ? number_format($employee->last_salary->salary) : '-' }}</td>
                    <td class="num">{{ number_format($employee->total_salaries) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
