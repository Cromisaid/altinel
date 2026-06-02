(() => {
  const qs = (selector, el = document) => el.querySelector(selector);
  const qsa = (selector, el = document) => [...el.querySelectorAll(selector)];

  const form = qs('#bookingForm');
  if (!form) return;

  const copy = window.APP_TEXT || {};
  const steps = qsa('fieldset[data-step]', form);
  const pills = qsa('.step-pill');
  const btnNext = qs('#btnNext');
  const btnBack = qs('#btnBack');
  const btnSubmit = qs('#btnSubmit');
  const summaryBox = qs('#summaryBox');
  const notice = qs('#notice');
  const state = { step: 1 };

  const text = (key, fallback = '') => copy[key] || fallback;

  const val = (name) => {
    const el = form.querySelector(`[name="${name}"]`);
    return el ? el.value.trim() : '';
  };

  const escapeHtml = (str) => {
    return (str || '').replace(/[&<>"']/g, (match) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;'
    }[match]));
  };

  const hideNotice = () => {
    notice.style.display = 'none';
    notice.textContent = '';
  };

  const showNotice = (message, type = 'error') => {
    notice.className = `notice ${type}`;
    notice.textContent = message;
    notice.style.display = 'block';
    notice.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  const buildSummary = () => {
    const summary = {
      date: val('date') || '-',
      time: val('time') || '-',
      participants: val('participants') || '-',
      name: `${val('first_name')} ${val('last_name')}`.trim() || '-',
      booking_type: val('booking_type') || '-',
      end_time: val('end_time') || '-',
      email: val('email') || '-',
      phone: val('phone') || '-',
      notes: val('notes') || ''
    };

    summaryBox.innerHTML = `
      <div class="notice">
        <strong>${escapeHtml(text('review', 'Summary'))}</strong><br><br>
        <div><span class="summary-label">${escapeHtml(text('date', 'Date'))}:</span> ${escapeHtml(summary.date)}</div>
        <div><span class="summary-label">Tipologia:</span> ${escapeHtml(summary.booking_type)}</div>
        <div><span class="summary-label">${escapeHtml(text('time', 'Time'))}:</span> ${escapeHtml(summary.time)}</div>
        <div><span class="summary-label">Orario fine:</span> ${escapeHtml(summary.end_time)}</div>
        <div><span class="summary-label">${escapeHtml(text('participants', 'Participants'))}:</span> ${escapeHtml(summary.participants)}</div>
        <br>
        <div><span class="summary-label">${escapeHtml(text('name', 'Name'))}:</span> ${escapeHtml(summary.name)}</div>
        <div><span class="summary-label">${escapeHtml(text('email', 'Email'))}:</span> ${escapeHtml(summary.email)}</div>
        <div><span class="summary-label">${escapeHtml(text('phone', 'Phone'))}:</span> ${escapeHtml(summary.phone)}</div>
        ${summary.notes ? `<br><div><span class="summary-label">${escapeHtml(text('notes', 'Notes'))}:</span> ${escapeHtml(summary.notes)}</div>` : ''}
      </div>
    `;
  };

  const ensureDateSelected = () => {
    if (!val('date')) {
      showNotice(text('selectDate', 'Select a date to continue.'));
      return false;
    }
    return true;
  };

  const validateEmailFormat = (email) => {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  };

  const validateStep = (step) => {
    if (step === 1) return ensureDateSelected();

    if (step === 2) {
      if (!val('time')) {
        showNotice(text('selectTime', 'Select a valid time.'));
        return false;
      }
      if (!val('booking_type')) {
  showNotice('Seleziona la tipologia di prenotazione');
  return false;
}

if (!val('end_time')) {
  showNotice('Inserisci un orario di fine evento');
  return false;
}
      if (!val('participants')) {
        showNotice(text('selectParticipants', 'Select the number of participants.'));
        return false;
      }
      return true;
    }

    if (step === 3) {
      if (!val('first_name')) {
        showNotice(text('firstName', 'First name is required.'));
        return false;
      }
      if (!val('last_name')) {
        showNotice(text('lastName', 'Last name is required.'));
        return false;
      }
      if (!val('email') || !validateEmailFormat(val('email'))) {
        showNotice(text('emailError', 'Enter a valid email address.'));
        return false;
      }
      if (!val('phone')) {
        showNotice(text('phoneError', 'Phone number is required.'));
        return false;
      }
      return true;
    }

    return true;
  };

  const setStep = (step) => {
    state.step = step;

    steps.forEach((fieldset) => {
      fieldset.classList.toggle('active', Number(fieldset.dataset.step) === step);
    });

    pills.forEach((pill) => {
      pill.classList.toggle('active', Number(pill.dataset.step) === step);
    });

    btnBack.style.display = step === 1 ? 'none' : 'inline-flex';
    btnNext.style.display = step === 4 ? 'none' : 'inline-flex';
    btnSubmit.style.display = step === 4 ? 'inline-flex' : 'none';

    if (step === 4) {
      buildSummary();
    }
  };

  btnNext?.addEventListener('click', () => {
    if (!validateStep(state.step)) return;
    hideNotice();
    setStep(Math.min(4, state.step + 1));
  });

  btnBack?.addEventListener('click', () => {
    hideNotice();
    setStep(Math.max(1, state.step - 1));
  });

  qsa('[data-date]').forEach((dayEl) => {
    dayEl.addEventListener('click', () => {
      if (dayEl.classList.contains('blocked') || dayEl.classList.contains('past') || dayEl.classList.contains('empty')) return;

      qsa('[data-date]').forEach((item) => item.classList.remove('selected'));
      dayEl.classList.add('selected');

      const dateInput = qs('input[name="date"]', form);
      if (dateInput) dateInput.value = dayEl.dataset.date || '';

      hideNotice();
    });
  });

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (!validateStep(4)) return;

    btnSubmit.disabled = true;
    btnSubmit.textContent = text('sending', 'Sending...');

    try {
      const response = await fetch(form.getAttribute('action') || 'submit.php', {
        method: 'POST',
        body: new FormData(form)
      });

      const data = await response.json();
      if (!response.ok || !data.ok) {
        throw new Error(data.message || text('submitError', 'Submission failed.'));
      }

      showNotice(text('success', 'Request sent successfully.'), 'success');
      form.reset();
      qsa('[data-date]').forEach((item) => item.classList.remove('selected'));
      summaryBox.innerHTML = '';
      setStep(1);
    } catch (error) {
      showNotice(error.message || text('submitError', 'Submission failed.'));
    } finally {
      btnSubmit.disabled = false;
      btnSubmit.textContent = text('send', 'Send request');
    }
  });

  setStep(1);
})();
