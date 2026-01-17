<?php
// Fungsi untuk menghitung harga domain berdasarkan ekstensi
function hitungHargaDomain($ekstensi) {
    switch ($ekstensi) {
        case '.com': return 150000;
        case '.net': return 140000;
        case '.id': return 250000;
        case '.xyz': return 50000;
        default: return 0;
    }
}

$paket_dipilih = isset($_GET['paket']) ? htmlspecialchars($_GET['paket']) : 'Tidak Diketahui';
$harga_paket = isset($_GET['harga']) ? (int)$_GET['harga'] : 0;
$domain_nama = isset($_GET['domain']) && !empty($_GET['domain']) ? htmlspecialchars($_GET['domain']) : '';
$domain_ekstensi = isset($_GET['ekstensi']) ? htmlspecialchars($_GET['ekstensi']) : '';

$harga_domain = 0;
if (!empty($domain_nama) && !empty($domain_ekstensi)) {
    $harga_domain = hitungHargaDomain($domain_ekstensi);
    $domain_lengkap = $domain_nama . $domain_ekstensi;
} else {
    $domain_lengkap = 'Tidak Ada (Jika belum memilih)';
}

$total_tagihan = $harga_paket + $harga_domain;

// Format Rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Angkasa Smart Solution</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS Khusus Checkout */
        .checkout-summary, .payment-details {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #00c0ff;
            border-radius: 8px;
            background-color: #e9f8ff;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .summary-table th, .summary-table td {
            padding: 10px;
            border-bottom: 1px solid #ccc;
            text-align: left;
        }
        .summary-table th {
            background-color: #c0e7ff;
        }
        .total-row td {
            font-weight: bold;
            font-size: 1.2em;
            background-color: #a0d8ff;
        }
        .payment-details p {
            line-height: 1.8;
        }
        .bank-info {
            font-weight: bold;
            color: #0d1b3f;
        }
    </style>
</head>
<body>

    <header>
        <h1>🛒 Halaman Checkout</h1>
    </header>

    <main>
        <section id="summary">
            <h2>Ringkasan Pesanan Anda</h2>

            <div class="checkout-summary">
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>Layanan</th>
                            <th>Detail</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Paket Hosting</td>
                            <td><?php echo $paket_dipilih; ?></td>
                            <td><?php echo formatRupiah($harga_paket); ?></td>
                        </tr>
                        <?php if ($harga_domain > 0): ?>
                        <tr>
                            <td>Registrasi Domain</td>
                            <td><?php echo $domain_lengkap; ?></td>
                            <td><?php echo formatRupiah($harga_domain); ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr class="total-row">
                            <td colspan="2">TOTAL TAGIHAN</td>
                            <td><?php echo formatRupiah($total_tagihan); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
        
        <hr>

        <section id="payment">
            <h2>Metode Pembayaran 💳</h2>
            <p>Untuk menyelesaikan pesanan Anda, silakan lakukan transfer pembayaran sebesar <span style="font-size: 1.5em; color: red; font-weight: bold;"><?php echo formatRupiah($total_tagihan); ?></span> ke salah satu rekening bank di bawah ini:</p>

            <div class="payment-details">
                <h3>Transfer Bank (Manual)</h3>
                <p>
                    <span class="bank-info">Bank Central Asia (BCA)</span><br>
                    Nomor Rekening: <span class="bank-info">8790 1234 56</span><br>
                    Atas Nama: <span class="bank-info">PT. Angkasa Solusi Digital</span>
                </p>
                <p>
                    <span class="bank-info">Bank Mandiri</span><br>
                    Nomor Rekening: <span class="bank-info">137 00 987654 0</span><br>
                    Atas Nama: <span class="bank-info">PT. Angkasa Solusi Digital</span>
                </p>
                
                <p>Setelah transfer, segera konfirmasi pembayaran Anda melalui email ke **billing@angkasasolution.com** atau WhatsApp ke **+628123456789** dengan melampirkan bukti transfer dan detail pesanan Anda.</p>
                
                <a href="index.html" class="btn-primary" style="margin-top: 20px;">Kembali ke Halaman Utama</a>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2025 Angkasa Smart Solution. Solusi Cloud Terpercaya Anda.</p>
    </footer>

</body>
</html>