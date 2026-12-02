<?php

/**
 * Removes the default group carrier filter (hook and configuration value).
 *
 * @copyright Copyright (c) 2026 die.internauten.ch GmbH
 * @license   MIT License
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_3_0($module)
{
    $module->unregisterHook('actionFilterDeliveryOptionList');
    Configuration::deleteByName('INTERNAUTENFREEDELIVERYTEXT_DEFAULT_GROUP_ONLY');

    return true;
}
