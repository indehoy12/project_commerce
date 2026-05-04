<?php

namespace App\Controllers;

use App\Models\ChatModel;
use App\Models\ChatMessageModel;
use App\Models\OrderModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class Chat extends BaseController
{
    protected ChatModel        $chatModel;
    protected ChatMessageModel $msgModel;

    public function __construct()
    {
        $this->chatModel = new ChatModel();
        $this->msgModel  = new ChatMessageModel();
    }

    private function customerId(): int
    {
        $id = session()->get('customer_id');
        if (!$id) {
            return 0;
        }
        return (int) $id;
    }

    public function index(?int $orderId = null): string|RedirectResponse
    {
        $customerId = $this->customerId();
        if (!$customerId) {
            return redirect()->to('/login');
        }

        if ($orderId) {
            $order = (new OrderModel())->find($orderId);
            if (!$order || $order['customer_id'] != $customerId) {
                return redirect()->to('/shop');
            }
        }

        $chat     = $this->chatModel->getOrCreate($customerId, $orderId);
        $messages = $this->msgModel->getMessages($chat['id']);
        $this->chatModel->markReadCustomer($chat['id']);

        $totalUnread = $this->chatModel->countUnreadCustomer($customerId);

        return view('chat/index', [
            'title'       => 'Chat dengan Toko',
            'chat'        => $chat,
            'messages'    => $messages,
            'orderId'     => $orderId,
            'totalUnread' => $totalUnread,
        ]);
    }

    public function send(): ResponseInterface
    {
        $customerId = $this->customerId();
        if (!$customerId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized']);
        }

        $chatId = (int) $this->request->getPost('chat_id');
        $pesan  = trim($this->request->getPost('pesan') ?? '');

        $chat = $this->chatModel->find($chatId);
        if (!$chat || $chat['customer_id'] != $customerId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Chat tidak valid']);
        }

        $mediaName = null;
        $mediaType = null;

        $file = $this->request->getFile('media');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $result = $this->handleMediaUpload($file);
            if (!$result['success']) {
                return $this->response->setJSON(['success' => false, 'message' => $result['message']]);
            }
            $mediaName = $result['filename'];
            $mediaType = $result['type'];
        }

        if (!$pesan && !$mediaName) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pesan kosong']);
        }

        $id = $this->msgModel->insert([
            'chat_id'    => $chatId,
            'sender'     => 'customer',
            'pesan'      => $pesan,
            'media'      => $mediaName,
            'media_type' => $mediaType,
        ]);

        $this->chatModel->updateLastMessage($chatId, 'customer');

        $msg = $this->msgModel->find($id);
        return $this->response->setJSON(['success' => true, 'message' => $msg]);
    }

    /**
     * @param UploadedFile $file
     * @return array{success: bool, filename?: string, type?: string, message?: string}
     */
    private function handleMediaUpload(UploadedFile $file): array
    {
        $allowedImg = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $allowedVid = ['mp4', 'mov', 'webm'];
        $ext        = strtolower($file->getExtension());
        $maxImgSize = 5 * 1024 * 1024;
        $maxVidSize = 30 * 1024 * 1024;

        if (in_array($ext, $allowedImg)) {
            $type = 'image';
            $max  = $maxImgSize;
        } elseif (in_array($ext, $allowedVid)) {
            $type = 'video';
            $max  = $maxVidSize;
        } else {
            return ['success' => false, 'message' => 'Format file tidak didukung.'];
        }

        if ($file->getSize() > $max) {
            $label = $type === 'image' ? '5MB' : '30MB';
            return ['success' => false, 'message' => "Ukuran file melebihi $label."];
        }

        $uploadPath = FCPATH . 'uploads/chat/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        $newName = uniqid('chat_', true) . '.' . $ext;
        $file->move($uploadPath, $newName);

        return ['success' => true, 'filename' => $newName, 'type' => $type];
    }

    public function poll(int $chatId): ResponseInterface
    {
        $customerId = $this->customerId();
        if (!$customerId) {
            return $this->response->setJSON([]);
        }

        $chat = $this->chatModel->find($chatId);
        if (!$chat || $chat['customer_id'] != $customerId) {
            return $this->response->setJSON([]);
        }

        $lastId   = (int) $this->request->getGet('last_id');
        $messages = $this->msgModel
                        ->where('chat_id', $chatId)
                        ->where('id >', $lastId)
                        ->orderBy('id', 'ASC')
                        ->findAll();

        $this->chatModel->markReadCustomer($chatId);

        return $this->response->setJSON($messages);
    }

    public function unreadCount(): ResponseInterface
    {
        $customerId = $this->customerId();
        if (!$customerId) {
            return $this->response->setJSON(['count' => 0]);
        }
        return $this->response->setJSON([
            'count' => $this->chatModel->countUnreadCustomer($customerId),
        ]);
    }
}
