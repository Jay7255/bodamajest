/* Booking and contact forms: instead of sending to a server (GitHub Pages has none),
   they check the answers, write them out as a WhatsApp message and open WhatsApp. */
(function () {
  'use strict';
  var d = document;
  var params = new URLSearchParams(location.search);

  function fieldError(field, msg) {
    var box = field.closest('.field') || field.parentNode;
    var id = field.name + '-error';
    var old = d.getElementById(id);
    if (old) old.remove();
    var group = field.type === 'radio' ? box.querySelectorAll('input[name="' + field.name + '"]') : [field];
    Array.prototype.forEach.call(group, function (f) {
      if (msg) { f.setAttribute('aria-invalid', 'true'); f.setAttribute('aria-describedby', id); }
      else { f.removeAttribute('aria-invalid'); if (f.getAttribute('aria-describedby') === id) f.removeAttribute('aria-describedby'); }
    });
    if (msg) {
      var p = d.createElement('p');
      p.className = 'field-error';
      p.id = id;
      p.textContent = msg;
      box.appendChild(p);
    }
  }

  function message(field) {
    var label = field.getAttribute('data-label') || 'This field';
    if (field.validity.valueMissing) {
      return field.tagName === 'SELECT' || field.type === 'radio' ? 'Please choose an option.' : 'Please fill in your ' + label.toLowerCase() + '.';
    }
    if (field.validity.tooShort) return 'Please write a little more.';
    if (field.validity.rangeUnderflow) return 'Please choose today or a later date.';
    if (field.validity.rangeOverflow) return 'Please choose an earlier date.';
    if (field.validity.badInput) return 'Please enter a valid date.';
    return '';
  }

  function localDate(value) {
    var p = value.split('-');
    return new Date(+p[0], +p[1] - 1, +p[2]);
  }

  d.querySelectorAll('[data-wa-form]').forEach(function (form) {
    var card = form.parentNode;
    var done = card.querySelector('[data-wa-done]');
    var link = card.querySelector('[data-wa-link]');
    var errorBox = form.querySelector('[data-wa-error]');
    var number = form.getAttribute('data-whatsapp');
    var business = form.getAttribute('data-business') || '';
    var closed = (form.getAttribute('data-closed') || '').split(',').filter(Boolean).map(Number);

    // Latest bookable date
    var dateInput = form.querySelector('input[type="date"]');
    if (dateInput && dateInput.getAttribute('data-max-days')) {
      var max = new Date();
      max.setDate(max.getDate() + parseInt(dateInput.getAttribute('data-max-days'), 10));
      dateInput.max = max.getFullYear() + '-' + String(max.getMonth() + 1).padStart(2, '0') + '-' + String(max.getDate()).padStart(2, '0');
      // the page may have been built days ago: today's date is set here
      var now = new Date();
      dateInput.min = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
    }

    // Pre-fill from links such as book/?service=furniture&work=Steel%20Bunk%20Beds
    var svc = form.querySelector('select[name="service"]');
    if (svc && params.get('service')) svc.value = params.get('service');
    var msgBox = form.querySelector('textarea[name="message"]');
    if (msgBox && params.get('work')) {
      msgBox.value = 'I saw "' + params.get('work').slice(0, 150) + '" on your website and would like something similar.';
    }

    form.addEventListener('input', function (e) { if (e.target.name) fieldError(e.target, ''); });
    form.addEventListener('change', function (e) { if (e.target.name) fieldError(e.target, ''); });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var firstBad = null;
      var seen = {};
      Array.prototype.forEach.call(form.elements, function (f) {
        if (!f.name || seen[f.name] || f.type === 'submit') return;
        seen[f.name] = true;
        var msg = message(f);
        if (!msg && f.type === 'date' && f.value && closed.indexOf(localDate(f.value).getDay()) !== -1) {
          msg = 'We don\'t work on that day of the week. Please choose another date.';
        }
        if (!msg && f.type !== 'radio' && f.tagName !== 'SELECT') {
          var text = f.value.trim();
          if (f.required && text === '') msg = 'Please fill in your ' + (f.getAttribute('data-label') || 'answer').toLowerCase() + '.';
          else if (text !== '' && f.minLength > 0 && text.length < f.minLength) msg = 'Please write a little more.';
        }
        fieldError(f, msg);
        if (msg && !firstBad) firstBad = f;
      });
      if (firstBad) {
        errorBox.textContent = 'Please check the highlighted fields.';
        errorBox.hidden = false;
        firstBad.focus();
        return;
      }
      errorBox.hidden = true;

      // Write the answers out as a WhatsApp message
      var lines = [form.getAttribute('data-wa-form') === 'booking'
        ? 'Hello ' + business + ', I would like to make a booking.'
        : 'Hello ' + business + ','];
      lines.push('');
      seen = {};
      Array.prototype.forEach.call(form.elements, function (f) {
        if (!f.name || seen[f.name] || f.type === 'submit') return;
        var value = '';
        if (f.type === 'radio') {
          var checked = form.querySelector('input[name="' + f.name + '"]:checked');
          value = checked ? checked.value : '';
        } else if (f.tagName === 'SELECT') {
          value = f.value ? f.options[f.selectedIndex].text : '';
        } else if (f.type === 'date' && f.value) {
          value = localDate(f.value).toLocaleDateString('en-GB', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        } else {
          value = f.value.trim();
        }
        seen[f.name] = true;
        if (!value) return;
        if (f.tagName === 'TEXTAREA') {
          lines.push('', value);
        } else {
          lines.push('*' + f.getAttribute('data-label') + ':* ' + value);
        }
      });
      lines.push('', '(Sent from the website)');

      var url = 'https://wa.me/' + number + '?text=' + encodeURIComponent(lines.join('\n'));
      link.href = url;
      window.open(url, '_blank', 'noopener');
      form.hidden = true;
      done.hidden = false;
      done.focus();
    });

    var again = card.querySelector('[data-wa-again]');
    if (again) {
      again.addEventListener('click', function () {
        done.hidden = true;
        form.hidden = false;
        var first = form.querySelector('input, select, textarea');
        if (first) first.focus();
      });
    }
  });
})();
