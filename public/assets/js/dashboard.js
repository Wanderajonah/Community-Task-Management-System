$(function () {
  const sidebar = document.getElementById('dashSidebar');
  const backdrop = document.querySelector('[data-sidebar-backdrop]');

  function openSidebar() { sidebar && sidebar.classList.add('open'); backdrop && backdrop.classList.add('show'); }
  function closeSidebar() { sidebar && sidebar.classList.remove('open'); backdrop && backdrop.classList.remove('show'); }

  document.querySelectorAll('[data-sidebar-toggle]').forEach(b => b.addEventListener('click', openSidebar));
  document.querySelectorAll('[data-sidebar-close]').forEach(b => b.addEventListener('click', closeSidebar));
  backdrop && backdrop.addEventListener('click', closeSidebar);

  const chatThread = document.querySelector('.dash-chat-messages');
  if (chatThread) {
    chatThread.scrollTop = chatThread.scrollHeight;
  }
});
