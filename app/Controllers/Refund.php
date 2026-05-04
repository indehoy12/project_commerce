<?php

namespace App\Controllers;

use App\Models\OrderModel;

class Refund extends BaseController
{
    protected $orderModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
    }

    public function form(string $token)
    {
        $order = $this->orderModel
            ->where('refund_token', $token)
            ->where('refund_status', 'pending_refund')
            ->first();

        if (!$order) {
            return view('shop/refund_invalid', [
                'title'   => 'Link Tidak Valid',
                'message' => 'Link refund tidak ditemukan, sudah kadaluarsa, atau rekening sudah diisi.',
            ]);
        }

        // Kalau rekening sudah diisi sebelumnya, tampilkan halaman sudah diisi
        if (!empty($order['refund_nama'])) {
            return view('shop/refund_invalid', [
                'title'   => 'Rekening Sudah Diisi',
                'message' => 'Data rekening refund Anda sudah kami terima. Admin sedang memproses refund dalam 1–3 hari kerja.',
            ]);
        }

        return view('shop/refund_form', [
            'title' => 'Isi Rekening Refund',
            'order' => $order,
            'token' => $token,
        ]);
    }

    public function submit(string $token)
    {
        $order = $this->orderModel
            ->where('refund_token', $token)
            ->where('refund_status', 'pending_refund')
            ->first();

        if (!$order) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Link tidak valid atau rekening sudah diisi.',
            ]);
        }

        // Cegah double submit
        if (!empty($order['refund_nama'])) {
            return $this->response->setJSON([
                'success' => true, // tetap true supaya customer tidak bingung
                'message' => 'Rekening sudah diisi sebelumnya. Admin sedang memproses refund Anda.',
            ]);
        }

        $nama  = trim($this->request->getPost('refund_nama') ?? '');
        $noRek = trim($this->request->getPost('refund_no_rek') ?? '');
        $bank  = trim($this->request->getPost('refund_bank') ?? '');

        if (!$nama || !$noRek || !$bank) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Semua field rekening wajib diisi.',
            ]);
        }

        $this->orderModel->update($order['id'], [
            'refund_nama'             => $nama,
            'refund_no_rek'           => $noRek,
            'refund_bank'             => $bank,
            'refund_rek_submitted_at' => date('Y-m-d H:i:s'),
        ]);

        // Notif WA ke admin — FIXED: hardcode nomor admin, tidak bergantung .env
        try {
            helper('wa');
            $adminNo = '6281563223539'; // sama dengan yang di Shop.php & Admin.php
            $rp  = 'Rp ' . number_format((float)$order['refund_amount'], 0, ',', '.');
            $msg = "📬 *REKENING REFUND MASUK*\n\n"
                 . "Customer *{$order['nama']}* sudah mengisi rekening refund.\n"
                 . "Pesanan: *{$order['kode_order']}*\n"
                 . "Nominal: *{$rp}*\n\n"
                 . "🏦 Bank: {$bank}\n"
                 . "💳 No. Rek: {$noRek}\n"
                 . "👤 A/N: {$nama}\n\n"
                 . "Silakan proses refund di halaman admin 👇\n"
                 . base_url('admin/orders/' . $order['id']);

            $sent = kirimWA($adminNo, $msg);
            if (!$sent) {
                log_message('warning', '[Refund] Gagal kirim notif ke admin untuk order: ' . $order['kode_order']);
            }
        } catch (\Throwable $e) {
            log_message('error', '[Refund] WA admin error: ' . $e->getMessage());
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Rekening berhasil disimpan. Admin akan memproses refund dalam 1–3 hari kerja.',
        ]);
    }
}
