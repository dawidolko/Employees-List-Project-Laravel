@extends('layouts.app', ['pageTitle' => $employee->first_name.' '.$employee->last_name])

@section('content')
<div class="container my-5">
    <h1>Employee details</h1>
    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>{{ $employee->first_name }} {{ $employee->last_name }}</span>
            <a href="{{ route('employees.export.employee.pdf', $employee->emp_no) }}" class="btn btn-success">Export PDF</a>
        </div>
        <div class="card-body">
            <p><strong>Employee number:</strong> {{ $employee->emp_no }}</p>
            <p><strong>First name:</strong> {{ $employee->first_name }}</p>
            <p><strong>Last name:</strong> {{ $employee->last_name }}</p>
            <p><strong>Gender:</strong> {{ $employee->gender }}</p>
            <p><strong>Status:</strong> {{ $employee->is_current ? 'Current' : 'Former' }}</p>
            <p><strong>Department:</strong> {{ $employee->department_name ?? '-' }}</p>
            <p><strong>Title:</strong> {{ $employee->title_name ?? '-' }}</p>
            <p><strong>Current salary:</strong> @include('employees.salary')</p>
            <p><strong>Total of all salaries:</strong> {{ $totalSalaries }}</p>
        </div>
    </div>

    @include('employees.history', ['class' => 'table table-bordered table-dark'])

    @if ($employee->salaries->isNotEmpty())
        <h2 class="h3 mt-4">Salary chart</h2>
        @include('employees.salary-chart')
    @endif

    <a href="{{ route('employees.index') }}" class="btn btn-secondary mt-3">Back to the list</a>
</div>
@endsection
