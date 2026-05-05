@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-10">

    <!-- Hero Section -->
    <div class="text-center mb-12">
        <div class="inline-flex items-center justify-center w-20 h-20 gradient-bg rounded-2xl shadow-lg mb-5">
            <i class="fa-solid fa-presentation-screen text-white text-3xl"></i>
        </div>
        <h1 class="text-4xl sm:text-5xl font-extrabold mb-3">
            <span class="gradient-text">SlideMaster</span>
        </h1>
        <p class="text-gray-500 dark:text-gray-400 text-lg max-w-xl mx-auto">
            Upload your PDF or PowerPoint files and manage interactive slide notes with ease.
        </p>
    </div>

    <!-- Upload Card -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 p-8 mb-10"
         x-data="uploadManager()">

        <h2 class="text-xl font-bold mb-6 flex items-center gap-2 text-gray-800 dark:text-gray-100">
            <i class="fa-solid fa-cloud-arrow-up text-indigo-500"></i>
            Upload Presentation
        </h2>

        <!-- Drop Zone -->
        <div
            class="border-2 border-dashed rounded-xl p-10 text-center cursor-pointer transition-all duration-300"
            :class="isDragging ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/20' : 'border-gray-300 dark:border-gray-600 hover:border-indigo-400 hover:bg-gray-50 dark:hover:bg-gray-700/50'"
            @dragover.prevent="isDragging = true"
            @dragleave.prevent="isDragging = false"
            @drop.prevent="handleDrop($event)"
            @click="$refs.fileInput.click()">

            <div x-show="!selectedFile">
                <div class="w-16 h-16 gradient-bg rounded-2xl flex items-center justify-center mx-auto mb-4 opacity-80">
                    <i class="fa-solid fa-file-arrow-up text-white text-2xl"></i>
                </div>
                <p class="text-gray-600 dark:text-gray-300 text-lg font-semibold mb-1">Drop your file here</p>
                <p class="text-gray-400 text-sm">or click to browse — PDF, PPT, PPTX up to 100MB</p>
            </div>

            <div x-show="selectedFile" class="flex items-center justify-center gap-4">
                <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900 rounded-xl flex items-center justify-center">
                    <i class="fa-solid fa-file text-indigo-600 dark:text-indigo-400 text-xl"></i>
                </div>
                <div class="text-left">
                    <p class="font-semibold text-gray-800 dark:text-gray-100" x-text="selectedFile?.name"></p>
                    <p class="text-sm text-gray-500" x-text="formatSize(selectedFile?.size)"></p>
                </div>
                <button @click.stop="selectedFile = null" class="text-red-400 hover:text-red-600 ml-2">
                    <i class="fa-solid fa-times-circle text-xl"></i>
                </button>
            </div>

            <input type="file" x-ref="fileInput" class="hidden" accept=".pdf,.ppt,.pptx" @change="handleFileSelect">
        </div>

        <!-- Title Input -->
        <div class="mt-5">
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Presentation Title</label>
            <input
                type="text"
                x-model="title"
                placeholder="Enter a title for your presentation..."
                class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
        </div>

        <!-- Upload Progress -->
        <div x-show="uploading" class="mt-4">
            <div class="flex justify-between text-sm text-gray-500 mb-1">
                <span>Uploading...</span>
                <span x-text="progress + '%'"></span>
            </div>
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                <div class="progress-bar rounded-full" :style="'width: ' + progress + '%'"></div>
            </div>
        </div>

        <!-- Error Message -->
        <div x-show="errorMsg" class="mt-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-600 dark:text-red-400 px-4 py-3 rounded-xl text-sm" x-text="errorMsg"></div>

        <!-- Submit Button -->
        <div class="mt-6 flex gap-3">
            <button
                @click="uploadFile()"
                :disabled="!selectedFile || !title || uploading"
                class="flex-1 gradient-bg text-white font-semibold py-3 rounded-xl hover:opacity-90 disabled:opacity-40 disabled:cursor-not-allowed transition-all duration-200 flex items-center justify-center gap-2">
                <i class="fa-solid fa-rocket" x-show="!uploading"></i>
                <i class="fa-solid fa-spinner fa-spin" x-show="uploading"></i>
                <span x-text="uploading ? 'Uploading...' : 'Upload & Open'"></span>
            </button>
        </div>
    </div>

    <!-- Presentations Grid -->
    <div x-data="{ search: '' }">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 flex items-center gap-2">
                <i class="fa-solid fa-folder-open text-indigo-500"></i>
                My Presentations
                <span class="bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400 text-sm font-bold px-2.5 py-0.5 rounded-full">{{ $presentations->count() }}</span>
            </h2>
            <input
                type="text"
                x-model="search"
                placeholder="Search presentations..."
                class="px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        @if($presentations->isEmpty())
        <div class="text-center py-20 text-gray-400 dark:text-gray-600">
            <i class="fa-solid fa-folder-open text-6xl mb-4 block opacity-30"></i>
            <p class="text-xl font-semibold">No presentations yet</p>
            <p class="text-sm mt-1">Upload your first PDF or PowerPoint to get started!</p>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($presentations as $p)
            <div class="slide-card bg-white dark:bg-gray-800 rounded-2xl shadow-md border border-gray-100 dark:border-gray-700 overflow-hidden group"
                 x-show="!search || '{{ strtolower($p->title) }}'.includes(search.toLowerCase())">

                <!-- Card Header -->
                <div class="gradient-bg p-5 relative overflow-hidden">
                    <div class="absolute inset-0 opacity-10"
                        style="background-image: repeating-linear-gradient(45deg, #fff 0, #fff 1px, transparent 0, transparent 50%); background-size: 20px 20px;"></div>
                    <div class="relative">
                        <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center mb-3 backdrop-blur-sm">
                            <i class="fa-solid {{ $p->file_type === 'pdf' ? 'fa-file-pdf' : 'fa-file-powerpoint' }} text-white text-2xl"></i>
                        </div>
                        <span class="inline-block bg-white/30 text-white text-xs font-bold px-2.5 py-1 rounded-full uppercase tracking-wide">
                            {{ strtoupper($p->file_type) }}
                        </span>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-4">
                    <h3 class="font-bold text-gray-800 dark:text-gray-100 text-sm leading-tight mb-2 line-clamp-2">{{ $p->title }}</h3>
                    <p class="text-xs text-gray-400 mb-1">{{ $p->original_filename }}</p>
                    <div class="flex items-center gap-2 text-xs text-gray-400 mb-4">
                        <i class="fa-regular fa-clock"></i>
                        <span>{{ $p->created_at->diffForHumans() }}</span>
                        @if($p->total_slides > 0)
                        <span class="text-gray-300 dark:text-gray-600">•</span>
                        <i class="fa-solid fa-layer-group"></i>
                        <span>{{ $p->total_slides }} slides</span>
                        @endif
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('slides.view', $p->id) }}"
                           class="flex-1 gradient-bg text-white text-xs font-semibold py-2 rounded-xl hover:opacity-90 transition-opacity text-center flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-play"></i>
                            Open
                        </a>
                        <button
                            onclick="deletePresentation({{ $p->id }}, this)"
                            class="w-9 h-9 bg-red-50 dark:bg-red-900/20 hover:bg-red-100 dark:hover:bg-red-900/40 text-red-400 hover:text-red-600 rounded-xl transition-all flex items-center justify-center">
                            <i class="fa-solid fa-trash text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<!-- Color swatches for labels -->
<div id="label-colors" class="hidden">
    <span data-color="#6366f1">Indigo</span>
    <span data-color="#ec4899">Pink</span>
    <span data-color="#f59e0b">Amber</span>
    <span data-color="#10b981">Emerald</span>
    <span data-color="#ef4444">Red</span>
    <span data-color="#3b82f6">Blue</span>
</div>
@endsection

@push('scripts')
<script>
function uploadManager() {
    return {
        selectedFile: null,
        title: '',
        uploading: false,
        progress: 0,
        isDragging: false,
        errorMsg: '',

        handleFileSelect(e) {
            const file = e.target.files[0];
            if (file) {
                this.selectedFile = file;
                if (!this.title) {
                    this.title = file.name.replace(/\.[^/.]+$/, '').replace(/[-_]/g, ' ');
                }
            }
        },

        handleDrop(e) {
            this.isDragging = false;
            const file = e.dataTransfer.files[0];
            const allowed = ['application/pdf', 'application/vnd.ms-powerpoint',
                           'application/vnd.openxmlformats-officedocument.presentationml.presentation'];
            if (file && (allowed.includes(file.type) || file.name.match(/\.(pdf|ppt|pptx)$/i))) {
                this.selectedFile = file;
                if (!this.title) {
                    this.title = file.name.replace(/\.[^/.]+$/, '').replace(/[-_]/g, ' ');
                }
            } else {
                this.errorMsg = 'Please upload a PDF or PowerPoint file.';
            }
        },

        formatSize(bytes) {
            if (!bytes) return '';
            const mb = bytes / 1024 / 1024;
            return mb < 1 ? Math.round(bytes / 1024) + ' KB' : mb.toFixed(1) + ' MB';
        },

        async uploadFile() {
            if (!this.selectedFile || !this.title) return;
            this.uploading = true;
            this.errorMsg = '';
            this.progress = 0;

            const formData = new FormData();
            formData.append('file', this.selectedFile);
            formData.append('title', this.title);

            try {
                const response = await axios.post('{{ route("presentations.upload") }}', formData, {
                    headers: { 'Content-Type': 'multipart/form-data' },
                    onUploadProgress: (e) => {
                        this.progress = Math.round((e.loaded / e.total) * 100);
                    }
                });
                if (response.data.success) {
                    window.location.href = response.data.redirect;
                }
            } catch (err) {
                this.errorMsg = err.response?.data?.message || 'Upload failed. Please try again.';
                this.uploading = false;
            }
        }
    }
}

async function deletePresentation(id, btn) {
    if (!confirm('Delete this presentation and all its notes?')) return;
    try {
        await axios.delete(`/presentations/${id}`);
        btn.closest('.slide-card').remove();
        showToast('Presentation deleted');
    } catch (e) {
        showToast('Delete failed', 'error');
    }
}
</script>
@endpush
