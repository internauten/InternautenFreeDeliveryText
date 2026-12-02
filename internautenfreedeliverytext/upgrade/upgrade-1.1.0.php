<?php

/**
 * Registers the totals hook and sets the default display position.
 *
 * @copyright Copyright (c) 2026 die.internauten.ch GmbH
 * @license   MIT License
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_1_0($module)
{
    return $module->registerHook('displayInternautenFreeDeliveryText')
        && Configuration::updateValue('INTERNAUTENFREEDELIVERYTEXT_POSITION', 'both');
}
