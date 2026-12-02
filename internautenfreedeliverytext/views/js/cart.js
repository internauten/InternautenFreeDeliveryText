/**
 * Refreshes the free delivery text after the cart was changed via AJAX
 * (quantity change, product removal, voucher, ...).
 * Copyright (c) 2026 die.internauten.ch GmbH
 * License: MIT
 */
(function () {
  'use strict';

  var SELECTOR = '#internautenfreedeliverytext';

  function refresh() {
    var container = document.querySelector(SELECTOR);
    if (!container || !window.prestashop || !prestashop.urls || !prestashop.urls.pages.cart) {
      return;
    }

    var url = prestashop.urls.pages.cart + (prestashop.urls.pages.cart.indexOf('?') === -1 ? '?' : '&') + 'action=show';
    fetch(url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (response) { return response.text(); })
      .then(function (html) {
        var doc = new DOMParser().parseFromString(html, 'text/html');
        var fresh = doc.querySelector(SELECTOR);
        // An emptied cart has no wrapper any more: clear the text.
        container.innerHTML = fresh ? fresh.innerHTML : '';
      })
      .catch(function () { /* keep the old text on network errors */ });
  }

  if (window.prestashop && typeof prestashop.on === 'function') {
    prestashop.on('updatedCart', refresh);
  }
})();
