{{-- The current salary, or the last one with its end date for somebody who has left. --}}
@if ($employee->last_salary)
    {{ $employee->last_salary->salary }}
    @unless ($employee->currentSalary)
        <small>(until {{ $employee->last_salary->to_date }})</small>
    @endunless
@else
    -
@endif
