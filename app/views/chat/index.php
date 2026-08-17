<?php
$active = null;
foreach ($conversations as $c) {
    if ($c['id'] == $conversationId) {
        $active = $c;
        break;
    }
}
?>
<div class="dash-hero">
    <div>
        <h1>Messages</h1>
        <p>Chat with clients and workers about active tasks.</p>
    </div>
</div>

<div class="dash-chat dash-panel">
    <aside class="dash-chat-list">
        <div class="dash-chat-list-head">
            <h3><i class="bi bi-chat-dots"></i> Conversations</h3>
            <?php if (!empty($conversations)): ?><span class="dash-count"><?= count($conversations) ?></span><?php endif; ?>
        </div>
        <div class="dash-chat-list-body">
            <?php if (empty($conversations)): ?>
                <div class="dash-empty">
                    <i class="bi bi-chat-square-text"></i>
                    No conversations yet. Start one from a task page.
                </div>
            <?php else: ?>
                <?php foreach ($conversations as $c): ?>
                    <a class="dash-conv<?= $conversationId == $c['id'] ? ' active' : '' ?>" href="<?= url('chat?conversation_id=' . (int)$c['id']) ?>">
                        <span class="dash-avatar"><?= e(initials($c['other_name'])) ?></span>
                        <span class="dash-conv-body">
                            <strong><?= e($c['other_name']) ?></strong>
                            <small><i class="bi bi-list-task"></i> <?= e($c['task_title']) ?></small>
                        </span>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </aside>

    <section class="dash-chat-thread">
        <?php if ($active): ?>
            <div class="dash-chat-thread-head">
                <span class="dash-avatar"><?= e(initials($active['other_name'])) ?></span>
                <div>
                    <strong><?= e($active['other_name']) ?></strong>
                    <small><i class="bi bi-briefcase"></i> <?= e($active['task_title']) ?></small>
                </div>
            </div>

            <div class="dash-chat-messages" data-user="<?= e(auth()['id']) ?>" data-conversation="<?= e($conversationId) ?>">
                <?php foreach ($messages as $m): ?>
                    <div class="dash-bubble <?= $m['sender_id'] == auth()['id'] ? 'mine' : 'theirs' ?>">
                        <p><?= nl2br(e($m['body'])) ?></p>
                        <small><?= e(date('M j, g:i A', strtotime($m['created_at']))) ?><?= $m['read_at'] ? ' · ✓ read' : '' ?></small>
                    </div>
                <?php endforeach; ?>
            </div>

            <form class="dash-chat-composer" method="post" action="<?= url('chat/send') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="conversation_id" value="<?= e($conversationId) ?>">
                <input class="form-control" name="body" placeholder="Type your message…" required autocomplete="off">
                <button class="dash-btn dash-btn-primary" type="submit"><i class="bi bi-send"></i> Send</button>
            </form>
        <?php else: ?>
            <div class="dash-chat-empty">
                <i class="bi bi-chat-dots"></i>
                <h3>Select a conversation</h3>
                <p>Choose a conversation on the left to start messaging.</p>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
(function () {
    'use strict';
    var thread = document.querySelector('.dash-chat-messages');
    if (!thread) return;
    var conversationId = thread.getAttribute('data-conversation') || '';
    var userId = thread.getAttribute('data-user') || '';
    if (!conversationId) return;

    function esc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }
    function fmtTime(s) {
        if (!s) return '';
        var d = new Date(String(s).replace(' ', 'T'));
        if (isNaN(d.getTime())) return esc(s);
        return d.toLocaleString(undefined, { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' });
    }
    function nearBottom() {
        return thread.scrollHeight - thread.scrollTop - thread.clientHeight < 120;
    }
    function render(msgs) {
        var html = '';
        (msgs || []).forEach(function (m) {
            var mine = parseInt(m.sender_id, 10) === parseInt(userId, 10);
            var read = m.read_at ? ' &middot; &#10003; read' : '';
            html += '<div class="dash-bubble ' + (mine ? 'mine' : 'theirs') + '">'
                + '<p>' + esc(m.body).replace(/\n/g, '<br>') + '</p>'
                + '<small>' + fmtTime(m.created_at) + read + '</small>'
                + '</div>';
        });
        var stick = nearBottom();
        thread.innerHTML = html;
        if (stick) thread.scrollTop = thread.scrollHeight;
    }
    function poll() {
        fetch('<?= url('chat/poll') ?>?conversation_id=' + encodeURIComponent(conversationId), { credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (data) { if (data) render(data.messages || []); })
            .catch(function () {});
    }
    thread.scrollTop = thread.scrollHeight;
    setInterval(poll, 4000);
})();
</script>
