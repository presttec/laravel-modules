{{-- IA: call changelog-server.py --}}
{{-- IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file. --}}
@extends('layouts.web')

@section('title', 'Module Code Generator')
@section('heading', 'Module Code Generator')

@section('content')
    <p>Code generation is available through Artisan commands from the project directory.</p>
    <pre><code>php artisan list module-make</code></pre>
    <p>Generated files are written only inside the selected module.</p>
@endsection
