<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The tables of the employee data, the same as in database/001-employees-complete.sql.
 * They are made only where that file has not been imported, for example on SQLite.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('employees')) {
            return;
        }

        Schema::create('employees', function (Blueprint $table) {
            $table->integer('emp_no')->primary();
            $table->date('birth_date');
            $table->string('first_name', 14);
            $table->string('last_name', 16);
            $table->enum('gender', ['M', 'F'])->index();
            $table->date('hire_date');
        });

        Schema::create('departments', function (Blueprint $table) {
            $table->char('dept_no', 4)->primary();
            $table->string('dept_name', 40)->unique();
        });

        foreach (['dept_manager', 'dept_emp'] as $name) {
            Schema::create($name, function (Blueprint $table) {
                $table->integer('emp_no');
                $table->char('dept_no', 4);
                $table->date('from_date');
                $table->date('to_date');
                $table->primary(['emp_no', 'dept_no']);
                $table->foreign('emp_no')->references('emp_no')->on('employees')->cascadeOnDelete();
                $table->foreign('dept_no')->references('dept_no')->on('departments')->cascadeOnDelete();
            });
        }

        Schema::create('titles', function (Blueprint $table) {
            $table->integer('emp_no');
            $table->string('title', 50);
            $table->date('from_date');
            $table->date('to_date')->nullable();
            $table->primary(['emp_no', 'title', 'from_date']);
            $table->foreign('emp_no')->references('emp_no')->on('employees')->cascadeOnDelete();
        });

        Schema::create('salaries', function (Blueprint $table) {
            $table->integer('emp_no');
            $table->integer('salary');
            $table->date('from_date');
            $table->date('to_date');
            $table->primary(['emp_no', 'from_date']);
            $table->foreign('emp_no')->references('emp_no')->on('employees')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        foreach (['salaries', 'titles', 'dept_emp', 'dept_manager', 'departments', 'employees'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
