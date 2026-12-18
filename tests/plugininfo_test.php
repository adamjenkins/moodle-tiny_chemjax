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

namespace tiny_chemjax;

/**
 * Tests for the ChemJax TinyMCE plugin info.
 *
 * @package    tiny_chemjax
 * @category   test
 * @copyright  2026 Adam Jenkins <adam@wisecat.net>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \tiny_chemjax\plugininfo
 */
final class plugininfo_test extends \advanced_testcase {
    /**
     * The button is offered only where the ChemJax filter will draw what is inserted.
     */
    public function test_enabled_only_where_filter_is_active(): void {
        global $CFG;
        require_once($CFG->libdir . '/filterlib.php');
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course(['summary' => '']);
        $context = \context_course::instance($course->id);

        filter_set_global_state('chemjax', TEXTFILTER_ON);
        $this->assertTrue(plugininfo::is_enabled($context, [], []));

        filter_set_local_state('chemjax', $context->id, TEXTFILTER_OFF);
        $this->assertFalse(plugininfo::is_enabled($context, [], []));

        filter_set_global_state('chemjax', TEXTFILTER_DISABLED);
        $this->assertFalse(plugininfo::is_enabled(\context_system::instance(), [], []));
    }

    /**
     * A user without tiny/chemjax:use gets no button, even where the filter is on.
     */
    public function test_not_enabled_without_capability(): void {
        global $CFG, $DB;
        require_once($CFG->libdir . '/filterlib.php');
        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course(['summary' => '']);
        $context = \context_course::instance($course->id);
        filter_set_global_state('chemjax', TEXTFILTER_ON);
        $user = $this->getDataGenerator()->create_and_enrol($course, 'editingteacher');
        $this->setUser($user);
        $this->assertTrue(plugininfo::is_enabled($context, [], []));

        $roleid = $DB->get_field('role', 'id', ['shortname' => 'user'], MUST_EXIST);
        assign_capability('tiny/chemjax:use', CAP_PROHIBIT, $roleid, \context_system::instance()->id, true);
        $this->assertFalse(plugininfo::is_enabled($context, [], []));
    }

    /**
     * The editor gets the bond length and the PubChem switch, and nothing about MathJax.
     */
    public function test_configuration(): void {
        $this->resetAfterTest();
        $context = \context_system::instance();
        $config = plugininfo::get_plugin_configuration_for_context($context, [], []);
        $this->assertSame(['bondlen' => 20, 'pubchem' => true], $config);

        set_config('pubchemlookup', '0', 'tiny_chemjax');
        set_config('bondlen', '30', 'filter_chemjax');
        $config = plugininfo::get_plugin_configuration_for_context($context, [], []);
        $this->assertSame(['bondlen' => 30, 'pubchem' => false], $config);
    }
}
