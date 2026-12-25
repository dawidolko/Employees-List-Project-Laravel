{{-- The salary and title history, the same on the page and in the PDF file. $class is the class of the tables. --}}
@foreach ([['Salary history', 'Salary', 'salary', $employee->salaries], ['Title history', 'Title', 'title', $employee->titles]] as [$heading, $column, $field, $rows])
    <h2 class="h3 mt-4">{{ $heading }}</h2>
    <table class="{{ $class }}">
        <thead>
            <tr>
                <th scope="col">From</th>
                <th scope="col">To</th>
                <th scope="col">{{ $column }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows->sortBy('from_date') as $row)
                <tr>
                    <td>{{ $row->from_date }}</td>
                    <td>{{ $row->to_date === \App\Models\Employee::STILL ? 'now' : $row->to_date }}</td>
                    <td>{{ $row->$field }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endforeach
