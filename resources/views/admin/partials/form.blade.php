@php
$title = $title ?? 'Create Item';
$routePrefix = $routePrefix ?? 'items';
$item = $item ?? null;
$fields = $fields ?? [];
$action = $item ? route('admin.'.$routePrefix.'.update', $item) : route('admin.'.$routePrefix.'.store');
$method = $item ? 'PUT' : 'POST';
@endphp

<x-admin.layout.app :pageTitle="$title">
    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">{{ $title }}</h1>
            <p class="admin-page-subtitle">{{ $item ? 'Edit existing item' : 'Create a new item' }}</p>
        </div>
        <a href="{{ route('admin.'.$routePrefix.'.index') }}" class="btn btn-outline">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
            Back to List
        </a>
    </div>

    <form action="{{ $action }}" method="{{ $method }}" class="admin-form" enctype="multipart/form-data">
        @method($method)
        @csrf

        @foreach($fields as $field)
            <div class="form-group">
                <label class="form-label" for="{{ $field['name'] }}">
                    {{ $field['label'] }}
                    @if($field['required'] ?? false) <span class="required">*</span> @endif
                </label>

                @switch($field['type'] ?? 'text')
                    @case('textarea')
                        <textarea class="form-textarea" id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="{{ $field['rows'] ?? 6 }}" placeholder="{{ $field['placeholder'] ?? '' }}">{{ old($field['name'], $item->{$field['name']} ?? '') }}</textarea>
                        @break
                    @case('select')
                        <select class="form-select" id="{{ $field['name'] }}" name="{{ $field['name'] }}">
                            <option value="">Select...</option>
                            @foreach($field['options'] ?? [] as $value => $label)
                                <option value="{{ $value }}" {{ (old($field['name'], $item->{$field['name']} ?? '') == $value) ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @break
                    @case('checkbox')
                        <div class="form-checkbox">
                            <input type="checkbox" id="{{ $field['name'] }}" name="{{ $field['name'] }}" value="1" {{ (old($field['name'], $item->{$field['name']} ?? false)) ? 'checked' : '' }}>
                            <label for="{{ $field['name'] }}">{{ $field['label'] }}</label>
                        </div>
                        @break
                    @case('image')
                        <input type="text" class="form-input" id="{{ $field['name'] }}" name="{{ $field['name'] }}" value="{{ old($field['name'], $item->{$field['name']} ?? '') }}" placeholder="{{ $field['placeholder'] ?? 'Image path or URL' }}">
                        @if($item && $item->{$field['name']})
                            <img src="{{ asset($item->{$field['name']}) }}" alt="Preview" class="image-preview" style="margin-top:12px;">
                        @endif
                        @break
                    @case('file')
                        <input type="text" class="form-input" id="{{ $field['name'] }}" name="{{ $field['name'] }}" value="{{ old($field['name'], $item->{$field['name']} ?? '') }}" placeholder="{{ $field['placeholder'] ?? 'File path or URL' }}">
                        @break
                    @default
                        <input type="{{ $field['input_type'] ?? 'text' }}" class="form-input" id="{{ $field['name'] }}" name="{{ $field['name'] }}" value="{{ old($field['name'], $item->{$field['name']} ?? '') }}" placeholder="{{ $field['placeholder'] ?? '' }}">
                @endswitch

                @if(isset($field['help']))
                    <p class="form-help">{{ $field['help'] }}</p>
                @endif
            </div>
        @endforeach

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                {{ $item ? 'Update' : 'Create' }}
            </button>
            <a href="{{ route('admin.'.$routePrefix.'.index') }}" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</x-admin.layout.app>