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
 * Test double for MuTMS tenancy, used only when tool_mutenancy is not installed.
 *
 * @package    theme_boost_union_everon
 * @copyright  2026 Project Theme / Jason Dorey
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost_union_everon\tests {

defined('MOODLE_INTERNAL') || die();

/**
 * Holds the active-tenant inputs read by the Everon flavour predicate.
 */
final class tenant_double {
    /** @var bool Whether mutenancy_is_active() should return true. */
    public static bool $active = false;

    /** @var int Current tenant id. Zero means no active tenant. */
    public static int $tenantid = 0;

    /** @var bool True when this file defined mutenancy_is_active(). */
    public static bool $ownsfunction = false;

    /** @var bool True when this file defined tool_mutenancy\local\tenancy. */
    public static bool $ownsclass = false;

    /**
     * Clear the tenant inputs. Ownership flags stay set.
     */
    public static function reset(): void {
        self::$active = false;
        self::$tenantid = 0;
    }

    /**
     * Whether this process is driving tenancy through the double.
     *
     * @return bool
     */
    public static function controls(): bool {
        return self::$ownsfunction && self::$ownsclass;
    }
}
}

namespace {
    if (!function_exists('mutenancy_is_active')) {
        /**
         * Stand-in for the MuTMS lib.php function.
         *
         * @return bool
         */
        function mutenancy_is_active(): bool {
            return \theme_boost_union_everon\tests\tenant_double::$active;
        }
        \theme_boost_union_everon\tests\tenant_double::$ownsfunction = true;
    }
}

namespace tool_mutenancy\local {

if (!class_exists(\tool_mutenancy\local\tenancy::class)) {
    /**
     * Stand-in for the MuTMS current-tenant lookup.
     */
    class tenancy {
        /**
         * Current tenant id from the test double.
         *
         * @return int
         */
        public static function get_current_tenantid(): int {
            return \theme_boost_union_everon\tests\tenant_double::$tenantid;
        }
    }
    \theme_boost_union_everon\tests\tenant_double::$ownsclass = true;
}
}
