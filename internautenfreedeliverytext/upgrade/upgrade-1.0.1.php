<?php

/**
 * Registers the front office media hook that loads the cart refresh script.
 *
 * @copyright Copyright (c) 2026 die.internauten.ch GmbH
 * @license   MIT License
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_1_0_1($module)
{
    return $module->registerHook('actionFrontControllerSetMedia');
}
