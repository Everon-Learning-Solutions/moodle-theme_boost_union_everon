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
 * Tenant flavour callbacks and the retired runtime rewriter.
 *
 * @package    theme_boost_union_everon
 * @copyright  2026 Project Theme / Jason Dorey
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost_union_everon;

require_once(__DIR__ . '/../lib.php');

/**
 * Covers the Boost Union flavour callbacks and the absence of the runtime patcher.
 *
 * @package    theme_boost_union_everon
 * @copyright  2026 Project Theme / Jason Dorey
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class flavour_callbacks_test extends \advanced_testcase {

    /**
     * Matching off still yields a stable cache fragment so keys do not collapse onto stock entries.
     */
    public function test_cache_key_fragment_when_matching_disabled(): void {
        $this->resetAfterTest();
        set_config('enablemutmscompatibility', 0, 'theme_boost_union_everon');

        $this->assertSame('t0', theme_boost_union_everon_extend_flavour_cache_key());
    }

    /**
     * A flavour does not match a tenant while MuTMS compatibility is off.
     */
    public function test_flavour_applies_false_when_matching_disabled(): void {
        $this->resetAfterTest();
        set_config('enablemutmscompatibility', 0, 'theme_boost_union_everon');

        $flavour = (object) ['id' => 5];
        $this->assertFalse(theme_boost_union_everon_flavour_applies($flavour));
    }

    /**
     * An empty flavour id never matches, even if the rest of the predicate were reached.
     */
    public function test_flavour_applies_false_without_id(): void {
        $this->resetAfterTest();
        $this->assertFalse(theme_boost_union_everon_flavour_applies((object) []));
    }

    /**
     * The installed Boost Union file must call the generic callbacks and must not embed Everon.
     */
    public function test_flavourslib_calls_callbacks_and_not_everon(): void {
        global $CFG;

        $path = $CFG->dirroot . '/theme/boost_union/flavours/flavourslib.php';
        $this->assertFileIsReadable($path);
        $contents = file_get_contents($path);
        $this->assertIsString($contents);
        $this->assertStringContainsString("get_plugins_with_function('extend_flavour_cache_key'", $contents);
        $this->assertStringContainsString("get_plugins_with_function('flavour_applies'", $contents);
        $this->assertStringNotContainsString('theme_boost_union_everon\\local\\flavours', $contents);
        $this->assertStringNotContainsString('Everon MuTMS tenant flavours (local hook)', $contents);
    }

    /**
     * Everon no longer ships the runtime rewriter.
     */
    public function test_runtime_rewriter_removed(): void {
        global $CFG;

        $root = $CFG->dirroot . '/theme/boost_union_everon';
        $this->assertFileDoesNotExist($root . '/classes/local/boost_union_flavour_hook.php');
        $this->assertFileDoesNotExist($root . '/classes/local/hook/after_config.php');

        $lib = file_get_contents($root . '/lib.php');
        $this->assertIsString($lib);
        $this->assertStringContainsString('function theme_boost_union_everon_extend_flavour_cache_key', $lib);
        $this->assertStringContainsString('function theme_boost_union_everon_flavour_applies', $lib);
        $this->assertStringNotContainsString('ensure_applied_if_needed', $lib);
        $this->assertStringNotContainsString('shell_exec', $lib);

        $hooks = file_get_contents($root . '/db/hooks.php');
        $this->assertIsString($hooks);
        $this->assertStringNotContainsString('after_config::callback', $hooks);
    }
}
