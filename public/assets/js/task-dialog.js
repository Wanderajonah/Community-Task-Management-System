(function ($) {
  'use strict';

  var currentTaskUrl = null;

  function ensureModal() {
    var $modal = $('#taskDialogModal');
    if ($modal.length) return $modal;
    var html = [
      '<div class="modal fade task-dialog-modal" id="taskDialogModal" tabindex="-1" aria-hidden="true">',
      '  <div class="modal-dialog modal-dialog-scrollable">',
      '    <div class="modal-content">',
      '      <div class="modal-header"><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>',
      '      <div class="modal-body"></div>',
      '    </div>',
      '  </div>',
      '</div>'
    ].join('\n');
    $('body').append(html);
    $modal = $('#taskDialogModal');
    $modal.on('hidden.bs.modal', function () {
      currentTaskUrl = null;
      $(this).find('.modal-body').empty();
    });
    return $modal;
  }

  function extractDialog(html) {
    return $('<div>').html(html).find('#taskDialog').first();
  }

  function showLoading($body) {
    $body.html('<div class="task-dialog-loading"><div class="spinner-border text-success mb-2"></div><br>Loading task&hellip;</div>');
  }

  function openDialog(url) {
    var $modal = ensureModal();
    var $body = $modal.find('.modal-body');
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
    showLoading($body);
    $.get(url)
      .done(function (html) {
        var $dlg = extractDialog(html);
        if (!$dlg.length) {
          $body.html('<div class="task-dialog-loading">Could not load this task.</div>');
          return;
        }
        currentTaskUrl = url;
        $body.html($dlg);
        try { history.replaceState(null, '', url); } catch (e) { /* same-origin only */ }
        wireForms($body);
      })
      .fail(function () {
        $body.html('<div class="task-dialog-loading">Could not load this task. Please try again.</div>');
      });
  }

  function showAlert(text, type) {
    var $modal = ensureModal();
    var $body = $modal.find('.modal-body');
    $body.find('.task-dialog-alert').remove();
    $body.prepend('<div class="alert alert-' + (type || 'success') + ' task-dialog-alert">' + text + '</div>');
    window.setTimeout(function () {
      $body.find('.task-dialog-alert').fadeOut(400, function () { $(this).remove(); });
    }, 3500);
  }

  function refreshDialog(btnText) {
    if (!currentTaskUrl) return;
    var $modal = ensureModal();
    var $body = $modal.find('.modal-body');
    var $label = $('<span>').text(btnText || 'Saved');
    showLoading($body);
    $.get(currentTaskUrl)
      .done(function (html) {
        var $dlg = extractDialog(html);
        if (!$dlg.length) return;
        $body.html($dlg);
        showAlert($label.html(), 'success');
        wireForms($body);
      })
      .fail(function () {
        showAlert('Saved, but could not refresh. Please reload the page.', 'danger');
      });
  }

  function wireForms($scope) {
    $scope.find('form').each(function () {
      var $f = $(this);
      $f.off('submit.tkDialog').on('submit.tkDialog', function (e) {
        var action = $f.attr('action') || '';
        // Chat forms must submit natively so the server's redirect
        // (with conversation_id) is followed by the browser.
        if (action.indexOf('chat') !== -1) return;
        e.preventDefault();
        var action = $f.attr('action') || '';
        var $btn = $f.find('button[type="submit"]').first();
        $btn.prop('disabled', true);
        $.ajax({
          url: action,
          method: 'POST',
          data: new FormData($f[0]),
          processData: false,
          contentType: false
        })
          .done(function () {
            refreshDialog($btn.text().trim());
          })
          .fail(function () {
            $btn.prop('disabled', false);
            showAlert('Something went wrong. Please try again.', 'danger');
          });
      });
    });
  }

  $(document).on('click.tkDialog', 'a[href*="tasks/show"]', function (e) {
    if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button !== 0) return;
    var url = this.pathname + this.search;
    if (!url || url.indexOf('tasks/show') === -1) return;
    e.preventDefault();
    openDialog(url);
  });
})(jQuery);
