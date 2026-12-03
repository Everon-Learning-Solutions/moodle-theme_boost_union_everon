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
 * Theme Everon - Version file
 *
 * Boost Union child theme for Project Theme (Jason Dorey).
 * Scaffolded from moodle-theme_boost_union_child.
 *
 * @package    theme_boost_union_everon
 * @copyright  2026 Project Theme / Jason Dorey
 * @copyright  2023 Daniel Poggenpohl <daniel.poggenpohl@fernuni-hagen.de> and Alexander Bias <bias@alexanderbias.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'theme_boost_union_everon';
$plugin->version = 2026120300;
$plugin->release = 'v5.3-r45';
$plugin->requires = 2026100500; // Moodle 5.3.
$plugin->supported = [503, 503];
$plugin->maturity = MATURITY_STABLE;
// Minimum Boost Union is 2026100501 (https://github.com/moodle-an-hochschulen/moodle-theme_boost_union).
// The v5.3-r1 tag is 2026100500 and is not enough. v5.3-r2 (2026100502) is the first release that satisfies this.
// Tenant flavours use Boost Union callbacks extend_flavour_cache_key and flavour_applies
// (patches/upstream/boost-union-flavour-callbacks.patch). Everon does not rewrite flavourslib.php.
$plugin->dependencies = ['theme_boost_union' => 2026100501];
