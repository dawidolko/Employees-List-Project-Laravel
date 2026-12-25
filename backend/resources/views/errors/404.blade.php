{{-- Nothing at this address, most often an employee number that does not exist. --}}
@extends('layouts.app', ['pageTitle' => 'Not found', 'pageDescription' => 'This page does not exist.'])

@section('content')
<div class="wrap lost">
    <h1>Nothing here</h1>
    <p>{{ request()->is('employees/*') ? 'No employee has this number.' : 'There is no page at this address.' }} Search for the person instead:</p>
    <form class="search" action="{{ route('employees.index') }}" method="GET" role="search">
        <label class="quiet" for="q">Search by name or employee number</label>
        @include('partials.icon', ['name' => 'search'])
        <input type="search" id="q" name="q" maxlength="60" placeholder="Name or employee number" autocomplete="off">
        <button class="button button--main" type="submit">Search</button>
    </form>
    <p><a href="{{ route('home') }}">Open the whole directory</a></p>
</div>
@endsection
