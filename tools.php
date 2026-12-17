<?php
require_once __DIR__ . '/config/koneksi.php';

$pageTitle    = '5 Technology Tools — TECHMIND LENTERA';
$activePage   = 'tools';
$extraScripts = ['js/tools.js'];

require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <!-- Header Tools -->
    <div class="pixel-card bg-ivory p-6 sm:p-8 mb-6">
        <span class="pixel-badge bg-lavender mb-2">DEVELOPER TOOLBOX</span>
        <h1 class="font-pixel text-2xl sm:text-3xl font-bold text-ink">
            5 Technology Tools Interaktif
        </h1>
        <p class="text-sm sm:text-base font-bold text-ink/80 mt-2">
            Perkakas rekayasa perangkat lunak serbaguna yang berjalan 100% langsung di browsermu.
        </p>

        <!-- Navigasi Tab 5 Tools -->
        <div class="flex flex-wrap gap-2.5 mt-6 pt-5 border-t-2 border-dashed border-ink/25" role="tablist">
            <button type="button" role="tab" data-tool-tab="binary" class="tool-tab-btn pixel-btn bg-butter px-3.5 py-2.5 text-xs">
                01. Binary Converter
            </button>
            <button type="button" role="tab" data-tool-tab="json" class="tool-tab-btn pixel-btn bg-ivory px-3.5 py-2.5 text-xs">
                02. JSON Formatter
            </button>
            <button type="button" role="tab" data-tool-tab="text" class="tool-tab-btn pixel-btn bg-ivory px-3.5 py-2.5 text-xs">
                03. Text Counter
            </button>
            <button type="button" role="tab" data-tool-tab="color" class="tool-tab-btn pixel-btn bg-ivory px-3.5 py-2.5 text-xs">
                04. Color Converter
            </button>
            <button type="button" role="tab" data-tool-tab="calc" class="tool-tab-btn pixel-btn bg-ivory px-3.5 py-2.5 text-xs">
                05. Pixel Calculator
            </button>
        </div>
    </div>

    <!-- ======================================================
         TOOL 1: BINARY CONVERTER (TEKS / DESIMAL <-> BINER)
    ======================================================= -->
    <section id="tool-panel-binary" class="tool-panel pixel-card bg-ivory p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="font-pixel text-xl font-bold text-ink">01. Binary Converter</h2>
                <p class="text-sm font-semibold text-ink/80">Konversi dua arah antara Teks ASCII maupun Angka Desimal ke kode Biner.</p>
            </div>
            <div class="flex gap-2">
                <button type="button" id="bin-mode-text" class="pixel-btn bg-mint px-3 py-1.5 text-xs">Mode Teks</button>
                <button type="button" id="bin-mode-dec" class="pixel-btn bg-ivory px-3 py-1.5 text-xs">Mode Desimal</button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label for="tool-bin-plain" id="tool-bin-plain-label" class="font-pixel text-xs font-bold">TEKS BIASA (ASCII)</label>
                    <button type="button" id="copy-bin-plain" class="pixel-badge bg-cream hover:bg-butter cursor-pointer">📋 Salin</button>
                </div>
                <textarea id="tool-bin-plain" rows="5" class="pixel-input w-full p-3 text-sm" placeholder="Ketik teks di sini, contoh: LENTERA">LENTERA</textarea>
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label for="tool-bin-code" class="font-pixel text-xs font-bold">KODE BINER (0 & 1)</label>
                    <button type="button" id="copy-bin-code" class="pixel-badge bg-cream hover:bg-butter cursor-pointer">📋 Salin</button>
                </div>
                <textarea id="tool-bin-code" rows="5" class="pixel-input w-full p-3 font-mono text-sm" placeholder="01001100 01000101 ..."></textarea>
            </div>
        </div>
        <p id="tool-bin-hint" class="text-xs font-bold text-ink/75">
            💡 Ketik di salah satu kotak untuk otomatis mengonversi ke kotak lainnya secara real-time.
        </p>
    </section>

    <!-- ======================================================
         TOOL 2: JSON FORMATTER & VALIDATOR
    ======================================================= -->
    <section id="tool-panel-json" class="tool-panel hidden pixel-card bg-ivory p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-pixel text-xl font-bold text-ink">02. JSON Formatter & Validator</h2>
                <p class="text-sm font-semibold text-ink/80">Rapikan struktur JSON, perkecil ukuran (Minify), dan deteksi error sintaks.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" id="json-sample-btn" class="pixel-btn bg-cream px-3 py-2 text-xs">✨ Contoh JSON</button>
                <button type="button" id="json-format-btn" class="pixel-btn bg-mint px-3.5 py-2 text-xs">📐 Format Rapi</button>
                <button type="button" id="json-minify-btn" class="pixel-btn bg-sky px-3.5 py-2 text-xs">🗜️ Minify</button>
                <button type="button" id="json-copy-btn" class="pixel-btn bg-butter px-3.5 py-2 text-xs">📋 Salin</button>
            </div>
        </div>

        <div id="json-status-box" class="bg-mint/40 border-2 border-ink rounded p-3 font-pixel text-xs font-bold">
            ✅ Siap memvalidasi JSON kamu!
        </div>

        <div>
            <label for="tool-json-area" class="sr-only">Editor JSON</label>
            <textarea id="tool-json-area" rows="10" class="pixel-input w-full p-4 font-mono text-sm" placeholder='{"app": "TECHMIND LENTERA", "version": 1.0}'>{"app":"TECHMIND - LENTERA","tagline":"Explore • Learn • Experiment","modules":["Explorer","Learning","Visual Lab","Tools","Quiz"],"active":true}</textarea>
        </div>
    </section>

    <!-- ======================================================
         TOOL 3: TEXT COUNTER
    ======================================================= -->
    <section id="tool-panel-text" class="tool-panel hidden pixel-card bg-ivory p-6 sm:p-8 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-pixel text-xl font-bold text-ink">03. Text Counter & Readability</h2>
                <p class="text-sm font-semibold text-ink/80">Hitung jumlah karakter, kata, baris, paragraf, dan estimasi waktu baca.</p>
            </div>
            <div class="flex gap-2">
                <button type="button" id="text-copy-btn" class="pixel-btn bg-butter px-3.5 py-2 text-xs">📋 Salin Teks</button>
                <button type="button" id="text-clear-btn" class="pixel-btn bg-coral px-3.5 py-2 text-xs">🗑️ Bersihkan</button>
            </div>
        </div>

        <textarea id="tool-text-input" rows="7" class="pixel-input w-full p-4 text-sm" placeholder="Tempel atau ketik paragraf artikelmu di sini untuk dianalisis..."></textarea>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="pixel-card-sm bg-cream p-3 text-center">
                <div class="font-pixel text-lg font-bold" id="stat-chars">0</div>
                <div class="text-xs font-extrabold text-ink/75">Karakter</div>
            </div>
            <div class="pixel-card-sm bg-cream p-3 text-center">
                <div class="font-pixel text-lg font-bold" id="stat-chars-nospace">0</div>
                <div class="text-xs font-extrabold text-ink/75">Tanpa Spasi</div>
            </div>
            <div class="pixel-card-sm bg-cream p-3 text-center">
                <div class="font-pixel text-lg font-bold" id="stat-words">0</div>
                <div class="text-xs font-extrabold text-ink/75">Kata</div>
            </div>
            <div class="pixel-card-sm bg-cream p-3 text-center">
                <div class="font-pixel text-lg font-bold" id="stat-sentences">0</div>
                <div class="text-xs font-extrabold text-ink/75">Kalimat</div>
            </div>
            <div class="pixel-card-sm bg-cream p-3 text-center">
                <div class="font-pixel text-lg font-bold" id="stat-lines">0</div>
                <div class="text-xs font-extrabold text-ink/75">Baris</div>
            </div>
            <div class="pixel-card-sm bg-butter p-3 text-center">
                <div class="font-pixel text-lg font-bold" id="stat-readtime">0 dtk</div>
                <div class="text-xs font-extrabold text-ink/75">Waktu Baca</div>
            </div>
        </div>
    </section>

    <!-- ======================================================
         TOOL 4: COLOR CONVERTER (HEX <-> RGB <-> HSL)
    ======================================================= -->
    <section id="tool-panel-color" class="tool-panel hidden pixel-card bg-ivory p-6 sm:p-8 space-y-6">
        <div>
            <h2 class="font-pixel text-xl font-bold text-ink">04. Color Converter (HEX ↔ RGB ↔ HSL)</h2>
            <p class="text-sm font-semibold text-ink/80">Ubah kode warna antar format desain UI secara sinkron beserta pratinjau pixel.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
            <!-- Swatch Preview -->
            <div class="md:col-span-5">
                <div id="color-preview-box" class="pixel-card h-48 flex flex-col items-center justify-center p-4 text-center" style="background-color: #88D8B0;">
                    <span id="color-preview-badge" class="pixel-badge bg-ivory text-ink mb-2">PIXEL SWATCH</span>
                    <input type="color" id="color-picker-native" value="#88D8B0" class="w-16 h-10 border-2 border-ink cursor-pointer bg-ivory p-0.5 rounded" aria-label="Pilih warna">
                </div>
            </div>

            <!-- Input HEX, RGB, HSL -->
            <div class="md:col-span-7 space-y-4">
                <div>
                    <div class="flex justify-between mb-1">
                        <label for="color-hex-input" class="font-pixel text-xs font-bold">HEX</label>
                        <button type="button" data-copy-target="color-hex-input" class="color-copy-btn pixel-badge bg-cream hover:bg-butter cursor-pointer">📋 Salin</button>
                    </div>
                    <input type="text" id="color-hex-input" value="#88D8B0" class="pixel-input w-full px-3.5 py-2.5 font-mono text-sm font-bold">
                </div>

                <div>
                    <div class="flex justify-between mb-1">
                        <label for="color-rgb-input" class="font-pixel text-xs font-bold">RGB</label>
                        <button type="button" data-copy-target="color-rgb-input" class="color-copy-btn pixel-badge bg-cream hover:bg-butter cursor-pointer">📋 Salin</button>
                    </div>
                    <input type="text" id="color-rgb-input" value="rgb(136, 216, 176)" class="pixel-input w-full px-3.5 py-2.5 font-mono text-sm font-bold">
                </div>

                <div>
                    <div class="flex justify-between mb-1">
                        <label for="color-hsl-input" class="font-pixel text-xs font-bold">HSL</label>
                        <button type="button" data-copy-target="color-hsl-input" class="color-copy-btn pixel-badge bg-cream hover:bg-butter cursor-pointer">📋 Salin</button>
                    </div>
                    <input type="text" id="color-hsl-input" value="hsl(150, 51%, 69%)" class="pixel-input w-full px-3.5 py-2.5 font-mono text-sm font-bold">
                </div>
            </div>
        </div>
    </section>

    <!-- ======================================================
         TOOL 5: PIXEL CALCULATOR & BASE CONVERTER
    ======================================================= -->
    <section id="tool-panel-calc" class="tool-panel hidden pixel-card bg-ivory p-6 sm:p-8 space-y-6">
        <div>
            <h2 class="font-pixel text-xl font-bold text-ink">05. Pixel Calculator & Konversi Basis</h2>
            <p class="text-sm font-semibold text-ink/80">Hitung ekspresi aritmatika dan lihat hasil bilangan bulatnya dalam basis DEC, BIN, OCT, dan HEX.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Keypad Kalkulator -->
            <div class="lg:col-span-6 bg-cream border-[3px] border-ink rounded p-4 space-y-3">
                <div class="bg-ivory border-2 border-ink p-3 rounded text-right">
                    <div id="calc-history" class="font-mono text-xs text-ink/60 h-4 overflow-hidden">0</div>
                    <input type="text" id="calc-display" value="0" readonly class="w-full text-right font-pixel text-2xl font-bold text-ink bg-transparent focus:outline-none mt-1">
                </div>

                <div class="grid grid-cols-4 gap-2">
                    <button type="button" class="calc-key pixel-btn bg-coral py-3 text-xs" data-action="clear">C</button>
                    <button type="button" class="calc-key pixel-btn bg-butter py-3 text-xs" data-action="backspace">⌫</button>
                    <button type="button" class="calc-key pixel-btn bg-sky py-3 text-xs" data-val="%">%</button>
                    <button type="button" class="calc-key pixel-btn bg-sky py-3 text-xs" data-val="/">÷</button>

                    <button type="button" class="calc-key pixel-btn bg-ivory py-3 text-sm" data-val="7">7</button>
                    <button type="button" class="calc-key pixel-btn bg-ivory py-3 text-sm" data-val="8">8</button>
                    <button type="button" class="calc-key pixel-btn bg-ivory py-3 text-sm" data-val="9">9</button>
                    <button type="button" class="calc-key pixel-btn bg-sky py-3 text-xs" data-val="*">×</button>

                    <button type="button" class="calc-key pixel-btn bg-ivory py-3 text-sm" data-val="4">4</button>
                    <button type="button" class="calc-key pixel-btn bg-ivory py-3 text-sm" data-val="5">5</button>
                    <button type="button" class="calc-key pixel-btn bg-ivory py-3 text-sm" data-val="6">6</button>
                    <button type="button" class="calc-key pixel-btn bg-sky py-3 text-xs" data-val="-">−</button>

                    <button type="button" class="calc-key pixel-btn bg-ivory py-3 text-sm" data-val="1">1</button>
                    <button type="button" class="calc-key pixel-btn bg-ivory py-3 text-sm" data-val="2">2</button>
                    <button type="button" class="calc-key pixel-btn bg-ivory py-3 text-sm" data-val="3">3</button>
                    <button type="button" class="calc-key pixel-btn bg-sky py-3 text-xs" data-val="+">+</button>

                    <button type="button" class="calc-key pixel-btn bg-ivory py-3 text-sm col-span-2" data-val="0">0</button>
                    <button type="button" class="calc-key pixel-btn bg-ivory py-3 text-sm" data-val=".">.</button>
                    <button type="button" class="calc-key pixel-btn bg-mint py-3 text-sm" data-action="equals">=</button>
                </div>
            </div>

            <!-- Panel Konversi Basis Bilangan -->
            <div class="lg:col-span-6 space-y-3">
                <div class="pixel-card-sm bg-cream p-4">
                    <div class="flex justify-between items-center mb-1">
                        <span class="font-pixel text-xs font-bold">DESIMAL (BASE 10)</span>
                        <button type="button" class="base-copy-btn pixel-badge bg-ivory cursor-pointer" data-base="dec">📋 Salin</button>
                    </div>
                    <div id="base-dec-val" class="font-mono text-lg font-extrabold text-ink">0</div>
                </div>

                <div class="pixel-card-sm bg-cream p-4">
                    <div class="flex justify-between items-center mb-1">
                        <span class="font-pixel text-xs font-bold">BINER (BASE 2)</span>
                        <button type="button" class="base-copy-btn pixel-badge bg-ivory cursor-pointer" data-base="bin">📋 Salin</button>
                    </div>
                    <div id="base-bin-val" class="font-mono text-lg font-extrabold text-ink break-all">0</div>
                </div>

                <div class="pixel-card-sm bg-cream p-4">
                    <div class="flex justify-between items-center mb-1">
                        <span class="font-pixel text-xs font-bold">OKTAL (BASE 8)</span>
                        <button type="button" class="base-copy-btn pixel-badge bg-ivory cursor-pointer" data-base="oct">📋 Salin</button>
                    </div>
                    <div id="base-oct-val" class="font-mono text-lg font-extrabold text-ink">0</div>
                </div>

                <div class="pixel-card-sm bg-cream p-4">
                    <div class="flex justify-between items-center mb-1">
                        <span class="font-pixel text-xs font-bold">HEKSADESIMAL (BASE 16)</span>
                        <button type="button" class="base-copy-btn pixel-badge bg-ivory cursor-pointer" data-base="hex">📋 Salin</button>
                    </div>
                    <div id="base-hex-val" class="font-mono text-lg font-extrabold text-ink">0</div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
