{{-- IA: call changelog-server.py --}}
{{-- IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file. --}}
@extends('layouts.client')

@section('title', 'Module Code Generator')
@section('heading', 'Module Code Generator')

@section('content')
    <p>Code generation is available through Artisan commands from the project directory.</p>
    <pre><code>php artisan list custom-make</code></pre>
    <p>This page does not create or modify project files.</p>
@endsection
