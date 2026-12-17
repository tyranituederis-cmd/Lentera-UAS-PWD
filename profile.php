<?php
require_once __DIR__ . '/config/koneksi.php';

// Proteksi Session: Wajib login untuk membuka profil
if (!is_logged_in()) {
    header('Location: ' . base_url('login.php?redirect=profile.php'));
    exit;
}

$pageTitle    = 'Profil Belajar — TECHMIND LENTERA';
$activePage   = 'profile';
$userId       = (int) $_SESSION['user_id'];

// Ambil data terbaru user dari database
$stmtUser = $pdo->prepare("SELECT id, username, full_name, email, created_at FROM users WHERE id = ?");
$stmtUser->execute([$userId]);
$profileUser = $stmtUser->fetch();

if (!$profileUser) {
    header('Location: ' . base_url('logout.php'));
    exit;
}

$totalLessons = (int) $pdo->query("SELECT COUNT(*) FROM lessons")->fetchColumn();

// Materi yang sudah diselesaikan
$stmtCompleted = $pdo->prepare("
    SELECT l.id, l.title, l.difficulty, l.duration_minutes,
           c.name AS category_name, c.icon_emoji, c.color_badge,
           up.completed_at
    FROM user_progress up
    INNER JOIN lessons l ON up.lesson_id = l.id
    INNER JOIN categories c ON l.category_id = c.id
    WHERE up.user_id = ? AND up.is_completed = 1
    ORDER BY up.completed_at DESC
");
$stmtCompleted->execute([$userId]);
$completedLessons = $stmtCompleted->fetchAll();

// Materi yang di-bookmark
$stmtBookmarks = $pdo->prepare("
    SELECT l.id, l.title, l.difficulty, l.duration_minutes,
           c.name AS category_name, c.icon_emoji, c.color_badge,
           b.created_at AS bookmarked_at
    FROM bookmarks b
    INNER JOIN lessons l ON b.lesson_id = l.id
    INNER JOIN categories c ON l.category_id = c.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmtBookmarks->execute([$userId]);
$bookmarkedLessons = $stmtBookmarks->fetchAll();

// Riwayat hasil kuis
$stmtQuizzes = $pdo->prepare("
    SELECT id, topic, score, total_questions, duration_seconds, taken_at
    FROM quiz_results
    WHERE user_id = ?
    ORDER BY taken_at DESC
");
$stmtQuizzes->execute([$userId]);
$quizHistory = $stmtQuizzes->fetchAll();

$completedCount  = count($completedLessons);
$bookmarkCount   = count($bookmarkedLessons);
$bestQuizScore   = !empty($quizHistory) ? max(array_column($quizHistory, 'score')) : 0;
$progressPercent = $totalLessons > 0 ? min(100, (int) round(($completedCount / $totalLessons) * 100)) : 0;
$xpTotal         = ($completedCount * 50) + ($bestQuizScore * 2) + ($bookmarkCount * 10);

$rankTitle = 'Novice Explorer';
if ($xpTotal >= 400) {
    $rankTitle = 'Master Inventor';
} elseif ($xpTotal >= 250) {
    $rankTitle = 'Pixel Engineer';
} elseif ($xpTotal >= 100) {
    $rankTitle = 'Tech Apprentice';
}

$badgeColors = [
    'mint'     => 'bg-mint',
    'sky'      => 'bg-sky',
    'coral'    => 'bg-coral',
    'lavender' => 'bg-lavender',
    'butter'   => 'bg-butter',
];

require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12 space-y-8">
    <!-- Kartu Identitas & Progress Bar -->
    <section class="pixel-card bg-ivory p-6 sm:p-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 sm:w-20 sm:h-20 bg-butter border-[3px] border-ink shadow-[3px_3px_0px_#2D2A32] rounded flex items-center justify-center shrink-0">
                    <?= render_lumi_svg('w-12 h-12 sm:w-14 sm:h-14') ?>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="pixel-badge bg-lavender">🏆 <?= e($rankTitle) ?></span>
                        <span class="pixel-badge bg-butter">⚡ <?= $xpTotal ?> XP</span>
                    </div>
                    <h1 class="font-pixel text-xl sm:text-2xl font-bold text-ink">
                        <?= e($profileUser['full_name']) ?>
                    </h1>
                    <p class="text-xs sm:text-sm font-bold text-ink/75">
                        @<?= e($profileUser['username']) ?> • <?= e($profileUser['email']) ?>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <a href="<?= e(base_url('explore.php')) ?>" class="pixel-btn bg-mint px-4 py-2.5 text-xs">
                    🧭 Lanjut Belajar
                </a>
                <a href="<?= e(base_url('quiz.php')) ?>" class="pixel-btn bg-sky px-4 py-2.5 text-xs">
                    🎮 Ikut Kuis
                </a>
            </div>
        </div>

        <!-- Progress Bar Ketuntasan -->
        <div class="mt-6 pt-6 border-t-2 border-dashed border-ink/25">
            <div class="flex justify-between font-pixel text-xs font-bold mb-2">
                <span>Progres Modul Selesai</span>
                <span><?= $completedCount ?> dari <?= $totalLessons ?> Modul (<?= $progressPercent ?>%)</span>
            </div>
            <div class="pixel-progress-track">
                <div class="pixel-progress-fill" style="width: <?= $progressPercent ?>%;"></div>
            </div>
        </div>
    </section>

    <!-- Grid Bookmark & Materi Selesai -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Daftar Bookmark -->
        <section class="pixel-card bg-ivory p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-pixel text-lg font-bold text-ink">💖 Materi Tersimpan (<?= $bookmarkCount ?>)</h2>
            </div>

            <?php if (empty($bookmarkedLessons)): ?>
                <div class="bg-cream border-2 border-ink rounded p-5 text-center">
                    <p class="text-sm font-bold text-ink/80 mb-3">Belum ada materi yang di-bookmark.</p>
                    <a href="<?= e(base_url('explore.php')) ?>" class="pixel-btn bg-butter px-4 py-2 text-xs">Cari Materi</a>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($bookmarkedLessons as $bm): ?>
                        <?php $catBg = $badgeColors[$bm['color_badge']] ?? 'bg-sky'; ?>
                        <div class="pixel-card-sm bg-cream p-4 flex items-center justify-between gap-3">
                            <div>
                                <span class="pixel-badge <?= e($catBg) ?> mb-1.5">
                                    <?= e($bm['icon_emoji']) ?> <?= e($bm['category_name']) ?>
                                </span>
                                <h3 class="font-pixel text-xs sm:text-sm font-bold text-ink">
                                    <a href="<?= e(base_url('learning.php?id=' . (int) $bm['id'])) ?>" class="hover:underline">
                                        <?= e($bm['title']) ?>
                                    </a>
                                </h3>
                            </div>
                            <a href="<?= e(base_url('learning.php?id=' . (int) $bm['id'])) ?>" class="pixel-btn bg-ivory px-3 py-2 text-xs shrink-0">
                                Buka →
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Daftar Materi Selesai -->
        <section class="pixel-card bg-ivory p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-pixel text-lg font-bold text-ink">✅ Materi Selesai (<?= $completedCount ?>)</h2>
            </div>

            <?php if (empty($completedLessons)): ?>
                <div class="bg-cream border-2 border-ink rounded p-5 text-center">
                    <p class="text-sm font-bold text-ink/80 mb-3">Kamu belum menandai materi selesai.</p>
                    <a href="<?= e(base_url('learning.php')) ?>" class="pixel-btn bg-mint px-4 py-2 text-xs">Mulai Baca Materi</a>
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php foreach ($completedLessons as $cl): ?>
                        <?php $catBg = $badgeColors[$cl['color_badge']] ?? 'bg-sky'; ?>
                        <div class="pixel-card-sm bg-cream p-4 flex items-center justify-between gap-3">
                            <div>
                                <span class="pixel-badge <?= e($catBg) ?> mb-1.5">
                                    <?= e($cl['icon_emoji']) ?> <?= e($cl['category_name']) ?>
                                </span>
                                <h3 class="font-pixel text-xs sm:text-sm font-bold text-ink">
                                    <a href="<?= e(base_url('learning.php?id=' . (int) $cl['id'])) ?>" class="hover:underline">
                                        <?= e($cl['title']) ?>
                                    </a>
                                </h3>
                            </div>
                            <span class="pixel-badge bg-mint shrink-0">+50 XP</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- Riwayat Skor Kuis -->
    <section class="pixel-card bg-ivory p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-pixel text-lg font-bold text-ink">🏆 Riwayat Hasil Kuis (<?= count($quizHistory) ?>)</h2>
            <a href="<?= e(base_url('quiz.php')) ?>" class="pixel-btn bg-butter px-3.5 py-2 text-xs">+ Kuis Baru</a>
        </div>

        <?php if (empty($quizHistory)): ?>
            <div class="bg-cream border-2 border-ink rounded p-5 text-center">
                <p class="text-sm font-bold text-ink/80">Belum ada riwayat pengerjaan kuis. Yuk coba tantangannya!</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-cream border-b-[3px] border-ink font-pixel text-xs">
                            <th class="p-3">Topik Kuis</th>
                            <th class="p-3">Skor</th>
                            <th class="p-3">Durasi</th>
                            <th class="p-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-ink/15 text-sm font-bold">
                        <?php foreach ($quizHistory as $qh): ?>
                            <?php
                                $dur = (int) $qh['duration_seconds'];
                                $durFormatted = sprintf('%02d:%02d', intdiv($dur, 60), $dur % 60);
                                $scoreBg = ((int) $qh['score'] >= 75) ? 'bg-mint' : (((int) $qh['score'] >= 50) ? 'bg-butter' : 'bg-coral');
                            ?>
                            <tr class="hover:bg-cream/60">
                                <td class="p-3"><?= e($qh['topic']) ?></td>
                                <td class="p-3">
                                    <span class="pixel-badge <?= $scoreBg ?>"><?= (int) $qh['score'] ?> / 100</span>
                                </td>
                                <td class="p-3 font-mono"><?= e($durFormatted) ?></td>
                                <td class="p-3 text-xs text-ink/75"><?= e(date('d M Y, H:i', strtotime($qh['taken_at']))) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
