<?php

// =========================================================================
//  app/Helpers/wa_helper.php — VERSI FIXED + DEBUG
// =========================================================================

if (!function_exists('normalizePhone')) {
    /**
     * Normalisasi nomor HP ke format internasional Indonesia (628xxx)
     * Handles: 08xxx, 8xxx, +628xxx, 628xxx, 62-8xxx, 6208xxx, dll
     */
    function normalizePhone(string $hp): string
    {
        // 1. Hapus semua karakter non-digit
        $hp = preg_replace('/\D/', '', $hp);

        // 2. Sudah format 62xxx → langsung return
        if (str_starts_with($hp, '62')) {
            return $hp;
        }

        // 3. Leading zero → hapus, lalu tambah 62
        // Handles: 08xxx, 08xxxxxxxx
        $hp = ltrim($hp, '0');

        // 4. Tambah prefix 62
        return '62' . $hp;
    }
}

if (!function_exists('kirimWA')) {
    /**
     * Kirim pesan WhatsApp via Fonnte
     *
     * @param string $nomor  Nomor tujuan (format apapun, akan dinormalisasi)
     * @param string $pesan  Isi pesan
     * @return bool
     */
    function kirimWA(string $nomor, string $pesan): bool
    {
        $token = getenv('fonnte.token') ?: env('fonnte.token');

        // Normalisasi nomor
        $nomorAsli  = $nomor;
        $nomor      = normalizePhone($nomor);

        log_message('debug', '[WA] === KIRIM WA ===');
        log_message('debug', '[WA] Nomor asli  : ' . $nomorAsli);
        log_message('debug', '[WA] Nomor format: ' . $nomor);
        log_message('debug', '[WA] Panjang pesan: ' . strlen($pesan) . ' char');

        // Validasi minimal: nomor harus 10-15 digit dan dimulai 628
        if (!preg_match('/^628\d{7,12}$/', $nomor)) {
            log_message('error', '[WA] Nomor tidak valid setelah normalisasi: ' . $nomor);
            return false;
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => [
                'target'  => $nomor,
                'message' => $pesan,
            ],
            CURLOPT_HTTPHEADER => ['Authorization: ' . $token],
            CURLOPT_TIMEOUT    => 15,
            CURLOPT_SSL_VERIFYPEER => false, // ← jika ada masalah SSL di localhost
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        log_message('debug', '[WA] HTTP Code: ' . $httpCode);
        log_message('debug', '[WA] Response : ' . $response);

        if ($curlErr) {
            log_message('error', '[WA] cURL error ke ' . $nomor . ': ' . $curlErr);
            return false;
        }

        if ($httpCode !== 200) {
            log_message('error', '[WA] HTTP ' . $httpCode . ' dari Fonnte ke ' . $nomor);
            return false;
        }

        $result = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            log_message('error', '[WA] Response bukan JSON valid: ' . $response);
            return false;
        }

        // Fonnte: status true = berhasil antri
        if (!isset($result['status']) || $result['status'] !== true) {
            log_message('error', '[WA] Gagal kirim ke ' . $nomor . ' | Reason: ' . ($result['reason'] ?? 'unknown') . ' | Response: ' . $response);
            return false;
        }

        log_message('info', '[WA] ✅ Berhasil kirim ke ' . $nomor);
        return true;
    }
}

if (!function_exists('testKirimWA')) {
    /**
     * Test kirim WA — panggil dari controller untuk debug
     * Contoh: testKirimWA('08123456789');
     */
    function testKirimWA(string $nomor): array
    {
        $token  = getenv('fonnte.token') ?: env('fonnte.token');
        $nomor  = normalizePhone($nomor);
        $pesan  = '✅ Test pesan dari K-ZOR sistem. Jika menerima ini, WA berfungsi normal.';

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => 'https://api.fonnte.com/send',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => ['target' => $nomor, 'message' => $pesan],
            CURLOPT_HTTPHEADER     => ['Authorization: ' . $token],
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        return [
            'nomor'     => $nomor,
            'http_code' => $httpCode,
            'curl_err'  => $curlErr,
            'response'  => json_decode($response, true) ?? $response,
        ];
    }
}
