<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatMessageModel extends Model
{
    protected $table      = 'chat_messages';
    protected $primaryKey = 'id';
    protected $allowedFields = ['chat_id', 'sender', 'pesan', 'media', 'media_type'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    public function getMessages(int $chatId): array
    {
        return $this->where('chat_id', $chatId)
                    ->orderBy('id', 'ASC')
                    ->findAll();
    }
}
