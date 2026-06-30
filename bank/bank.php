<?php
session_start();
if (!isset($_SESSION['saldo'])) {
    $_SESSION['saldo'] = 1000000;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die('
        <!DOCTYPE html>
        <html>
        <head>
            <title>CSRF Terdeteksi</title>
            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@600;700&display=swap" rel="stylesheet">
            <style>
                body { margin:0; height:100vh; display:flex; align-items:center; justify-content:center; background:#0a0a0a; font-family:"Inter",sans-serif; }
                .alert { color:#f87171; background:#1a0e0e; border:1.5px solid #7f1d1d; font-size:22px; font-weight:700; text-align:center; padding:28px 44px; border-radius:16px; max-width:420px; }
                .sub { display:block; font-size:13px; font-weight:600; color:#fca5a5; margin-top:8px; }
            </style>
        </head>
        <body>
            <div class="alert">
                ⛔ ERROR: SERANGAN CSRF TERDETEKSI!
                <span class="sub">Token tidak valid — permintaan diblokir</span>
            </div>
        </body>
        </html>
        ');
    }

    $jumlah = (int)$_POST['jumlah'];
    $_SESSION['saldo'] -= $jumlah;
    $pesan = "<p class='pesan'>Transfer sebesar Rp$jumlah berhasil</p>";

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Bank Gacor</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    * { box-sizing: border-box; }
    body { font-family:'Inter',sans-serif; margin:0; min-height:100vh; display:flex; justify-content:center; align-items:center; background: linear-gradient(135deg, #2dd4a8 0%, #2196d6 60%, #3b82f6 100%); }
    .container { background:#fff; border-radius:22px; padding:40px; width:380px; box-shadow:0 20px 50px rgba(0,0,0,0.18); text-align:center; }
    .icon { font-size:44px; margin-bottom:10px; }
    h1 { font-size:22px; font-weight:700; color:#1e2a3a; margin:0 0 4px 0; }
    .subtitle { color:#9aa5b1; font-size:14px; margin-bottom:16px; }
    .badge { display:inline-block; font-size:11px; font-weight:700; color:#0f9d72; background:#e6fbf4; padding:5px 12px; border-radius:20px; margin-bottom:22px; letter-spacing:0.3px; }
    .saldo-box { background:#f4f7fa; border-radius:14px; padding:18px; margin-bottom:22px; }
    .saldo-label { font-size:12px; color:#9aa5b1; font-weight:600; text-transform:uppercase; letter-spacing:0.4px; margin-bottom:4px; }
    .saldo { font-size:28px; font-weight:700; color:#1e2a3a; }
    .pesan { background:#e6fbf4; color:#0f9d72; border:1px solid #b5f0db; padding:11px 14px; border-radius:10px; font-size:13px; font-weight:600; margin-bottom:18px; }
    label { display:block; text-align:left; font-size:13.5px; font-weight:600; color:#1e2a3a; margin-bottom:8px; }
    input[type="number"] { width:100%; padding:13px 16px; border:1.5px solid #e3e8ee; border-radius:12px; font-size:14px; font-family:'Inter',sans-serif; margin-bottom:20px; background:#fafbfc; }
    input[type="number"]:focus { outline:none; border-color:#2196d6; background:#fff; }
    button { width:100%; background: linear-gradient(135deg, #2dd4a8, #2196d6); color:#fff; border:none; padding:14px; border-radius:12px; font-size:15px; font-weight:700; font-family:'Inter',sans-serif; cursor:pointer; }
    button:hover { opacity:0.9; }
</style>
</head>
<body>
    <div class="container">
        <div class="icon"></div>
        <h1>Bank Gacor</h1>
        <div class="subtitle">Kelola saldo dan transfer Anda</div>
        <div class="badge">🔒 CSRF PROTECTED</div>
        <div class="saldo-box">
            <div class="saldo-label">Total Saldo</div>
            <div class="saldo">Rp<?= number_format($_SESSION['saldo']) ?></div>
        </div>
        <?= $pesan ?>
        <form method="POST" action="bank.php">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <label>Jumlah Transfer</label>
            <input type="number" name="jumlah" required placeholder="Rp 0">
            <button type="submit">Transfer Sekarang</button>
        </form>
    </div>
</body>
</html>