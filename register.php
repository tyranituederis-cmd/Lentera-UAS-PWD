<?php
require_once __DIR__ . '/config/koneksi.php';

if (is_logged_in()) {
    header('Location: ' . base_url('profile.php'));
    exit;
}

$pageTitle  = 'Daftar Akun — TECHMIND LENTERA';
$activePage = 'register';
$errors     = [];
$old        = ['full_name' => '', 'username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['full_name'] = trim((string) ($_POST['full_name'] ?? ''));
    $old['username']  = trim((string) ($_POST['username'] ?? ''));
    $old['email']     = trim((string) ($_POST['email'] ?? ''));
    $password         = (string) ($_POST['password'] ?? '');
    $confirmPassword  = (string) ($_POST['confirm_password'] ?? '');

    if (mb_strlen($old['full_name']) < 3) {
        $errors[] = 'Nama lengkap minimal 3 karakter.';
    }
    if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $old['username'])) {
        $errors[] = 'Username hanya boleh berisi huruf, angka, atau underscore (3–30 karakter).';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format alamat email tidak valid.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Kata sandi minimal 6 karakter.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Konfirmasi kata sandi tidak sama.';
    }

    if (empty($errors)) {
        $stmtCheck = $pdo->prepare("SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1");
        $stmtCheck->execute([$old['email'], $old['username']]);
        if ($stmtCheck->fetch()) {
            $errors[] = 'Email atau username sudah terdaftar. Silakan gunakan yang lain.';
        }
    }

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmtInsert = $pdo->prepare("INSERT INTO users (username, full_name, email, password) VALUES (?, ?, ?, ?)");
        $stmtInsert->execute([$old['username'], $old['full_name'], $old['email'], $hashedPassword]);

        $newUserId = (int) $pdo->lastInsertId();
        session_regenerate_id(true);
        $_SESSION['user_id']   = $newUserId;
        $_SESSION['username']  = $old['username'];
        $_SESSION['full_name'] = $old['full_name'];
        $_SESSION['email']     = $old['email'];
        $_SESSION['flash_toast'] = [
            'message' => 'Akun berhasil dibuat! Selamat bergabung di LENTERA, ' . $old['username'] . '! 🎉',
            'tone'    => 'mint',
        ];

        header('Location: ' . base_url('profile.php'));
        exit;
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
            <h2 class="font-pixel text-lg font-bold text-ink">Mulai Petualangan!</h2>
            <p class="text-xs sm:text-sm font-bold text-ink/80 leading-relaxed">
                Buat akun penjelajahmu untuk membuka fitur pelacakan progres materi, koleksi bookmark, dan papan skor kuis teknologi.
            </p>
            <div class="pixel-badge bg-lavender">GRATIS SELAMANYA</div>
        </div>

        <!-- Form Register -->
        <div class="md:col-span-7 pixel-card bg-ivory p-6 sm:p-8">
            <span class="pixel-badge bg-sky mb-2">NEW EXPLORER</span>
            <h1 class="font-pixel text-2xl font-bold text-ink mb-5">Daftar Akun Baru</h1>

            <?php if (!empty($errors)): ?>
                <div class="bg-coral/45 border-[3px] border-ink rounded p-3.5 mb-5">
                    <div class="font-pixel text-xs font-bold mb-1">😿 Lumi Menemukan Kesalahan:</div>
                    <ul class="list-disc pl-5 text-xs font-extrabold space-y-1">
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div id="reg-client-error" class="hidden bg-coral/45 border-[3px] border-ink rounded p-3.5 mb-5 text-xs font-extrabold"></div>

            <form id="register-form" method="POST" action="<?= e(base_url('register.php')) ?>" class="space-y-3.5" novalidate>
                <div>
                    <label for="reg-fullname" class="block font-pixel text-xs font-bold mb-1">NAMA LENGKAP</label>
                    <input type="text" id="reg-fullname" name="full_name" value="<?= e($old['full_name']) ?>" required class="pixel-input w-full px-3.5 py-2 text-sm" placeholder="Contoh: Raka Pratama">
                </div>

                <div>
                    <label for="reg-username" class="block font-pixel text-xs font-bold mb-1">USERNAME</label>
                    <input type="text" id="reg-username" name="username" value="<?= e($old['username']) ?>" required class="pixel-input w-full px-3.5 py-2 text-sm" placeholder="raka_tech">
                </div>

                <div>
                    <label for="reg-email" class="block font-pixel text-xs font-bold mb-1">EMAIL</label>
                    <input type="email" id="reg-email" name="email" value="<?= e($old['email']) ?>" required class="pixel-input w-full px-3.5 py-2 text-sm" placeholder="raka@example.com">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="reg-password" class="block font-pixel text-xs font-bold mb-1">KATA SANDI</label>
                        <input type="password" id="reg-password" name="password" required class="pixel-input w-full px-3.5 py-2 text-sm" placeholder="Min. 6 karakter">
                    </div>
                    <div>
                        <label for="reg-confirm" class="block font-pixel text-xs font-bold mb-1">ULANGI SANDI</label>
                        <input type="password" id="reg-confirm" name="confirm_password" required class="pixel-input w-full px-3.5 py-2 text-sm" placeholder="Ketik ulang sandi">
                    </div>
                </div>

                <button type="submit" class="pixel-btn bg-mint w-full py-3 text-xs sm:text-sm mt-2">
                    ✨ Buat Akun Sekarang
                </button>
            </form>

            <p class="text-xs sm:text-sm font-bold text-ink/80 mt-5 text-center">
                Sudah punya akun?
                <a href="<?= e(base_url('login.php')) ?>" class="underline decoration-2 decoration-mint font-extrabold text-ink">
                    Masuk di Sini →
                </a>
            </p>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('register-form');
    const errBox = document.getElementById('reg-client-error');
    if (!form) return;

    form.addEventListener('submit', (e) => {
        const fullName = document.getElementById('reg-fullname').value.trim();
        const username = document.getElementById('reg-username').value.trim();
        const email = document.getElementById('reg-email').value.trim();
        const pass = document.getElementById('reg-password').value;
        const confirm = document.getElementById('reg-confirm').value;

        let msg = '';
        if (fullName.length < 3) msg = 'Nama lengkap minimal 3 karakter.';
        else if (!/^[a-zA-Z0-9_]{3,30}$/.test(username)) msg = 'Username harus 3–30 karakter (huruf, angka, atau underscore).';
        else if (!email.includes('@')) msg = 'Masukkan alamat email yang valid.';
        else if (pass.length < 6) msg = 'Kata sandi minimal 6 karakter.';
        else if (pass !== confirm) msg = 'Konfirmasi kata sandi tidak cocok.';

        if (msg) {
            e.preventDefault();
            errBox.textContent = '😿 ' + msg;
            errBox.classList.remove('hidden');
        }
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
