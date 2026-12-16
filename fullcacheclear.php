<?php
/**
 * Full Cache Clear for PrestaShop
 *
 * The back-office "Clear cache" button does not clear APCu or OPcache.
 * This module adds a button that clears Smarty, the combined theme CSS/JS,
 * the PrestaShop object cache, APCu and OPcache - from the web server's own
 * PHP process, so the shop really sees the change.
 * Back office only, no overrides, no database tables.
 *
 * @author    anjasshop.ch
 * @copyright 2026 anjasshop.ch
 * @license   https://opensource.org/licenses/MIT MIT License
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class Fullcacheclear extends Module
{
    public function __construct()
    {
        $this->name = 'fullcacheclear';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'anjasshop.ch';
        $this->need_instance = 0;
        $this->bootstrap = true;
        parent::__construct();

        $this->displayName = $this->l('Full Cache Clear');
        $this->description = $this->l('One button that also clears APCu and OPcache, which the back-office "Clear cache" button leaves untouched.');
        $this->ps_versions_compliancy = array('min' => '9.0.0', 'max' => _PS_VERSION_);
    }

    public function getContent()
    {
        $out = '';
        if (Tools::isSubmit('submitFullCacheClear')) {
            $out .= $this->displayConfirmation(implode('<br>', $this->clearAll()));
        }

        $action = $this->context->link->getAdminLink('AdminModules', true, array(), array('configure' => $this->name));

        return $out . '<div class="panel"><h3>' . $this->displayName . '</h3>'
            . '<p>' . $this->l('Clears in one go:') . '</p><ul>'
            . '<li>' . $this->l('Smarty templates and template cache') . '</li>'
            . '<li>' . $this->l('Combined theme CSS/JS (CCC)') . '</li>'
            . '<li>' . $this->l('PrestaShop object cache (whatever caching system is configured)') . '</li>'
            . '<li>' . $this->l('APCu') . ' – ' . $this->status(function_exists('apcu_clear_cache')) . '</li>'
            . '<li>' . $this->l('OPcache') . ' – ' . $this->status(function_exists('opcache_reset')) . '</li>'
            . '</ul><p class="help-block">' . $this->l('The Symfony container cache (var/cache) is deliberately not deleted: removing it while customers are browsing can cause errors. Use the core button for that, ideally in maintenance mode.') . '</p>'
            . '<form method="post" action="' . htmlspecialchars($action, ENT_QUOTES) . '">'
            . '<button type="submit" name="submitFullCacheClear" class="btn btn-primary"><i class="process-icon-delete"></i> ' . $this->l('Clear everything now') . '</button>'
            . '</form>'
            . '<p style="margin-top:15px">Free module by <a href="https://www.anjasshop.ch" target="_blank" rel="noopener">anjasshop.ch</a></p></div>';
    }

    private function status($available)
    {
        return $available ? $this->l('available') : $this->l('not installed on this server');
    }

    private function clearAll()
    {
        $done = array();

        Tools::clearSmartyCache();
        $done[] = $this->l('Smarty cleared');

        Media::clearCache();
        $done[] = $this->l('Theme CSS/JS cleared');

        // Only when caching is switched on: Cache::getInstance() would otherwise still
        // connect to the configured system (e.g. a shared Memcached) and flush it.
        if (defined('_PS_CACHE_ENABLED_') && _PS_CACHE_ENABLED_) {
            try {
                Cache::getInstance()->flush();
                $done[] = $this->l('Object cache cleared');
            } catch (Throwable $e) {
                $done[] = $this->l('Object cache: error') . ' – ' . htmlspecialchars($e->getMessage());
            }
        } else {
            $done[] = $this->l('Object cache is switched off – nothing to clear');
        }

        if (function_exists('apcu_clear_cache')) {
            $done[] = apcu_clear_cache() ? $this->l('APCu cleared') : $this->l('APCu: error');
        }
        if (function_exists('opcache_reset')) {
            $done[] = opcache_reset() ? $this->l('OPcache cleared') : $this->l('OPcache: disabled or restricted');
        }

        return $done;
    }
}
