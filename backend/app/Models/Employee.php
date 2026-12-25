<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * One employee. In this data a period that still lasts ends on 9999-01-01. For
 * somebody who has left, the *_name and last_salary attributes give the last
 * known value instead of the current one.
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

    public function currentDeptEmp()
    {
        return $this->hasOne(DeptEmp::class, 'emp_no', 'emp_no')->where('to_date', self::STILL);
    }

    public function currentDepartment()
    {
        return $this->hasOneThrough(
            Department::class,
            DeptEmp::class,
            'emp_no', 
            'dept_no',
            'emp_no', 
            'dept_no' 
        )->where('dept_emp.to_date', self::STILL);
    }

    public function titles()
    {
        return $this->hasMany(Title::class, 'emp_no', 'emp_no');
    }

    public function currentTitle()
    {
        return $this->hasOne(Title::class, 'emp_no', 'emp_no')->where('to_date', self::STILL);
    }

    public function salaries()
    {
        return $this->hasMany(Salary::class, 'emp_no', 'emp_no');
    }

    public function currentSalary()
    {
        return $this->hasOne(Salary::class, 'emp_no', 'emp_no')->where('to_date', self::STILL);
    }

    public function getDepartmentNameAttribute(): ?string
    {
        return $this->currentDepartment?->dept_name ?? $this->deptEmps->sortByDesc('to_date')->first()?->department?->dept_name;
    }

    public function getTitleNameAttribute(): ?string
    {
        return $this->currentTitle?->title ?? $this->titles->sortByDesc('to_date')->first()?->title;
    }

    public function getLastSalaryAttribute(): ?Salary
    {
        return $this->currentSalary ?? $this->salaries->sortByDesc('to_date')->first();
    }

    public function getTotalSalariesAttribute(): int
    {
        return (int) $this->salaries->sum('salary');
    }

    public function getIsCurrentAttribute(): bool
    {
        return $this->deptEmps->contains('to_date', self::STILL);
    }
}
