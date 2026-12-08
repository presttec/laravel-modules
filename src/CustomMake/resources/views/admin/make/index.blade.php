{{-- IA: call changelog-server.py --}}
{{-- IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file. --}}
@extends('layouts.admin')

@section('title', 'Code Generator')
@section('heading', 'Code Generator')

@section('content')
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <p>Generator commands run in the background. Existing files are not overwritten.</p>

    <div class="space-y-6">
        @foreach ($commands as $item)
            <section class="rounded border p-4">
                <h2 class="font-semibold"><code>{{ $item['command'] }}</code></h2>
                <p class="text-sm text-gray-600">
                    API: <code>POST /api/make/commands/{{ $item['slug'] }}</code>
                </p>

                <form method="POST" action="{{ route('modules.make.admin.commands.'.$item['slug']) }}" class="mt-4 space-y-3">
                    @csrf

                    @foreach ($item['arguments'] as $argument)
                        <div>
                            <label for="{{ $item['slug'].'-'.$argument['name'] }}" class="block text-sm font-medium">
                                {{ $argument['name'] }}{{ $argument['required'] ? ' *' : '' }}
                            </label>
                            <input
                                id="{{ $item['slug'].'-'.$argument['name'] }}"
                                name="arguments[{{ $argument['name'] }}]"
                                type="text"
                                value="{{ old('arguments.'.$argument['name']) }}"
                                @required($argument['required'])
                                class="mt-1 block w-full rounded border-gray-300"
                            >
                            @if (isset($errors) && ($error = $errors->first('arguments.'.$argument['name'])))
                                <p class="mt-1 text-sm text-red-600">{{ $error }}</p>
                            @endif
                        </div>
                    @endforeach

                    <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white">
                        Queue command
                    </button>
                </form>
            </section>
        @endforeach
    </div>
@endsection
