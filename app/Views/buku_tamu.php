<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tamu UAS</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 550px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        h2 { color: #333; }
        input, textarea { width: 100%; margin-bottom: 12px; padding: 10px; box-sizing: border-box; border: 1px solid #aaa; border-radius: 4px; }
        button { padding: 12px; background: #007bff; color: white; border: none; cursor: pointer; width: 100%; border-radius: 4px; font-size: 16px; }
        button:hover { background: #0056b3; }
        .pesan-item { border-bottom: 1px solid #eee; padding: 8px 0; }
    </style>
</head>
<body>
    <h2>📖 Isi Buku Tamu</h2>
    <form action="/simpan" method="post">
        <input type="text" name="nama" placeholder="Nama Anda" required>
        <textarea name="pesan" placeholder="Pesan Anda" rows="4" required></textarea>
        <button type="submit">Kirim Pesan</button>
    </form>
    <hr>
    <h3>Daftar Pesan:</h3>
    <?php if (!empty($pesan)): ?>
        <?php foreach ($pesan as $p): ?>
            <div class="pesan-item">
                <strong><?= esc($p['nama']) ?></strong>
                <small>(<?= esc($p['created_at']) ?>)</small>
                <p><?= esc($p['pesan']) ?></p>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p><em>Belum ada pesan.</em></p>
    <?php endif; ?>
</body>
</html>