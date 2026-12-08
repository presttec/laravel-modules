@extends('layouts.web')

@section('title', 'Module Code Generator')
@section('heading', 'Module Code Generator')

@section('content')
    <p>Code generation is available through Artisan commands from the project directory.</p>
    <pre><code>php artisan list module-make</code></pre>
    <p>Generated files are written only inside the selected module.</p>
@endsection
