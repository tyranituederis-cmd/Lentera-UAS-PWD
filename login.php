<?php
require_once __DIR__ . '/config/koneksi.php';

if (is_logged_in()) {
    header('Location: ' . base_url('profile.php'));
    exit;
}

$pageTitle  = 'Masuk Akun — TECHMIND LENTERA';
$activePage = 'login';
$errorMsg   = '';
$emailInput = '';

// Amankan parameter redirect internal
$redirectRaw = trim((string) ($_GET['redirect'] ?? $_POST['redirect'] ?? 'profile.php'));
$redirectSafe = (preg_match('/^[a-zA-Z0-9_\-\.\/\?\=\&]+$/', $redirectRaw) && !str_contains($redirectRaw, '://'))
    ? ltrim($redirectRaw, '/')
    : 'profile.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = trim((string) ($_POST['email'] ?? ''));
    $password   = (string) ($_POST['password'] ?? '');

    if ($emailInput === '' || $password === '') {
        $errorMsg = 'Email/Username dan kata sandi wajib diisi ya!';
    } else {
        $stmt = $pdo->prepare("SELECT id, username, full_name, email, password FROM users WHERE email = ? OR username = ? LIMIT 1");
        $stmt->execute([$emailInput, $emailInput]);
        $userRow = $stmt->fetch();

        if ($userRow && password_verify($password, $userRow['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = (int) $userRow['id'];
            $_SESSION['username']  = $userRow['username'];
            $_SESSION['full_name'] = $userRow['full_name'];
            $_SESSION['email']     = $userRow['email'];
            $_SESSION['flash_toast'] = [
                'message' => 'Selamat datang kembali, ' . $userRow['username'] . '! 🏮',
                'tone'    => 'mint',
            ];

            header('Location: ' . base_url($redirectSafe));
            exit;
        } else {
            $errorMsg = 'Email/Username atau kata sandi tidak cocok. Coba periksa kembali!';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
        <!-- Kartu Maskot Lumi -->
        <div class="md:col-span-5 pixel-card bg-cream p-6 text-center space-y-4">
            <div class="flex justify-center lumi-float">
                <?= render_lumi_svg('w-24 h-24') ?>
            </div>
            <h2 class="font-pixel text-lg font-bold text-ink">Halo Penjelajah!</h2>
            <p class="text-xs sm:text-sm font-bold text-ink/80 leading-relaxed">
                Masuk untuk menyimpan bookmark materi, melacak progres belajar, dan mencatat skor kuis terbaikmu.
            </p>
            <div class="bg-ivory border-2 border-ink rounded p-3 text-left text-xs font-bold space-y-1">
                <div class="font-pixel text-[11px] text-ink/70">AKUN DEMO PRESENTASI:</div>
                <div>Email: <code>demo@techmind.id</code></div>
                <div>Sandi: <code>demo123</code></div>
                <button type="button" id="fill-demo-btn" class="pixel-btn bg-butter w-full py-1.5 text-[11px] mt-2">
                    ⚡ Isi Otomatis Akun Demo
                </button>
            </div>
        </div>

        <!-- Form Login -->
        <div class="md:col-span-7 pixel-card bg-ivory p-6 sm:p-8">
            <span class="pixel-badge bg-mint mb-2">USER LOGIN</span>
            <h1 class="font-pixel text-2xl font-bold text-ink mb-5">Masuk ke TECHMIND</h1>

            <?php if ($errorMsg !== ''): ?>
                <div id="server-error-box" class="bg-coral/45 border-[3px] border-ink rounded p-3.5 mb-5 flex items-start gap-2.5">
                    <span class="text-lg">😿</span>
                    <div class="text-xs sm:text-sm font-extrabold text-ink"><?= e($errorMsg) ?></div>
                </div>
            <?php endif; ?>

            <div id="client-error-box" class="hidden bg-coral/45 border-[3px] border-ink rounded p-3.5 mb-5 flex items-start gap-2.5">
                <span class="text-lg">😿</span>
                <div id="client-error-text" class="text-xs sm:text-sm font-extrabold text-ink"></div>
            </div>

            <form id="login-form" method="POST" action="<?= e(base_url('login.php')) ?>" class="space-y-4" novalidate>
                <input type="hidden" name="redirect" value="<?= e($redirectSafe) ?>">

                <div>
                    <label for="login-email" class="block font-pixel text-xs font-bold mb-1.5">EMAIL ATAU USERNAME</label>
                    <input
                        type="text"
                        id="login-email"
                        name="email"
                        value="<?= e($emailInput) ?>"
                        required
                        class="pixel-input w-full px-3.5 py-2.5 text-sm"
                        placeholder="demo@techmind.id"
                    >
                </div>

                <div>
                    <label for="login-password" class="block font-pixel text-xs font-bold mb-1.5">KATA SANDI</label>
                    <input
                        type="password"
                        id="login-password"
                        name="password"
                        required
                        class="pixel-input w-full px-3.5 py-2.5 text-sm"
                        placeholder="••••••••"
                    >
                </div>

                <button type="submit" class="pixel-btn bg-mint w-full py-3 text-xs sm:text-sm">
                    🔓 Masuk Sekarang
                </button>
            </form>

            <p class="text-xs sm:text-sm font-bold text-ink/80 mt-5 text-center">
                Belum punya akun?
                <a href="<?= e(base_url('register.php')) ?>" class="underline decoration-2 decoration-coral font-extrabold text-ink">
                    Daftar Gratis di Sini →
                </a>
            </p>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const fillBtn = document.getElementById('fill-demo-btn');
    const emailEl = document.getElementById('login-email');
    const passEl = document.getElementById('login-password');
    const form = document.getElementById('login-form');
    const errBox = document.getElementById('client-error-box');
    const errText = document.getElementById('client-error-text');

    if (fillBtn && emailEl && passEl) {
        fillBtn.addEventListener('click', () => {
            emailEl.value = 'demo@techmind.id';
            passEl.value = 'demo123';
            if (typeof window.showPixelToast === 'function') {
                window.showPixelToast('Akun demo terisi! Klik Masuk Sekarang.', 'butter');
            }
        });
    }

    if (form) {
        form.addEventListener('submit', (e) => {
            if (!emailEl.value.trim() || !passEl.value.trim()) {
                e.preventDefault();
                errText.textContent = 'Lumi mengingatkan: Email/Username dan kata sandi tidak boleh kosong!';
                errBox.classList.remove('hidden');
            }
        });
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
