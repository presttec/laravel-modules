{{-- IA: call changelog-server.py --}}
{{-- IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file. --}}
@extends('layouts.admin')

@section('title', __(':module settings', ['module' => $settings['name']]))
@section('heading', __(':module settings', ['module' => $settings['name']]))

@section('content')
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <section class="card">
        <form method="POST" action="{{ route('modules.make.admin.settings.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label" for="description">{{ __('Description') }}</label>
                <textarea class="form-control" id="description" name="description" maxlength="2000">{{ old('description', $settings['description'] ?? '') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="icon">{{ __('Font Awesome icon classes') }}</label>
                <input class="form-control" id="icon" name="icon" value="{{ old('icon', $settings['icon']) }}" required>
                @error('icon')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @foreach ([
                'enabled' => __('Module enabled'),
                'showWeb' => __('Show web area'),
                'showClient' => __('Show client area'),
                'showSideBarClient' => __('Show in client sidebar'),
            ] as $field => $label)
                <div class="mb-3">
                    <input type="hidden" name="{{ $field }}" value="0">
                    <label class="form-label" for="{{ $field }}">
                        <input id="{{ $field }}" name="{{ $field }}" type="checkbox" value="1"
                            @checked(old($field, $settings[$field]))>
                        {{ $label }}
                    </label>
                    @error($field)
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <button class="btn btn-primary" type="submit">{{ __('Save settings') }}</button>
        </form>
    </section>
@endsection
