{*
 * Free delivery hint between the cart totals and the voucher field.
 * This block is part of the AJAX refreshed cart totals, so no extra JavaScript is needed.
 * Copyright (c) 2026 die.internauten.ch GmbH
 * License: MIT
 *}
{if isset($free_delivery_text) && $free_delivery_text}
  <div class="card-body internautenfreedeliverytext-totals">
    <div class="internautenfreedeliverytext alert alert-info mb-0" role="status">
      <i class="material-icons">local_shipping</i>
      <span>{$free_delivery_text nofilter}</span>
    </div>
  </div>
  <hr>
{/if}
