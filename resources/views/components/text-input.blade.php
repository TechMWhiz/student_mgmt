@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge([
    'class' => 'border-orange-300 focus:border-orange-500 focus:ring-orange-500 
                rounded-md shadow-lg shadow-orange-300/50'
]) }}>
