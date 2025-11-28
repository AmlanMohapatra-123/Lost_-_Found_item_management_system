// script.js - simple client-side validation & UX helpers

(function () {
  'use strict';

  // Basic helpers
  function qs(selector, root) { return (root || document).querySelector(selector); }
  function qsa(selector, root) { return Array.from((root || document).querySelectorAll(selector)); }
  function isEmpty(val) { return val === null || val === undefined || String(val).trim() === ''; }

  // Simple email & phone validators (basic)
  function isValidEmail(email) {
    if (isEmpty(email)) return true; // optional field in our forms
    // basic RFC-lite check
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }
  function isValidPhone(phone) {
    if (isEmpty(phone)) return true; // optional
    // allow digits, spaces, +, -, parentheses; must contain 7-15 digits
    var digits = phone.replace(/[^\d]/g, '');
    return digits.length >= 7 && digits.length <= 15;
  }

  // Find form by id or by action (fallback)
  function findForm(id, actionEndsWith) {
    var f = qs('form#' + id);
    if (f) return f;
    // fallback: find by action that ends with given filename
    var forms = qsa('form');
    for (var i = 0; i < forms.length; i++) {
      var a = forms[i].getAttribute('action') || '';
      if (a.endsWith(actionEndsWith)) return forms[i];
    }
    return null;
  }

  // Attach validation to a form element; requiredFields = array of input names
  function attachValidation(form, requiredFields) {
    if (!form) return;

    // find submit button(s)
    var submits = qsa('button[type="submit"], input[type="submit"]', form);
    var submitBtn = submits.length ? submits[0] : null;

    form.addEventListener('submit', function (ev) {
      // Prevent default to validate first
      // We'll only prevent if validation fails; otherwise show confirm and allow submit
      var errors = [];

      // check required fields
      requiredFields.forEach(function (name) {
        var el = form.elements[name];
        var val = el ? el.value : '';
        if (isEmpty(val)) {
          errors.push(name.replace(/_/g, ' ') + ' is required.');
        }
      });

      // extra checks
      var emailEl = form.elements['email'];
      if (emailEl && !isValidEmail(emailEl.value)) {
        errors.push('Please enter a valid email address.');
      }
      var phoneEl = form.elements['phone'];
      if (phoneEl && !isValidPhone(phoneEl.value)) {
        errors.push('Please enter a valid phone number (7-15 digits).');
      }

      if (errors.length) {
        ev.preventDefault();
        alert('Please fix the following errors:\\n\\n' + errors.join('\\n'));
        return false;
      }

      // confirmation before final submit
      var confirmMsg = 'Are you sure you want to submit this report?';
      if (!confirm(confirmMsg)) {
        ev.preventDefault();
        return false;
      }

      // disable submit to prevent double-submission
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerText = 'Submitting...';
      }

      // allow the form to submit
      return true;
    }, false);
  }

  // On DOM ready
  document.addEventListener('DOMContentLoaded', function () {
    // lost form: required fields (matching your PHP form names)
    var lostForm = findForm('lostForm', 'report_lost.php');
    attachValidation(lostForm, ['user_name', 'item_name', 'category_id', 'location_id']);

    // found form: required fields
    var foundForm = findForm('foundForm', 'report_found.php');
    attachValidation(foundForm, ['user_name', 'item_name', 'category_id', 'location_id']);

    // small enhancement: autopopulate today's date inputs if empty
    var dateInputs = qsa('input[type="date"]');
    var today = new Date().toISOString().slice(0, 10);
    dateInputs.forEach(function (d) {
      if (isEmpty(d.value)) d.value = today;
    });

    // optional: simple client-side search for view_reports (if you add an input#search)
    var searchBox = qs('#searchReports');
    if (searchBox) {
      searchBox.addEventListener('input', function () {
        var q = searchBox.value.trim().toLowerCase();
        qsa('table tbody tr').forEach(function (tr) {
          var text = tr.textContent.toLowerCase();
          tr.style.display = text.indexOf(q) === -1 ? 'none' : '';
        });
      });
    }

  }, false);

})();
