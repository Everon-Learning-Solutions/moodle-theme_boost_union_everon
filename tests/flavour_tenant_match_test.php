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
 * MuTMS tenant flavour matching.
 *
 * @package    theme_boost_union_everon
 * @copyright  2026 Project Theme / Jason Dorey
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost_union_everon;

require_once(__DIR__ . '/../lib.php');
require_once(__DIR__ . '/fixtures/mutenancy_double.php');

use theme_boost_union_everon\local\flavours;
use theme_boost_union_everon\tests\tenant_double;

/**
 * Covers applies_to_active_tenant() once a tenant is actually active.
 *
 * The removed ensure_applied() rewriter is not exercised here.
 *
 * @package    theme_boost_union_everon
 * @copyright  2026 Project Theme / Jason Dorey
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class flavour_tenant_match_test extends \advanced_testcase {

    /**
     * Reset config, database rows, and the tenancy double.
     */
    public function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        if (!tenant_double::controls()) {
            $this->markTestSkipped('tool_mutenancy is installed, so this test cannot drive the current tenant.');
        }
        tenant_double::reset();
    }

    /**
     * A flavour mapped to the active tenant applies.
     */
    public function test_flavour_applies_when_active_tenant_is_mapped(): void {
        $this->enable_matching(7);
        flavours::save_apply(5, true, [7, 8]);

        $this->assertTrue(theme_boost_union_everon_flavour_applies((object) ['id' => 5]));
        $this->assertSame('t7', theme_boost_union_everon_extend_flavour_cache_key());
    }

    /**
     * A flavour mapped to other tenants does not apply.
     */
    public function test_flavour_does_not_apply_to_a_different_tenant(): void {
        $this->enable_matching(9);
        flavours::save_apply(5, true, [7, 8]);

        $this->assertFalse(theme_boost_union_everon_flavour_applies((object) ['id' => 5]));
        $this->assertSame('t9', theme_boost_union_everon_extend_flavour_cache_key());
    }

    /**
     * A stored row with the apply flag off does not match.
     */
    public function test_flavour_does_not_apply_when_flag_is_off(): void {
        global $DB;
        $this->enable_matching(7);
        $DB->insert_record('theme_boost_union_everon_flavour_apply', (object) [
            'flavourid' => 5,
            'applytotenants' => 0,
            'applytotenants_ids' => json_encode([7]),
        ]);

        $this->assertFalse(flavours::applies_to_active_tenant((object) ['id' => 5]));
    }

    /**
     * Unreadable tenant ids do not match.
     */
    public function test_flavour_does_not_apply_when_ids_are_not_json(): void {
        global $DB;
        $this->enable_matching(7);
        $DB->insert_record('theme_boost_union_everon_flavour_apply', (object) [
            'flavourid' => 5,
            'applytotenants' => 1,
            'applytotenants_ids' => '{not-json',
        ]);

        $this->assertFalse(flavours::applies_to_active_tenant((object) ['id' => 5]));
    }

    /**
     * No active tenant means no match, and the cache fragment stays t0.
     */
    public function test_no_match_without_an_active_tenant(): void {
        $this->enable_matching(0);
        flavours::save_apply(5, true, [7]);

        $this->assertFalse(theme_boost_union_everon_flavour_applies((object) ['id' => 5]));
        $this->assertSame('t0', theme_boost_union_everon_extend_flavour_cache_key());
    }

    /**
     * Turn on Everon compatibility and point the tenancy double at a tenant.
     *
     * @param int $tenantid
     */
    private function enable_matching(int $tenantid): void {
        set_config('enablemutmscompatibility', 'yes', 'theme_boost_union_everon');
        tenant_double::$active = true;
        tenant_double::$tenantid = $tenantid;
    }
}
