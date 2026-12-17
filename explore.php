<?php
require_once __DIR__ . '/config/koneksi.php';

$pageTitle  = 'Technology Explorer — TECHMIND LENTERA';
$activePage = 'explore';

$selectedCategory = trim((string) ($_GET['category'] ?? 'all'));

// Ambil semua kategori
$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();

// Ambil semua materi + kategori
$lessons = $pdo->query("
    SELECT l.*, c.name AS category_name, c.slug AS category_slug,
           c.icon_emoji, c.color_badge
    FROM lessons l
    INNER JOIN categories c ON l.category_id = c.id
    ORDER BY l.id ASC
")->fetchAll();

// Ambil status selesai & bookmark jika user login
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

$badgeColors = [
    'mint'     => 'bg-mint',
    'sky'      => 'bg-sky',
    'coral'    => 'bg-coral',
    'lavender' => 'bg-lavender',
    'butter'   => 'bg-butter',
];

$extraScripts = ['js/explore.js'];
require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
    <!-- Header Katalog -->
    <div class="pixel-card bg-ivory p-6 sm:p-8 mb-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="pixel-badge bg-sky mb-2">TECHNOLOGY EXPLORER</span>
                <h1 class="font-pixel text-2xl sm:text-3xl font-bold text-ink">
                    Katalog Bidang & Materi Teknologi
                </h1>
                <p class="text-sm sm:text-base font-bold text-ink/80 mt-2 max-w-2xl">
                    Cari topik favoritmu atau saring berdasarkan 6 bidang rekayasa teknologi secara instan tanpa memuat ulang halaman.
                </p>
            </div>
            <div class="pixel-card-sm bg-butter px-4 py-3 text-center shrink-0">
                <div class="font-pixel text-xs font-bold">TOTAL MODUL</div>
                <div id="explore-counter" class="font-pixel text-2xl font-bold text-ink mt-0.5"><?= count($lessons) ?></div>
            </div>
        </div>

        <!-- Bar Pencarian & Filter Level -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 mt-6 pt-6 border-t-2 border-dashed border-ink/25">
            <div class="md:col-span-8 relative">
                <label for="explore-search" class="sr-only">Cari materi teknologi</label>
                <input
                    type="text"
                    id="explore-search"
                    placeholder="🔍 Ketik kata kunci (misal: Machine Learning, HTTP, DNS, SQL, IoT)..."
                    class="pixel-input w-full px-4 py-3 text-sm"
                >
            </div>
            <div class="md:col-span-4">
                <label for="explore-difficulty" class="sr-only">Filter tingkat kesulitan</label>
                <select id="explore-difficulty" class="pixel-input w-full px-4 py-3 text-sm font-bold cursor-pointer">
                    <option value="all">🎚️ Semua Tingkat Kesulitan</option>
                    <option value="Pemula">🌱 Pemula</option>
                    <option value="Menengah">⚡ Menengah</option>
                    <option value="Lanjutan">🔥 Lanjutan</option>
                </select>
            </div>
        </div>

        <!-- Tombol Filter Kategori -->
        <div class="flex flex-wrap gap-2 mt-4" id="category-filter-group" data-initial-category="<?= e($selectedCategory) ?>">
            <button
                type="button"
                data-category="all"
                class="cat-filter-btn pixel-btn bg-butter px-3.5 py-2 text-xs"
            >
                ✨ Semua Bidang (<?= count($lessons) ?>)
            </button>
            <?php foreach ($categories as $cat): ?>
                <?php $catBg = $badgeColors[$cat['color_badge']] ?? 'bg-sky'; ?>
                <button
                    type="button"
                    data-category="<?= e($cat['slug']) ?>"
                    data-active-bg="<?= e($catBg) ?>"
                    class="cat-filter-btn pixel-btn bg-ivory px-3.5 py-2 text-xs"
                >
                    <span><?= e($cat['icon_emoji']) ?></span>
                    <span><?= e($cat['name']) ?></span>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Grid Kartu Materi -->
    <div id="explore-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($lessons as $lesson): ?>
            <?php
                $lid = (int) $lesson['id'];
                $catBg = $badgeColors[$lesson['color_badge']] ?? 'bg-sky';
                $isDone = in_array($lid, $completedIds, true);
                $isBook = in_array($lid, $bookmarkedIds, true);
                $searchBlob = mb_strtolower($lesson['title'] . ' ' . $lesson['summary'] . ' ' . $lesson['category_name'] . ' ' . $lesson['difficulty']);
            ?>
            <article
                class="explore-card pixel-card pixel-card-hover bg-ivory p-5 flex flex-col justify-between"
                data-category="<?= e($lesson['category_slug']) ?>"
                data-difficulty="<?= e($lesson['difficulty']) ?>"
                data-search="<?= e($searchBlob) ?>"
            >
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <span class="pixel-badge <?= e($catBg) ?>">
                            <?= e($lesson['icon_emoji']) ?> <?= e($lesson['category_name']) ?>
                        </span>
                        <div class="flex items-center gap-1.5">
                            <?php if ($isDone): ?>
                                <span class="pixel-badge bg-mint" title="Sudah Selesai">✅ Selesai</span>
                            <?php endif; ?>
                            <?php if ($isBook): ?>
                                <span class="pixel-badge bg-coral" title="Tersimpan di Bookmark">💖</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <h2 class="font-pixel text-base font-bold text-ink leading-snug mb-2">
                        <a href="<?= e(base_url('learning.php?id=' . $lid)) ?>" class="hover:underline decoration-2">
                            <?= e($lesson['title']) ?>
                        </a>
                    </h2>

                    <p class="text-sm font-semibold text-ink/80 leading-relaxed mb-4">
                        <?= e($lesson['summary']) ?>
                    </p>
                </div>

                <div>
                    <div class="flex items-center justify-between text-xs font-extrabold text-ink/75 mb-3 pt-3 border-t-2 border-dashed border-ink/20">
                        <span>Level: <span class="text-ink"><?= e($lesson['difficulty']) ?></span></span>
                        <span>⏱ <?= (int) $lesson['duration_minutes'] ?> menit</span>
                    </div>
                    <a href="<?= e(base_url('learning.php?id=' . $lid)) ?>" class="pixel-btn bg-butter w-full py-2.5 text-xs">
                        📖 Pelajari Sekarang
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- Empty State Lucu Lumi saat Pencarian Tidak Ditemukan -->
    <div id="explore-empty" class="hidden pixel-card bg-ivory p-8 text-center max-w-lg mx-auto mt-6">
        <div class="flex justify-center mb-3 lumi-float">
            <?= render_lumi_svg('w-20 h-20') ?>
        </div>
        <h3 class="font-pixel text-lg font-bold text-ink mb-2">Hmm, Lumi Tidak Menemukan Materinya!</h3>
        <p class="text-sm font-bold text-ink/75 mb-4">
            Coba gunakan kata kunci lain atau tekan tombol reset filter di bawah ini.
        </p>
        <button type="button" id="reset-explore-btn" class="pixel-btn bg-mint px-5 py-2.5 text-xs">
            🔄 Reset Semua Filter
        </button>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
