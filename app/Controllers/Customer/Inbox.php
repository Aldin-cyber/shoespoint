<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\SupportConversationModel;
use App\Models\SupportMessageModel;

class Inbox extends BaseController
{
    public function index()
    {
        $conversations = db_connect()->table('support_conversations c')
            ->select('c.*, (SELECT body FROM support_messages m WHERE m.conversation_id = c.id ORDER BY m.id DESC LIMIT 1) AS last_message', false)
            ->where('c.customer_id', session()->get('user_id'))
            ->orderBy('c.updated_at', 'DESC')
            ->get()->getResultArray();

        return view('customer/inbox', ['conversations' => $conversations]);
    }

    public function create()
    {
        $rules = [
            'subject' => 'required|min_length[3]|max_length[160]',
            'body' => 'required|min_length[5]|max_length[5000]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $db->transBegin();

        $conversationId = (new SupportConversationModel())->insert([
            'customer_id' => (int) session()->get('user_id'),
            'subject' => trim((string) $this->request->getPost('subject')),
            'status' => 'open',
        ]);
        if (!$conversationId) {
            $db->transRollback();
            throw new \RuntimeException('Percakapan tidak dapat dibuat.');
        }

        $messageCreated = (new SupportMessageModel())->insert([
            'conversation_id' => (int) $conversationId,
            'sender_id' => (int) session()->get('user_id'),
            'sender_role' => 'customer',
            'body' => trim((string) $this->request->getPost('body')),
        ]);
        if (!$messageCreated || !$db->transStatus()) {
            $db->transRollback();
            throw new \RuntimeException('Pesan tidak dapat disimpan.');
        }
        $db->transCommit();

        return redirect()->to('/customer/inbox/' . $conversationId)
            ->with('success', 'Pesan berhasil dikirim ke tim toko.');
    }

    public function show(int $conversationId)
    {
        $conversation = (new SupportConversationModel())
            ->where(['id' => $conversationId, 'customer_id' => session()->get('user_id')])
            ->first();
        if (!$conversation) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        db_connect()->table('support_messages')
            ->where('conversation_id', $conversationId)
            ->where('sender_role', 'admin')
            ->where('read_at', null)
            ->update(['read_at' => date('Y-m-d H:i:s')]);

        $messages = (new SupportMessageModel())
            ->where('conversation_id', $conversationId)
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('customer/inbox_thread', [
            'conversation' => $conversation,
            'messages' => $messages,
        ]);
    }

    public function reply(int $conversationId)
    {
        $conversation = (new SupportConversationModel())
            ->where(['id' => $conversationId, 'customer_id' => session()->get('user_id')])
            ->first();
        if (!$conversation) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if ($conversation['status'] !== 'open') {
            return redirect()->back()->with('error', 'Percakapan ini sudah ditutup.');
        }
        if (!$this->validate(['body' => 'required|min_length[2]|max_length[5000]'])) {
            return redirect()->back()->withInput()->with('error', 'Pesan wajib diisi dan maksimal 5.000 karakter.');
        }

        $db = db_connect();
        $db->transBegin();
        $inserted = (new SupportMessageModel())->insert([
            'conversation_id' => $conversationId,
            'sender_id' => (int) session()->get('user_id'),
            'sender_role' => 'customer',
            'body' => trim((string) $this->request->getPost('body')),
        ]);
        $updated = (new SupportConversationModel())->update($conversationId, ['status' => 'open']);
        if (!$inserted || !$updated || !$db->transStatus()) {
            $db->transRollback();
            throw new \RuntimeException('Balasan tidak dapat disimpan.');
        }
        $db->transCommit();

        return redirect()->to('/customer/inbox/' . $conversationId)->with('success', 'Balasan berhasil dikirim.');
    }
}
