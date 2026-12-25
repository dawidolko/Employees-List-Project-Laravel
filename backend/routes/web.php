<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['pageTitle' => 'Employee Management System']);
})->name('home');

Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/employees/export/pdf/check', [EmployeeController::class, 'exportPdfCheck'])->name('employees.export.pdf.check');

Route::middleware('throttle:exports')->group(function () {
    Route::get('/employees/export/pdf', [EmployeeController::class, 'exportPdf'])->name('employees.export.pdf');
    Route::get('/employees/export/csv', [EmployeeController::class, 'exportCsv'])->name('employees.export.csv');
    Route::get('/employees/{emp_no}/export/pdf', [EmployeeController::class, 'exportEmployeePdf'])->whereNumber('emp_no')->name('employees.export.employee.pdf');
});

Route::get('/employees/{emp_no}', [EmployeeController::class, 'show'])->whereNumber('emp_no')->name('employees.show');
