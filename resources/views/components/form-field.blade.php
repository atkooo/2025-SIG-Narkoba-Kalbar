@props([
    'label' => '',
    'name' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'options' => [],
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'class' => '',
    'labelClass' => '',
    'inputClass' => '',
    'help' => '',
    'error' => ''
])

@php
    $inputId = $name ?: 'input-' . uniqid();
    $hasError = $error || $errors->has($name);
    $errorMessage = $error ?: $errors->first($name);
@endphp

<div class="mb-3 {{ $class }}">
    @if($label)
        <label for="{{ $inputId }}" class="form-label {{ $labelClass }}">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif
    
    @if($type === 'select')
        <select 
            name="{{ $name }}" 
            id="{{ $inputId }}" 
            class="form-control {{ $hasError ? 'is-invalid' : '' }} {{ $inputClass }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $readonly ? 'readonly' : '' }}
        >
            @if($placeholder)
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach($options as $key => $option)
                <option value="{{ $key }}" {{ $value == $key ? 'selected' : '' }}>
                    {{ $option }}
                </option>
            @endforeach
        </select>
    @elseif($type === 'textarea')
        <textarea 
            name="{{ $name }}" 
            id="{{ $inputId }}" 
            class="form-control {{ $hasError ? 'is-invalid' : '' }} {{ $inputClass }}"
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $readonly ? 'readonly' : '' }}
        >{{ $value }}</textarea>
    @elseif($type === 'checkbox')
        <div class="form-check">
            <input 
                type="checkbox" 
                name="{{ $name }}" 
                id="{{ $inputId }}" 
                class="form-check-input {{ $hasError ? 'is-invalid' : '' }} {{ $inputClass }}"
                value="1"
                {{ $value ? 'checked' : '' }}
                {{ $required ? 'required' : '' }}
                {{ $disabled ? 'disabled' : '' }}
            >
            <label for="{{ $inputId }}" class="form-check-label">
                {{ $placeholder ?: $label }}
            </label>
        </div>
    @elseif($type === 'radio')
        @foreach($options as $key => $option)
            <div class="form-check">
                <input 
                    type="radio" 
                    name="{{ $name }}" 
                    id="{{ $inputId }}-{{ $key }}" 
                    class="form-check-input {{ $hasError ? 'is-invalid' : '' }} {{ $inputClass }}"
                    value="{{ $key }}"
                    {{ $value == $key ? 'checked' : '' }}
                    {{ $required ? 'required' : '' }}
                    {{ $disabled ? 'disabled' : '' }}
                >
                <label for="{{ $inputId }}-{{ $key }}" class="form-check-label">
                    {{ $option }}
                </label>
            </div>
        @endforeach
    @else
        <input 
            type="{{ $type }}" 
            name="{{ $name }}" 
            id="{{ $inputId }}" 
            class="form-control {{ $hasError ? 'is-invalid' : '' }} {{ $inputClass }}"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            {{ $disabled ? 'disabled' : '' }}
            {{ $readonly ? 'readonly' : '' }}
        >
    @endif
    
    @if($help)
        <div class="form-text">{{ $help }}</div>
    @endif
    
    @if($hasError)
        <div class="invalid-feedback">
            {{ $errorMessage }}
        </div>
    @endif
</div>
