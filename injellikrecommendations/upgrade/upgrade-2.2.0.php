<?php
/**
 * Injellik Recommendations for PrestaShop.
 *
 * @author    Web-Nest <contact@web-nest.fr>
 * @copyright Web-Nest
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * 2.1.x → 2.2.0: "Recently viewed" placement (added disabled by the merge with the defaults) and option
 * that hides the products a customer has already bought, enabled as on a new install.
 *
 * @param InjellikRecommendations $module
 */
function upgrade_module_2_2_0($module)
{
    if (!Configuration::hasKey(InjellikConfig::HIDE_PURCHASED)) {
        Configuration::updateValue(InjellikConfig::HIDE_PURCHASED, 1);
    }

    return true;
}
