@props(['isPaid'])

<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
    {{ $isPaid ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
    {{ $isPaid ? '✓ مدفوعة' : '✗ غير مدفوعة' }}
</span>