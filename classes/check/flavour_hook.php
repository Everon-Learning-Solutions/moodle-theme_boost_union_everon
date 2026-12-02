<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Status check: Boost Union child-theme flavour callbacks.
 *
 * Reads flavourslib.php only. It does not write the file or invoke a shell.
 *
 * @package    theme_boost_union_everon
 * @copyright  2026 Project Theme / Jason Dorey
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost_union_everon\check;

use core\check\result;

/**
 * Reports whether Boost Union asks child themes which flavour applies.
 */
class flavour_hook extends \core\check\check {

    /**
     * Action link to Everon MuTMS settings (where tenant flavours are configured).
     *
     * @return \action_link|null
     */
    public function get_action_link(): ?\action_link {
        return new \action_link(
            new \moodle_url('/admin/settings.php', [
                'section' => 'theme_boost_union_everon',
                'activetab' => 'theme_boost_union_everon_mutms',
            ]),
            get_string('mutmstab', 'theme_boost_union_everon')
        );
    }

    /**
     * Return result. Never rewrites flavourslib.php.
     *
     * @return result
     */
    public function get_result(): result {
        global $CFG;

        $path = $CFG->dirroot . '/theme/boost_union/flavours/flavourslib.php';
        if (!is_readable($path)) {
            return new result(
                result::INFO,
                get_string('checkflavourhookmissingbu', 'theme_boost_union_everon'),
                get_string('checkflavourhookmissingbu_details', 'theme_boost_union_everon')
            );
        }

        $contents = file_get_contents($path);
        if ($contents === false) {
            return new result(
                result::INFO,
                get_string('checkflavourhookmissingbu', 'theme_boost_union_everon'),
                get_string('checkflavourhookmissingbu_details', 'theme_boost_union_everon')
            );
        }

        if (str_contains($contents, 'Everon MuTMS tenant flavours (local hook)') ||
                str_contains($contents, '\\theme_boost_union_everon\\local\\flavours')) {
            return new result(
                result::WARNING,
                get_string('checkflavourhooklegacy', 'theme_boost_union_everon'),
                get_string('checkflavourhooklegacy_details', 'theme_boost_union_everon')
            );
        }

        $hascallbacks = str_contains($contents, "get_plugins_with_function('extend_flavour_cache_key'")
            && str_contains($contents, "get_plugins_with_function('flavour_applies'");
        $everonanswers = function_exists('theme_boost_union_everon_extend_flavour_cache_key')
            && function_exists('theme_boost_union_everon_flavour_applies');

        if (!$hascallbacks || !$everonanswers) {
            return new result(
                result::WARNING,
                get_string('checkflavourhookmissing', 'theme_boost_union_everon'),
                get_string('checkflavourhookmissing_details', 'theme_boost_union_everon')
            );
        }

        return new result(
            result::OK,
            get_string('checkflavourhookok', 'theme_boost_union_everon'),
            get_string('checkflavourhookok_details', 'theme_boost_union_everon')
        );
    }
}
