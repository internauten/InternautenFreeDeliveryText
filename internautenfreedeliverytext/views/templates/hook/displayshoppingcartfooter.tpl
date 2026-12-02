{*
 * Shows how much is missing for free delivery in the shopping cart.
 * The wrapper is always rendered so that views/js/cart.js can refresh its content after AJAX cart updates.
 * Copyright (c) 2026 die.internauten.ch GmbH
 * License: MIT
 *}
<div id="internautenfreedeliverytext">
    {if isset($free_delivery_text) && $free_delivery_text}
        <div class="internautenfreedeliverytext alert alert-info" role="status">
            <i class="material-icons">local_shipping</i>
            <span>{$free_delivery_text nofilter}</span>
        </div>
    {/if}
</div>
