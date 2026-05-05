<?php 
include 'config.php'; 
// Ambil data saldo awal dari DB
$query = mysqli_query($conn, "SELECT * FROM users");
$dataUser = [];
while($row = mysqli_fetch_assoc($query)) {
    $dataUser[$row['nama']] = $row['total_saldo'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabungan Dimas & Yuri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 font-sans text-slate-800">

    <div class="max-w-md mx-auto min-h-screen p-4 pb-10">
        <header class="bg-slate-900 rounded-3xl p-6 text-white shadow-xl mb-6 relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-xs opacity-70 uppercase tracking-widest font-bold mb-1">Total Tabungan Bersama</p>
                <h2 id="totalGabungan" class="text-4xl font-extrabold text-yellow-400">
                    Rp <?= number_format(($dataUser['Dimas'] + $dataUser['Yuri']), 0, ',', '.') ?>
                </h2>
                <div class="mt-4 flex items-center text-sm opacity-80">
                    <i class="fa-solid fa-calendar-day mr-2"></i>
                    <span id="mingguKe">Minggu ke-1</span> • Dimulai 6 Mei 2026
                </div>
            </div>
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-500 opacity-20 rounded-full"></div>
        </header>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-white p-4 rounded-2xl shadow-sm border-b-4 border-indigo-500">
                <p class="text-[10px] text-slate-400 uppercase font-bold">Tabungan Dimas</p>
                <p id="totalDimas" class="text-lg font-bold text-slate-700">Rp <?= number_format($dataUser['Dimas'], 0, ',', '.') ?></p>
            </div>
            <div class="bg-white p-4 rounded-2xl shadow-sm border-b-4 border-pink-500">
                <p class="text-[10px] text-slate-400 uppercase font-bold">Tabungan Yuri</p>
                <p id="totalYuri" class="text-lg font-bold text-slate-700">Rp <?= number_format($dataUser['Yuri'], 0, ',', '.') ?></p>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 mb-6">
            <h3 class="font-bold mb-4 flex items-center text-slate-700">
                <i class="fa-solid fa-piggy-bank mr-2 text-indigo-500"></i> Masukkan Celengan
            </h3>
            <div class="space-y-4">
                <div class="flex gap-2">
                    <button onclick="setUser('Dimas')" id="btnDimas" class="flex-1 py-2 rounded-xl border-2 border-indigo-500 bg-indigo-50 text-indigo-600 font-bold transition-all">Dimas</button>
                    <button onclick="setUser('Yuri')" id="btnYuri" class="flex-1 py-2 rounded-xl border-2 border-transparent bg-slate-100 text-slate-500 font-bold transition-all">Yuri</button>
                </div>
                <div>
                    <input type="number" id="nominal" placeholder="Nominal (Contoh: 20000)" class="w-full bg-slate-50 border-2 border-slate-100 rounded-xl p-3 focus:border-indigo-400 outline-none transition-all font-semibold">
                </div>
                <button onclick="tambahTabungan()" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg active:scale-95">
                    Simpan Sekarang
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
            <h3 class="font-bold mb-4 text-slate-700">Catatan Terakhir</h3>
            <div id="riwayatList" class="space-y-3">
                <?php
                $riwayat = mysqli_query($conn, "SELECT u.nama, s.nominal, s.tanggal_setor FROM savings s JOIN users u ON s.user_id = u.id ORDER BY s.id DESC LIMIT 5");
                if(mysqli_num_rows($riwayat) > 0):
                    while($row = mysqli_fetch_assoc($riwayat)):
                        $color = ($row['nama'] == 'Dimas') ? 'border-indigo-500' : 'border-pink-500';
                ?>
                    <div class="flex justify-between items-center p-3 bg-slate-50 rounded-xl border-l-4 <?= $color ?>">
                        <div>
                            <p class="font-bold text-xs uppercase tracking-tight"><?= $row['nama'] ?></p>
                            <p class="text-[10px] text-slate-400"><?= date('d M', strtotime($row['tanggal_setor'])) ?></p>
                        </div>
                        <div class="font-bold text-slate-700">+ Rp <?= number_format($row['nominal'], 0, ',', '.') ?></div>
                    </div>
                <?php endwhile; else: ?>
                    <p class="text-center text-slate-400 py-4 text-sm italic">Belum ada aktivitas menabung.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Ambil saldo awal dari PHP
        let saldoDimas = <?= $dataUser['Dimas'] ?>;
        let saldoYuri = <?= $dataUser['Yuri'] ?>;
        let currentUser = 'Dimas';
        const startDate = new Date('2026-05-06');

        function setUser(user) {
            currentUser = user;
            const btnD = document.getElementById('btnDimas');
            const btnY = document.getElementById('btnYuri');
            if(user === 'Dimas') {
                btnD.className = "flex-1 py-2 rounded-xl border-2 border-indigo-500 bg-indigo-50 text-indigo-600 font-bold transition-all";
                btnY.className = "flex-1 py-2 rounded-xl border-2 border-transparent bg-slate-100 text-slate-500 font-bold transition-all";
            } else {
                btnY.className = "flex-1 py-2 rounded-xl border-2 border-pink-500 bg-pink-50 text-pink-600 font-bold transition-all";
                btnD.className = "flex-1 py-2 rounded-xl border-2 border-transparent bg-slate-100 text-slate-500 font-bold transition-all";
            }
        }

        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(angka);
        }

        function updateMinggu() {
            const today = new Date();
            const diffTime = Math.abs(today - startDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            const weekNum = Math.ceil(diffDays / 7) || 1;
            document.getElementById('mingguKe').innerText = `Minggu ke-${weekNum}`;
        }

        async function tambahTabungan() {
            const nominalInput = document.getElementById('nominal');
            const nominal = parseInt(nominalInput.value);

            if (!nominal || nominal <= 0) {
                alert("Ups! Isi nominal dulu ya.");
                return;
            }

            // KIRIM KE DATABASE VIA AJAX
            const formData = new FormData();
            formData.append('nama', currentUser);
            formData.append('nominal', nominal);

            const response = await fetch('save.php', {
                method: 'POST',
                body: formData
            });

            if (response.ok) {
                // Update tampilan tanpa reload
                if (currentUser === 'Dimas') {
                    saldoDimas += nominal;
                    document.getElementById('totalDimas').innerText = formatRupiah(saldoDimas);
                } else {
                    saldoYuri += nominal;
                    document.getElementById('totalYuri').innerText = formatRupiah(saldoYuri);
                }

                document.getElementById('totalGabungan').innerText = formatRupiah(saldoDimas + saldoYuri);
                
                // Tambah riwayat secara visual (opsional: bisa reload halaman)
                location.reload(); 
            }
        }

        updateMinggu();
    </script>
</body>
</html>