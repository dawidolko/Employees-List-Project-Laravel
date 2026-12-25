@extends('layouts.app')

@section('content')
    @include('layouts.slider')

    <div class="container my-4 text-center">
        <h1 class="h2">Welcome to the Employee Management System</h1>
        <p>Browse the employee records, filter them and export them.</p>
        <a href="{{ route('employees.index') }}" class="btn btn-primary">Open the directory</a>
    </div>
@endsection
