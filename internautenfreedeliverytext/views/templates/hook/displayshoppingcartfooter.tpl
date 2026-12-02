{*
 * Shows how much is missing for free delivery in the shopping cart.
 * The wrapper is always rendered so that views/js/cart.js can refresh its content after AJAX cart updates.
 * Copyright (c) 2026 die.internauten.ch GmbH
 * License: MIT
 *}
<div id="internautenfreedeliverytext">
    {if isset($free_delivery_text) && $free_delivery_text}
        <div class="internautenfreedeliverytext alert alert-info" role="status">
            <svg class="internautenfreedeliverytext-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true" style="vertical-align:middle;margin-right:.25em"><path d="M20 8h-3V4H3c-1.1 0-2 .9-2 2v11h2c0 1.66 1.34 3 3 3s3-1.34 3-3h6c0 1.66 1.34 3 3 3s3-1.34 3-3h2v-5l-3-4zM6 18.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm13.5-9l1.96 2.5H17V9.5h2.5zm-1.5 9c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/></svg>
            <span>{$free_delivery_text nofilter}</span>
        </div>
    {/if}
</div>
