<div class="p-6">
    <div class="overflow-x-auto rounded-lg shadow">

        <table class="min-w-full divide-y divide-gray-300">

            <thead class="bg-gray-100">
                <tr>
                    @foreach ($columns as $column)
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                            {{ ucfirst($column) }}
                        </th>
                    @endforeach

                    <!-- Action column -->
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                        Create QR Code
                    </th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200 bg-white">
                @foreach ($rows as $row)
                    <tr class="{{ $loop->even ? 'bg-gray-50' : 'bg-white' }} hover:bg-gray-100 transition">

                        @foreach ($columns as $column)

                            <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap">
                                {{ $row->$column }}
                            </td>
                        @endforeach

                        <!-- Button column -->
                        <td class="px-4 py-3 whitespace-nowrap">
                            <button class="px-4 py-2 bg-gray-300 text-white rounded hover:bg-gray-500" wire:click="create_qr_code({{ $row->id }})">
                                Show QR Code
                            </button>
                        </td>

                    </tr>
                @endforeach
            </tbody>

        </table>

    </div>
</div>
