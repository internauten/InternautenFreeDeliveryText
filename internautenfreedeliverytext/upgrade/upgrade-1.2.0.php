<?php

/**
 * Registers the delivery option filter hook and enables the default group restriction.
 *
 * @copyright Copyright (c) 2026 die.internauten.ch GmbH
 * @license   MIT License
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_2_0($module)
{
    return $module->registerHook('actionFilterDeliveryOptionList')
        && Configuration::updateValue('INTERNAUTENFREEDELIVERYTEXT_DEFAULT_GROUP_ONLY', 1);
}
