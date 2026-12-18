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
 * Privacy provider for ChemJax TinyMCE plugin.
 *
 * @package    tiny_chemjax
 * @copyright  2018 Kenichi Miura (miura-k@tokyo-kasei.ac.jp)
 * @copyright  2026 Adam Jenkins <adam@wisecat.net>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace tiny_chemjax\privacy;

use core_privacy\local\metadata\collection;

/**
 * Privacy provider for tiny_chemjax.
 *
 * @package    tiny_chemjax
 * @copyright  2018 Kenichi Miura (miura-k@tokyo-kasei.ac.jp)
 * @copyright  2026 Adam Jenkins <adam@wisecat.net>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements \core_privacy\local\metadata\provider {
    /**
     * Describe the data this plugin sends out. Nothing is stored; the compound lookup sends the
     * name the author types from the author's browser to PubChem, and the browser's request also
     * reveals its IP address and this site's address (Origin header).
     *
     * @param collection $collection
     * @return collection
     */
    public static function get_metadata(collection $collection): collection {
        $collection->add_external_location_link('pubchem', [
            'compoundname' => 'privacy:metadata:pubchem:compoundname',
            'ipaddress' => 'privacy:metadata:pubchem:ipaddress',
            'siteaddress' => 'privacy:metadata:pubchem:siteaddress',
        ], 'privacy:metadata:pubchem');
        return $collection;
    }
}
