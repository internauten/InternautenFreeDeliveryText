<?php

/**
 * Internauten Free Delivery Text Module
 *
 * Shows a message in the shopping cart with the amount still missing
 * for free delivery (shop setting "Free shipping starts at").
 *
 * @author    die.internauten.ch
 * @copyright Copyright (c) 2026 die.internauten.ch GmbH
 * @license   MIT License
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class InternautenFreeDeliveryText extends Module
{
    private const CONF_ENABLED = 'INTERNAUTENFREEDELIVERYTEXT_ENABLED';
    private const CONF_TEXT = 'INTERNAUTENFREEDELIVERYTEXT_TEXT';
    private const CONF_POSITION = 'INTERNAUTENFREEDELIVERYTEXT_POSITION';
    private const CONF_DEFAULT_GROUP_ONLY = 'INTERNAUTENFREEDELIVERYTEXT_DEFAULT_GROUP_ONLY';
    private const POSITIONS = ['both', 'totals', 'footer'];

    public function __construct()
    {
        $this->name = 'internautenfreedeliverytext';
        $this->tab = 'shipping_logistics';
        $this->version = '1.2.1';
        $this->author = 'die.internauten.ch';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = ['min' => '1.7.0.0', 'max' => _PS_VERSION_];
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Internauten Free Delivery Text');
        $this->description = $this->l('Shows the amount still missing for free delivery in the shopping cart');
        $this->confirmUninstall = $this->l('Are you sure you want to uninstall this module?');
    }

    public function install()
    {
        $defaults = [
            'de' => 'Noch {amount} bis zur kostenlosen Lieferung!',
            'fr' => 'Plus que {amount} pour profiter de la livraison gratuite !',
            'it' => 'Ancora {amount} per la consegna gratuita!',
        ];
        $texts = [];
        foreach (Language::getLanguages(false) as $language) {
            $texts[(int) $language['id_lang']] = $defaults[$language['iso_code']] ?? 'Add {amount} more to get free delivery!';
        }

        return parent::install()
            && $this->registerHook('displayShoppingCartFooter')
            && $this->registerHook('actionFrontControllerSetMedia')
            && $this->registerHook('displayInternautenFreeDeliveryText')
            && Configuration::updateValue(self::CONF_POSITION, 'both')
            && $this->registerHook('actionFilterDeliveryOptionList')
            && Configuration::updateValue(self::CONF_DEFAULT_GROUP_ONLY, 1)
            && Configuration::updateValue(self::CONF_ENABLED, 1)
            && Configuration::updateValue(self::CONF_TEXT, $texts, true);
    }

    public function uninstall()
    {
        return parent::uninstall()
            && Configuration::deleteByName(self::CONF_ENABLED)
            && Configuration::deleteByName(self::CONF_TEXT)
            && Configuration::deleteByName(self::CONF_POSITION)
            && Configuration::deleteByName(self::CONF_DEFAULT_GROUP_ONLY);
    }

    public function getContent()
    {
        $output = '';

        if (Tools::isSubmit('submit' . $this->name)) {
            $texts = [];
            foreach (Language::getLanguages(false) as $language) {
                $idLang = (int) $language['id_lang'];
                $texts[$idLang] = (string) Tools::getValue(self::CONF_TEXT . '_' . $idLang, '');
            }
            Configuration::updateValue(self::CONF_ENABLED, (int) Tools::getValue(self::CONF_ENABLED));
            Configuration::updateValue(self::CONF_DEFAULT_GROUP_ONLY, (int) Tools::getValue(self::CONF_DEFAULT_GROUP_ONLY));
            $position = (string) Tools::getValue(self::CONF_POSITION);
            Configuration::updateValue(self::CONF_POSITION, in_array($position, self::POSITIONS, true) ? $position : 'both');
            Configuration::updateValue(self::CONF_TEXT, $texts, true);
            $output .= $this->displayConfirmation($this->l('Settings updated'));
        }

        return $output . $this->renderForm();
    }

    private function renderForm(): string
    {
        $fields = [
            'form' => [
                'legend' => ['title' => $this->l('Settings'), 'icon' => 'icon-cogs'],
                'input' => [
                    [
                        'type' => 'switch',
                        'label' => $this->l('Enabled'),
                        'name' => self::CONF_ENABLED,
                        'is_bool' => true,
                        'values' => [
                            ['id' => 'on', 'value' => 1, 'label' => $this->l('Yes')],
                            ['id' => 'off', 'value' => 0, 'label' => $this->l('No')],
                        ],
                    ],
                    [
                        'type' => 'switch',
                        'label' => $this->l('Carriers by default group only'),
                        'name' => self::CONF_DEFAULT_GROUP_ONLY,
                        'is_bool' => true,
                        'desc' => $this->l('Offer only carriers assigned to the default group of the customer. PrestaShop normally offers carriers of all groups the customer belongs to.'),
                        'values' => [
                            ['id' => 'grp_on', 'value' => 1, 'label' => $this->l('Yes')],
                            ['id' => 'grp_off', 'value' => 0, 'label' => $this->l('No')],
                        ],
                    ],
                    [
                        'type' => 'select',
                        'label' => $this->l('Position'),
                        'name' => self::CONF_POSITION,
                        'options' => [
                            'query' => [
                                ['id' => 'both', 'name' => $this->l('Between totals and voucher field and below the product list')],
                                ['id' => 'totals', 'name' => $this->l('Between totals and voucher field')],
                                ['id' => 'footer', 'name' => $this->l('Below the product list')],
                            ],
                            'id' => 'id',
                            'name' => 'name',
                        ],
                    ],
                    [
                        'type' => 'text',
                        'lang' => true,
                        'label' => $this->l('Text'),
                        'name' => self::CONF_TEXT,
                        'desc' => $this->l('Use {amount} as placeholder for the missing amount. The threshold is the shop setting "Free shipping starts at" (Shipping > Preferences).'),
                    ],
                ],
                'submit' => ['title' => $this->l('Save')],
            ],
        ];

        $helper = new HelperForm();
        $helper->module = $this;
        $helper->table = $this->table;
        $helper->name_controller = $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = AdminController::$currentIndex . '&configure=' . $this->name;
        $helper->submit_action = 'submit' . $this->name;
        $helper->default_form_language = (int) Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = (int) Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG');

        $languages = Language::getLanguages(false);
        foreach ($languages as &$language) {
            $language['is_default'] = (int) ((int) $language['id_lang'] === $helper->default_form_language);
        }
        unset($language);
        $helper->languages = $languages;

        $helper->fields_value[self::CONF_ENABLED] = (int) Configuration::get(self::CONF_ENABLED);
        $helper->fields_value[self::CONF_POSITION] = $this->getDisplayPosition();
        $helper->fields_value[self::CONF_DEFAULT_GROUP_ONLY] = (int) Configuration::get(self::CONF_DEFAULT_GROUP_ONLY);
        foreach ($languages as $language) {
            $idLang = (int) $language['id_lang'];
            $helper->fields_value[self::CONF_TEXT][$idLang] = (string) Configuration::get(self::CONF_TEXT, $idLang);
        }

        return $helper->generateForm([$fields]);
    }

    public function hookActionFrontControllerSetMedia()
    {
        if ($this->context->controller->php_self === 'cart') {
            $this->context->controller->registerJavascript(
                'modules-' . $this->name . '-cart',
                'modules/' . $this->name . '/views/js/cart.js',
                ['position' => 'bottom', 'priority' => 200]
            );
        }
    }

    /**
     * Group ids that decide which carriers a customer may use: only the default group if the
     * restriction is enabled, otherwise all groups of the customer (PrestaShop behaviour).
     *
     * @return int[]
     */
    private function getCarrierGroupIds(Cart $cart): array
    {
        $customer = new Customer((int) $cart->id_customer);
        if ((int) Configuration::get(self::CONF_DEFAULT_GROUP_ONLY) && Validate::isLoadedObject($customer) && (int) $customer->id_default_group) {
            return [(int) $customer->id_default_group];
        }

        return array_map('intval', $customer->getGroups());
    }

    /**
     * Removes delivery options with carriers that are not assigned to the default group of the customer.
     */
    public function hookActionFilterDeliveryOptionList(&$params)
    {
        if (!(int) Configuration::get(self::CONF_DEFAULT_GROUP_ONLY) || !isset($params['delivery_option_list'], $params['cart'])) {
            return;
        }

        $cart = $params['cart'];
        $customer = new Customer((int) $cart->id_customer);
        if (!Validate::isLoadedObject($customer) || !(int) $customer->id_default_group) {
            return;
        }

        $rows = Db::getInstance()->executeS(
            'SELECT id_carrier FROM `' . _DB_PREFIX_ . 'carrier_group` WHERE id_group = ' . (int) $customer->id_default_group
        ) ?: [];
        $allowed = array_map('intval', array_column($rows, 'id_carrier'));

        foreach ($params['delivery_option_list'] as $idAddress => $options) {
            foreach ($options as $key => $option) {
                foreach (array_keys($option['carrier_list']) as $idCarrier) {
                    if (!in_array((int) $idCarrier, $allowed, true)) {
                        unset($params['delivery_option_list'][$idAddress][$key]);

                        break;
                    }
                }
            }
        }
    }

    public function hookDisplayShoppingCartFooter($params)
    {
        if (!$this->isShownAt('footer')) {
            return '';
        }

        $cart = isset($params['cart']) && $params['cart'] instanceof Cart ? $params['cart'] : $this->context->cart;
        $this->context->smarty->assign('free_delivery_text', $this->buildText($cart));

        return $this->fetch('module:' . $this->name . '/views/templates/hook/displayshoppingcartfooter.tpl');
    }

    /**
     * Custom hook called by the child theme between the cart totals and the voucher field.
     */
    public function hookDisplayInternautenFreeDeliveryText($params)
    {
        if (!$this->isShownAt('totals')) {
            return '';
        }

        $cart = isset($params['cart']) && $params['cart'] instanceof Cart ? $params['cart'] : $this->context->cart;
        $this->context->smarty->assign('free_delivery_text', $this->buildText($cart));

        return $this->fetch('module:' . $this->name . '/views/templates/hook/displayinternautenfreedeliverytext.tpl');
    }

    private function getDisplayPosition(): string
    {
        $position = (string) Configuration::get(self::CONF_POSITION);

        return in_array($position, self::POSITIONS, true) ? $position : 'both';
    }

    private function isShownAt(string $place): bool
    {
        return (bool) Configuration::get(self::CONF_ENABLED)
            && in_array($this->getDisplayPosition(), ['both', $place], true);
    }

    /**
     * Returns the message HTML or an empty string if nothing is to be shown.
     */
    private function buildText(Cart $cart): string
    {
        if (!Validate::isLoadedObject($cart) || !$cart->nbProducts() || $cart->isVirtualCart()) {
            return '';
        }

        // A cart rule with free shipping already makes delivery free.
        if (count($cart->getCartRules(CartRule::FILTER_ACTION_SHIPPING))) {
            return '';
        }

        $currency = new Currency((int) $cart->id_currency);
        // The core always compares tax included totals with the free shipping threshold and the carrier
        // price ranges (also for customer groups that see prices without tax).
        $totalWithoutDiscounts = (float) $cart->getOrderTotal(true, Cart::BOTH_WITHOUT_SHIPPING, null, null, false);
        $totalWithDiscounts = (float) $cart->getOrderTotal(true, Cart::BOTH_WITHOUT_SHIPPING);

        $missingAmounts = [];

        // 1) Global setting "Free shipping starts at", converted to the cart currency.
        $globalThreshold = (float) Configuration::get('PS_SHIPPING_FREE_PRICE');
        if ($globalThreshold > 0) {
            $globalThreshold = (float) Tools::convertPrice($globalThreshold, $currency);
            $missingAmounts[] = $globalThreshold - $totalWithoutDiscounts;
        }

        // 2) Carrier specific price ranges (the core compares them with discounts).
        $carrierThreshold = $this->getCarrierFreeThreshold($cart);
        if ($carrierThreshold !== null) {
            $missingAmounts[] = (float) Tools::convertPrice($carrierThreshold, $currency) - $totalWithDiscounts;
        }

        // No free delivery possible at all, or already reached.
        if (!$missingAmounts) {
            return '';
        }
        $missing = min($missingAmounts);
        if ($missing <= 0) {
            return '';
        }

        // Show the amount the way the customer sees prices: without tax for tax excluded groups.
        if (Product::getTaxCalculationMethod((int) $cart->id_customer) == PS_TAX_EXC) {
            $missing /= 1 + (float) $cart->getAverageProductsTaxRate();
        }

        $template = (string) Configuration::get(self::CONF_TEXT, (int) $this->context->language->id);
        if ($template === '') {
            return '';
        }

        $amount = $this->context->getCurrentLocale()->formatPrice($missing, $currency->iso_code);
        $text = str_replace('{amount}', '<strong>' . $amount . '</strong>', Tools::htmlentitiesUTF8($template));

        return $text;
    }

    /**
     * Lowest cart total (default currency) from which a carrier available to this cart delivers for free,
     * based on its price ranges in the delivery zone: a range with delivery price 0, or any range of a carrier
     * flagged "free" (the range then limits when the carrier is offered). Carriers without price ranges
     * (e.g. pick-up) and weight based carriers are ignored. Returns null if there is none.
     */
    private function getCarrierFreeThreshold(Cart $cart): ?float
    {
        $idZone = $cart->id_address_delivery
            ? (int) Address::getZoneById((int) $cart->id_address_delivery)
            : (int) $this->context->country->id_zone;
        if (!$idZone) {
            return null;
        }

        $groups = $this->getCarrierGroupIds($cart);
        if (!$groups) {
            return null;
        }

        $sql = new DbQuery();
        $sql->select('c.id_carrier, c.id_reference, MIN(r.delimiter1) AS threshold');
        $sql->from('carrier', 'c');
        $sql->innerJoin('carrier_shop', 'cs', 'cs.id_carrier = c.id_carrier AND cs.id_shop = ' . (int) $cart->id_shop);
        $sql->innerJoin('carrier_zone', 'cz', 'cz.id_carrier = c.id_carrier AND cz.id_zone = ' . $idZone);
        $sql->innerJoin('carrier_group', 'cg', 'cg.id_carrier = c.id_carrier AND cg.id_group IN (' . implode(',', $groups) . ')');
        $sql->innerJoin('delivery', 'd', 'd.id_carrier = c.id_carrier AND d.id_zone = ' . $idZone . ' AND (d.price = 0 OR c.is_free = 1) AND d.id_range_price IS NOT NULL');
        $sql->innerJoin('range_price', 'r', 'r.id_range_price = d.id_range_price');
        $sql->where('c.active = 1 AND c.deleted = 0 AND c.shipping_method = ' . (int) Carrier::SHIPPING_METHOD_PRICE);
        $maxWeight = (float) $cart->getTotalWeight();
        $sql->where('(c.max_weight = 0 OR c.max_weight >= ' . $maxWeight . ')');
        $sql->groupBy('c.id_carrier');

        $rows = Db::getInstance()->executeS($sql) ?: [];
        if (!$rows) {
            return null;
        }

        // Products may be restricted to certain carriers: the carrier must be allowed for all of them.
        $restrictions = [];
        foreach ($cart->getProducts() as $product) {
            $references = Db::getInstance()->executeS(
                'SELECT id_carrier_reference FROM `' . _DB_PREFIX_ . 'product_carrier`
                 WHERE id_product = ' . (int) $product['id_product'] . ' AND id_shop = ' . (int) $cart->id_shop
            ) ?: [];
            if ($references) {
                $restrictions[] = array_map('intval', array_column($references, 'id_carrier_reference'));
            }
        }

        $threshold = null;
        foreach ($rows as $row) {
            foreach ($restrictions as $allowed) {
                if (!in_array((int) $row['id_reference'], $allowed, true)) {
                    continue 2;
                }
            }
            $value = (float) $row['threshold'];
            if ($threshold === null || $value < $threshold) {
                $threshold = $value;
            }
        }

        return $threshold;
    }
}
