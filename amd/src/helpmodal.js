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
 * Tiny ChemJax notation help dialog: a translated cheat-sheet of the ChemJax
 * notation, rendered from templates/help.mustache with all section strings
 * (titles, examples, and HTML-bearing bodies) resolved up front.
 *
 * @module      tiny_chemjax/helpmodal
 * @copyright   2018 Kenichi Miura (miura-k@tokyo-kasei.ac.jp)
 * @copyright   2026 Adam Jenkins <adam@wisecat.net>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Modal from 'core/modal';
import ModalEvents from 'core/modal_events';
import {getStrings} from 'core/str';
import {draw} from 'filter_chemjax/engine';

// Sections whose example is drawn live with the ChemJax engine (02 and 03 explain syntax only).
const SECTIONS = [
    {n: '01', live: true}, {n: '02', live: false}, {n: '03', live: false},
    {n: '04', live: true}, {n: '05', live: true}, {n: '06', live: true},
    {n: '07', live: true}, {n: '08', live: true}, {n: '09', live: true},
    {n: '10', live: true}, {n: '11', live: true}, {n: '12', live: true},
    {n: '13', live: true}, {n: '14', live: true}, {n: '15', live: true},
];
// Sections that have a body string (others render title + example only).
const HASBODY = new Set(['02', '03', '10', '12', '13', '14', '15']);

class ChemjaxHelpModal extends Modal {
    static TYPE = 'tiny_chemjax/help';
    static TEMPLATE = 'tiny_chemjax/help';

    configure(modalConfig) {
        modalConfig.show = true;
        modalConfig.removeOnClose = true;
        modalConfig.large = true;
        super.configure(modalConfig);
    }
}
ChemjaxHelpModal.registerModalType();

/**
 * Open the ChemJax notation cheat-sheet: each example drawn live, with a button that puts it
 * in the editor dialog.
 *
 * @param {Function} [onUse] called with an example's notation when its "Use" button is pressed
 * @returns {Promise<void>}
 */
export const showHelp = async(onUse) => {
    const requests = [];
    SECTIONS.forEach(({n}) => {
        requests.push({key: `help_sec${n}_title`, component: 'tiny_chemjax'});
        requests.push({key: `help_sec${n}_example`, component: 'tiny_chemjax'});
        if (HASBODY.has(n)) {
            requests.push({key: `help_sec${n}_body`, component: 'tiny_chemjax'});
        }
    });
    const strings = await getStrings(requests);
    let i = 0;
    const sections = SECTIONS.map(({n, live}) => {
        const title = strings[i++];
        const example = strings[i++];
        const body = HASBODY.has(n) ? strings[i++] : '';
        return {title, example, body, live, canuse: live && !!onUse};
    });
    const modal = await ChemjaxHelpModal.create({templateContext: {sections}});
    const root = modal.getRoot()[0];
    root.querySelectorAll('.tiny_chemjax_help_draw[data-notation]').forEach((box) => {
        const m = /^\\cjx\{([\s\S]*)\}$/.exec(box.dataset.notation.trim());
        try {
            const {svg} = draw(m ? m[1] : box.dataset.notation, {bondem: 1.9});
            box.appendChild(svg);
        } catch (e) {
            box.remove();
        }
    });
    root.addEventListener('click', (e) => {
        const use = e.target.closest('[data-action="useexample"]');
        if (use && onUse) {
            e.preventDefault();
            onUse(use.dataset.example);
            modal.destroy();
        }
    });
    modal.getRoot().on(ModalEvents.hidden, () => modal.destroy());
};
