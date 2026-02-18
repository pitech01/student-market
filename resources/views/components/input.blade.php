@props(['disabled' => false, 'label' => null, 'error' => null])

<div class="mb-4">
    @if($label)
        <label {{ $attributes->whereStartsWith('id') ? 'for='.$attributes->get('id') : '' }} class="block font-medium text-sm text-gray-700 dark:text-gray-300 mb-1">
            {{ $label }}
        </label>
    @endif
    
    <input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary-500 dark:focus:border-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 rounded-lg shadow-sm w-full py-2.5 transition duration-150 ease-in-out ' . ($error ? 'border-red-500' : '')]) !!}>

    @if($error)
        <p class="text-sm text-red-600 mt-1">{{ $error }}</p>
    @endif
</div>
