<?php

namespace App\Controllers;

// =========================================================================
//  CONTROLLER SEMENTARA UNTUK DEBUG WA
//  Letakkan di: app/Controllers/WaTest.php
//  Akses via: /admin/wa-test (tambahkan route sementara)
//
//  Route (tambahkan di Routes.php sementara):
//  $routes->get('admin/wa-test', 'WaTest::index', ['filter' => 'authAdmin']);
//  $routes->get('admin/wa-test/send', 'WaTest::send', ['filter' => 'authAdmin']);
//
//  HAPUS SETELAH SELESAI DEBUG!
// =========================================================================

class WaTest extends BaseController
{
    public function index()
    {
        helper('wa');
        $token = '7WQa43vkzJ9ac3N7bncU';

        // 1. Cek status device Fonnte
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => 'https://api.fonnte.com/device',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET        => true,
            CURLOPT_HTTPHEADER     => ['Authorization: ' . $token],
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);
        $deviceResponse = curl_exec($ch);
        $deviceCode     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $deviceErr      = curl_error($ch);
        curl_close($ch);

        $device = json_decode($deviceResponse, true);

        echo '<style>body{font-family:monospace;padding:20px;background:#f5f5f5;}
        .box{background:#fff;border:1px solid #ddd;border-radius:8px;padding:16px;margin-bottom:16px;}
        .ok{color:green;font-weight:bold;} .err{color:red;font-weight:bold;}
        pre{background:#1e1e1e;color:#d4d4d4;padding:12px;border-radius:6px;overflow-x:auto;}
        input{padding:8px 12px;border:1px solid #ddd;border-radius:6px;width:200px;}
        button{padding:8px 16px;background:#8B5A2B;color:#fff;border:none;border-radius:6px;cursor:pointer;}
        </style>';

        echo '<h2>🔧 Debug WA Fonnte</h2>';

        // Status device
        echo '<div class="box"><h3>1. Status Device Fonnte</h3>';
        echo '<p>HTTP Code: <strong>' . $deviceCode . '</strong></p>';
        if ($deviceErr) {
            echo '<p class="err">cURL Error: ' . $deviceErr . '</p>';
        }

        if (isset($device['status']) && $device['status'] === true) {
            $devices = $device['data'] ?? [];
            if (empty($devices)) {
                echo '<p class="err">❌ Tidak ada device terhubung ke token ini!</p>';
            } else {
                foreach ($devices as $dev) {
                    $connected = ($dev['status'] ?? '') === 'connect';
                    echo '<p ' . ($connected ? 'class="ok"' : 'class="err"') . '>';
                    echo ($connected ? '✅' : '❌') . ' Device: ' . ($dev['name'] ?? '-');
                    echo ' | Nomor: ' . ($dev['device'] ?? '-');
                    echo ' | Status: ' . ($dev['status'] ?? '-');
                    echo '</p>';
                }
            }
        } else {
            echo '<p class="err">❌ Token tidak valid atau Fonnte error</p>';
            echo '<p>Reason: ' . ($device['reason'] ?? 'unknown') . '</p>';
        }
        echo '<pre>' . json_encode($device, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . '</pre></div>';

        // Form test kirim
        echo '<div class="box"><h3>2. Test Kirim WA</h3>';
        echo '<p>Masukkan nomor HP untuk test:</p>';
        echo '<form method="get" action="/admin/wa-test/send">';
        echo '<input type="text" name="no" placeholder="08123456789" required>';
        echo ' <button type="submit">Kirim Test WA</button>';
        echo '</form></div>';

        echo '<div class="box"><h3>3. Cara Fix Token Expired</h3>';
        echo '<ol>';
        echo '<li>Login ke <a href="https://app.fonnte.com" target="_blank">app.fonnte.com</a></li>';
        echo '<li>Cek tab <strong>Device</strong> — pastikan WhatsApp terhubung (status: connect)</li>';
        echo '<li>Jika token expired: buat token baru di <strong>Account → Token</strong></li>';
        echo '<li>Update token di <code>app/Helpers/wa_helper.php</code></li>';
        echo '</ol></div>';
    }

    public function send()
    {
        helper('wa');
        $no = $this->request->getGet('no') ?? '';
        if (!$no) {
            echo 'Nomor tidak diisi.';
            return;
        }

        $result = testKirimWA($no);

        echo '<style>body{font-family:monospace;padding:20px;} pre{background:#1e1e1e;color:#d4d4d4;padding:12px;border-radius:6px;}</style>';
        echo '<h2>Hasil Test WA</h2>';
        echo '<p>Nomor asli: <strong>' . esc($no) . '</strong></p>';
        echo '<p>Nomor format: <strong>' . $result['nomor'] . '</strong></p>';
        echo '<p>HTTP Code: <strong>' . $result['http_code'] . '</strong></p>';
        if ($result['curl_err']) {
            echo '<p style="color:red">cURL Error: ' . $result['curl_err'] . '</p>';
        }
        echo '<pre>' . json_encode($result['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . '</pre>';

        $ok = isset($result['response']['status']) && $result['response']['status'] === true;
        echo '<p style="font-size:1.2rem;font-weight:bold;color:' . ($ok ? 'green' : 'red') . '">';
        echo $ok ? '✅ WA berhasil dikirim!' : '❌ WA gagal dikirim.';
        echo '</p>';
        echo '<a href="/admin/wa-test">← Kembali</a>';
    }
}
