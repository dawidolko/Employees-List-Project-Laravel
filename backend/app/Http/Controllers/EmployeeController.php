<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * The list of employees with its filters, the page of one employee, and the
 * exports. Every export takes the same filters as the list, plus the rows the
 * visitor ticked: all_selected with deselected_ids, or selected_ids.
 */
class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);
        $employees = $this->query($filters)->paginate(15);
        $departments = Department::orderBy('dept_name')->get();

        return view('employees.index', compact('employees', 'departments'));
    }

    public function show($emp_no)
    {
        return view('employees.show', $this->employee($emp_no));
    }

    public function exportEmployeePdf($emp_no)
    {
        $data = $this->employee($emp_no);
        $this->allowPdfMemory();

        return Pdf::loadView('employees.export_employee', $data)
            ->setPaper('A4', 'portrait')
            ->download('employee_export_'.$emp_no.'_'.date('Y-m-d_H-i-s').'.pdf');
    }

    public function exportPdf(Request $request)
    {
        $query = $this->selection($request, $this->query($this->filters($request)));
        if ($message = $this->refusal($query->count())) {
            return redirect()->route('employees.index')->with('error', $message);
        }
        $this->allowPdfMemory();

        return Pdf::loadView('employees.export', ['employees' => $query->get()])
            ->setPaper('A4', 'landscape')
            ->download('employees_export_'.date('Y-m-d_H-i-s').'.pdf');
    }

    public function exportPdfCheck(Request $request)
    {
        $count = $this->selection($request, $this->query($this->filters($request)))->count();
        $message = $this->refusal($count);

        return response()->json(['count' => $count, 'message' => $message], $message ? 422 : 200);
    }

    /** Written row by row, so the whole table never sits in memory. */
    public function exportCsv(Request $request)
    {
        $query = $this->selection($request, $this->query($this->filters($request)));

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

    /** A wrong filter always leads to the list: the page before may have been an export, which cannot show a message. */
    private function filters(Request $request): array
    {
        try {
            return $this->checkedFilters($request);
        } catch (ValidationException $exception) {
            throw $exception->redirectTo(route('employees.index'));
        }
    }

    private function checkedFilters(Request $request): array
    {
        return $request->validate([
            'status' => 'nullable|in:current,former',
            'gender' => 'nullable|in:M,F',
            'salary_min' => 'nullable|integer|min:0',
            'salary_max' => 'nullable|integer|min:0',
            'department' => 'nullable|string|exists:departments,dept_no',
        ], [
            'status.in' => 'This status does not exist.',
            'gender.in' => 'This gender does not exist.',
            'salary_min.*' => 'The lowest salary must be a whole number, 0 or more.',
            'salary_max.*' => 'The highest salary must be a whole number, 0 or more.',
            'department.*' => 'This department does not exist.',
        ]);
    }

    private function query(array $filters): Builder
    {
        $working = fn (Builder $query) => $query->where('to_date', Employee::STILL);

        return Employee::query()
            ->with(['currentTitle', 'currentSalary', 'currentDepartment', 'deptEmps.department', 'titles', 'salaries'])
            ->orderBy('emp_no')
            ->when($filters['gender'] ?? null, fn (Builder $query, $gender) => $query->where('gender', $gender))
            ->when(($filters['status'] ?? null) === 'current', fn (Builder $query) => $query->whereHas('deptEmps', $working))
            ->when(($filters['status'] ?? null) === 'former', fn (Builder $query) => $query->whereDoesntHave('deptEmps', $working))
            ->when(isset($filters['salary_min']), fn (Builder $query) => $query
                ->whereHas('currentSalary', fn (Builder $salary) => $salary->where('salary', '>=', $filters['salary_min'])))
            ->when(isset($filters['salary_max']), fn (Builder $query) => $query
                ->whereHas('currentSalary', fn (Builder $salary) => $salary->where('salary', '<=', $filters['salary_max'])))
            ->when($filters['department'] ?? null, fn (Builder $query, $department) => $query
                ->whereHas('currentDepartment', fn (Builder $current) => $current->where('departments.dept_no', $department)));
    }

    private function selection(Request $request, Builder $query): Builder
    {
        $ids = $request->validate([
            'selected_ids' => 'array',
            'selected_ids.*' => 'integer',
            'deselected_ids' => 'array',
            'deselected_ids.*' => 'integer',
        ]);

        return $request->has('all_selected')
            ? $query->whereNotIn('emp_no', $ids['deselected_ids'] ?? [])
            : $query->when($ids['selected_ids'] ?? null, fn (Builder $query, $selected) => $query->whereIn('emp_no', $selected));
    }

    private function employee($emp_no): array
    {
        $employee = Employee::with([
            'currentTitle', 'currentSalary', 'currentDepartment', 'deptEmps.department', 'salaries', 'titles',
        ])->findOrFail($emp_no);

        return ['employee' => $employee, 'totalSalaries' => $employee->total_salaries];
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
