@extends('layouts.app')

@section('content')
<div
    class="flex h-screen"
    x-data="caseReview(@js($extraction->extracted_fields ?? []), @js($extraction->confidence_scores ?? []), '{{ $document->uuid }}', {{ $extraction->id }})"
    x-init="init()"
>
    {{-- LEFT: PDF.js viewer --}}
    <div class="w-3/5 border-r overflow-auto p-4 bg-gray-50">
        <div class="flex items-center justify-between mb-2">
            <button @click="prevPage" class="px-3 py-1 border rounded bg-white">◀ Prev</button>
            <span x-text="`Page ${currentPage} / ${totalPages}`"></span>
            <button @click="nextPage" class="px-3 py-1 border rounded bg-white">Next ▶</button>
        </div>
        <canvas id="pdf-canvas" class="w-full border bg-white"></canvas>
    </div>

    {{-- RIGHT: editable extracted fields --}}
    <div class="w-2/5 overflow-auto p-6 space-y-4">
        <h2 class="text-lg font-semibold">Extracted Case Data</h2>
        <p class="text-sm text-gray-500">
            Overall confidence: {{ round(($extraction->overall_confidence ?? 0) * 100) }}%
        </p>

        <template x-for="field in fieldList" :key="field.key">
            <div>
                <label class="block text-sm font-medium text-gray-700" x-text="field.label"></label>
                <input
                    type="text"
                    x-model="fields[field.key]"
                    @change="saveDraft()"
                    class="mt-1 w-full border rounded px-2 py-1"
                    :class="confidenceClass(field.key)"
                >
                <span class="text-xs text-gray-500" x-text="confidenceLabel(field.key)"></span>
            </div>
        </template>

        <div>
            <label class="block text-sm font-medium text-gray-700">Case Summary</label>
            <textarea
                x-model="fields.case_summary"
                @change="saveDraft()"
                rows="4"
                class="mt-1 w-full border rounded px-2 py-1"
            ></textarea>
        </div>

        <div class="flex gap-3 pt-4">
            <button @click="accept()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                ✅ Accept
            </button>
            <button @click="reject()" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                ❌ Reject
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.0.379/pdf.min.js"></script>
<script>
function caseReview(initialFields, confidenceScores, documentUuid, extractionId) {
    return {
        fields: initialFields,
        confidenceScores: confidenceScores,
        documentUuid,
        extractionId,
        currentPage: 1,
        totalPages: 1,
        pdfDoc: null,
        fieldList: [
            { key: 'case_number', label: 'Case Number' },
            { key: 'case_type', label: 'Case Type' },
            { key: 'judge', label: 'Judge' },
            { key: 'plaintiff', label: 'Plaintiff' },
            { key: 'defendant', label: 'Defendant' },
            { key: 'court_branch', label: 'Court Branch' },
            { key: 'filing_date', label: 'Filing Date' },
        ],

        init() {
            pdfjsLib.GlobalWorkerOptions.workerSrc =
                'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.0.379/pdf.worker.min.js';

            pdfjsLib.getDocument(`/case-documents/${this.documentUuid}/file`).promise.then((doc) => {
                this.pdfDoc = doc;
                this.totalPages = doc.numPages;
                this.renderPage(1);
            });
        },

        renderPage(num) {
            this.pdfDoc.getPage(num).then((page) => {
                const canvas = document.getElementById('pdf-canvas');
                const viewport = page.getViewport({ scale: 1.3 });
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                page.render({ canvasContext: canvas.getContext('2d'), viewport });
            });
        },

        nextPage() {
            if (this.currentPage < this.totalPages) this.renderPage(++this.currentPage);
        },
        prevPage() {
            if (this.currentPage > 1) this.renderPage(--this.currentPage);
        },

        confidenceClass(key) {
            const score = this.confidenceScores[key] ?? 1;
            if (score < 0.6) return 'border-red-500';
            if (score < 0.8) return 'border-yellow-500';
            return 'border-green-500';
        },

        confidenceLabel(key) {
            const score = this.confidenceScores[key];
            return score !== undefined ? `Confidence: ${Math.round(score * 100)}%` : '';
        },

        saveDraft() {
            axios.patch(`/extractions/${this.extractionId}`, this.fields);
        },

        accept() {
            axios.post(`/extractions/${this.extractionId}/accept`).then((res) => {
                window.location = res.request.responseURL ?? '/cases';
            });
        },

        reject() {
            if (confirm('Reject this extraction? This cannot be undone.')) {
                axios.post(`/extractions/${this.extractionId}/reject`).then(() => {
                    window.location = '/case-documents';
                });
            }
        },
    };
}
</script>
@endpush
