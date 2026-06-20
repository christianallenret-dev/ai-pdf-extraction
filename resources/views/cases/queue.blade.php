<x-app-layout>

<div class="max-w-4xl mx-auto py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-semibold">Uploaded Documents</h1>
        <a href="{{ route('case-documents.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">
            + Upload New Document
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 bg-green-50 text-green-700 px-4 py-2 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full text-sm border-collapse">
        <thead>
            <tr class="text-left border-b">
                <th class="py-2">File</th>
                <th class="py-2">Status</th>
                <th class="py-2">Uploaded</th>
                <th class="py-2"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($documents as $document)
                <tr class="border-b">
                    <td class="py-2">{{ $document->original_name }}</td>
                    <td class="py-2">
                        <span @class([
                            'px-2 py-1 rounded text-xs',
                            'bg-yellow-100 text-yellow-800' => $document->status === 'pending_entry',
                            'bg-green-100 text-green-800' => $document->status === 'completed',
                        ])>
                            {{ str_replace('_', ' ', $document->status) }}
                        </span>
                    </td>
                    <td class="py-2">{{ $document->created_at->diffForHumans() }}</td>
                    <td class="py-2 text-right">
                        @if ($document->status === 'pending_entry')
                            <a href="{{ route('case-documents.show', $document->uuid) }}" class="text-indigo-600">Enter Data →</a>
                        @elseif ($document->courtCase)
                            <a href="{{ route('cases.show', $document->courtCase) }}" class="text-indigo-600">View Case →</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="py-6 text-center text-gray-500">No documents uploaded yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $documents->links() }}</div>
</div>
</x-app-layout>
