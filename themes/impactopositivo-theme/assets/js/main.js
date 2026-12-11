(function () {
  'use strict';

  let lastFocusedEl = null;

  /* =========================================================================
     1. Mega-menú accesible por teclado
     ========================================================================= */
  const megaTriggers = document.querySelectorAll('.ip-nav-trigger[aria-expanded]');
  megaTriggers.forEach((btn) => {
    const parentLi = btn.closest('.ip-has-mega');
    if (!parentLi) return;

    btn.addEventListener('click', () => {
      const open = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!open));
      parentLi.classList.toggle('is-open', !open);
    });

    parentLi.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        btn.setAttribute('aria-expanded', 'false');
        parentLi.classList.remove('is-open');
        btn.focus();
      }
    });
  });

  document.addEventListener('click', (e) => {
    megaTriggers.forEach((btn) => {
      const parentLi = btn.closest('.ip-has-mega');
      if (parentLi && !parentLi.contains(e.target)) {
        btn.setAttribute('aria-expanded', 'false');
        parentLi.classList.remove('is-open');
      }
    });
  });

  /* =========================================================================
     2. Menú móvil accesible (drawer + acordeón + Escape)
     ========================================================================= */
  const mobileToggle = document.getElementById('ip-mobile-menu-toggle');
  const mobileDrawer = document.getElementById('ip-mobile-drawer');
  const mobileClose = document.getElementById('ip-mobile-menu-close');

  function openMobileDrawer() {
    if (!mobileDrawer) return;
    lastFocusedEl = document.activeElement;
    mobileDrawer.classList.add('is-open');
    mobileDrawer.setAttribute('aria-hidden', 'false');
    if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'true');
    if (mobileClose) mobileClose.focus();
  }

  function closeMobileDrawer() {
    if (!mobileDrawer) return;
    mobileDrawer.classList.remove('is-open');
    mobileDrawer.setAttribute('aria-hidden', 'true');
    if (mobileToggle) mobileToggle.setAttribute('aria-expanded', 'false');
    if (lastFocusedEl) lastFocusedEl.focus();
  }

  if (mobileToggle) mobileToggle.addEventListener('click', openMobileDrawer);
  if (mobileClose) mobileClose.addEventListener('click', closeMobileDrawer);
  if (mobileDrawer) {
    mobileDrawer.addEventListener('click', (e) => {
      if (e.target === mobileDrawer) closeMobileDrawer();
    });
    mobileDrawer.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeMobileDrawer();
    });
  }

  document.querySelectorAll('.ip-mobile-accordion-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('aria-controls');
      const sub = targetId ? document.getElementById(targetId) : null;
      if (!sub) return;
      const expanded = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!expanded));
      sub.classList.toggle('is-open', !expanded);
    });
  });

  /* =========================================================================
     3. Modal de Donación accesible (focus trap, Escape, destino flexible, CSRF)
     ========================================================================= */
  const backdrop = document.getElementById('ip-donate-modal');
  const modalForm = document.getElementById('ip-donation-form');
  const modalCloseBtn = document.getElementById('ip-donate-close');
  const modalTitle = document.getElementById('ip-modal-title');
  const destTypeSelect = document.getElementById('ip-dest-type');
  const destLabelInput = document.getElementById('ip-dest-label');
  const destIdInput = document.getElementById('ip-dest-id');
  const customAmountInput = document.getElementById('ip-custom-amount');
  const freqInput = document.getElementById('ip-freq-val');
  const feedbackEl = document.getElementById('ip-donation-feedback');
  const submitBtn = document.getElementById('ip-submit-donation');
  let selectedAmount = 30;

  function getFocusable(container) {
    return Array.from(
      container.querySelectorAll(
        'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
      )
    );
  }

  function highlightAmounts(val) {
    document.querySelectorAll('.ip-amt-btn').forEach((btn) => {
      const active = Number(btn.dataset.amount) === Number(val);
      btn.classList.toggle('ip-btn--gold', active);
      btn.classList.toggle('ip-btn--outline', !active);
      btn.setAttribute('aria-pressed', String(active));
    });
  }

  function setFrequency(freq) {
    if (freqInput) freqInput.value = freq;
    document.querySelectorAll('.ip-freq-btn').forEach((btn) => {
      const active = btn.dataset.freq === freq;
      btn.classList.toggle('ip-btn--navy', active);
      btn.classList.toggle('ip-btn--outline', !active);
      btn.setAttribute('aria-pressed', String(active));
    });
  }

  window.openIpDonateModal = function (opts) {
    if (!backdrop) return;
    const cfg = opts || {};
    lastFocusedEl = document.activeElement;

    const defaultTitle = (typeof IP_CONFIG !== 'undefined' && IP_CONFIG.strings && IP_CONFIG.strings.defaultModalTitle) || 'Apoyar a Impacto Positivo';
    const defaultDest = (typeof IP_CONFIG !== 'undefined' && IP_CONFIG.strings && IP_CONFIG.strings.defaultDestLabel) || 'Donación general';
    if (modalTitle) modalTitle.textContent = cfg.title || defaultTitle;
    if (destTypeSelect && cfg.destType) destTypeSelect.value = cfg.destType;
    if (destLabelInput) destLabelInput.value = cfg.title || defaultDest;
    if (destIdInput) destIdInput.value = cfg.destId || 0;

    selectedAmount = Number(cfg.amount) || 30;
    if (customAmountInput) customAmountInput.value = '';
    highlightAmounts(selectedAmount);
    setFrequency(cfg.frequency || 'once');

    if (feedbackEl) {
      feedbackEl.className = 'ip-feedback';
      feedbackEl.textContent = '';
    }

    backdrop.classList.add('is-open');
    backdrop.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';

    const focusables = getFocusable(backdrop);
    if (focusables.length) focusables[0].focus();
  };

  function closeIpDonateModal() {
    if (!backdrop) return;
    backdrop.classList.remove('is-open');
    backdrop.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    if (lastFocusedEl) lastFocusedEl.focus();
  }

  if (modalCloseBtn) modalCloseBtn.addEventListener('click', closeIpDonateModal);
  if (backdrop) {
    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) closeIpDonateModal();
    });
    backdrop.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeIpDonateModal();
        return;
      }
      if (e.key === 'Tab') {
        const focusables = getFocusable(backdrop);
        if (!focusables.length) return;
        const first = focusables[0];
        const last = focusables[focusables.length - 1];
        if (e.shiftKey && document.activeElement === first) {
          e.preventDefault();
          last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
          e.preventDefault();
          first.focus();
        }
      }
    });
  }

  document.querySelectorAll('.ip-amt-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      selectedAmount = Number(btn.dataset.amount) || 30;
      if (customAmountInput) customAmountInput.value = '';
      highlightAmounts(selectedAmount);
    });
  });

  if (customAmountInput) {
    customAmountInput.addEventListener('input', () => {
      const val = parseFloat(customAmountInput.value);
      if (!isNaN(val) && val > 0) {
        selectedAmount = val;
        highlightAmounts(null);
      }
    });
  }

  document.querySelectorAll('.ip-freq-btn').forEach((btn) => {
    btn.addEventListener('click', () => setFrequency(btn.dataset.freq || 'once'));
  });

  // Botones declarativos con data-ip-donate en cualquier plantilla
  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-ip-donate]');
    if (!trigger) return;
    e.preventDefault();
    const defaultDest = (typeof IP_CONFIG !== 'undefined' && IP_CONFIG.strings && IP_CONFIG.strings.defaultDestLabel) || 'Donación general';
    window.openIpDonateModal({
      title: trigger.dataset.title || defaultDest,
      destType: trigger.dataset.destType || 'general',
      destId: trigger.dataset.destId || 0,
      frequency: trigger.dataset.freq || 'once',
      amount: trigger.dataset.amount || 30,
    });
  });

  if (modalForm && typeof IP_CONFIG !== 'undefined') {
    modalForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const customVal = customAmountInput ? parseFloat(customAmountInput.value) : NaN;
      const finalAmount = !isNaN(customVal) && customVal > 0 ? customVal : selectedAmount;

      const fd = new FormData(modalForm);
      fd.append('action', 'ip_submit_donation');
      fd.append('nonce', IP_CONFIG.donationNonce);
      fd.append('lang', IP_CONFIG.lang);
      fd.set('amount_usd', String(finalAmount));

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = IP_CONFIG.strings.submitting;
      }

      try {
        const res = await fetch(IP_CONFIG.ajaxUrl, { method: 'POST', body: fd });
        const json = await res.json();
        if (feedbackEl) {
          feedbackEl.textContent = '';
          if (json.success) {
            feedbackEl.className = 'ip-feedback is-success';
            feedbackEl.textContent = json.data.message;
            if (json.data.redirect_url) {
              const link = document.createElement('a');
              link.href = json.data.redirect_url;
              link.rel = 'noopener noreferrer';
              link.className = 'ip-btn ip-btn--navy';
              link.style.marginTop = '10px';
              link.textContent = IP_CONFIG.strings.openGateway;
              feedbackEl.appendChild(document.createElement('br'));
              feedbackEl.appendChild(link);
            }
            modalForm.reset();
            highlightAmounts(30);
          } else {
            feedbackEl.className = 'ip-feedback is-error';
            feedbackEl.textContent = json.data || IP_CONFIG.strings.networkError;
          }
        }
      } catch (err) {
        if (feedbackEl) {
          feedbackEl.className = 'ip-feedback is-error';
          feedbackEl.textContent = IP_CONFIG.strings.networkError;
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = IP_CONFIG.strings.submitDonation;
        }
      }
    });
  }

  /* =========================================================================
     4. Formulario seguro de Contacto y Alianzas
     ========================================================================= */
  const contactForm = document.getElementById('ip-contact-form');
  if (contactForm && typeof IP_CONFIG !== 'undefined') {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = contactForm.querySelector('button[type="submit"]');
      const fb = document.getElementById('ip-contact-feedback');
      const fd = new FormData(contactForm);
      fd.append('action', 'ip_submit_contact');
      fd.append('nonce', IP_CONFIG.contactNonce);
      fd.append('lang', IP_CONFIG.lang);

      if (btn) {
        btn.disabled = true;
        btn.textContent = IP_CONFIG.strings.submitting;
      }

      try {
        const res = await fetch(IP_CONFIG.ajaxUrl, { method: 'POST', body: fd });
        const json = await res.json();
        if (fb) {
          fb.className = json.success ? 'ip-feedback is-success' : 'ip-feedback is-error';
          fb.textContent = json.success ? json.data.message : (json.data || IP_CONFIG.strings.networkError);
        }
        if (json.success) contactForm.reset();
      } catch (err) {
        if (fb) {
          fb.className = 'ip-feedback is-error';
          fb.textContent = IP_CONFIG.strings.networkError;
        }
      } finally {
        if (btn) {
          btn.disabled = false;
          btn.textContent = IP_CONFIG.strings.submitContact;
        }
      }
    });
  }
})();
