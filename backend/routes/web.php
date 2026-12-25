<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

/*
 * The directory is the home page. /employees shows the same page and carries the filters, so links from before still work.
 */
Route::get('/', [EmployeeController::class, 'index'])->name('home');
Route::get('/departments', DepartmentController::class)->name('departments.index');
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/export/pdf/check', [EmployeeController::class, 'exportPdfCheck'])->name('employees.export.pdf.check');

Route::middleware('throttle:exports')->group(function () {
    Route::get('/employees/export/pdf', [EmployeeController::class, 'exportPdf'])->name('employees.export.pdf');
    Route::get('/employees/export/csv', [EmployeeController::class, 'exportCsv'])->name('employees.export.csv');
    Route::get('/employees/{emp_no}/export/pdf', [EmployeeController::class, 'exportEmployeePdf'])->whereNumber('emp_no')->name('employees.export.employee.pdf');
});

Route::get('/employees/{emp_no}', [EmployeeController::class, 'show'])->whereNumber('emp_no')->name('employees.show');
