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
 * Launch Pad URL allow-list.
 *
 * @package    theme_boost_union_everon
 * @copyright  2026 Project Theme / Jason Dorey
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_boost_union_everon;

require_once(__DIR__ . '/../locallib.php');

/**
 * Covers theme_boost_union_everon_launchpad_sanitize_url().
 *
 * @package    theme_boost_union_everon
 * @copyright  2026 Project Theme / Jason Dorey
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class launchpad_url_test extends \advanced_testcase {

    /**
     * URLs that must not become a Launch Pad link.
     *
     * @return array<string, array{0: string}>
     */
    public static function rejected_url_provider(): array {
        return [
            'empty' => [''],
            'whitespace' => ['   '],
            'javascript' => ['javascript:alert(1)'],
            'javascript mixed case' => ['  JavaScript:alert(1)'],
            'data' => ['data:text/html,hi'],
            'vbscript' => ['vbscript:msgbox(1)'],
            'protocol relative' => ['//evil.example/admin'],
            'off site absolute' => ['https://evil.example/admin/search.php'],
            'no leading slash' => ['admin/search.php'],
            'backslash' => ['/admin\\search.php'],
        ];
    }

    /**
     * Dangerous and off-site values are dropped.
     *
     * @param string $raw
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('rejected_url_provider')]
    public function test_rejected_urls(string $raw): void {
        $this->resetAfterTest();
        $this->assertNull(theme_boost_union_everon_launchpad_sanitize_url($raw));
    }

    /**
     * A same-site path is kept and resolved against wwwroot.
     */
    public function test_site_relative_path_is_accepted(): void {
        global $CFG;
        $this->resetAfterTest();

        $url = theme_boost_union_everon_launchpad_sanitize_url('  /admin/search.php  ');
        $this->assertInstanceOf(\core\url::class, $url);
        $this->assertSame(
            (new \core\url('/admin/search.php'))->out(false),
            $url->out(false)
        );
        $this->assertStringStartsWith(rtrim($CFG->wwwroot, '/'), $url->out(false));
    }

    /**
     * An absolute URL is kept only when it is this site.
     */
    public function test_same_site_absolute_url_is_accepted(): void {
        global $CFG;
        $this->resetAfterTest();

        $raw = rtrim($CFG->wwwroot, '/') . '/my/courses.php';
        $url = theme_boost_union_everon_launchpad_sanitize_url($raw);
        $this->assertInstanceOf(\core\url::class, $url);
        $this->assertSame((new \core\url($raw))->out(false), $url->out(false));
    }

    /**
     * A host that merely begins with this site's host is still off-site.
     */
    public function test_wwwroot_prefix_lookalike_is_rejected(): void {
        global $CFG;
        $this->resetAfterTest();

        $lookalike = rtrim($CFG->wwwroot, '/') . '.evil.example/admin';
        $this->assertNull(theme_boost_union_everon_launchpad_sanitize_url($lookalike));
    }
}
