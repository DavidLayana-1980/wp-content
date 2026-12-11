(function () {
  'use strict';

  let lastFocusedEl = null;

  /* =========================================================================
     0. Captura ligera de atribución UTM y referrer en sesión (sin cookies de terceros)
     ========================================================================= */
  const utmStoreKey = 'ip_utm_attribution';
  function getAttribution() {
    let data = { utm_source: '', utm_medium: '', utm_campaign: '', referrer_url: '' };
    try {
      const saved = sessionStorage.getItem(utmStoreKey);
      if (saved) data = Object.assign(data, JSON.parse(saved));
    } catch (e) {}

    try {
      const params = new URLSearchParams(window.location.search);
      let changed = false;
      ['utm_source', 'utm_medium', 'utm_campaign'].forEach((k) => {
        const v = params.get(k);
        if (v) {
          data[k] = v.slice(0, 80);
          changed = true;
        }
      });
      if (!data.referrer_url && document.referrer && document.referrer.indexOf(window.location.origin) !== 0) {
        data.referrer_url = document.referrer.slice(0, 240);
        changed = true;
      }
      if (changed) sessionStorage.setItem(utmStoreKey, JSON.stringify(data));
    } catch (e) {}
    return data;
  }
  getAttribution();

  function copyText(text, btn, copiedLabel) {
    if (!text) return;
    const orig = btn ? btn.textContent : '';
    const done = () => {
      if (btn && copiedLabel) {
        btn.textContent = copiedLabel;
        setTimeout(() => { btn.textContent = orig; }, 1800);
      }
    };
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(done).catch(() => {});
    } else {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      try { document.execCommand('copy'); done(); } catch (e) {}
      document.body.removeChild(ta);
    }
  }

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
     3. Modal de Donación accesible (sub-selector dinámico, impacto, LOPDP, recibo)
     ========================================================================= */
  const backdrop = document.getElementById('ip-donate-modal');
  const modalForm = document.getElementById('ip-donation-form');
  const modalCloseBtn = document.getElementById('ip-donate-close');
  const modalTitle = document.getElementById('ip-modal-title');
  const destTypeSelect = document.getElementById('ip-dest-type');
  const destSubWrap = document.getElementById('ip-dest-sub-wrap');
  const destSubLabel = document.getElementById('ip-dest-sub-label');
  const destSubSelect = document.getElementById('ip-dest-sub');
  const destLabelInput = document.getElementById('ip-dest-label');
  const destIdInput = document.getElementById('ip-dest-id');
  const customAmountInput = document.getElementById('ip-custom-amount');
  const impactHintEl = document.getElementById('ip-impact-hint');
  const freqInput = document.getElementById('ip-freq-val');
  const feedbackEl = document.getElementById('ip-donation-feedback');
  const receiptEl = document.getElementById('ip-donation-receipt');
  const submitBtn = document.getElementById('ip-submit-donation');
  let selectedAmount = 30;
  let explicitCampaignMode = false;

  function getFocusable(container) {
    return Array.from(
      container.querySelectorAll(
        'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
      )
    );
  }

  function updateImpactHint(amount) {
    if (!impactHintEl || typeof IP_CONFIG === 'undefined' || !IP_CONFIG.impactAnchors) return;
    const anchors = IP_CONFIG.impactAnchors;
    const keys = Object.keys(anchors).map(Number).filter((n) => n > 0).sort((a, b) => a - b);
    if (!keys.length) {
      impactHintEl.hidden = true;
      impactHintEl.textContent = '';
      return;
    }
    const amt = Number(amount) || 0;
    let matchedKey = null;
    if (anchors[String(amt)]) {
      matchedKey = amt;
    } else {
      for (let i = keys.length - 1; i >= 0; i--) {
        if (amt >= keys[i]) {
          matchedKey = keys[i];
          break;
        }
      }
    }
    if (matchedKey !== null && anchors[String(matchedKey)]) {
      impactHintEl.textContent = anchors[String(matchedKey)];
      impactHintEl.hidden = false;
    } else {
      impactHintEl.hidden = true;
      impactHintEl.textContent = '';
    }
  }

  function syncSubDestination(type, preselectId, preselectLabel) {
    if (!destSubWrap || !destSubSelect || typeof IP_CONFIG === 'undefined') return;
    let items = [];
    let label = '';

    if (type === 'linea') {
      items = Array.isArray(IP_CONFIG.actionLines) ? IP_CONFIG.actionLines : [];
      label = (IP_CONFIG.strings && IP_CONFIG.strings.selectLine) || 'Selecciona una línea de acción';
    } else if (type === 'proyecto' && !explicitCampaignMode) {
      items = Array.isArray(IP_CONFIG.projects) ? IP_CONFIG.projects : [];
      label = (IP_CONFIG.strings && IP_CONFIG.strings.selectProject) || 'Selecciona un proyecto o campaña';
    }

    if (!items.length) {
      destSubWrap.hidden = true;
      destSubSelect.innerHTML = '';
      if (preselectLabel) {
        if (destLabelInput) destLabelInput.value = preselectLabel;
        if (modalTitle) modalTitle.textContent = preselectLabel;
      } else if (destTypeSelect) {
        const optText = destTypeSelect.options[destTypeSelect.selectedIndex]?.text || '';
        if (destLabelInput && optText) destLabelInput.value = optText;
        if (modalTitle && optText) modalTitle.textContent = optText;
      }
      return;
    }

    if (destSubLabel) destSubLabel.textContent = label;
    destSubSelect.innerHTML = '';
    items.forEach((item) => {
      const opt = document.createElement('option');
      opt.value = String(item.id || 0);
      opt.textContent = item.label || '';
      destSubSelect.appendChild(opt);
    });

    if (preselectId && Number(preselectId) > 0) {
      const match = Array.from(destSubSelect.options).find((o) => Number(o.value) === Number(preselectId));
      if (match) destSubSelect.value = match.value;
    } else if (preselectLabel) {
      const matchByLbl = Array.from(destSubSelect.options).find((o) => o.textContent === preselectLabel);
      if (matchByLbl) destSubSelect.value = matchByLbl.value;
    }

    destSubWrap.hidden = false;
    const chosen = destSubSelect.options[destSubSelect.selectedIndex];
    if (chosen) {
      if (destIdInput) destIdInput.value = chosen.value;
      if (destLabelInput) destLabelInput.value = chosen.textContent;
      if (modalTitle) modalTitle.textContent = chosen.textContent;
    }
  }

  function highlightAmounts(val) {
    document.querySelectorAll('.ip-amt-btn').forEach((btn) => {
      const active = Number(btn.dataset.amount) === Number(val);
      btn.classList.toggle('ip-btn--gold', active);
      btn.classList.toggle('ip-btn--outline', !active);
      btn.setAttribute('aria-pressed', String(active));
    });
    updateImpactHint(val);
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

  function renderReceiptBox(data) {
    if (!receiptEl || typeof IP_CONFIG === 'undefined') return;
    receiptEl.innerHTML = '';
    const strings = IP_CONFIG.strings || {};

    if (data.reference_code) {
      const row = document.createElement('div');
      row.className = 'ip-copy-box__row';
      const info = document.createElement('div');
      info.innerHTML = '<small style="display:block;color:var(--ip-muted-text);">' +
        (strings.refCodeLabel || 'Código de referencia') +
        '</small><strong class="ip-tabular" style="font-size:17px;"></strong>';
      info.querySelector('strong').textContent = data.reference_code;

      const cpBtn = document.createElement('button');
      cpBtn.type = 'button';
      cpBtn.className = 'ip-btn ip-btn--outline';
      cpBtn.style.padding = '6px 12px';
      cpBtn.style.minHeight = '36px';
      cpBtn.style.fontSize = '13px';
      cpBtn.textContent = strings.copyRef || 'Copiar código';
      cpBtn.addEventListener('click', () => copyText(data.reference_code, cpBtn, strings.copied || 'Copiado'));

      row.appendChild(info);
      row.appendChild(cpBtn);
      receiptEl.appendChild(row);
    }

    if (data.bank_info) {
      const bankBlock = document.createElement('div');
      bankBlock.style.marginTop = '12px';
      bankBlock.style.paddingTop = '12px';
      bankBlock.style.borderTop = '1px solid var(--ip-sand)';

      const pre = document.createElement('div');
      pre.style.whiteSpace = 'pre-line';
      pre.style.fontSize = '13px';
      pre.style.marginBottom = '8px';
      pre.textContent = data.bank_info;

      const cpBankBtn = document.createElement('button');
      cpBankBtn.type = 'button';
      cpBankBtn.className = 'ip-btn ip-btn--outline';
      cpBankBtn.style.padding = '6px 12px';
      cpBankBtn.style.minHeight = '36px';
      cpBankBtn.style.fontSize = '13px';
      cpBankBtn.textContent = strings.copyBank || 'Copiar datos bancarios';
      cpBankBtn.addEventListener('click', () => copyText(data.bank_info, cpBankBtn, strings.copied || 'Copiado'));

      bankBlock.appendChild(pre);
      bankBlock.appendChild(cpBankBtn);
      receiptEl.appendChild(bankBlock);
    }

    const actions = document.createElement('div');
    actions.style.display = 'flex';
    actions.style.flexWrap = 'wrap';
    actions.style.gap = '8px';
    actions.style.marginTop = '12px';

    if (data.redirect_url) {
      const gwLink = document.createElement('a');
      gwLink.href = data.redirect_url;
      gwLink.rel = 'noopener noreferrer';
      gwLink.className = 'ip-btn ip-btn--gold';
      gwLink.textContent = strings.openGateway || 'Continuar en pasarela de pago';
      actions.appendChild(gwLink);
    }

    if (data.whatsapp_url) {
      const waLink = document.createElement('a');
      waLink.href = data.whatsapp_url;
      waLink.target = '_blank';
      waLink.rel = 'noopener noreferrer';
      waLink.className = 'ip-btn ip-btn--navy';
      waLink.textContent = strings.sendWhatsapp || 'Enviar comprobante por WhatsApp';
      actions.appendChild(waLink);
    }

    if (actions.children.length) {
      receiptEl.appendChild(actions);
    }

    receiptEl.hidden = !receiptEl.children.length;
  }

  window.openIpDonateModal = function (opts) {
    if (!backdrop) return;
    const cfg = opts || {};
    lastFocusedEl = document.activeElement;

    const defaultTitle = (typeof IP_CONFIG !== 'undefined' && IP_CONFIG.strings && IP_CONFIG.strings.defaultModalTitle) || 'Apoyar a Impacto Positivo';
    const defaultDest = (typeof IP_CONFIG !== 'undefined' && IP_CONFIG.strings && IP_CONFIG.strings.defaultDestLabel) || 'Donación general';

    const incomingType = cfg.destType || 'general';
    explicitCampaignMode = incomingType === 'campana';
    const selectType = incomingType === 'campana' ? 'proyecto' : incomingType;

    if (destTypeSelect) destTypeSelect.value = selectType;
    if (destIdInput) destIdInput.value = cfg.destId || 0;
    if (destLabelInput) destLabelInput.value = cfg.title || defaultDest;
    if (modalTitle) modalTitle.textContent = cfg.title || defaultTitle;

    if (incomingType === 'linea' || incomingType === 'proyecto') {
      syncSubDestination(incomingType, cfg.destId || 0, cfg.title || '');
    } else if (destSubWrap) {
      destSubWrap.hidden = true;
    }

    selectedAmount = Number(cfg.amount) || 30;
    const isPreset = Array.from(document.querySelectorAll('.ip-amt-btn')).some((b) => Number(b.dataset.amount) === selectedAmount);
    if (customAmountInput) customAmountInput.value = isPreset ? '' : String(selectedAmount);
    highlightAmounts(selectedAmount);
    setFrequency(cfg.frequency || 'once');

    if (feedbackEl) {
      feedbackEl.className = 'ip-feedback';
      feedbackEl.textContent = '';
    }
    if (receiptEl) {
      receiptEl.hidden = true;
      receiptEl.innerHTML = '';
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

  if (destTypeSelect) {
    destTypeSelect.addEventListener('change', () => {
      explicitCampaignMode = false;
      const val = destTypeSelect.value;
      if (destIdInput) destIdInput.value = '0';
      syncSubDestination(val, 0, '');
    });
  }

  if (destSubSelect) {
    destSubSelect.addEventListener('change', () => {
      const opt = destSubSelect.options[destSubSelect.selectedIndex];
      if (!opt) return;
      if (destIdInput) destIdInput.value = opt.value;
      if (destLabelInput) destLabelInput.value = opt.textContent;
      if (modalTitle) modalTitle.textContent = opt.textContent;
    });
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
        highlightAmounts(val);
      }
    });
  }

  document.querySelectorAll('.ip-freq-btn').forEach((btn) => {
    btn.addEventListener('click', () => setFrequency(btn.dataset.freq || 'once'));
  });

  // Botones declarativos con data-ip-donate y botones de copiar enlace
  document.addEventListener('click', (e) => {
    const copyBtn = e.target.closest('.ip-copy-link-btn');
    if (copyBtn) {
      e.preventDefault();
      const copiedLbl = (typeof IP_CONFIG !== 'undefined' && IP_CONFIG.strings && IP_CONFIG.strings.linkCopied) || 'Enlace copiado';
      copyText(copyBtn.dataset.copyUrl || window.location.href, copyBtn, copiedLbl);
      return;
    }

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
      const lopdpBox = document.getElementById('ip-donor-lopdp');
      if (lopdpBox && !lopdpBox.checked) {
        if (feedbackEl) {
          feedbackEl.className = 'ip-feedback is-error';
          feedbackEl.textContent = (IP_CONFIG.strings && IP_CONFIG.strings.lopdpRequired) || 'Confirma tu consentimiento de privacidad.';
        }
        lopdpBox.focus();
        return;
      }

      const customVal = customAmountInput ? parseFloat(customAmountInput.value) : NaN;
      const finalAmount = !isNaN(customVal) && customVal > 0 ? customVal : selectedAmount;
      const utm = getAttribution();

      const fd = new FormData(modalForm);
      if (explicitCampaignMode) {
        fd.set('destination_type', 'campana');
      }
      fd.append('action', 'ip_submit_donation');
      fd.append('nonce', IP_CONFIG.donationNonce);
      fd.append('lang', IP_CONFIG.lang);
      fd.set('amount_usd', String(finalAmount));
      fd.append('utm_source', utm.utm_source || '');
      fd.append('utm_medium', utm.utm_medium || '');
      fd.append('utm_campaign', utm.utm_campaign || '');
      fd.append('referrer_url', utm.referrer_url || '');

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
            renderReceiptBox(json.data || {});
            modalForm.reset();
            highlightAmounts(30);
          } else {
            feedbackEl.className = 'ip-feedback is-error';
            feedbackEl.textContent = json.data || IP_CONFIG.strings.networkError;
            if (receiptEl) receiptEl.hidden = true;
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
      const lopdpBox = document.getElementById('c-lopdp');

      if (lopdpBox && !lopdpBox.checked) {
        if (fb) {
          fb.className = 'ip-feedback is-error';
          fb.textContent = (IP_CONFIG.strings && IP_CONFIG.strings.lopdpRequired) || 'Confirma tu consentimiento de privacidad.';
        }
        lopdpBox.focus();
        return;
      }

      const utm = getAttribution();
      const fd = new FormData(contactForm);
      fd.append('action', 'ip_submit_contact');
      fd.append('nonce', IP_CONFIG.contactNonce);
      fd.append('lang', IP_CONFIG.lang);
      fd.append('utm_source', utm.utm_source || '');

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
