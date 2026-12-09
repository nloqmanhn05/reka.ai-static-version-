(function () {
  'use strict';

  var burger = document.querySelector('.burger');
  var nav = document.getElementById('site-nav');
  var backdrop = document.querySelector('.menu-backdrop');

  var navItems = nav ? nav.querySelectorAll('[data-nav-item]') : [];

  function closeNavDropdowns(exceptItem) {
    navItems.forEach(function (item) {
      if (item === exceptItem) return;
      item.classList.remove('is-open');
      var trigger = item.querySelector('.nav-menu-trigger');
      var content = item.querySelector('.nav-menu-content');
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
      if (content) content.hidden = true;
    });
  }

  function setNavItemOpen(item, open) {
    var trigger = item.querySelector('.nav-menu-trigger');
    var content = item.querySelector('.nav-menu-content');
    if (open) closeNavDropdowns(item);
    item.classList.toggle('is-open', open);
    if (trigger) trigger.setAttribute('aria-expanded', String(open));
    if (content) content.hidden = !open;
  }

  navItems.forEach(function (item) {
    var trigger = item.querySelector('.nav-menu-trigger');
    var closeTimer = null;

    if (trigger) {
      trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        setNavItemOpen(item, !item.classList.contains('is-open'));
      });
    }

    item.addEventListener('mouseenter', function () {
      if (window.innerWidth <= 900) return;
      if (closeTimer) {
        clearTimeout(closeTimer);
        closeTimer = null;
      }
      setNavItemOpen(item, true);
    });

    item.addEventListener('mouseleave', function () {
      if (window.innerWidth <= 900) return;
      closeTimer = setTimeout(function () {
        setNavItemOpen(item, false);
      }, 120);
    });
  });

  function toggleMenu(open) {
    document.body.classList.toggle('menu-open', open);
    if (!open) closeNavDropdowns(null);
    if (burger) {
      burger.setAttribute('aria-expanded', String(open));
      burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    }
  }

  if (burger) {
    burger.addEventListener('click', function () {
      toggleMenu(!document.body.classList.contains('menu-open'));
    });
  }
  if (backdrop) backdrop.addEventListener('click', function () { toggleMenu(false); });
  if (nav) {
    nav.querySelectorAll('a').forEach(function (link) {
      link.addEventListener('click', function () {
        closeNavDropdowns(null);
        toggleMenu(false);
      });
    });
  }
  document.addEventListener('click', function (e) {
    if (nav && !nav.contains(e.target)) closeNavDropdowns(null);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeNavDropdowns(null);
      toggleMenu(false);
    }
  });

  function handleScroll() {
    document.body.classList.toggle('scrolled', window.scrollY > 40);
  }
  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();

  // 5. Shared Alert & Form helpers (#contact-form and #payment-form)
  var formStatus = document.getElementById('form-status');
  var alertTimer = null;

  function createAlertIcon(variant) {
    var icon = document.createElement('i');
    icon.className = 'bi ' + (variant === 'success' ? 'bi-check-circle' : 'bi-info-circle') + ' alert-icon';
    icon.setAttribute('aria-hidden', 'true');
    return icon;
  }

  function hideFormAlert() {
    if (!formStatus) return;
    if (alertTimer) {
      clearTimeout(alertTimer);
      alertTimer = null;
    }
    formStatus.className = 'form-status';
  }

  function showFormAlert(variant, title, description) {
    if (!formStatus) return;
    if (alertTimer) clearTimeout(alertTimer);
    formStatus.className = 'form-status is-visible is-' + variant;
    formStatus.textContent = '';

    var titleEl = document.createElement('div');
    titleEl.className = 'alert-title';
    titleEl.textContent = title;

    var descEl = document.createElement('div');
    descEl.className = 'alert-description';
    descEl.textContent = description;

    var closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.className = 'alert-close';
    closeBtn.setAttribute('aria-label', 'Dismiss notification');
    closeBtn.textContent = '×';
    closeBtn.addEventListener('click', hideFormAlert);

    formStatus.appendChild(createAlertIcon(variant));
    formStatus.appendChild(titleEl);
    formStatus.appendChild(descEl);
    formStatus.appendChild(closeBtn);

    alertTimer = setTimeout(hideFormAlert, 6000);
  }

  function clearFieldError(input) {
    var group = input.closest('.form-group');
    var msgEl = group && group.querySelector('.field-msg');
    if (group) group.classList.remove('has-error');
    if (msgEl) msgEl.textContent = msgEl.getAttribute('data-support') || '';
    input.removeAttribute('aria-invalid');
  }

  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  function isValidPhone(phone) {
    return /^[0-9+\-\s()]{8,25}$/.test(phone) && phone.replace(/\D/g, '').length >= 8;
  }

  function validateField(input) {
    var group = input.closest('.form-group');
    var msgEl = group && group.querySelector('.field-msg');
    if (!msgEl) return true;

    var val = input.value.trim();
    var error = '';
    if (input.hasAttribute('required') && !val) {
      error = msgEl.getAttribute('data-error') || 'This field is required';
    } else if (input.type === 'email' && val && !isValidEmail(val)) {
      error = 'Enter a valid email address (e.g. name@company.my)';
    } else if (input.type === 'tel' && val && !isValidPhone(val)) {
      error = 'Enter a valid phone number (e.g. +60 12-345 6789)';
    }

    group.classList.toggle('has-error', Boolean(error));
    msgEl.textContent = error || msgEl.getAttribute('data-support') || '';
    if (error) input.setAttribute('aria-invalid', 'true');
    else input.removeAttribute('aria-invalid');
    return !error;
  }

  function bindAjaxForm(form, options) {
    if (!form || !formStatus) return;
    var inputs = form.querySelectorAll('.form-input, .form-select');

    inputs.forEach(function (input) {
      input.addEventListener('blur', function () { validateField(input); });
      input.addEventListener('input', function () {
        if (input.closest('.form-group').classList.contains('has-error')) validateField(input);
      });
      input.addEventListener('change', function () {
        if (input.closest('.form-group').classList.contains('has-error')) validateField(input);
      });
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var allValid = true;
      inputs.forEach(function (input) {
        if (!validateField(input)) allValid = false;
      });
      if (!allValid) {
        var firstGroup = form.querySelector('.form-group.has-error');
        var firstError = firstGroup && firstGroup.querySelector('.select-picker-trigger, .date-picker-trigger, input[name="payment_method_choice"], .form-input:not([type="hidden"]), .form-select');
        if (firstError) firstError.focus();
        return;
      }

      function sendRequest() {
        var submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;
        hideFormAlert();

        fetch(form.getAttribute('action') || options.fallbackAction, {
          method: 'POST',
          body: new FormData(form)
        })
          .then(function (res) {
            return res.json().then(function (data) {
              return { ok: res.ok && data.ok, message: data.message, redirect: data.redirect };
            });
          })
          .then(function (result) {
            if (result.ok) {
              if (result.redirect) {
                window.location.assign(result.redirect);
                return;
              }
              if (options.onSuccessReset) {
                options.onSuccessReset();
              } else {
                form.reset();
              }
              inputs.forEach(clearFieldError);
              showFormAlert('success', options.successTitle, result.message || options.defaultSuccess);
            } else {
              showFormAlert('error', 'Unable to submit', result.message || options.defaultError);
            }
          })
          .catch(function () {
            showFormAlert('info', 'Connection issue', 'Could not reach the server. Please try again.');
          })
          .finally(function () {
            if (submitBtn) submitBtn.disabled = false;
          });
      }

      if (options.confirmBeforeSubmit) {
        options.confirmBeforeSubmit(sendRequest);
      } else {
        sendRequest();
      }
    });
  }

  function initSelectPicker(selectPickerEl, onSelect) {
    if (!selectPickerEl) return null;
    var selectInput = selectPickerEl.querySelector('input[type="hidden"]');
    var selectTrigger = selectPickerEl.querySelector('.select-picker-trigger');
    var selectLabel = selectTrigger && selectTrigger.querySelector('.select-picker-label');
    var selectPopover = selectPickerEl.querySelector('.select-popover');
    var selectOptions = selectPopover ? selectPopover.querySelectorAll('.select-option') : [];
    var defaultLabel = selectPickerEl.getAttribute('data-default-label') || (selectLabel ? selectLabel.textContent : 'Select...');

    if (!selectInput || !selectTrigger || !selectLabel || !selectPopover) return null;

    function closeSelectPopover() {
      selectPopover.hidden = true;
      selectTrigger.setAttribute('aria-expanded', 'false');
    }

    function openSelectPopover() {
      selectPopover.hidden = false;
      selectTrigger.setAttribute('aria-expanded', 'true');
    }

    selectTrigger.addEventListener('click', function () {
      if (selectPopover.hidden) openSelectPopover();
      else closeSelectPopover();
    });

    selectOptions.forEach(function (opt) {
      opt.addEventListener('click', function () {
        var val = opt.getAttribute('data-value') || '';
        var displayLabel = opt.getAttribute('data-label') || val;
        selectInput.value = val;
        selectLabel.textContent = displayLabel;
        selectTrigger.setAttribute('data-empty', 'false');
        selectOptions.forEach(function (item) {
          item.classList.toggle('is-selected', item === opt);
        });
        closeSelectPopover();
        validateField(selectInput);
        if (onSelect) onSelect(val);
      });
    });

    document.addEventListener('click', function (e) {
      if (!selectPopover.hidden && !selectPickerEl.contains(e.target)) {
        closeSelectPopover();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !selectPopover.hidden) {
        closeSelectPopover();
        selectTrigger.focus();
      }
    });

    return function resetSelectPicker() {
      selectInput.value = '';
      selectLabel.textContent = defaultLabel;
      selectTrigger.setAttribute('data-empty', 'true');
      selectOptions.forEach(function (item) {
        item.classList.remove('is-selected');
      });
      closeSelectPopover();
    };
  }

  var contactForm = document.getElementById('contact-form');
  if (contactForm && formStatus) {
    var resetSelectPicker = initSelectPicker(contactForm.querySelector('[data-select-picker]'));

    var datePickerEl = contactForm.querySelector('[data-date-picker]');
    var resetDatePicker = null;
    if (datePickerEl) {
      var dateInput = document.getElementById('contact-date');
      var dateTrigger = document.getElementById('contact-date-trigger');
      var dateLabel = dateTrigger.querySelector('.date-picker-label');
      var datePopover = document.getElementById('contact-date-popover');
      var calMonthSelect = datePopover.querySelector('[data-cal-month]');
      var calYearSelect = datePopover.querySelector('[data-cal-year]');
      var calGrid = datePopover.querySelector('[data-cal-grid]');
      var calPrev = datePopover.querySelector('[data-cal-prev]');
      var calNext = datePopover.querySelector('[data-cal-next]');

      var today = new Date();
      var viewYear = today.getFullYear();
      var viewMonth = today.getMonth();
      var selectedISO = '';

      if (calMonthSelect) {
        for (var mIdx = 0; mIdx < 12; mIdx++) {
          var mOpt = document.createElement('option');
          mOpt.value = String(mIdx);
          mOpt.textContent = new Intl.DateTimeFormat('en-US', { month: 'short' }).format(new Date(2026, mIdx, 1));
          calMonthSelect.appendChild(mOpt);
        }
        calMonthSelect.addEventListener('change', function () {
          viewMonth = parseInt(calMonthSelect.value, 10);
          renderCalendar();
        });
      }

      if (calYearSelect) {
        var baseYear = today.getFullYear();
        for (var yVal = baseYear - 2; yVal <= baseYear + 5; yVal++) {
          var yOpt = document.createElement('option');
          yOpt.value = String(yVal);
          yOpt.textContent = String(yVal);
          calYearSelect.appendChild(yOpt);
        }
        calYearSelect.addEventListener('change', function () {
          viewYear = parseInt(calYearSelect.value, 10);
          renderCalendar();
        });
      }

      function toISO(y, m, d) {
        return y + '-' + String(m + 1).padStart(2, '0') + '-' + String(d).padStart(2, '0');
      }

      function formatLongDate(y, m, d) {
        return new Intl.DateTimeFormat('en-US', {
          month: 'long',
          day: 'numeric',
          year: 'numeric'
        }).format(new Date(y, m, d));
      }

      function renderCalendar() {
        if (calMonthSelect) calMonthSelect.value = String(viewMonth);
        if (calYearSelect) calYearSelect.value = String(viewYear);

        calGrid.textContent = '';
        var firstDay = new Date(viewYear, viewMonth, 1).getDay();
        var daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
        var prevMonthDays = new Date(viewYear, viewMonth, 0).getDate();
        var todayISO = toISO(today.getFullYear(), today.getMonth(), today.getDate());

        var totalCells = Math.ceil((firstDay + daysInMonth) / 7) * 7;
        for (var i = 0; i < totalCells; i++) {
          var btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'calendar-day';

          var cellYear = viewYear;
          var cellMonth = viewMonth;
          var cellDay;

          if (i < firstDay) {
            cellDay = prevMonthDays - firstDay + i + 1;
            cellMonth = viewMonth - 1;
            if (cellMonth < 0) { cellMonth = 11; cellYear--; }
            btn.classList.add('is-outside');
          } else if (i >= firstDay + daysInMonth) {
            cellDay = i - (firstDay + daysInMonth) + 1;
            cellMonth = viewMonth + 1;
            if (cellMonth > 11) { cellMonth = 0; cellYear++; }
            btn.classList.add('is-outside');
          } else {
            cellDay = i - firstDay + 1;
          }

          var iso = toISO(cellYear, cellMonth, cellDay);
          btn.textContent = String(cellDay);
          if (iso === todayISO) btn.classList.add('is-today');
          if (iso === selectedISO) btn.classList.add('is-selected');

          (function (y, m, d, isoVal) {
            btn.addEventListener('click', function () {
              selectedISO = isoVal;
              dateInput.value = isoVal;
              dateLabel.textContent = formatLongDate(y, m, d);
              dateTrigger.setAttribute('data-empty', 'false');
              viewYear = y;
              viewMonth = m;
              closePopover();
              validateField(dateInput);
            });
          })(cellYear, cellMonth, cellDay, iso);

          calGrid.appendChild(btn);
        }
      }

      function openPopover() {
        renderCalendar();
        datePopover.hidden = false;
        dateTrigger.setAttribute('aria-expanded', 'true');
      }

      function closePopover() {
        datePopover.hidden = true;
        dateTrigger.setAttribute('aria-expanded', 'false');
      }

      resetDatePicker = function () {
        selectedISO = '';
        dateInput.value = '';
        dateLabel.textContent = 'Select date';
        dateTrigger.setAttribute('data-empty', 'true');
        viewYear = today.getFullYear();
        viewMonth = today.getMonth();
        closePopover();
      };

      dateTrigger.addEventListener('click', function () {
        if (datePopover.hidden) openPopover();
        else closePopover();
      });

      calPrev.addEventListener('click', function () {
        viewMonth--;
        if (viewMonth < 0) { viewMonth = 11; viewYear--; }
        renderCalendar();
      });

      calNext.addEventListener('click', function () {
        viewMonth++;
        if (viewMonth > 11) { viewMonth = 0; viewYear++; }
        renderCalendar();
      });

      document.addEventListener('click', function (e) {
        if (!datePopover.hidden && !datePickerEl.contains(e.target)) {
          closePopover();
        }
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !datePopover.hidden) {
          closePopover();
          dateTrigger.focus();
        }
      });
    }

    bindAjaxForm(contactForm, {
      fallbackAction: 'submit-contact.php',
      successTitle: 'Inquiry submitted',
      defaultSuccess: "Thank you! Your message has been received. We'll reply within 1 business day.",
      defaultError: 'Could not save your inquiry right now. Please try again later.',
      onSuccessReset: function () {
        contactForm.reset();
        if (resetSelectPicker) resetSelectPicker();
        if (resetDatePicker) resetDatePicker();
      }
    });
  }

  // 6. Payment Checkout Form (#payment-form)
  var paymentForm = document.getElementById('payment-form');
  if (paymentForm && formStatus) {
    var packageSelect = document.getElementById('payment-package');
    var summaryEl = document.getElementById('payment-summary');
    var packagesData = {};
    try {
      packagesData = JSON.parse(paymentForm.getAttribute('data-packages') || '{}');
    } catch (err) {
      packagesData = {};
    }

    var methodPickerEl = document.getElementById('payment-method-picker');
    var resetPaymentMethodPicker = initSelectPicker(methodPickerEl);
    var methodInput = document.getElementById('payment-method');
    var methodTrigger = document.getElementById('payment-method-trigger');
    var methodLabel = methodTrigger && methodTrigger.querySelector('.select-picker-label');
    var methodMsg = document.getElementById('payment-method-msg');

    function syncPaymentMethodState(isBuyable) {
      if (!methodInput || !methodTrigger) return;
      if (!isBuyable) {
        if (resetPaymentMethodPicker) resetPaymentMethodPicker();
        methodInput.removeAttribute('required');
        clearFieldError(methodInput);
        methodTrigger.disabled = true;
        if (methodLabel) methodLabel.textContent = 'Not required for Custom';
        if (methodMsg) methodMsg.textContent = methodMsg.getAttribute('data-disabled-msg') || 'Not required for Custom';
      } else {
        methodTrigger.disabled = false;
        methodInput.setAttribute('required', '');
        if (!methodInput.value && methodLabel) methodLabel.textContent = 'Select payment method...';
        if (methodMsg && !methodInput.closest('.form-group').classList.contains('has-error')) {
          methodMsg.textContent = methodMsg.getAttribute('data-support') || '';
        }
      }
    }

    function updatePackageSummary(key) {
      var pkg = packagesData[key];
      if (!pkg || !summaryEl) return;
      var nameEl = summaryEl.querySelector('[data-summary-name]');
      var priceEl = summaryEl.querySelector('[data-summary-price]');
      var billingEl = summaryEl.querySelector('[data-summary-billing]');
      var monthlyEl = summaryEl.querySelector('[data-summary-monthly]');
      var deliveryEl = summaryEl.querySelector('[data-summary-delivery]');
      var descEl = summaryEl.querySelector('[data-summary-desc]');
      var listEl = summaryEl.querySelector('[data-summary-features]');
      var submitLabelEl = paymentForm.querySelector('[data-submit-label]');

      if (nameEl) nameEl.textContent = pkg.name;
      if (priceEl) priceEl.textContent = pkg.price;
      if (billingEl) billingEl.textContent = pkg.billing;
      if (monthlyEl) {
        monthlyEl.textContent = pkg.monthly || '';
        monthlyEl.hidden = !pkg.monthly;
      }
      if (deliveryEl) deliveryEl.textContent = pkg.delivery || '';
      if (descEl) descEl.textContent = pkg.description;
      if (submitLabelEl) {
        submitLabelEl.textContent = pkg.buyable ? 'Place order · ' + pkg.price : 'Book call';
      }
      if (listEl && Array.isArray(pkg.features)) {
        listEl.textContent = '';
        pkg.features.forEach(function (feat) {
          var li = document.createElement('li');
          li.textContent = feat;
          listEl.appendChild(li);
        });
      }
      syncPaymentMethodState(Boolean(pkg.buyable));
    }

    initSelectPicker(document.getElementById('payment-package-picker'), updatePackageSummary);
    if (packageSelect && packagesData[packageSelect.value]) {
      syncPaymentMethodState(Boolean(packagesData[packageSelect.value].buyable));
    }

    var confirmDialog = document.getElementById('payment-confirm-dialog');
    var dialogDesc = confirmDialog && confirmDialog.querySelector('[data-dialog-desc]');
    var dialogCancel = confirmDialog && confirmDialog.querySelector('[data-dialog-cancel]');
    var dialogConfirm = confirmDialog && confirmDialog.querySelector('[data-dialog-confirm]');
    var pendingProceed = null;

    function closeConfirmDialog() {
      if (!confirmDialog) return;
      confirmDialog.hidden = true;
      pendingProceed = null;
    }

    if (confirmDialog && dialogCancel && dialogConfirm) {
      dialogCancel.addEventListener('click', closeConfirmDialog);
      dialogConfirm.addEventListener('click', function () {
        var proceed = pendingProceed;
        closeConfirmDialog();
        if (proceed) proceed();
      });
      confirmDialog.addEventListener('click', function (e) {
        if (e.target === confirmDialog) closeConfirmDialog();
      });
      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !confirmDialog.hidden) closeConfirmDialog();
      });
    }

    bindAjaxForm(paymentForm, {
      fallbackAction: 'submit-payment.php',
      successTitle: 'Order confirmed',
      defaultSuccess: 'Your package order has been recorded. Check your email for next steps.',
      defaultError: 'Could not process your order right now. Please try again later.',
      confirmBeforeSubmit: function (proceed) {
        if (!confirmDialog || !dialogConfirm) {
          proceed();
          return;
        }
        var pkg = packageSelect ? packagesData[packageSelect.value] : null;
        var emailInput = document.getElementById('payment-email');
        if (dialogDesc && pkg) {
          var methodSummary = pkg.buyable
            ? ' via ' + (methodInput && methodInput.value ? methodInput.value : 'selected payment method')
            : ' (payment scoped on discovery call)';
          dialogDesc.textContent =
            'You are about to confirm ' +
            pkg.name +
            ' (' +
            pkg.price_label +
            ')' +
            methodSummary +
            '. Receipt and onboarding instructions will be sent to ' +
            (emailInput ? emailInput.value.trim() : 'your email') +
            '.';
        }
        pendingProceed = proceed;
        confirmDialog.hidden = false;
        dialogConfirm.focus();
      },
      onSuccessReset: function () {
        var currentPkg = packageSelect ? packageSelect.value : 'starter';
        paymentForm.reset();
        if (resetPaymentMethodPicker) resetPaymentMethodPicker();
        if (packageSelect) {
          packageSelect.value = currentPkg;
          updatePackageSummary(currentPkg);
        }
      }
    });
  }

  // 7. Breadcrumb Ellipsis Dropdown
  var breadcrumbMenus = document.querySelectorAll('[data-breadcrumb-menu]');
  if (breadcrumbMenus.length) {
    function closeBreadcrumbMenus(except) {
      breadcrumbMenus.forEach(function (menu) {
        if (menu === except) return;
        var btn = menu.querySelector('.breadcrumb-ellipsis-btn');
        var dropdown = menu.querySelector('.breadcrumb-dropdown');
        if (btn) btn.setAttribute('aria-expanded', 'false');
        if (dropdown) dropdown.hidden = true;
      });
    }

    breadcrumbMenus.forEach(function (menu) {
      var btn = menu.querySelector('.breadcrumb-ellipsis-btn');
      var dropdown = menu.querySelector('.breadcrumb-dropdown');
      if (!btn || !dropdown) return;

      btn.addEventListener('click', function (e) {
        e.stopPropagation();
        var nextOpen = dropdown.hidden;
        closeBreadcrumbMenus(menu);
        dropdown.hidden = !nextOpen;
        btn.setAttribute('aria-expanded', String(nextOpen));
      });
    });

    document.addEventListener('click', function (e) {
      breadcrumbMenus.forEach(function (menu) {
        if (!menu.contains(e.target)) {
          var btn = menu.querySelector('.breadcrumb-ellipsis-btn');
          var dropdown = menu.querySelector('.breadcrumb-dropdown');
          if (btn) btn.setAttribute('aria-expanded', 'false');
          if (dropdown) dropdown.hidden = true;
        }
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeBreadcrumbMenus(null);
    });
  }

  // 8. Copy Reference Button (#order-confirmation)
  document.querySelectorAll('[data-copy-target]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var targetId = btn.getAttribute('data-copy-target');
      var targetEl = targetId ? document.getElementById(targetId) : null;
      var text = targetEl ? targetEl.textContent.trim() : '';
      if (!text || !navigator.clipboard) return;
      navigator.clipboard.writeText(text).then(function () {
        var labelEl = btn.querySelector('span');
        var original = labelEl ? labelEl.textContent : 'Copy';
        if (labelEl) labelEl.textContent = 'Copied';
        setTimeout(function () {
          if (labelEl) labelEl.textContent = original;
        }, 2000);
      });
    });
  });

  // 9. Hero Word Rotator
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reduceMotion) {
    document.querySelectorAll('[data-words]').forEach(function (rotator) {
      var words = (rotator.getAttribute('data-words') || '')
        .split(',')
        .map(function (w) { return w.trim(); })
        .filter(Boolean);
      var wordEl = rotator.querySelector('em');
      if (words.length < 2 || !wordEl) return;

      function lockRotatorWidth() {
        var current = wordEl.textContent;
        rotator.style.width = '';
        var maxWidth = 0;
        words.forEach(function (w) {
          wordEl.textContent = w;
          var wWidth = wordEl.getBoundingClientRect().width;
          if (wWidth > maxWidth) maxWidth = wWidth;
        });
        wordEl.textContent = current;
        if (maxWidth > 0) rotator.style.width = Math.ceil(maxWidth) + 'px';
      }

      lockRotatorWidth();
      if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(lockRotatorWidth);
      }
      window.addEventListener('resize', lockRotatorWidth);

      var idx = 0;
      setInterval(function () {
        if (document.hidden) return;
        idx = (idx + 1) % words.length;
        wordEl.classList.remove('is-entering');
        wordEl.classList.add('is-exiting');
        setTimeout(function () {
          wordEl.textContent = words[idx];
          wordEl.classList.remove('is-exiting');
          wordEl.classList.add('is-entering');
          setTimeout(function () {
            wordEl.classList.remove('is-entering');
          }, 360);
        }, 260);
      }, 2800);
    });
  }
})();
