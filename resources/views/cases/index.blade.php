<x-app-layout>
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-xl font-semibold mb-6">Cases</h1>

        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="text-left border-b">
                    <th class="py-2">Case Number</th>
                    <th class="py-2">Type</th>
                    <th class="py-2">Judge</th>
                    <th class="py-2">Filing Date</th>
                    <th class="py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cases as $case)
                    <tr class="border-b">
                        <td class="py-2">{{ $case->case_number }}</td>
                        <td class="py-2 capitalize">
                            {{ str_replace('_', ' ', $case->case_type) }}
                        </td>
                        <td class="py-2">{{ $case->judge ?? '—' }}</td>
                        <td class="py-2">
                            {{ $case->filing_date?->format('M j, Y') ?? '—' }}
                        </td>
                        <td class="py-2 text-right">
                            <a href="{{ route('cases.show', $case) }}"
                               class="text-indigo-600">
                                View →
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-gray-500">
                            No cases yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $cases->links() }}
        </div>
    </div>
</x-app-layout>