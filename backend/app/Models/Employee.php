<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * One employee. In this data a period that still lasts ends on 9999-01-01. For
 * somebody who has left, the last_* and *_name attributes give the last known
 * value, so they read the same for everybody.
 * getLeftOnAttribute: The day of leaving, or null for somebody who still works.
 * career: Every pay from the first one, with what changed since the one before and the position and
 * department held then.
 * stay: "12 years", or months for a shorter stay.
 */
class Employee extends Model
{
    public const STILL = '9999-01-01';

    protected $primaryKey = 'emp_no';
    public $incrementing = false;
    public $timestamps = false;
    protected $table = 'employees';

    public function deptEmps()
    {
        return $this->hasMany(DeptEmp::class, 'emp_no', 'emp_no');
    }

    public function titles()
    {
        return $this->hasMany(Title::class, 'emp_no', 'emp_no');
    }

    public function salaries()
    {
        return $this->hasMany(Salary::class, 'emp_no', 'emp_no');
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name.' '.$this->last_name;
    }

    public function getLastDepartmentAttribute(): ?Department
    {
        return $this->newest($this->deptEmps)?->department;
    }

    public function getDepartmentNameAttribute(): ?string
    {
        return $this->last_department?->dept_name;
    }

    public function getTitleNameAttribute(): ?string
    {
        return $this->newest($this->titles)?->title;
    }

    public function getLastSalaryAttribute(): ?Salary
    {
        return $this->newest($this->salaries);
    }

    public function getTotalSalariesAttribute(): int
    {
        return (int) $this->salaries->sum('salary');
    }

    public function getIsCurrentAttribute(): bool
    {
        return $this->deptEmps->contains('to_date', self::STILL);
    }

    public function getLeftOnAttribute(): ?string
    {
        return $this->is_current ? null : $this->deptEmps->max('to_date');
    }

    public function career(): Collection
    {
        $before = null;

        return $this->salaries->sortBy('from_date')->values()->map(function (Salary $salary) use (&$before) {
            $title = $this->heldOn($this->titles, $salary->from_date)?->title;
            $step = [
                'from' => $salary->from_date,
                'to' => $salary->to_date === self::STILL ? null : $salary->to_date,
                'salary' => (int) $salary->salary,
                'change' => $before ? round(100 * ($salary->salary / $before['salary'] - 1), 1) : null,
                'title' => $title,
                'promoted' => $before !== null && $before['title'] !== $title,
                'department' => $this->heldOn($this->deptEmps, $salary->from_date)?->department?->dept_name,
            ];

            return $before = $step;
        });
    }

    public function stay(int $untilYear): string
    {
        $end = Carbon::parse($this->left_on ?? $untilYear.'-01-01');
        $months = max(1, (int) Carbon::parse($this->hire_date)->diffInMonths($end));

        return $months < 12 ? $months.' '.str('month')->plural($months) : intdiv($months, 12).' '.str('year')->plural(intdiv($months, 12));
    }

    private function newest(Collection $rows): ?Model
    {
        return $rows->sortBy([['to_date', 'desc'], ['from_date', 'desc']])->first();
    }

    private function heldOn(Collection $rows, string $day): ?Model
    {
        return $rows->sortBy('from_date')->last(fn (Model $row) => $row->from_date <= $day) ?? $rows->sortBy('from_date')->first();
    }
}
