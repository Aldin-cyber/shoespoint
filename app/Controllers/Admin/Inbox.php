<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SupportConversationModel;
use App\Models\SupportMessageModel;

class Inbox extends BaseController
{
    public function index()
    {
        $conversations = db_connect()->table('support_conversations c')
            ->select('c.*, u.name AS customer_name, u.email, (SELECT body FROM support_messages m WHERE m.conversation_id = c.id ORDER BY m.id DESC LIMIT 1) AS last_message, (SELECT COUNT(*) FROM support_messages unread WHERE unread.conversation_id = c.id AND unread.sender_role = "customer" AND unread.read_at IS NULL) AS unread_count', false)
            ->join('users u', 'u.id = c.customer_id')
            ->orderBy('c.updated_at', 'DESC')
            ->get()->getResultArray();

        return view('admin/inbox', ['conversations' => $conversations]);
    }

    public function show(int $conversationId)
    {
        $conversation = db_connect()->table('support_conversations c')
            ->select('c.*, u.name AS customer_name, u.email')
            ->join('users u', 'u.id = c.customer_id')
            ->where('c.id', $conversationId)
            ->get()->getRowArray();
        if (!$conversation) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        db_connect()->table('support_messages')
            ->where('conversation_id', $conversationId)
            ->where('sender_role', 'customer')
            ->where('read_at', null)
            ->update(['read_at' => date('Y-m-d H:i:s')]);

        $messages = (new SupportMessageModel())
            ->where('conversation_id', $conversationId)
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('admin/inbox_thread', [
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    public function reply(int $conversationId)
    {
        $conversationModel = new SupportConversationModel();
        if (!$conversationModel->find($conversationId)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (!$this->validate(['body' => 'required|min_length[2]|max_length[5000]'])) {
            return redirect()->back()->withInput()->with('error', 'Balasan wajib diisi dan maksimal 5.000 karakter.');
        }

        $db = db_connect();
        $db->transBegin();
        $inserted = (new SupportMessageModel())->insert([
            'conversation_id' => $conversationId,
            'sender_id' => (int) session()->get('user_id'),
            'sender_role' => 'admin',
            'body' => trim((string) $this->request->getPost('body')),
        ]);
        $updated = $conversationModel->update($conversationId, ['status' => 'open']);
        if (!$inserted || !$updated || !$db->transStatus()) {
            $db->transRollback();
            throw new \RuntimeException('Balasan admin tidak dapat disimpan.');
        }
        $db->transCommit();

        return redirect()->to('/admin/inbox/' . $conversationId)->with('success', 'Balasan berhasil dikirim.');
    }

    public function updateStatus(int $conversationId)
    {
        $status = (string) $this->request->getPost('status');
        if (!in_array($status, ['open', 'closed'], true)) {
            return redirect()->back()->with('error', 'Status percakapan tidak valid.');
        }

        $model = new SupportConversationModel();
        if (!$model->find($conversationId)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (!$model->update($conversationId, ['status' => $status])) {
            throw new \RuntimeException('Status percakapan tidak dapat diperbarui.');
        }

        return redirect()->to('/admin/inbox/' . $conversationId)->with('success', 'Status percakapan diperbarui.');
    }
}
