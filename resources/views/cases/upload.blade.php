@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-12">
    <div id="dropzone" class="border-2 border-dashed border-gray-300 rounded-lg p-12 text-center cursor-pointer hover:bg-gray-50">
        <p class="text-gray-600">Drag & drop a court case PDF here, or click to browse</p>
        <input type="file" id="fileInput" accept="application/pdf" class="hidden">
    </div>

    <div id="progress" class="mt-4 hidden">
        <div class="w-full bg-gray-200 rounded h-2">
            <div id="progressBar" class="bg-indigo-600 h-2 rounded transition-all" style="width:0%"></div>
        </div>
        <p id="statusText" class="text-sm mt-2 text-gray-600"></p>
    </div>
</div>

<script>
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('fileInput');
    const progress = document.getElementById('progress');
    const progressBar = document.getElementById('progressBar');
    const statusText = document.getElementById('statusText');

    dropzone.addEventListener('click', () => fileInput.click());
    dropzone.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.classList.add('bg-gray-50'); });
    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('bg-gray-50'));
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('bg-gray-50');
        if (e.dataTransfer.files.length) uploadFile(e.dataTransfer.files[0]);
    });
    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length) uploadFile(e.target.files[0]);
    });

    function uploadFile(file) {
        if (file.type !== 'application/pdf') {
            alert('Please upload a PDF file.');
            return;
        }
        if (file.size > 25 * 1024 * 1024) {
            alert('File exceeds the 25MB limit.');
            return;
        }

        const formData = new FormData();
        formData.append('file', file);

        progress.classList.remove('hidden');
        statusText.textContent = 'Uploading...';

        axios.post('{{ route('case-documents.store') }}', formData, {
            onUploadProgress: (e) => {
                progressBar.style.width = Math.round((e.loaded / e.total) * 100) + '%';
            },
        }).then((res) => {
            statusText.textContent = 'Processing...';
            pollStatus(res.data.uuid);
        }).catch(() => {
            statusText.textContent = 'Upload failed. Please try again.';
        });
    }

    function pollStatus(uuid) {
        const interval = setInterval(() => {
            axios.get(`/case-documents/${uuid}/status`).then((res) => {
                statusText.textContent = `Status: ${res.data.status}`;

                if (res.data.status === 'ready_for_review') {
                    clearInterval(interval);
                    window.location = `/case-documents/${uuid}`;
                }
                if (res.data.status === 'failed') {
                    clearInterval(interval);
                    statusText.textContent = `Failed: ${res.data.status_message ?? 'unknown error'}`;
                }
            });
        }, 2000);
    }
    </script>
@endsection
