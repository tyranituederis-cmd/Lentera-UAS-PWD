<?php
require_once __DIR__ . '/config/koneksi.php';

$pageTitle    = 'Visual Laboratory — TECHMIND LENTERA';
$activePage   = 'visual-lab';
$extraScripts = ['js/visual-lab.js'];

require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 space-y-10">
    <!-- Header Lab -->
    <div class="pixel-card bg-ivory p-6 sm:p-8">
        <span class="pixel-badge bg-sky mb-2">VISUAL LABORATORY</span>
        <h1 class="font-pixel text-2xl sm:text-3xl font-bold text-ink">
            Simulasi Interaktif Ilmu Komputer
        </h1>
        <p class="text-sm sm:text-base font-bold text-ink/80 mt-2 max-w-3xl">
            Eksperimen langsung bagaimana komputer merepresentasikan angka dalam sistem 8-bit biner dan cara algoritma sorting mengurutkan data langkah demi langkah.
        </p>
    </div>

    <!-- ======================================================
         LAB 1: BINARY VISUALIZATION (0 - 255)
    ======================================================= -->
    <section class="pixel-card bg-ivory p-6 sm:p-8" aria-labelledby="lab-binary-title">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b-2 border-dashed border-ink/25">
            <div>
                <span class="pixel-badge bg-butter mb-1.5">LAB 01 • 8-BIT REGISTER</span>
                <h2 id="lab-binary-title" class="font-pixel text-xl font-bold text-ink">
                    Binary Visualization (Desimal 0 – 255)
                </h2>
                <p class="text-sm font-semibold text-ink/80 mt-1">
                    Masukkan angka desimal <strong>0–255</strong> atau klik langsung kotak bit di bawah untuk menyalakan/mematikan bit!
                </p>
            </div>

            <!-- Kontrol Angka Desimal -->
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="bin-dec-minus" class="pixel-btn bg-cream px-3 py-2 text-xs" title="Kurangi 1">-1</button>
                <input
                    type="number"
                    id="binary-decimal-input"
                    min="0"
                    max="255"
                    value="42"
                    class="pixel-input w-28 px-3 py-2 text-center font-pixel text-base font-bold"
                    aria-label="Angka desimal 0 sampai 255"
                >
                <button type="button" id="bin-dec-plus" class="pixel-btn bg-cream px-3 py-2 text-xs" title="Tambah 1">+1</button>
                <button type="button" id="bin-random-btn" class="pixel-btn bg-sky px-3.5 py-2 text-xs">🎲 Acak</button>
            </div>
        </div>

        <!-- Preset Cepat -->
        <div class="flex flex-wrap items-center gap-2 mt-4">
            <span class="font-pixel text-xs font-bold text-ink/70">Preset:</span>
            <button type="button" class="bin-preset pixel-badge bg-cream hover:bg-butter cursor-pointer" data-val="0">0 (Min)</button>
            <button type="button" class="bin-preset pixel-badge bg-cream hover:bg-butter cursor-pointer" data-val="42">42 (*)</button>
            <button type="button" class="bin-preset pixel-badge bg-cream hover:bg-butter cursor-pointer" data-val="65">65 ('A')</button>
            <button type="button" class="bin-preset pixel-badge bg-cream hover:bg-butter cursor-pointer" data-val="128">128 (MSB)</button>
            <button type="button" class="bin-preset pixel-badge bg-cream hover:bg-butter cursor-pointer" data-val="255">255 (Max)</button>
        </div>

        <!-- 8 Kotak Bit Pixel -->
        <div id="binary-bit-boxes" class="grid grid-cols-4 sm:grid-cols-8 gap-3 my-6">
            <!-- Di-render dinamis oleh js/visual-lab.js -->
        </div>

        <!-- Ringkasan Hasil Konversi -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-cream border-2 border-ink rounded p-4">
            <div>
                <div class="font-pixel text-[11px] text-ink/70">REPRESENTASI 8-BIT BINER</div>
                <div id="binary-string-out" class="font-pixel text-lg font-bold text-ink mt-1">00101010</div>
            </div>
            <div>
                <div class="font-pixel text-[11px] text-ink/70">HEKSADESIMAL & KARAKTER ASCII</div>
                <div id="binary-hex-out" class="font-pixel text-lg font-bold text-ink mt-1">0x2A • '*'</div>
            </div>
            <div>
                <div class="font-pixel text-[11px] text-ink/70">PENJUMLAHAN BOBOT AKTIF</div>
                <div id="binary-formula-out" class="text-sm font-extrabold text-ink mt-1">32 + 8 + 2 = 42</div>
            </div>
        </div>
    </section>

    <!-- ======================================================
         LAB 2: SORTING ALGORITHM VISUALIZER
    ======================================================= -->
    <section class="pixel-card bg-ivory p-6 sm:p-8" aria-labelledby="lab-sort-title">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-5 border-b-2 border-dashed border-ink/25">
            <div>
                <span class="pixel-badge bg-lavender mb-1.5">LAB 02 • ALGORITMA PENGURUTAN</span>
                <h2 id="lab-sort-title" class="font-pixel text-xl font-bold text-ink">
                    Sorting Algorithm Visualizer
                </h2>
                <p class="text-sm font-semibold text-ink/80 mt-1">
                    Bandingkan cara kerja <strong>Bubble Sort</strong> dan <strong>Selection Sort</strong> secara visual.
                </p>
            </div>

            <!-- Kontrol Animasi -->
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" id="sort-shuffle-btn" class="pixel-btn bg-butter px-3.5 py-2 text-xs">
                    🔀 Acak Array
                </button>
                <button type="button" id="sort-bubble-btn" class="pixel-btn bg-mint px-3.5 py-2 text-xs">
                    ▶ Bubble Sort
                </button>
                <button type="button" id="sort-selection-btn" class="pixel-btn bg-sky px-3.5 py-2 text-xs">
                    ▶ Selection Sort
                </button>
                <button type="button" id="sort-stop-btn" class="pixel-btn bg-coral px-3.5 py-2 text-xs" disabled>
                    ⏹ Stop
                </button>
            </div>
        </div>

        <!-- Pengatur Kecepatan & Statistik -->
        <div class="flex flex-wrap items-center justify-between gap-4 my-4 bg-cream border-2 border-ink rounded p-3.5">
            <div class="flex items-center gap-3">
                <label for="sort-speed" class="font-pixel text-xs font-bold">⚡ Kecepatan:</label>
                <input type="range" id="sort-speed" min="40" max="600" value="240" class="cursor-pointer accent-[#2D2A32]">
                <span id="sort-speed-label" class="pixel-badge bg-ivory">Sedang</span>
            </div>

            <div class="flex flex-wrap items-center gap-3 font-pixel text-xs font-bold">
                <span class="pixel-badge bg-sky">Perbandingan: <span id="sort-comp-count">0</span></span>
                <span class="pixel-badge bg-coral">Pertukaran: <span id="sort-swap-count">0</span></span>
            </div>
        </div>

        <!-- Legenda Warna Batang -->
        <div class="flex flex-wrap gap-3 text-xs font-bold mb-4">
            <span class="inline-flex items-center gap-1.5"><span class="w-3.5 h-3.5 bg-sky border-2 border-ink inline-block"></span> Belum Terurut</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3.5 h-3.5 bg-butter border-2 border-ink inline-block"></span> Sedang Dibandingkan</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3.5 h-3.5 bg-coral border-2 border-ink inline-block"></span> Ditukar / Kandidat Min</span>
            <span class="inline-flex items-center gap-1.5"><span class="w-3.5 h-3.5 bg-mint border-2 border-ink inline-block"></span> Sudah Terurut</span>
        </div>

        <!-- Kanvas Batang Pixel -->
        <div class="bg-cream border-[3px] border-ink rounded p-4 sm:p-6">
            <div id="sort-bars-container" class="h-64 flex items-end justify-center gap-2 sm:gap-3 pt-6">
                <!-- Batang pixel di-render oleh js/visual-lab.js -->
            </div>
        </div>

        <!-- Dialog Penjelasan Langkah dari Lumi -->
        <div class="mt-4 bg-butter/45 border-2 border-ink rounded p-4 flex items-start gap-3">
            <span class="text-xl shrink-0">🏮</span>
            <div>
                <div class="font-pixel text-xs font-bold text-ink">LOG PENJELASAN LUMI:</div>
                <p id="sort-step-narration" class="text-sm font-bold text-ink/90 mt-1">
                    Array siap diurutkan! Klik tombol <strong>Bubble Sort</strong> atau <strong>Selection Sort</strong> untuk memulai simulasi.
                </p>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
