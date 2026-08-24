@props(['disabled' => false, 'label' => null, 'id' => null, 'error' => null])

<div class="mb-4">
    @if($label)
        <label for="{{ $id }}" class="block text-sm font-semibold text-primary-600 mb-1">
            {{ $label }}
        </label>
    @endif
    
    <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['id' => $id, 'class' => 'w-full bg-surface border rounded-md px-4 py-2 text-primary-900 focus:outline-none focus:ring-2 focus:border-accent-500 disabled:opacity-50 disabled:cursor-not-allowed ' . ($error ? 'border-error focus:ring-error' : 'border-slate-300 focus:ring-accent-500')]) !!}>
    
    @if($error)
        <p class="mt-1 text-sm text-error">{{ $error }}</p>
    @endif
</div>
