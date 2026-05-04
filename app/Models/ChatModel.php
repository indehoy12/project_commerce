<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatModel extends Model
{
    protected $table      = 'chats';
    protected $primaryKey = 'id';
    protected $allowedFields = ['customer_id', 'order_id', 'last_message_at', 'is_read_admin', 'is_read_customer'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    // Ambil atau buat sesi chat untuk customer (opsional: terkait order)
    public function getOrCreate(int $customerId, ?int $orderId = null): array
    {
        $builder = $this->where('customer_id', $customerId);
        if ($orderId) {
            $builder->where('order_id', $orderId);
        } else {
            $builder->where('order_id IS NULL', null, false);
        }
        $chat = $builder->first();

        if (!$chat) {
            $id = $this->insert([
                'customer_id'      => $customerId,
                'order_id'         => $orderId,
                'last_message_at'  => date('Y-m-d H:i:s'),
                'is_read_admin'    => 0,
                'is_read_customer' => 1,
            ]);
            $chat = $this->find($id);
        }

        return (array) $chat;
    }

    // List semua chat untuk admin (dengan info customer & pesan terakhir)
    public function getListForAdmin(): array
    {
        return $this->db->query("
            SELECT 
                c.id,
                c.customer_id,
                c.order_id,
                c.last_message_at,
                c.is_read_admin,
                cu.nama AS customer_nama,
                cu.email AS customer_email,
                (SELECT pesan FROM chat_messages cm WHERE cm.chat_id = c.id ORDER BY cm.id DESC LIMIT 1) AS last_pesan,
                (SELECT sender FROM chat_messages cm WHERE cm.chat_id = c.id ORDER BY cm.id DESC LIMIT 1) AS last_sender
            FROM chats c
            JOIN customers cu ON cu.id = c.customer_id
            ORDER BY c.last_message_at DESC
        ")->getResultArray();
    }

    // List chat milik customer (bisa banyak: per order + umum)
    public function getListForCustomer(int $customerId): array
    {
        return $this->db->query("
            SELECT 
                c.id,
                c.order_id,
                c.last_message_at,
                c.is_read_customer,
                (SELECT pesan FROM chat_messages cm WHERE cm.chat_id = c.id ORDER BY cm.id DESC LIMIT 1) AS last_pesan,
                (SELECT sender FROM chat_messages cm WHERE cm.chat_id = c.id ORDER BY cm.id DESC LIMIT 1) AS last_sender
            FROM chats c
            WHERE c.customer_id = ?
            ORDER BY c.last_message_at DESC
        ", [$customerId])->getResultArray();
    }

    // Jumlah chat belum dibaca admin (untuk badge notif)
    public function countUnreadAdmin(): int
    {
        return $this->where('is_read_admin', 0)->countAllResults();
    }

    // Jumlah chat belum dibaca customer
    public function countUnreadCustomer(int $customerId): int
    {
        return $this->where('customer_id', $customerId)
                    ->where('is_read_customer', 0)
                    ->countAllResults();
    }

    // Tandai sudah dibaca
    public function markReadAdmin(int $chatId): void
    {
        $this->update($chatId, ['is_read_admin' => 1]);
    }

    public function markReadCustomer(int $chatId): void
    {
        $this->update($chatId, ['is_read_customer' => 1]);
    }

    // Update last_message_at dan status unread
    public function updateLastMessage(int $chatId, string $sender): void
    {
        $data = ['last_message_at' => date('Y-m-d H:i:s')];
        if ($sender === 'customer') {
            $data['is_read_admin'] = 0;    // admin belum baca
            $data['is_read_customer'] = 1;
        } else {
            $data['is_read_customer'] = 0; // customer belum baca
            $data['is_read_admin'] = 1;
        }
        $this->update($chatId, $data);
    }
}
