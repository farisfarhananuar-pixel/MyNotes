@extends('layouts.app')

@section('title', $presentation->title)

@section('nav-actions')
<div class="flex items-center gap-2 text-white text-sm">
    <span class="hidden sm:block opacity-70 max-w-48 truncate">{{ $presentation->title }}</span>
    <span class="bg-white/20 px-2.5 py-1 rounded-lg text-xs font-bold uppercase">{{ $presentation->file_type }}</span>
</div>
@endsection

@push('styles')
<style>
    .sidebar {
        width: 220px;
        min-width: 220px;
        height: calc(100vh - 60px);
        overflow-y: auto;
        flex-shrink: 0;
    }
    .viewer-area {
        flex: 1;
        min-width: 0;
        height: calc(100vh - 60px);
        overflow-y: auto;
    }
    .slide-thumbnail {
        cursor: pointer;
        transition: all 0.2s ease;
        border: 2px solid transparent;
    }
    .slide-thumbnail.active {
        border-color: #6366f1;
        transform: scale(1.02);
    }
    .slide-thumbnail:hover:not(.active) {
        border-color: #a5b4fc;
    }
    .ql-editor {
        min-height: 150px;
        max-height: 300px;
        overflow-y: auto;
    }
    #pdf-canvas {
        display: block;
        margin: 0 auto;
    }
    .label-chip {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        color: white;
        gap: 4px;
        cursor: pointer;
    }
    .label-chip:hover {
        opacity: 0.8;
    }
    #presentation-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: #000;
        z-index: 1000;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    #presentation-overlay.active {
        display: flex;
    }
</style>
@endpush

@section('content')

<div id="app" class="flex" style="height: calc(100vh - 60px);">

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 flex flex-col shadow-sm">

        <!-- Sidebar Header -->
        <div class="p-3 border-b border-gray-200 dark:border-gray-700">
            <div class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Slides</div>
            <div class="text-xs text-gray-500 dark:text-gray-400" id="slide-counter">Loading...</div>
        </div>

        <!-- Search Notes -->
        <div class="px-3 pt-3">
            <div class="relative">
                <input
                    type="text"
                    id="search-notes"
                    placeholder="Search notes..."
                    class="w-full pl-8 pr-3 py-1.5 text-xs rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
            </div>
        </div>

        <!-- Thumbnail List -->
        <div class="flex-1 overflow-y-auto p-2 space-y-1.5" id="thumbnail-container">
            <div class="text-center py-8 text-gray-400 text-xs">
                <i class="fa-solid fa-spinner fa-spin text-xl mb-2 block"></i>
                Loading slides...
            </div>
        </div>

        <!-- Sidebar Footer -->
        <div class="p-3 border-t border-gray-200 dark:border-gray-700 space-y-1.5">
            <button onclick="exportNotesPdf()" class="w-full text-xs bg-emerald-50 dark:bg-emerald-900/20 hover:bg-emerald-100 text-emerald-600 dark:text-emerald-400 font-semibold py-2 rounded-lg flex items-center justify-center gap-1.5 transition-colors">
                <i class="fa-solid fa-file-export"></i> Export Notes PDF
            </button>
            <button onclick="enterPresentationMode()" class="w-full text-xs gradient-bg hover:opacity-90 text-white font-semibold py-2 rounded-lg flex items-center justify-center gap-1.5 transition-all">
                <i class="fa-solid fa-expand"></i> Presentation Mode
            </button>
        </div>
    </div>

    <!-- ===== MAIN VIEWER AREA ===== -->
    <div class="viewer-area flex flex-col">

        <!-- Viewer Toolbar -->
        <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-2 flex items-center gap-3 flex-wrap">

            <!-- Navigation -->
            <div class="flex items-center gap-2">
                <button id="btn-first" onclick="goToSlide(1)"
                    class="nav-btn w-8 h-8 bg-gray-100 dark:bg-gray-700 hover:bg-indigo-100 dark:hover:bg-indigo-800 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 text-sm transition-all">
                    <i class="fa-solid fa-backward-step"></i>
                </button>
                <button id="btn-prev" onclick="prevSlide()"
                    class="nav-btn w-8 h-8 bg-gray-100 dark:bg-gray-700 hover:bg-indigo-100 dark:hover:bg-indigo-800 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 text-sm transition-all">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>

                <div class="flex items-center gap-1.5 bg-gray-100 dark:bg-gray-700 px-3 py-1.5 rounded-lg">
                    <input type="number" id="slide-jump" min="1" value="1"
                        class="w-10 bg-transparent text-center text-sm font-bold text-gray-700 dark:text-gray-200 focus:outline-none"
                        onchange="goToSlide(parseInt(this.value))">
                    <span class="text-gray-400 text-sm">/ <span id="total-slides-display">?</span></span>
                </div>

                <button id="btn-next" onclick="nextSlide()"
                    class="nav-btn w-8 h-8 bg-gray-100 dark:bg-gray-700 hover:bg-indigo-100 dark:hover:bg-indigo-800 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 text-sm transition-all">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
                <button id="btn-last" onclick="goToLastSlide()"
                    class="nav-btn w-8 h-8 bg-gray-100 dark:bg-gray-700 hover:bg-indigo-100 dark:hover:bg-indigo-800 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 text-sm transition-all">
                    <i class="fa-solid fa-forward-step"></i>
                </button>
            </div>

            <!-- Progress Bar -->
            <div class="flex-1 hidden sm:block">
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-1.5">
                    <div id="progress-bar" class="progress-bar rounded-full" style="width: 0%"></div>
                </div>
            </div>

            <!-- Zoom -->
            <div class="flex items-center gap-1.5 bg-gray-100 dark:bg-gray-700 rounded-lg px-2 py-1">
                <button onclick="zoomOut()" class="text-gray-500 hover:text-gray-800 dark:hover:text-gray-200 px-1 text-sm transition-colors">
                    <i class="fa-solid fa-minus"></i>
                </button>
                <span id="zoom-display" class="text-xs font-bold text-gray-600 dark:text-gray-300 w-10 text-center">100%</span>
                <button onclick="zoomIn()" class="text-gray-500 hover:text-gray-800 dark:hover:text-gray-200 px-1 text-sm transition-colors">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>

            <!-- Bookmark -->
            <button id="btn-bookmark" onclick="toggleBookmark()"
                class="nav-btn w-8 h-8 rounded-lg flex items-center justify-center text-sm transition-all bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 hover:text-yellow-500 hover:bg-yellow-50 dark:hover:bg-yellow-900/20">
                <i class="fa-solid fa-bookmark"></i>
            </button>

            <!-- Label -->
            <div class="relative" id="label-dropdown-wrapper">
                <button onclick="toggleLabelDropdown()"
                    class="nav-btn w-8 h-8 bg-gray-100 dark:bg-gray-700 hover:bg-indigo-50 dark:hover:bg-indigo-900/20 text-gray-500 dark:text-gray-400 rounded-lg flex items-center justify-center text-sm transition-all">
                    <i class="fa-solid fa-tag"></i>
                </button>
                <div id="label-dropdown" class="hidden absolute right-0 top-10 z-20 bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-100 dark:border-gray-700 w-52 p-3">
                    <p class="text-xs font-bold text-gray-500 uppercase mb-2">Add Label</p>
                    <div class="flex flex-wrap gap-1.5 mb-3" id="label-options">
                        @foreach(['Important' => '#ef4444', 'Exam' => '#f59e0b', 'Review' => '#3b82f6', 'Done' => '#10b981', 'Skip' => '#6b7280', 'Key Point' => '#6366f1'] as $name => $color)
                        <button onclick="addLabel('{{ $name }}', '{{ $color }}')" class="label-chip" style="background: {{ $color }}">
                            {{ $name }}
                        </button>
                        @endforeach
                    </div>
                    <div id="current-labels" class="flex flex-wrap gap-1"></div>
                </div>
            </div>

            <!-- Timer -->
            <div class="flex items-center gap-1.5 bg-gray-100 dark:bg-gray-700 rounded-lg px-2.5 py-1.5">
                <button onclick="toggleTimer()" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 text-xs">
                    <i class="fa-solid fa-clock text-indigo-500"></i>
                </button>
                <span id="timer-display" class="timer-display text-xs font-mono font-bold text-gray-700 dark:text-gray-300">00:00</span>
                <button onclick="resetTimer()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 text-xs">
                    <i class="fa-solid fa-rotate-left"></i>
                </button>
            </div>

            <!-- Autosave Indicator -->
            <div id="autosave-indicator" class="autosave-indicator flex items-center gap-1.5 text-xs text-gray-400">
                <i class="fa-solid fa-circle-dot text-gray-300" id="autosave-icon"></i>
                <span id="autosave-text">—</span>
            </div>
        </div>

        <!-- Slide Viewer -->
        <div class="flex-1 overflow-auto bg-gray-100 dark:bg-gray-900 flex flex-col">

            <!-- Canvas Container -->
            <div class="flex-1 flex items-start justify-center p-6 min-h-0">
                <div id="slide-canvas-wrapper" class="relative shadow-2xl rounded-xl overflow-hidden" style="transform-origin: top center;">
                    <!-- Loading state -->
                    <div id="slide-loading" class="w-full h-96 flex items-center justify-center bg-white dark:bg-gray-800 rounded-xl">
                        <div class="text-center text-gray-400">
                            <i class="fa-solid fa-spinner fa-spin text-4xl mb-3 block text-indigo-400"></i>
                            <p class="text-sm">Loading slide...</p>
                        </div>
                    </div>
                    <canvas id="pdf-canvas" class="rounded-xl hidden"></canvas>

                    <!-- PPTX fallback message (when pptx is uploaded) -->
                    <div id="pptx-message" class="hidden w-full bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-xl p-8 text-center">
                        <i class="fa-solid fa-file-powerpoint text-amber-500 text-4xl mb-3"></i>
                        <p class="text-amber-700 dark:text-amber-300 font-semibold mb-2">PowerPoint File</p>
                        <p class="text-amber-600 dark:text-amber-400 text-sm mb-4">For best results, please convert your PPTX to PDF first, or we'll render it directly.</p>
                        <a href="{{ $presentation->file_url }}" target="_blank" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold px-4 py-2 rounded-lg text-sm">
                            <i class="fa-solid fa-download"></i> Download Original
                        </a>
                    </div>
                </div>
            </div>

            <!-- Current Labels Display -->
            <div id="slide-labels-bar" class="hidden px-6 py-2 bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm border-t border-gray-200 dark:border-gray-700 flex flex-wrap gap-2">
            </div>

            <!-- Notes Editor -->
            <div class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 flex flex-col">
                <div class="px-6 py-3 flex items-center justify-between border-b border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold text-gray-700 dark:text-gray-200 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-pen-to-square text-indigo-500"></i>
                        Notes for Slide <span id="notes-slide-num" class="text-indigo-500">1</span>
                    </h3>
                    <div class="flex items-center gap-2">
                        <span id="char-count" class="text-xs text-gray-400">0 chars</span>
                        <button onclick="clearNotes()" class="text-xs text-red-400 hover:text-red-600 transition-colors">
                            <i class="fa-solid fa-eraser"></i> Clear
                        </button>
                    </div>
                </div>
                <div id="quill-editor" style="min-height: 150px; max-height: 280px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- ===== PRESENTATION MODE OVERLAY ===== -->
<div id="presentation-overlay">
    <div class="absolute top-4 right-4 flex items-center gap-3 z-10">
        <span class="text-white/60 text-sm" id="pres-slide-info">1 / 1</span>
        <span class="text-white timer-display font-mono text-sm" id="pres-timer">00:00</span>
        <button onclick="exitPresentationMode()" class="text-white/70 hover:text-white bg-white/10 hover:bg-white/20 p-2 rounded-lg transition-all text-sm">
            <i class="fa-solid fa-compress"></i> Exit (Esc)
        </button>
    </div>
    <canvas id="pres-canvas"></canvas>
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex items-center gap-4">
        <button onclick="prevSlide(); renderPresentationCanvas()" class="text-white/70 hover:text-white bg-white/10 hover:bg-white/20 px-5 py-2 rounded-xl text-sm transition-all">
            <i class="fa-solid fa-chevron-left mr-1"></i> Prev
        </button>
        <button onclick="nextSlide(); renderPresentationCanvas()" class="text-white/70 hover:text-white bg-white/10 hover:bg-white/20 px-5 py-2 rounded-xl text-sm transition-all">
            Next <i class="fa-solid fa-chevron-right ml-1"></i>
        </button>
    </div>
</div>

<!-- Search Results Panel -->
<div id="search-results" class="hidden absolute left-0 top-20 w-52 bg-white dark:bg-gray-800 shadow-2xl rounded-xl border border-gray-200 dark:border-gray-700 z-30 max-h-64 overflow-y-auto p-2" style="position:fixed; left:10px;">
</div>

@endsection

@push('scripts')
<script>
// ============ STATE ============
const PRESENTATION_ID = {{ $presentation->id }};
const FILE_URL = "{{ $presentation->file_url }}";
const FILE_TYPE = "{{ $presentation->file_type }}";
const SAVE_NOTES_URL = "/presentations/{{ $presentation->id }}/notes";
const BOOKMARK_URL = "/presentations/{{ $presentation->id }}/slides";
const EXPORT_URL = "/presentations/{{ $presentation->id }}/export-notes";

let pdfDoc = null;
let currentSlide = 1;
let totalSlides = 0;
let zoom = 1.0;
let isBookmarked = false;
let saveTimer = null;
let timerInterval = null;
let timerSeconds = 0;
let timerRunning = false;
let quill = null;
let notesCache = {};
let slidesData = {};
let isLoadingSlide = false;

// ============ INIT ============
document.addEventListener('DOMContentLoaded', () => {
    initQuill();

    if (FILE_TYPE === 'pdf') {
        loadPdf();
    } else {
        // PPTX - show message
        document.getElementById('slide-loading').classList.add('hidden');
        document.getElementById('pptx-message').classList.remove('hidden');
        document.getElementById('pptx-message').classList.add('flex', 'flex-col', 'items-center');

        // Still allow notes for pptx
        totalSlides = 1;
        updateUI();
    }

    initKeyboardNav();
    initSearchNotes();
    initTimer();
});

// ============ PDF LOADING ============
async function loadPdf() {
    try {
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        pdfDoc = await pdfjsLib.getDocument(FILE_URL).promise;
        totalSlides = pdfDoc.numPages;

        // Update backend with slide count
        await axios.post(`/presentations/${PRESENTATION_ID}/slide-count`, { total_slides: totalSlides });

        updateUI();
        buildThumbnails();
        await renderSlide(1);
    } catch (err) {
        console.error('PDF load error:', err);
        document.getElementById('slide-loading').innerHTML = `
            <div class="text-center text-red-500 p-8">
                <i class="fa-solid fa-triangle-exclamation text-4xl mb-3"></i>
                <p class="font-semibold">Failed to load PDF</p>
                <p class="text-sm text-gray-400 mt-1">${err.message}</p>
                <a href="${FILE_URL}" target="_blank" class="mt-3 inline-block text-indigo-500 hover:underline text-sm">Download file instead</a>
            </div>`;
    }
}

async function renderSlide(num) {
    if (!pdfDoc || isLoadingSlide) return;
    isLoadingSlide = true;

    const canvas = document.getElementById('pdf-canvas');
    const loading = document.getElementById('slide-loading');

    try {
        const page = await pdfDoc.getPage(num);
        const container = canvas.parentElement;
        const maxWidth = container.offsetWidth * 0.92 || 800;

        const viewport = page.getViewport({ scale: 1.0 });
        const scale = Math.min((maxWidth / viewport.width) * zoom, 3.0 * zoom);
        const scaledViewport = page.getViewport({ scale });

        canvas.width = scaledViewport.width;
        canvas.height = scaledViewport.height;

        const ctx = canvas.getContext('2d');
        await page.render({ canvasContext: ctx, viewport: scaledViewport }).promise;

        loading.classList.add('hidden');
        canvas.classList.remove('hidden');
    } catch (err) {
        console.error('Render error:', err);
    } finally {
        isLoadingSlide = false;
    }
}

// ============ THUMBNAILS ============
async function buildThumbnails() {
    const container = document.getElementById('thumbnail-container');
    container.innerHTML = '';

    for (let i = 1; i <= totalSlides; i++) {
        const thumbDiv = document.createElement('div');
        thumbDiv.className = `slide-thumbnail rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-700 p-1 ${i === 1 ? 'active' : ''}`;
        thumbDiv.id = `thumb-${i}`;
        thumbDiv.onclick = () => goToSlide(i);

        const numLabel = document.createElement('div');
        numLabel.className = 'text-center text-xs font-bold text-gray-400 pb-1';
        numLabel.textContent = i;

        const thumbCanvas = document.createElement('canvas');
        thumbCanvas.className = 'w-full rounded-lg';

        thumbDiv.appendChild(numLabel);
        thumbDiv.appendChild(thumbCanvas);
        container.appendChild(thumbDiv);

        // Render thumbnail async
        renderThumbnail(i, thumbCanvas);
    }
}

async function renderThumbnail(num, canvas) {
    if (!pdfDoc) return;
    try {
        const page = await pdfDoc.getPage(num);
        const viewport = page.getViewport({ scale: 0.3 });
        canvas.width = viewport.width;
        canvas.height = viewport.height;
        const ctx = canvas.getContext('2d');
        await page.render({ canvasContext: ctx, viewport }).promise;
    } catch(e) {}
}

// ============ NAVIGATION ============
async function goToSlide(num) {
    if (!totalSlides) return;
    num = Math.max(1, Math.min(num, totalSlides));
    if (num === currentSlide) return;

    // Save current notes before switching
    saveNotes();

    // Update active thumbnail
    document.querySelectorAll('.slide-thumbnail').forEach(t => t.classList.remove('active'));
    const thumb = document.getElementById(`thumb-${num}`);
    if (thumb) {
        thumb.classList.add('active');
        thumb.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    currentSlide = num;
    await renderSlide(num);
    updateUI();
    await loadNotesForSlide(num);
    await loadSlideData(num);
}

function nextSlide() {
    if (currentSlide < totalSlides) goToSlide(currentSlide + 1);
}

function prevSlide() {
    if (currentSlide > 1) goToSlide(currentSlide - 1);
}

function goToLastSlide() {
    goToSlide(totalSlides);
}

// ============ ZOOM ============
function zoomIn() {
    zoom = Math.min(zoom + 0.2, 3.0);
    document.getElementById('zoom-display').textContent = Math.round(zoom * 100) + '%';
    renderSlide(currentSlide);
}
function zoomOut() {
    zoom = Math.max(zoom - 0.2, 0.4);
    document.getElementById('zoom-display').textContent = Math.round(zoom * 100) + '%';
    renderSlide(currentSlide);
}

// ============ UI UPDATE ============
function updateUI() {
    document.getElementById('slide-counter').textContent = `${currentSlide} of ${totalSlides} slides`;
    document.getElementById('total-slides-display').textContent = totalSlides;
    document.getElementById('slide-jump').value = currentSlide;
    document.getElementById('notes-slide-num').textContent = currentSlide;

    const progress = totalSlides ? ((currentSlide / totalSlides) * 100) : 0;
    document.getElementById('progress-bar').style.width = progress + '%';

    document.getElementById('pres-slide-info').textContent = `${currentSlide} / ${totalSlides}`;
}

// ============ NOTES ============
function initQuill() {
    quill = new Quill('#quill-editor', {
        theme: 'snow',
        placeholder: 'Add notes for this slide... (auto-saves)',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                ['blockquote', 'code-block'],
                ['link'],
                ['clean']
            ]
        }
    });

    quill.on('text-change', () => {
        const len = quill.getLength() - 1;
        document.getElementById('char-count').textContent = len + ' chars';
        scheduleAutosave();
    });
}

async function loadNotesForSlide(slideNum) {
    if (notesCache[slideNum] !== undefined) {
        quill.root.innerHTML = notesCache[slideNum] || '';
        return;
    }

    try {
        const res = await axios.get(`/presentations/${PRESENTATION_ID}/notes/${slideNum}`);
        const content = res.data.note?.content || '';
        notesCache[slideNum] = content;
        quill.root.innerHTML = content;
    } catch (e) {
        quill.root.innerHTML = '';
    }
}

function scheduleAutosave() {
    clearTimeout(saveTimer);
    showAutosave('saving');
    saveTimer = setTimeout(() => saveNotes(), 1500);
}

async function saveNotes() {
    const content = quill.root.innerHTML;
    const plainText = quill.getText().trim();
    if (content === '<p><br></p>' && !notesCache[currentSlide]) return;

    notesCache[currentSlide] = content;
    showAutosave('saving');

    try {
        await axios.post(SAVE_NOTES_URL, {
            slide_number: currentSlide,
            content: content,
        });
        showAutosave('saved');
    } catch (e) {
        showAutosave('error');
    }
}

function showAutosave(state) {
    const icon = document.getElementById('autosave-icon');
    const text = document.getElementById('autosave-text');
    if (state === 'saving') {
        icon.className = 'fa-solid fa-spinner fa-spin text-indigo-400';
        text.textContent = 'Saving...';
        text.className = 'text-indigo-400';
    } else if (state === 'saved') {
        icon.className = 'fa-solid fa-check-circle text-emerald-400';
        text.textContent = 'Saved';
        text.className = 'text-emerald-500';
    } else {
        icon.className = 'fa-solid fa-exclamation-circle text-red-400';
        text.textContent = 'Error';
        text.className = 'text-red-500';
    }
}

function clearNotes() {
    if (!confirm('Clear notes for this slide?')) return;
    quill.setContents([]);
    saveNotes();
}

// ============ BOOKMARK ============
async function toggleBookmark() {
    try {
        const res = await axios.post(`${BOOKMARK_URL}/${currentSlide}/bookmark`);
        isBookmarked = res.data.is_bookmarked;
        const btn = document.getElementById('btn-bookmark');
        if (isBookmarked) {
            btn.classList.remove('bg-gray-100', 'dark:bg-gray-700', 'text-gray-500');
            btn.classList.add('bg-yellow-100', 'dark:bg-yellow-900/30', 'text-yellow-500');
            showToast('Slide bookmarked!');
        } else {
            btn.classList.remove('bg-yellow-100', 'dark:bg-yellow-900/30', 'text-yellow-500');
            btn.classList.add('bg-gray-100', 'dark:bg-gray-700', 'text-gray-500');
            showToast('Bookmark removed');
        }
    } catch(e) {}
}

// ============ LABELS ============
function toggleLabelDropdown() {
    document.getElementById('label-dropdown').classList.toggle('hidden');
}

document.addEventListener('click', (e) => {
    if (!e.target.closest('#label-dropdown-wrapper')) {
        document.getElementById('label-dropdown').classList.add('hidden');
    }
});

async function addLabel(label, color) {
    try {
        await axios.post(`${BOOKMARK_URL}/${currentSlide}/label`, { label, color });
        loadSlideData(currentSlide);
        showToast(`Label "${label}" added`);
    } catch(e) {}
    document.getElementById('label-dropdown').classList.add('hidden');
}

async function loadSlideData(slideNum) {
    try {
        const res = await axios.get(`/presentations/${PRESENTATION_ID}/slides/${slideNum}`);
        const slide = res.data.slide;
        if (!slide) return;

        slidesData[slideNum] = slide;

        // Update bookmark button
        isBookmarked = slide.is_bookmarked;
        const btn = document.getElementById('btn-bookmark');
        if (isBookmarked) {
            btn.classList.add('bg-yellow-100', 'dark:bg-yellow-900/30', 'text-yellow-500');
            btn.classList.remove('bg-gray-100', 'dark:bg-gray-700', 'text-gray-500');
        } else {
            btn.classList.remove('bg-yellow-100', 'dark:bg-yellow-900/30', 'text-yellow-500');
            btn.classList.add('bg-gray-100', 'dark:bg-gray-700', 'text-gray-500');
        }

        // Update labels display
        const labelsBar = document.getElementById('slide-labels-bar');
        const currentLabels = document.getElementById('current-labels');
        const labels = slide.labels || [];

        if (labels.length > 0) {
            labelsBar.classList.remove('hidden');
            labelsBar.classList.add('flex');
            labelsBar.innerHTML = labels.map(l =>
                `<span class="label-chip" style="background:${l.color}" onclick="removeLabel(${l.id})">${l.label} <i class="fa-solid fa-times text-white/70"></i></span>`
            ).join('');
        } else {
            labelsBar.classList.add('hidden');
            labelsBar.classList.remove('flex');
        }

        currentLabels.innerHTML = labels.map(l =>
            `<span class="label-chip" style="background:${l.color}" onclick="removeLabel(${l.id})">${l.label} ×</span>`
        ).join('') || '<p class="text-xs text-gray-400">No labels yet</p>';

        // Update thumbnail overlay
        updateThumbnailOverlay(slideNum, isBookmarked, labels);
    } catch(e) {}
}

async function removeLabel(labelId) {
    try {
        await axios.delete(`/labels/${labelId}`);
        loadSlideData(currentSlide);
        showToast('Label removed');
    } catch(e) {}
}

function updateThumbnailOverlay(slideNum, bookmarked, labels) {
    const thumb = document.getElementById(`thumb-${slideNum}`);
    if (!thumb) return;

    let overlay = thumb.querySelector('.thumb-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.className = 'thumb-overlay flex items-center gap-1 mt-1 flex-wrap';
        thumb.appendChild(overlay);
    }

    overlay.innerHTML = '';
    if (bookmarked) {
        overlay.innerHTML += `<span class="text-yellow-500 text-xs"><i class="fa-solid fa-bookmark"></i></span>`;
    }
    labels?.forEach(l => {
        overlay.innerHTML += `<span class="inline-block w-2 h-2 rounded-full" style="background:${l.color}" title="${l.label}"></span>`;
    });
}

// ============ SEARCH NOTES ============
function initSearchNotes() {
    const searchInput = document.getElementById('search-notes');
    const resultsPanel = document.getElementById('search-results');

    searchInput.addEventListener('input', debounce(async () => {
        const q = searchInput.value.trim();
        if (q.length < 2) { resultsPanel.classList.add('hidden'); return; }

        try {
            const res = await axios.get(`/presentations/${PRESENTATION_ID}/notes/search?q=${encodeURIComponent(q)}`);
            const notes = res.data.notes;

            if (notes.length === 0) {
                resultsPanel.innerHTML = '<p class="text-xs text-gray-400 p-2">No results found</p>';
            } else {
                resultsPanel.innerHTML = notes.map(n =>
                    `<div onclick="goToSlide(${n.slide_number})" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer">
                        <p class="text-xs font-bold text-indigo-500">Slide ${n.slide_number}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400 truncate">${n.content_plain?.substring(0, 60)}...</p>
                    </div>`
                ).join('');
            }
            resultsPanel.classList.remove('hidden');
        } catch(e) {}
    }, 300));

    document.addEventListener('click', (e) => {
        if (!e.target.closest('#search-notes') && !e.target.closest('#search-results')) {
            resultsPanel.classList.add('hidden');
        }
    });
}

// ============ KEYBOARD NAVIGATION ============
function initKeyboardNav() {
    document.addEventListener('keydown', (e) => {
        if (e.target.tagName === 'INPUT' || e.target.closest('.ql-editor')) return;

        if (e.key === 'ArrowRight' || e.key === 'ArrowDown' || e.key === ' ') {
            e.preventDefault();
            nextSlide();
            if (document.getElementById('presentation-overlay').classList.contains('active')) {
                renderPresentationCanvas();
            }
        }
        if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
            e.preventDefault();
            prevSlide();
            if (document.getElementById('presentation-overlay').classList.contains('active')) {
                renderPresentationCanvas();
            }
        }
        if (e.key === 'Escape') {
            exitPresentationMode();
        }
        if (e.key === 'f' || e.key === 'F') {
            if (!document.getElementById('presentation-overlay').classList.contains('active')) {
                enterPresentationMode();
            }
        }
    });
}

// ============ TIMER ============
function initTimer() {}

function toggleTimer() {
    if (timerRunning) {
        clearInterval(timerInterval);
        timerRunning = false;
    } else {
        timerInterval = setInterval(() => {
            timerSeconds++;
            updateTimerDisplay();
        }, 1000);
        timerRunning = true;
    }
}

function resetTimer() {
    clearInterval(timerInterval);
    timerRunning = false;
    timerSeconds = 0;
    updateTimerDisplay();
}

function updateTimerDisplay() {
    const m = Math.floor(timerSeconds / 60).toString().padStart(2, '0');
    const s = (timerSeconds % 60).toString().padStart(2, '0');
    const time = `${m}:${s}`;
    document.getElementById('timer-display').textContent = time;
    document.getElementById('pres-timer').textContent = time;
}

// ============ PRESENTATION MODE ============
function enterPresentationMode() {
    const overlay = document.getElementById('presentation-overlay');
    overlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    renderPresentationCanvas();
}

function exitPresentationMode() {
    const overlay = document.getElementById('presentation-overlay');
    overlay.classList.remove('active');
    document.body.style.overflow = '';
}

async function renderPresentationCanvas() {
    if (!pdfDoc) return;
    const canvas = document.getElementById('pres-canvas');
    const page = await pdfDoc.getPage(currentSlide);
    const vw = window.innerWidth;
    const vh = window.innerHeight;
    const viewport = page.getViewport({ scale: 1 });
    const scale = Math.min(vw / viewport.width, vh / viewport.height) * 0.95;
    const scaledViewport = page.getViewport({ scale });
    canvas.width = scaledViewport.width;
    canvas.height = scaledViewport.height;
    const ctx = canvas.getContext('2d');
    await page.render({ canvasContext: ctx, viewport: scaledViewport }).promise;
    document.getElementById('pres-slide-info').textContent = `${currentSlide} / ${totalSlides}`;
}

// ============ EXPORT NOTES ============
function exportNotesPdf() {
    window.open(EXPORT_URL, '_blank');
}

// ============ UTILS ============
function debounce(fn, delay) {
    let timeout;
    return function(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => fn.apply(this, args), delay);
    };
}

// Auto-save on page leave
window.addEventListener('beforeunload', () => saveNotes());
</script>
@endpush
