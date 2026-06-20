<x-app-layout>

<div class="max-w-3xl mx-auto py-8">
    @if (session('success'))
        <div class="mb-4 bg-green-50 text-green-700 px-4 py-2 rounded">{{ session('success') }}</div>
    @endif

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold">Case {{ $case->case_number }}</h1>
        @if ($case->document)
            <a href="{{ route('case-documents.file', $case->document->uuid) }}" target="_blank" class="text-indigo-600 text-sm">
                View Original PDF →
            </a>
        @endif
    </div>

    <dl class="grid grid-cols-2 gap-4 text-sm">
        <div><dt class="text-gray-500">Case Type</dt><dd class="capitalize">{{ str_replace('_', ' ', $case->case_type) }}</dd></div>
        <div><dt class="text-gray-500">Court Branch</dt><dd>{{ $case->court_branch ?? '—' }}</dd></div>
        <div><dt class="text-gray-500">Judge</dt><dd>{{ $case->judge ?? '—' }}</dd></div>
        <div><dt class="text-gray-500">Filing Date</dt><dd>{{ $case->filing_date?->format('M j, Y') ?? '—' }}</dd></div>
        <div><dt class="text-gray-500">Plaintiff</dt><dd>{{ $case->plaintiff ?? '—' }}</dd></div>
        <div><dt class="text-gray-500">Defendant</dt><dd>{{ $case->defendant ?? '—' }}</dd></div>
    </dl>

    @if (!empty($case->hearing_dates))
        <div class="mt-4">
            <h2 class="text-sm font-medium text-gray-700">Hearing Dates</h2>
            <ul class="text-sm list-disc list-inside">
                @foreach ($case->hearing_dates as $date)
                    <li>{{ \Carbon\Carbon::parse($date)->format('M j, Y') }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($case->case_summary)
        <div class="mt-4">
            <h2 class="text-sm font-medium text-gray-700">Summary</h2>
            <p class="text-sm text-gray-800">{{ $case->case_summary }}</p>
        </div>
    @endif

    <div class="mt-6 text-xs text-gray-400">
        Saved by {{ $case->creator?->name ?? 'unknown' }} on {{ $case->created_at->format('M j, Y g:i A') }}
    </div>
</div>
</x-app-layout>