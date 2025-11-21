<tr>
    <td class="border border-gray-300 p-2">{{ $label }}</td>
    @for($i = 1; $i <= 5; $i++)
    <td class="border border-gray-300 p-2 text-center">
        <input type="radio" 
               name="{{ $name }}" 
               value="{{ $i }}"
               {{ $disabled ? 'disabled' : '' }}
               class="w-4 h-4 text-blue-600 {{ $disabled ? 'cursor-not-allowed' : 'cursor-pointer' }}">
    </td>
    @endfor
</tr>
