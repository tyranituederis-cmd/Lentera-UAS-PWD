<?php
require_once __DIR__ . '/config/koneksi.php';

$pageTitle    = 'Kuis & Evaluasi — TECHMIND LENTERA';
$activePage   = 'quiz';
$extraScripts = ['js/quiz.js'];

require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <div
        id="quiz-app"
        data-logged-in="<?= is_logged_in() ? '1' : '0' ?>"
        data-save-endpoint="<?= e(base_url('api/save_quiz.php')) ?>"
        data-profile-url="<?= e(base_url('profile.php')) ?>"
    >
        <!-- LAYAR 1: INTRO KUIS -->
        <section id="quiz-start-screen" class="pixel-card bg-ivory p-6 sm:p-10 text-center space-y-6">
            <div class="flex justify-center lumi-float">
                <?= render_lumi_svg('w-24 h-24') ?>
            </div>

            <div>
                <span class="pixel-badge bg-butter mb-2">TECH CHALLENGE • 12 SOAL</span>
                <h1 class="font-pixel text-2xl sm:text-3xl font-bold text-ink">
                    Uji Wawasan Teknologi Lentera
                </h1>
                <p class="text-sm sm:text-base font-bold text-ink/80 mt-2 max-w-xl mx-auto leading-relaxed">
                    Jawab <strong>12 soal pilihan ganda</strong> mencakup AI, Web Development, Jaringan Komputer, Keamanan Siber, IoT, dan Database. Setelah selesai, kamu akan mendapatkan skor otomatis beserta pembahasan lengkap!
                </p>
            </div>

            <div class="max-w-md mx-auto bg-cream border-2 border-ink rounded p-4 text-left text-xs sm:text-sm font-bold space-y-1.5">
                <div>⏱ Waktu pengerjaan dihitung otomatis</div>
                <div>📖 Pembahasan detail tampil setelah kuis berakhir</div>
                <div>
                    <?php if (is_logged_in()): ?>
                        💾 Status: <span class="bg-mint px-1.5 py-0.5 border border-ink">Login sebagai <?= e($_SESSION['username']) ?></span> (Skor otomatis tersimpan!)
                    <?php else: ?>
                        🔒 Status: <span class="bg-butter px-1.5 py-0.5 border border-ink">Mode Tamu</span> (<a href="<?= e(base_url('login.php?redirect=quiz.php')) ?>" class="underline">Login</a> agar skor tersimpan)
                    <?php endif; ?>
                </div>
            </div>

            <button type="button" id="quiz-start-btn" class="pixel-btn bg-mint px-7 py-3.5 text-sm">
                🚀 Mulai Kuis Sekarang
            </button>
        </section>

        <!-- LAYAR 2: PENGERJAAN SOAL -->
        <section id="quiz-play-screen" class="hidden pixel-card bg-ivory p-6 sm:p-8 space-y-6">
            <!-- Header Status Soal -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b-2 border-dashed border-ink/25">
                <div class="flex items-center gap-2">
                    <span id="quiz-progress-badge" class="pixel-badge bg-lavender">SOAL 1 / 12</span>
                    <span id="quiz-category-badge" class="pixel-badge bg-sky">Web Development</span>
                </div>
                <div class="pixel-badge bg-butter">
                    ⏱ <span id="quiz-timer">00:00</span>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="pixel-progress-track">
                <div id="quiz-progress-bar" class="pixel-progress-fill" style="width: 8%;"></div>
            </div>

            <!-- Pertanyaan -->
            <div>
                <h2 id="quiz-question-text" class="text-lg sm:text-xl font-extrabold text-ink leading-relaxed">
                    Memuat pertanyaan...
                </h2>
            </div>

            <!-- Pilihan Jawaban -->
            <div id="quiz-options-list" class="space-y-3">
                <!-- Di-render oleh js/quiz.js -->
            </div>

            <!-- Tombol Navigasi Soal -->
            <div class="flex items-center justify-between pt-4 border-t-2 border-ink/20">
                <button type="button" id="quiz-prev-btn" class="pixel-btn bg-cream px-4 py-2.5 text-xs" disabled>
                    ← Sebelumnya
                </button>
                <button type="button" id="quiz-next-btn" class="pixel-btn bg-mint px-5 py-2.5 text-xs" disabled>
                    Selanjutnya →
                </button>
            </div>
        </section>

        <!-- LAYAR 3: HASIL & PEMBAHASAN -->
        <section id="quiz-result-screen" class="hidden space-y-6">
            <div class="pixel-card bg-ivory p-6 sm:p-8 text-center space-y-4">
                <span id="quiz-rank-badge" class="pixel-badge bg-butter">HASIL EVALUASI</span>
                <h2 class="font-pixel text-2xl sm:text-3xl font-bold text-ink">
                    Skor Kamu: <span id="quiz-final-score" class="bg-mint px-2 border-2 border-ink">0</span> / 100
                </h2>
                <p id="quiz-lumi-feedback" class="text-sm sm:text-base font-bold text-ink/85 max-w-xl mx-auto"></p>

                <div class="flex flex-wrap justify-center gap-3 pt-2">
                    <span class="pixel-badge bg-sky">✅ Benar: <span id="quiz-correct-count">0</span>/12</span>
                    <span class="pixel-badge bg-lavender">⏱ Waktu: <span id="quiz-final-time">00:00</span></span>
                </div>

                <div id="quiz-save-banner" class="text-xs font-bold bg-cream border-2 border-ink rounded p-3 max-w-md mx-auto"></div>

                <div class="flex flex-wrap justify-center gap-3 pt-3">
                    <button type="button" id="quiz-retry-btn" class="pixel-btn bg-butter px-5 py-2.5 text-xs">
                        🔄 Ulangi Kuis
                    </button>
                    <?php if (is_logged_in()): ?>
                        <a href="<?= e(base_url('profile.php')) ?>" class="pixel-btn bg-mint px-5 py-2.5 text-xs">
                            👾 Lihat Riwayat di Profil
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pembahasan Per Nomor -->
            <div class="pixel-card bg-ivory p-6 sm:p-8">
                <h3 class="font-pixel text-lg font-bold text-ink mb-4">📖 Pembahasan Jawaban Per Nomor</h3>
                <div id="quiz-review-list" class="space-y-4"></div>
            </div>
        </section>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
