@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-gray-900 text-gray-100 placeholder-gray-400 border border-gray-700 focus:border-purple-500 focus:ring-purple-500 rounded-md shadow-sm']) }}>
