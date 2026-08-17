<?php
declare(strict_types=1);

final class ChatController extends Controller
{
    public function index(): void
    {
        $message = new Message();
        $conversationId = (int)Request::input('conversation_id');
        $layout = auth()['role'] === 'admin' ? 'admin' : 'dashboard';
        $this->view('chat/index', [
            'title' => 'Chat',
            'conversations' => $message->conversations(auth()['id']),
            'conversationId' => $conversationId,
            'messages' => $conversationId ? $message->messages($conversationId) : [],
        ], $layout);
    }

    public function send(): void
    {
        (new Message())->send((int)Request::input('conversation_id'), auth()['id'], (string)Request::input('body'));
        redirect('chat?conversation_id=' . (int)Request::input('conversation_id'));
    }

    public function poll(): void
    {
        $conversationId = (int)Request::input('conversation_id');
        $messages = $conversationId ? (new Message())->messages($conversationId) : [];
        $this->json(['messages' => $messages]);
    }

    public function start(): void
    {
        $task = (new Task())->find((int)Request::input('task_id'));
        $workerId = (int)Request::input('worker_id');
        $conversationId = (new Message())->ensure((int)$task['id'], (int)$task['client_id'], $workerId);
        redirect('chat?conversation_id=' . $conversationId);
    }
}
