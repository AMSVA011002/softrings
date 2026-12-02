/* Softrings Group — admin dashboard interactions. */
(function () {
  'use strict';

  /* Sidebar toggle (mobile) */
  var sidebar = document.getElementById('adminSidebar');
  var backdrop = document.getElementById('sidebarBackdrop');
  var toggle = document.getElementById('sidebarToggle');
  function closeSidebar() {
    if (sidebar) sidebar.classList.remove('open');
    if (backdrop) backdrop.classList.remove('show');
  }
  if (toggle && sidebar) {
    toggle.addEventListener('click', function () {
      sidebar.classList.toggle('open');
      if (backdrop) backdrop.classList.toggle('show', sidebar.classList.contains('open'));
    });
  }
  if (backdrop) backdrop.addEventListener('click', closeSidebar);

  /* Quill rich-text editors: [data-editor] textarea -> editor, synced back on submit */
  if (typeof Quill !== 'undefined') {
    document.querySelectorAll('[data-editor]').forEach(function (textarea) {
      var quill = new Quill(textarea, {
        theme: 'snow',
        placeholder: textarea.getAttribute('data-placeholder') || 'Write here…',
        modules: {
          toolbar: [
            [{ header: [2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ list: 'ordered' }, { list: 'bullet' }],
            ['link', 'blockquote'],
            ['clean']
          ]
        }
      });
      var form = textarea.closest('form');
      if (form) {
        form.addEventListener('submit', function () {
          textarea.value = quill.root.innerHTML;
        });
      }
    });
  }

  /* Confirm destructive actions */
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      var msg = el.getAttribute('data-confirm') || 'Are you sure?';
      if (!window.confirm(msg)) {
        ev.preventDefault();
      }
    });
  });

  /* Colour field <-> hex text sync */
  document.querySelectorAll('.color-field').forEach(function (field) {
    var color = field.querySelector('input[type="color"]');
    var text = field.querySelector('input[type="text"]');
    if (!color || !text) return;
    color.addEventListener('input', function () { text.value = color.value; });
    text.addEventListener('change', function () {
      if (/^#[0-9a-fA-F]{6}$/.test(text.value.trim())) color.value = text.value.trim();
    });
  });

  /* Theme preset apply */
  document.querySelectorAll('[data-preset]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var data = JSON.parse(btn.getAttribute('data-preset') || '{}');
      Object.keys(data).forEach(function (key) {
        var input = document.querySelector('[name="' + key + '"]');
        if (input) {
          input.value = data[key];
          input.dispatchEvent(new Event('input', { bubbles: true }));
          input.dispatchEvent(new Event('change', { bubbles: true }));
        }
      });
    });
  });

  /* Live theme preview (applies CSS vars to the admin page itself) */
  var themeForm = document.getElementById('theme-form');
  if (themeForm) {
    function applyPreview() {
      var root = document.documentElement.style;
      themeForm.querySelectorAll('[data-theme-var]').forEach(function (input) {
        var varName = input.getAttribute('data-theme-var');
        var value = input.value.trim();
        if (!value) return;
        if (varName === 'theme_radius') {
          root.setProperty('--radius', Math.max(0, Math.min(32, parseInt(value, 10) || 14)) + 'px');
        } else {
          root.setProperty('--' + varName.replace(/^theme_/, ''), value);
        }
      });
    }
    themeForm.addEventListener('input', applyPreview);
  }
})();
