@props(['items', 'columns'])

<div class="overflow-x-auto">
    <table class="w-full text-sm border-collapse">
        <thead>
            <tr class="bg-gray-100 border-b-2 border-gray-200">
                @foreach($columns as $column)
                    <th class="px-4 py-3 text-right font-semibold text-gray-700">{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>