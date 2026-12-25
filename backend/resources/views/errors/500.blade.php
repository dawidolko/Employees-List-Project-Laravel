{{-- Shown when the application itself fails, so it does not ask the database for anything. --}}
@extends('layouts.app', ['pageTitle' => 'Something broke', 'pageDescription' => 'The page could not be made.'])

@section('content')
<div class="wrap lost">
    <h1>This page broke</h1>
    <p>The server could not make it. Load it again in a minute; if it keeps failing, <a href="https://github.com/dawidolko/Employees-List-Project-Laravel/issues">report it on GitHub</a>.</p>
    <p><a class="button button--main" href="{{ route('home') }}">Open the directory</a></p>
</div>
@endsection
