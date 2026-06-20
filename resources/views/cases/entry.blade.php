<x-app-layout>

<div class="flex h-screen" x-data="pdfViewer('{{ $document->uuid }}')" x-init="init()" wire:ignore>
    {{-- LEFT: PDF.js viewer --}}
    <div class="w-3/5 border-r overflow-auto p-4 bg-gray-50">
        <div class="flex items-center justify-between mb-2">
            <button @click="prevPage" class="px-3 py-1 border rounded bg-white">◀ Prev</button>
            <span x-text="`Page ${currentPage} / ${totalPages}`"></span>
            <button @click="nextPage" class="px-3 py-1 border rounded bg-white">Next ▶</button>
        </div>
        <canvas id="pdf-canvas" class="w-full border bg-white"></canvas>
    </div>

    {{-- RIGHT: manual entry form --}}
    <div class="w-2/5 overflow-auto p-6">
        <h2 class="text-lg font-semibold mb-1">Enter Case Details</h2>
        <p class="text-sm text-gray-500 mb-4">{{ $document->original_name }}</p>

        @if ($errors->any())
            <div class="mb-4 bg-red-50 text-red-700 text-sm px-4 py-2 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('cases.store', $document->uuid) }}" class="space-y-4" x-data="{ hearingDates: [''] }">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700">Case Number *</label>
                <input type="text" name="case_number" value="{{ old('case_number') }}" required
                       class="mt-1 w-full border rounded px-2 py-1">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Case Type *</label>
                <select name="case_type" required class="mt-1 w-full border rounded px-2 py-1">
                    <option value="">Select...</option>
                    <option value="civil" @selected(old('case_type') === 'civil')>Civil</option>
                    <option value="criminal" @selected(old('case_type') === 'criminal')>Criminal</option>
                    <option value="special_proceeding" @selected(old('case_type') === 'special_proceeding')>Special Proceeding</option>
                    <option value="other" @selected(old('case_type') === 'other')>Other</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Court Branch</label>
                <input type="text" name="court_branch" value="{{ old('court_branch') }}"
                       class="mt-1 w-full border rounded px-2 py-1">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Judge</label>
                <input type="text" name="judge" value="{{ old('judge') }}"
                       class="mt-1 w-full border rounded px-2 py-1">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Plaintiff</label>
                <input type="text" name="plaintiff" value="{{ old('plaintiff') }}"
                       class="mt-1 w-full border rounded px-2 py-1">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Defendant</label>
                <input type="text" name="defendant" value="{{ old('defendant') }}"
                       class="mt-1 w-full border rounded px-2 py-1">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Filing Date</label>
                <input type="date" name="filing_date" value="{{ old('filing_date') }}"
                       class="mt-1 w-full border rounded px-2 py-1">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Hearing Dates</label>
                <template x-for="(date, index) in hearingDates" :key="index">
                    <div class="flex gap-2 mt-1">
                        <input type="date" :name="`hearing_dates[${index}]`" x-model="hearingDates[index]"
                               class="w-full border rounded px-2 py-1">
                        <button type="button" @click="hearingDates.splice(index, 1)" class="text-red-600 text-sm">✕</button>
                    </div>
                </template>
                <button type="button" @click="hearingDates.push('')" class="text-indigo-600 text-sm mt-1">
                    + Add date
                </button>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Case Summary</label>
                <textarea name="case_summary" rows="4" class="mt-1 w-full border rounded px-2 py-1">{{ old('case_summary') }}</textarea>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Save Case
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
function pdfViewer(documentUuid) {
    return {
        documentUuid,
        currentPage: 1,
        totalPages: 1,
        pdfDoc: null,

        init() {
            if (!window.pdfjsLib || !pdfjsLib.getDocument) {
                console.error("PDF.js not properly loaded");
                return;
            }

            try {
                pdfjsLib.GlobalWorkerOptions.workerSrc =
                    "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.4.168/pdf.worker.min.js";

                pdfjsLib.getDocument({
                    url: `/case-documents/${this.documentUuid}/file`,
                }).promise.then((doc) => {
                    this.pdfDoc = doc;
                    this.totalPages = doc.numPages;
                    this.renderPage(1);
                });

            } catch (e) {
                console.error("PDF init failed:", e);
            }
        }

        renderPage(num) {
            if (!this.pdfDoc) return;

            this.currentPage = num;

            this.pdfDoc.getPage(num).then((page) => {
                const canvas = document.getElementById('pdf-canvas');
                if (!canvas) return;

                const context = canvas.getContext('2d');

                const viewport = page.getViewport({ scale: 1.3 });

                canvas.width = viewport.width;
                canvas.height = viewport.height;

                page.render({
                    canvasContext: context,
                    viewport: viewport,
                });
            });
        },

        nextPage() {
            if (this.currentPage < this.totalPages) {
                this.renderPage(this.currentPage + 1);
            }
        },

        prevPage() {
            if (this.currentPage > 1) {
                this.renderPage(this.currentPage - 1);
            }
        },
    };
}
</script>
@endpush
</x-app-layout>
