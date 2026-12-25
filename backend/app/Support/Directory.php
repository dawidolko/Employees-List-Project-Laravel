<?php

namespace App\Support;

use App\Models\Department;
use App\Models\DeptEmp;
use App\Models\Employee;
use App\Models\Salary;
use App\Models\Title;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Every question the pages ask about the people: who matches the filters, how
 * many would match another choice, and what a department looks like. Position,
 * department and pay always mean the last known value, so somebody who has left
 * is still found where they worked. The data never changes while the application
 * runs, so the answers that read every row are kept for a while.
 */
class Directory
{
    public const FILTERS = ['q', 'status', 'department', 'gender', 'salary_min', 'salary_max'];

    public const SORTS = ['name', 'position', 'department', 'hired', 'salary'];

    public const PAY_STEP = 10000;

    private const KEEP = 600;

    /** The people who match, without an order. $except leaves one filter out. */
    public function people(array $filters, ?string $except = null): Builder
    {
        $chosen = fn (string $name) => $name === $except ? null : ($filters[$name] ?? null);
        $working = fn ($query) => $query->select(DB::raw(1))->from('dept_emp')
            ->whereColumn('dept_emp.emp_no', 'employees.emp_no')->where('to_date', Employee::STILL);

        return Employee::query()
            ->when($chosen('q'), fn (Builder $query, $words) => $this->search($query, $words))
            ->when($chosen('status') === 'current', fn (Builder $query) => $query->whereExists($working))
            ->when($chosen('status') === 'former', fn (Builder $query) => $query->whereNotExists($working))
            ->when($chosen('gender'), fn (Builder $query, $gender) => $query->where('gender', $gender))
            ->when($chosen('department'), fn (Builder $query, $department) => $query->where($this->last(DeptEmp::class, 'dept_no'), '=', $department))
            ->when($except !== 'salary' && isset($filters['salary_min']), fn (Builder $query) => $query
                ->where($this->last(Salary::class, 'salary'), '>=', (int) $filters['salary_min']))
            ->when($except !== 'salary' && isset($filters['salary_max']), fn (Builder $query) => $query
                ->where($this->last(Salary::class, 'salary'), '<=', (int) $filters['salary_max']));
    }

    /** The same people in the chosen order, with everything a row shows. */
    public function sorted(array $filters, string $sort = 'name', string $direction = 'asc'): Builder
    {
        $query = $this->people($filters)->with(['deptEmps.department', 'titles', 'salaries']);

        match ($sort) {
            'position' => $query->orderBy($this->last(Title::class, 'title'), $direction),
            'department' => $query->orderBy(Department::select('dept_name')
                ->where('dept_no', '=', $this->last(DeptEmp::class, 'dept_no'))->limit(1), $direction),
            'hired' => $query->orderBy('hire_date', $direction),
            'salary' => $query->orderBy($this->last(Salary::class, 'salary'), $direction),
            default => null,
        };
        $byName = $sort === 'name' ? $direction : 'asc';

        return $query->orderBy('last_name', $byName)->orderBy('first_name', $byName)->orderBy('emp_no');
    }

    /** For every choice of every filter: how many people it would leave, given the other filters. */
    public function facets(array $filters): array
    {
        $count = function () use ($filters) {
            $everybody = $this->people($filters, 'status')->count();
            $working = $this->people(['status' => 'current'] + $filters)->count();

            return [
                'status' => ['' => $everybody, 'current' => $working, 'former' => $everybody - $working],
                'gender' => $this->group($this->people($filters, 'gender'), 'gender'),
                'department' => $this->group($this->people($filters, 'department'), $this->last(DeptEmp::class, 'dept_no')),
                'pay' => $this->group($this->people($filters, 'salary'), $this->last(Salary::class, 'salary'), self::PAY_STEP),
            ];
        };
        ksort($filters);
        $typed = array_intersect_key($filters, array_flip(['q', 'salary_min', 'salary_max']));

        return $typed ? $count() : Cache::remember('facets:'.http_build_query($filters), self::KEEP, $count);
    }

    public function count(array $filters, ?string $except = null): int
    {
        return $this->people($filters, $except)->count();
    }

    public function departmentNames(): Collection
    {
        return Department::orderBy('dept_name')->pluck('dept_name', 'dept_no');
    }

    /** The years the data covers, as the first day of the first and the day after the last one. */
    public function span(): array
    {
        return Cache::remember('span', self::KEEP, fn () => [
            (int) substr((string) Employee::min('hire_date'), 0, 4) ?: (int) date('Y'),
            (int) substr((string) Salary::max('from_date'), 0, 4) + 1 ?: (int) date('Y') + 1,
        ]);
    }

    /** Head count today and at the start of every year, the spread of the pay and the commonest positions. */
    public function departments(): Collection
    {
        return Cache::remember('departments', self::KEEP, function () {
            [$first, $last] = $this->span();
            $working = DeptEmp::where('dept_emp.to_date', Employee::STILL);
            $pay = $working->clone()->join('salaries', fn ($join) => $join->on('salaries.emp_no', 'dept_emp.emp_no')
                ->where('salaries.to_date', Employee::STILL))
                ->orderBy('salary')->toBase()->get(['dept_no', 'salary'])->groupBy('dept_no');
            $positions = $working->clone()->join('titles', fn ($join) => $join->on('titles.emp_no', 'dept_emp.emp_no')
                ->where('titles.to_date', Employee::STILL))
                ->selectRaw('dept_no, title, count(*) as people')->groupBy('dept_no', 'title')->orderByDesc('people')
                ->toBase()->get()->groupBy('dept_no');
            $stays = DeptEmp::selectRaw('dept_no, substr(from_date, 1, 4) as came, substr(to_date, 1, 4) as went, count(*) as people')
                ->groupBy('dept_no', 'came', 'went')->toBase()->get()->groupBy('dept_no');

            return $this->departmentNames()->map(function (string $name, string $number) use ($pay, $positions, $stays, $first, $last) {
                $salaries = ($pay[$number] ?? collect())->pluck('salary')->map(fn ($salary) => (int) $salary)->all();

                return [
                    'number' => $number,
                    'name' => $name,
                    'people' => count($salaries),
                    'left' => (int) $this->count(['department' => $number, 'status' => 'former']),
                    'pay' => array_map(fn (float $part) => $this->quantile($salaries, $part), [
                        'lowest' => 0, 'quarter' => .25, 'middle' => .5, 'upper' => .75, 'highest' => 1,
                    ]),
                    'positions' => ($positions[$number] ?? collect())->map(fn ($row) => ['title' => $row->title, 'people' => (int) $row->people])->all(),
                    'years' => collect(range($first + 1, $last))->mapWithKeys(fn (int $year) => [$year => (int) ($stays[$number] ?? collect())
                        ->filter(fn ($stay) => (int) $stay->came < $year && (int) $stay->went >= $year)->sum('people')])->all(),
                ];
            })->sortByDesc('people')->values();
        });
    }

    /** Where one pay stands among the people who work in a department now: how many there are and how many earn less. */
    public function standing(string $department, int $salary): array
    {
        $colleagues = $this->people(['department' => $department, 'status' => 'current']);

        return [
            'people' => $colleagues->count(),
            'below' => $colleagues->clone()->where($this->last(Salary::class, 'salary'), '<', $salary)->count(),
        ];
    }

    /** The value a part of the way through a list that is already in order. */
    private function quantile(array $ordered, float $part): ?int
    {
        return $ordered ? $ordered[(int) round($part * (count($ordered) - 1))] : null;
    }

    /** Every word has to be in the first or the last name, or be the employee number. */
    private function search(Builder $query, string $words): Builder
    {
        foreach (preg_split('/[\s,]+/', trim($words), -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $like = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $word).'%';
            $query->where(fn (Builder $either) => $either
                ->whereRaw("first_name like ? escape '!'", [$like])
                ->orWhereRaw("last_name like ? escape '!'", [$like])
                ->when(ctype_digit($word), fn (Builder $number) => $number->orWhere('emp_no', (int) $word)));
        }

        return $query;
    }

    /** The last known value of a history table for the employee of the outer query. */
    private function last(string $model, string $column): \Closure
    {
        $table = (new $model)->getTable();

        return fn ($query) => $query->select($column)->from($table)
            ->whereColumn($table.'.emp_no', 'employees.emp_no')
            ->orderByDesc($table.'.to_date')->orderByDesc($table.'.from_date')->limit(1);
    }

    private function group(Builder $people, string|\Closure $by, ?int $step = null): array
    {
        $rows = $people->toBase();
        is_string($by) ? $rows->addSelect($by.' as choice') : $rows->selectSub($by, 'choice');
        $choice = $step ? 'choice - choice % '.$step : 'choice';

        return DB::query()->fromSub($rows, 'people')->whereNotNull('choice')
            ->selectRaw($choice.' as choice_group, count(*) as number')
            ->groupBy('choice_group')->orderBy('choice_group')->get()
            ->mapWithKeys(fn ($row) => [is_numeric($row->choice_group) ? (int) $row->choice_group : $row->choice_group => (int) $row->number])->all();
    }
}
