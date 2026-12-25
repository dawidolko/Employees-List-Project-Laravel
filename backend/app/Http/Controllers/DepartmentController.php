<?php

namespace App\Http\Controllers;

use App\Support\Directory;

/** The departments side by side: head count over the years and the spread of the pay. */
class DepartmentController extends Controller
{
    public function __invoke(Directory $directory)
    {
        return view('departments.index', [
            'departments' => $directory->departments(),
            'span' => $directory->span(),
        ]);
    }
}
