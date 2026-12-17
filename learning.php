<?php
require_once __DIR__ . '/config/koneksi.php';

$activePage = 'learning';
$lessonId   = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$badgeColors = [
    'mint'     => 'bg-mint',
    'sky'      => 'bg-sky',
    'coral'    => 'bg-coral',
    'lavender' => 'bg-lavender',
    'butter'   => 'bg-butter',
];

// =========================================================================
// MODE 1: DETAIL MATERI (?id=...)
// =========================================================================
if ($lessonId > 0) {
    $stmt = $pdo->prepare("
        SELECT l.*, c.name AS category_name, c.slug AS category_slug,
               c.icon_emoji, c.color_badge
        FROM lessons l
        INNER JOIN categories c ON l.category_id = c.id
        WHERE l.id = ?
    ");
    $stmt->execute([$lessonId]);
    $lesson = $stmt->fetch();

    if (!$lesson) {
        header('Location: ' . base_url('learning.php'));
        exit;
    }

    // Materi sebelumnya & berikutnya
    $stmtPrev = $pdo->prepare("SELECT id, title FROM lessons WHERE id < ? ORDER BY id DESC LIMIT 1");
    $stmtPrev->execute([$lessonId]);
    $prevLesson = $stmtPrev->fetch();

    $stmtNext = $pdo->prepare("SELECT id, title FROM lessons WHERE id > ? ORDER BY id ASC LIMIT 1");
    $stmtNext->execute([$lessonId]);
    $nextLesson = $stmtNext->fetch();

    $isBookmarked = false;
    $isCompleted  = false;
    if (is_logged_in()) {
        $uid = (int) $_SESSION['user_id'];
        $stmtB = $pdo->prepare("SELECT 1 FROM bookmarks WHERE user_id = ? AND lesson_id = ?");
        $stmtB->execute([$uid, $lessonId]);
        $isBookmarked = (bool) $stmtB->fetchColumn();

        $stmtC = $pdo->prepare("SELECT 1 FROM user_progress WHERE user_id = ? AND lesson_id = ? AND is_completed = 1");
        $stmtC->execute([$uid, $lessonId]);
        $isCompleted = (bool) $stmtC->fetchColumn();
    }

    $pageTitle    = $lesson['title'] . ' — TECHMIND LENTERA';
    $catBg        = $badgeColors[$lesson['color_badge']] ?? 'bg-sky';
    $extraScripts = ['js/learning.js'];

    require_once __DIR__ . '/includes/header.php';
    ?>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
        <!-- Breadcrumb -->
        <nav class="flex flex-wrap items-center gap-2 text-xs font-pixel mb-5" aria-label="Breadcrumb">
            <a href="<?= e(base_url('explore.php')) ?>" class="hover:underline">Explorer</a>
            <span>/</span>
            <a href="<?= e(base_url('explore.php?category=' . urlencode($lesson['category_slug']))) ?>" class="hover:underline">
                <?= e($lesson['category_name']) ?>
            </a>
            <span>/</span>
            <span class="text-ink/60">Modul #<?= $lessonId ?></span>
        </nav>

        <!-- Artikel Utama -->
        <article class="pixel-card bg-ivory p-6 sm:p-10">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="pixel-badge <?= e($catBg) ?>">
                        <?= e($lesson['icon_emoji']) ?> <?= e($lesson['category_name']) ?>
                    </span>
                    <span class="pixel-badge bg-cream">
                        Level: <?= e($lesson['difficulty']) ?>
                    </span>
                </div>
                <span class="pixel-badge bg-butter">
                    ⏱ Estimasi <?= (int) $lesson['duration_minutes'] ?> Menit
                </span>
            </div>

            <h1 class="font-pixel text-xl sm:text-3xl font-bold text-ink leading-snug mb-4">
                <?= e($lesson['title']) ?>
            </h1>

            <div class="bg-cream border-2 border-ink rounded p-4 mb-6">
                <p class="text-sm sm:text-base font-bold text-ink/90 leading-relaxed">
                    💡 <strong>Ringkasan:</strong> <?= e($lesson['summary']) ?>
                </p>
            </div>

            <!-- Isi Materi -->
            <div class="prose max-w-none text-base font-semibold text-ink/90 leading-relaxed space-y-4">
                <?= $lesson['content'] ?>
            </div>

            <!-- Panel Aksi Interaktif (Bookmark & Tandai Selesai) -->
            <div class="mt-8 pt-6 border-t-[3px] border-ink flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                <?php if (is_logged_in()): ?>
                    <button
                        type="button"
                        id="btn-toggle-bookmark"
                        data-lesson-id="<?= $lessonId ?>"
                        data-endpoint="<?= e(base_url('api/toggle_bookmark.php')) ?>"
                        data-bookmarked="<?= $isBookmarked ? '1' : '0' ?>"
                        class="pixel-btn <?= $isBookmarked ? 'bg-coral' : 'bg-ivory' ?> px-4 py-3 text-xs"
                    >
                        <span id="bookmark-icon"><?= $isBookmarked ? '💖' : '🤍' ?></span>
                        <span id="bookmark-label"><?= $isBookmarked ? 'Tersimpan di Bookmark' : 'Simpan Bookmark' ?></span>
                    </button>

                    <button
                        type="button"
                        id="btn-mark-complete"
                        data-lesson-id="<?= $lessonId ?>"
                        data-endpoint="<?= e(base_url('api/mark_complete.php')) ?>"
                        data-completed="<?= $isCompleted ? '1' : '0' ?>"
                        class="pixel-btn <?= $isCompleted ? 'bg-mint' : 'bg-butter' ?> px-5 py-3 text-xs"
                    >
                        <span id="complete-icon"><?= $isCompleted ? '✅' : '⬜' ?></span>
                        <span id="complete-label"><?= $isCompleted ? 'Materi Selesai (+50 XP)' : 'Tandai Selesai' ?></span>
                    </button>
                <?php else: ?>
                    <div class="flex-1 bg-cream border-2 border-ink p-3 rounded text-xs font-bold">
                        🔒 Login untuk menandai materi selesai & menyimpan bookmark ke profilmu.
                    </div>
                    <a
                        href="<?= e(base_url('login.php?redirect=' . urlencode('learning.php?id=' . $lessonId))) ?>"
                        class="pixel-btn bg-mint px-5 py-3 text-xs shrink-0"
                    >
                        Masuk Sekarang →
                    </a>
                <?php endif; ?>
            </div>
        </article>

        <!-- Navigasi Sebelumnya / Selanjutnya -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
            <?php if ($prevLesson): ?>
                <a href="<?= e(base_url('learning.php?id=' . (int) $prevLesson['id'])) ?>" class="pixel-card pixel-card-hover bg-ivory p-4">
                    <div class="font-pixel text-[11px] text-ink/70 mb-1">← MATERI SEBELUMNYA</div>
                    <div class="font-pixel text-xs font-bold text-ink line-clamp-1"><?= e($prevLesson['title']) ?></div>
                </a>
            <?php else: ?>
                <div></div>
            <?php endif; ?>

            <?php if ($nextLesson): ?>
                <a href="<?= e(base_url('learning.php?id=' . (int) $nextLesson['id'])) ?>" class="pixel-card pixel-card-hover bg-ivory p-4 text-right">
                    <div class="font-pixel text-[11px] text-ink/70 mb-1">MATERI BERIKUTNYA →</div>
                    <div class="font-pixel text-xs font-bold text-ink line-clamp-1"><?= e($nextLesson['title']) ?></div>
                </a>
            <?php endif; ?>
        </div>
    </main>

    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

// =========================================================================
// MODE 2: DAFTAR SEMUA MATERI BELAJAR (learning.php tanpa ?id)
// =========================================================================
$pageTitle = 'Learning Center — TECHMIND LENTERA';

$allLessons = $pdo->query("
    SELECT l.*, c.name AS category_name, c.icon_emoji, c.color_badge
    FROM lessons l
    INNER JOIN categories c ON l.category_id = c.id
    ORDER BY l.id ASC
")->fetchAll();

$completedIds = [];
$bookmarkedIds = [];
if (is_logged_in()) {
    $uid = (int) $_SESSION['user_id'];
    $stmtP = $pdo->prepare("SELECT lesson_id FROM user_progress WHERE user_id = ? AND is_completed = 1");
    $stmtP->execute([$uid]);
    $completedIds = array_map('intval', $stmtP->fetchAll(PDO::FETCH_COLUMN));

    $stmtB = $pdo->prepare("SELECT lesson_id FROM bookmarks WHERE user_id = ?");
    $stmtB->execute([$uid]);
    $bookmarkedIds = array_map('intval', $stmtB->fetchAll(PDO::FETCH_COLUMN));
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <div class="pixel-card bg-ivory p-6 sm:p-8 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="pixel-badge bg-mint mb-2">LEARNING CENTER</span>
            <h1 class="font-pixel text-2xl sm:text-3xl font-bold text-ink">Modul Pembelajaran Terstruktur</h1>
            <p class="text-sm sm:text-base font-bold text-ink/80 mt-2">
                Pilih modul di bawah ini untuk membaca materi lengkap, menyimpan bookmark, dan mengumpulkan XP belajar.
            </p>
        </div>
        <a href="<?= e(base_url('quiz.php')) ?>" class="pixel-btn bg-butter px-4 py-3 text-xs shrink-0">
            🎮 Uji Pemahaman di Kuis →
        </a>
    </div>

    <div class="space-y-4">
        <?php foreach ($allLessons as $idx => $item): ?>
            <?php
                $lid = (int) $item['id'];
                $catBg = $badgeColors[$item['color_badge']] ?? 'bg-sky';
                $isDone = in_array($lid, $completedIds, true);
                $isBook = in_array($lid, $bookmarkedIds, true);
            ?>
            <div class="pixel-card pixel-card-hover bg-ivory p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-5">
                <div class="space-y-2 max-w-3xl">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="pixel-badge bg-ink text-cream">#0<?= $idx + 1 ?></span>
                        <span class="pixel-badge <?= e($catBg) ?>">
                            <?= e($item['icon_emoji']) ?> <?= e($item['category_name']) ?>
                        </span>
                        <span class="pixel-badge bg-cream"><?= e($item['difficulty']) ?></span>
                        <span class="text-xs font-extrabold text-ink/70">⏱ <?= (int) $item['duration_minutes'] ?> menit</span>
                        <?php if ($isDone): ?>
                            <span class="pixel-badge bg-mint">✅ Selesai</span>
                        <?php endif; ?>
                        <?php if ($isBook): ?>
                            <span class="pixel-badge bg-coral">💖 Bookmark</span>
                        <?php endif; ?>
                    </div>

                    <h2 class="font-pixel text-base sm:text-lg font-bold text-ink">
                        <a href="<?= e(base_url('learning.php?id=' . $lid)) ?>" class="hover:underline decoration-2">
                            <?= e($item['title']) ?>
                        </a>
                    </h2>
                    <p class="text-sm font-semibold text-ink/80 leading-relaxed">
                        <?= e($item['summary']) ?>
                    </p>
                </div>

                <div class="shrink-0">
                    <a href="<?= e(base_url('learning.php?id=' . $lid)) ?>" class="pixel-btn <?= $isDone ? 'bg-mint' : 'bg-butter' ?> px-5 py-3 text-xs w-full md:w-auto">
                        <?= $isDone ? '🔁 Baca Ulang' : '📖 Mulai Belajar' ?>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
