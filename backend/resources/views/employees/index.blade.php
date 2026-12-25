@extends('layouts.app', ['pageTitle' => 'Employee Directory'])

@section('content')
<div class="container mt-5">
    <h1>Employee Directory</h1>

    @if (session('error') || $errors->any())
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('employees.index') }}" method="GET" class="mb-4" id="filterForm">
        <div class="row g-3">
            <div class="col-6 col-lg">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">All</option>
                    <option value="current" @selected(request('status') === 'current')>Current</option>
                    <option value="former" @selected(request('status') === 'former')>Former</option>
                </select>
            </div>
            <div class="col-6 col-lg">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" class="form-select">
                    <option value="">All</option>
                    <option value="M" @selected(request('gender') === 'M')>Male</option>
                    <option value="F" @selected(request('gender') === 'F')>Female</option>
                </select>
            </div>
            <div class="col-6 col-lg">
                <label for="salary_min">Salary Min</label>
                <input type="number" id="salary_min" name="salary_min" class="form-control" value="{{ request('salary_min') }}" min="0">
            </div>
            <div class="col-6 col-lg">
                <label for="salary_max">Salary Max</label>
                <input type="number" id="salary_max" name="salary_max" class="form-control" value="{{ request('salary_max') }}" min="0">
            </div>
            <div class="col-12 col-lg">
                <label for="department">Department</label>
                <select id="department" name="department" class="form-select">
                    <option value="">All</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->dept_no }}" @selected(request('department') === $department->dept_no)>{{ $department->dept_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-3 d-flex flex-wrap align-items-center gap-2">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('employees.export.pdf', request()->query()) }}" class="btn btn-success export-btn" data-export-type="PDF"
               data-url="{{ route('employees.export.pdf') }}" data-check="{{ route('employees.export.pdf.check') }}">Export PDF</a>
            <a href="{{ route('employees.export.csv', request()->query()) }}" class="btn btn-info export-btn" data-export-type="CSV"
               data-url="{{ route('employees.export.csv') }}">Export CSV</a>
            <span>Number of employees: {{ $employees->total() }}</span>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-dark mt-4">
            <thead>
                <tr>
                    <th scope="col" style="width: 50px;">
                        <input type="checkbox" id="select-all" aria-label="Select all employees" checked>
                    </th>
                    <th scope="col">First Name</th>
                    <th scope="col">Last Name</th>
                    <th scope="col">Department</th>
                    <th scope="col">Title</th>
                    <th scope="col">Current Salary</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr class="employee-row">
                        <td class="employee-tick">
                            <input type="checkbox" class="employee-checkbox" value="{{ $employee->emp_no }}" aria-label="Select {{ $employee->first_name }} {{ $employee->last_name }}" checked>
                        </td>
                        <td>{{ $employee->first_name }}</td>
                        <td><a class="link-light" href="{{ route('employees.show', $employee->emp_no) }}">{{ $employee->last_name }}</a></td>
                        <td>{{ $employee->department_name ?? '-' }}</td>
                        <td>{{ $employee->title_name ?? '-' }}</td>
                        <td>@include('employees.salary')</td>
                    </tr>
                @empty
                    <tr><td colspan="6">Nobody matches these filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">
        {{ $employees->onEachSide(1)->withQueryString()->links('pagination::bootstrap-4') }}
    </div>
</div>

<div id="exportToast" class="export-toast" role="status" hidden>
    <strong id="exportTitle"></strong>
    <p id="exportMessage" class="my-2"></p>
    <div class="progress mb-2"><div id="exportProgress" class="progress-bar bg-success"></div></div>
    <button type="button" id="exportClose" class="btn btn-danger btn-sm">Close</button>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/employees.js') }}"></script>
@endsection
