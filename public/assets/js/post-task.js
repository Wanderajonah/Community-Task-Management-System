(function ($) {
  'use strict';

  var $modal = null;
  var $body = null;

  function ensureModal() {
    if ($modal) return;
    var html = [
      '<div class="modal fade task-dialog-modal" id="postTaskModal" tabindex="-1" aria-hidden="true">',
      '  <div class="modal-dialog modal-dialog-scrollable">',
      '    <div class="modal-content">',
      '      <div class="modal-header"><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>',
      '      <div class="modal-body"></div>',
      '    </div>',
      '  </div>',
      '</div>'
    ].join('\n');
    $('body').append(html);
    $modal = $('#postTaskModal');
    $body = $modal.find('.modal-body');
    $modal.on('hidden.bs.modal', function () {
      $body.empty();
    });
    $modal.on('shown.bs.modal', function () {
      $(this).find('[data-other-select]').each(function () {
        if ($(this).val() === '__other') syncOtherInput($(this));
      });
      $(this).find('[data-pay-type]').each(function () {
        syncPayType($(this));
      });
    });
  }

  function showLoading() {
    $body.html('<div class="task-dialog-loading"><div class="spinner-border text-success mb-2"></div><br>Loading&hellip;</div>');
  }

  function showAlert(text, type) {
    $body.find('.task-dialog-alert').remove();
    $body.prepend('<div class="alert alert-' + (type || 'success') + ' task-dialog-alert">' + text + '</div>');
    window.setTimeout(function () {
      $body.find('.task-dialog-alert').fadeOut(400, function () { $(this).remove(); });
    }, 5000);
  }

  function openPostDialog(url) {
    ensureModal();
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
    showLoading();
    $.get(url)
      .done(function (html) {
        var $dlg = $('<div>').html(html).find('#taskDialog').first();
        if (!$dlg.length) {
          $body.html('<div class="task-dialog-loading">Could not load the posting form.</div>');
          return;
        }
        $body.html($dlg);
        wireForm($body.find('form'));
      })
      .fail(function () {
        $body.html('<div class="task-dialog-loading">Could not load the posting form. Please try again.</div>');
      });
  }

  function syncOtherInput($select) {
    var $input = $($select.attr('data-other-input'));
    if (!$input.length) return;
    if ($select.val() === '__other') {
      $input.show().prop('required', true).trigger('focus');
    } else {
      $input.hide().prop('required', false).val('');
    }
  }

  function syncPayType($sel) {
    var volunteer = $sel.val() === 'volunteer';
    $('[data-pay-fields]').each(function () {
      $(this).toggle(!volunteer);
    });
  }

  $(document).on('change.tkPost', '[data-other-select]', function () {
    syncOtherInput($(this));
  });

  $(document).on('change.tkPost', '[data-pay-type]', function () {
    syncPayType($(this));
  });

  function wireForm($f) {
    $f.off('submit.tkPost').on('submit.tkPost', function (e) {
      e.preventDefault();
      var $btn = $f.find('button[type="submit"]').first();
      $btn.prop('disabled', true);
      $.ajax({
        url: $f.attr('action'),
        method: 'POST',
        headers: { Accept: 'application/json' },
        data: new FormData($f[0]),
        processData: false,
        contentType: false
      })
        .done(function () {
          var instance = bootstrap.Modal.getInstance($modal[0]);
          if (instance) instance.hide();
          window.location.reload();
        })
        .fail(function (xhr) {
          $btn.prop('disabled', false);
          var msg = 'Something went wrong. Please try again.';
          if (xhr.responseJSON && xhr.responseJSON.error) msg = xhr.responseJSON.error;
          showAlert(msg, 'danger');
        });
    });
  }

  $(document).on('click.tkPost', '[data-post-task]', function (e) {
    e.preventDefault();
    openPostDialog($(this).attr('data-post-url'));
  });
})(jQuery);
