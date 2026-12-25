<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Support\Directory;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * The directory with its filters, the page of one employee, and the exports.
 * Every export takes the same filters and order as the list, plus the rows the
 * visitor ticked: all_selected with deselected_ids, or selected_ids, both as a
 * list or as one text with commas.
 */
class EmployeeController extends Controller
{
    private const PER_PAGE = 25;

    public function __construct(private readonly Directory $directory) {}

    /** A wrong filter is explained on the page and left out; the others still work. */
    public function index(Request $request)
    {
        $check = $this->check($request);
        $wrong = $check->errors();
        $filters = $this->used(Arr::except($request->query(), $wrong->keys()), Directory::FILTERS);
        [$sort, $direction] = $this->order($request);

        return view('employees.index', [
            'filters' => $filters,
            'wrong' => $wrong,
            'sort' => $sort,
            'direction' => $direction,
            'employees' => $this->directory->sorted($filters, $sort, $direction)
                ->paginate(self::PER_PAGE)->withPath(route('employees.index'))->appends($this->address($filters, $sort, $direction)),
            'facets' => $this->directory->facets($filters),
            'departments' => $this->directory->departmentNames(),
            'span' => $this->directory->span(),
            'everybody' => $this->directory->facets([])['status'],
        ]);
    }

    public function show($emp_no)
    {
        $employee = $this->employee($emp_no);
        $department = $employee->last_department?->dept_no;

        return view('employees.show', [
            'employee' => $employee,
            'span' => $this->directory->span(),
            'career' => $employee->career(),
            'standing' => $employee->is_current && $department && $employee->last_salary
                ? $this->directory->standing($department, $employee->last_salary->salary) : null,
            'spread' => $this->directory->departments()->firstWhere('number', $department),
            'colleagues' => $this->directory->people(['department' => $department, 'status' => 'current'])
                ->whereKeyNot($employee->emp_no)
                ->whereHas('titles', fn (Builder $title) => $title->where('to_date', Employee::STILL)->where('title', $employee->title_name))
                ->orderByRaw('abs(emp_no - ?)', [$employee->emp_no])->limit(6)->get(),
            'position' => $this->directory->count(['department' => $department, 'status' => 'current']),
        ]);
    }

    public function exportEmployeePdf($emp_no)
    {
        $employee = $this->employee($emp_no);
        $this->allowPdfMemory();

        return Pdf::loadView('employees.export_employee', compact('employee'))
            ->setPaper('A4', 'portrait')
            ->download('employee_export_'.$emp_no.'_'.date('Y-m-d_H-i-s').'.pdf');
    }

    public function exportPdf(Request $request)
    {
        $query = $this->chosen($request);
        if ($message = $this->refusal($query->count())) {
            return redirect()->route('employees.index', $request->only(Directory::FILTERS))->with('error', $message);
        }
        $this->allowPdfMemory();

        return Pdf::loadView('employees.export', ['employees' => $query->get()])
            ->setPaper('A4', 'landscape')
            ->download('employees_export_'.date('Y-m-d_H-i-s').'.pdf');
    }

    public function exportPdfCheck(Request $request)
    {
        $count = $this->chosen($request)->count();
        $message = $this->refusal($count);

        return response()->json(['count' => $count, 'message' => $message], $message ? 422 : 200);
    }

    /** Written row by row, so the whole table never sits in memory. */
    public function exportCsv(Request $request)
    {
        $query = $this->chosen($request);

        return response()->streamDownload(function () use ($query) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['First Name', 'Last Name', 'Department', 'Title', 'Current Salary', 'Total Salaries'], escape: '');
            $query->lazy(300)->each(fn (Employee $employee) => fputcsv($file, [
                $employee->first_name,
                $employee->last_name,
                $employee->department_name,
                $employee->title_name,
                $employee->last_salary?->salary,
                $employee->total_salaries,
            ], escape: ''));
        }, 'employees_export_'.date('Y-m-d_H-i-s').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function check(Request $request): \Illuminate\Validation\Validator
    {
        return Validator::make($request->query(), [
            'q' => 'nullable|string|max:60',
            'status' => 'nullable|in:current,former',
            'gender' => 'nullable|in:M,F',
            'salary_min' => 'nullable|integer|min:0|max:99999999',
            'salary_max' => ['nullable', 'integer', 'min:0', 'max:99999999',
                fn (string $name, $value, \Closure $fail) => is_numeric($request->query('salary_min')) && $value < $request->query('salary_min')
                    ? $fail('The highest pay is lower than the lowest pay, so nobody could match.') : null],
            'department' => 'nullable|string|exists:departments,dept_no',
        ], array_fill_keys(['salary_max.integer', 'salary_max.min', 'salary_max.max'], 'The highest pay must be a whole number, 0 or more.') + [
            'q.*' => 'A search can have up to 60 characters.',
            'status.*' => 'This status does not exist.',
            'gender.*' => 'This gender does not exist.',
            'salary_min.*' => 'The lowest pay must be a whole number, 0 or more.',
            'department.*' => 'This department does not exist.',
        ]);
    }

    private function chosen(Request $request): Builder
    {
        $check = $this->check($request);
        if ($check->fails()) {
            /* The page before may have been an export, which cannot show a message, so this always leads to the list. */
            throw (new ValidationException($check))->redirectTo(route('employees.index'));
        }
        $lists = collect($request->only(['selected_ids', 'deselected_ids']))
            ->map(fn ($ids) => array_map('intval', is_array($ids) ? Arr::flatten($ids) : explode(',', (string) $ids)));
        $query = $this->directory->sorted($this->used($check->validated(), Directory::FILTERS), ...$this->order($request));

        return $request->has('all_selected')
            ? $query->whereNotIn('emp_no', $lists['deselected_ids'] ?? [])
            : $query->when($lists['selected_ids'] ?? null, fn (Builder $query, $selected) => $query->whereIn('emp_no', $selected));
    }

    private function order(Request $request): array
    {
        $sort = $request->query('sort');

        return [
            in_array($sort, Directory::SORTS, true) ? $sort : 'name',
            $request->query('dir') === 'desc' ? 'desc' : 'asc',
        ];
    }

    private function used(array $values, array $names): array
    {
        return array_filter(Arr::only($values, $names), fn ($value) => is_scalar($value) && trim((string) $value) !== '');
    }

    /** What the address of the list has to carry; the usual order is left out. */
    private function address(array $filters, string $sort, string $direction): array
    {
        return $filters + ($sort === 'name' ? [] : ['sort' => $sort]) + ($direction === 'asc' ? [] : ['dir' => $direction]);
    }

    private function employee($emp_no): Employee
    {
        return Employee::with(['deptEmps.department', 'salaries', 'titles'])->findOrFail($emp_no);
    }

    private function refusal(int $count): ?string
    {
        $most = config('demo.pdf_rows');

        return match (true) {
            $count === 0 => 'There is nobody to export. Change the filters or tick some rows.',
            $count > $most => "A PDF can hold up to {$most} employees and this list has {$count}. Narrow it down with the filters, or export a CSV file.",
            default => null,
        };
    }

    private function allowPdfMemory(): void
    {
        ini_set('memory_limit', config('demo.pdf_memory'));
    }
}
