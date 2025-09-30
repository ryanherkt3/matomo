<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\QuickStats;

use Piwik\Access;
use Piwik\Piwik;

class QuickStats extends \Piwik\Plugin
{
    public function registerEvents()
    {
        return [
            'Template.pageFooter' => 'renderQuickStatsSection',
        ];
    }

    public function renderQuickStatsSection(&$out)
    {
        // Only render the section if the user is logged in and we are not on the Login module
        $isLoggedIn = Access::getInstance()->getLogin();
        $module = Piwik::getModule();

        if ($isLoggedIn && $module !== 'Login') {
            $out .= '<div id="quickStats"></div>';
        }        
    }
}
