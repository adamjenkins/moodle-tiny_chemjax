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
 * Tiny ChemJax UI: the dialog with a live renderer preview, and insert/edit.
 *
 * @module      tiny_chemjax/ui
 * @copyright   2018 Kenichi Miura (miura-k@tokyo-kasei.ac.jp)
 * @copyright   2026 Adam Jenkins <adam@wisecat.net>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import ChemjaxModal from 'tiny_chemjax/modal';
import ModalEvents from 'core/modal_events';
import Notification from 'core/notification';
import {getBondlen, getMathjaxUrl, getRendererUrl, isPubchemEnabled} from 'tiny_chemjax/options';
import {showHelp} from 'tiny_chemjax/helpmodal';
import {getString} from 'core/str';
import * as PubChem from 'tiny_chemjax/pubchem';

const DEBOUNCE_MS = 300;

/**
 * Insert a notation snippet at the cursor of the source textarea, replacing any selection.
 *
 * An empty textarea first gets a \cjx{} wrapper so the snippet lands inside it. A bond token
 * typed straight after an atom gets a separating space, as the notation expects ("CH_3 -CH_3").
 *
 * @param {HTMLTextAreaElement} textarea
 * @param {String} snippet The text to insert.
 * @param {Number} caret Cursor offset within the snippet after inserting; -1 puts it at the end.
 * @param {Boolean} isbond Whether the snippet is a bond token (may need a leading space).
 */
const insertSnippet = (textarea, snippet, caret, isbond) => {
    if (textarea.value.trim() === '') {
        textarea.value = '\\cjx{}';
        textarea.setSelectionRange(5, 5);
    }
    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const before = textarea.value.slice(0, start);
    let text = snippet;
    let offset = caret >= 0 ? caret : snippet.length;
    if (isbond && before !== '' && !/[\s{(]$/.test(before)) {
        text = ' ' + text;
        offset += 1;
    }
    textarea.setRangeText(text, start, end, 'end');
    const pos = start + offset;
    textarea.focus();
    textarea.setSelectionRange(pos, pos);
};

/**
 * Open the ChemJax dialog for the current editor.
 *
 * @param {TinyMCE} editor
 */
export const handleAction = async(editor) => {
    const selected = editor.selection.getContent({format: 'text'});
    const isupdating = selected.includes('\\cjx');

    const modal = await ChemjaxModal.create({
        templateContext: {
            elementid: editor.id,
            source: isupdating ? selected : '',
            isupdating,
            rendererurl: getRendererUrl(editor),
            pubchem: isPubchemEnabled(editor),
        },
    });

    const rootJQ = await modal.getRoot();
    const root = rootJQ[0];
    const textarea = root.querySelector('.tiny_chemjax_source');
    const iframe = root.querySelector('.tiny_chemjax_preview');

    const send = () => {
        if (textarea.value.trim() !== '') {
            iframe.contentWindow.postMessage({type: 'chemjax-render', tex: textarea.value}, window.location.origin);
        }
    };

    iframe.addEventListener('load', () => {
        iframe.contentWindow.postMessage({
            type: 'chemjax-config',
            mathjaxurl: getMathjaxUrl(editor),
            bondlen: getBondlen(editor),
        }, window.location.origin);
        send();
    });

    let timer = null;
    textarea.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(send, DEBOUNCE_MS);
    });

    const onHeight = (e) => {
        if (e.origin === window.location.origin && e.source === iframe.contentWindow
                && e.data && e.data.type === 'chemjax-height') {
            iframe.style.height = Math.max(150, e.data.height + 16) + 'px';
        }
    };
    window.addEventListener('message', onHeight);

    // The dialog can close via Save, Cancel, the backdrop, or Escape - core/modal routes all of
    // those through modal:destroyed (removeOnClose is set in modal.js). Cleaning up there, rather
    // than only in the save handler below, avoids leaking the window message listener and pending
    // debounce timer across dialog opens regardless of how the user closed it.
    rootJQ.on(ModalEvents.destroyed, () => {
        clearTimeout(timer);
        window.removeEventListener('message', onHeight);
    });

    // Refresh the preview straight away (templates) or through the debounced path (snippets).
    const refreshNow = () => {
        clearTimeout(timer);
        send();
    };

    // PubChem lookup: name -> 2-D structure -> notation, shown in the preview straight away.
    const compound = root.querySelector('.tiny_chemjax_compound');
    const status = root.querySelector('.tiny_chemjax_lookupstatus');
    const lookup = async() => {
        const name = compound.value.trim();
        if (name === '') {
            compound.focus();
            return;
        }
        status.className = 'small mt-1 tiny_chemjax_lookupstatus text-muted';
        status.textContent = await getString('lookupsearching', 'tiny_chemjax', name);
        try {
            const {record, cid} = await PubChem.lookup(name);
            const tex = PubChem.toCjx(record);
            if (tex === '') {
                throw new Error('notfound');
            }
            textarea.value = tex;
            refreshNow();
            const iupac = PubChem.property(record, 'IUPAC Name', 'Preferred');
            const formula = PubChem.property(record, 'Molecular Formula');
            status.className = 'small mt-1 tiny_chemjax_lookupstatus text-success';
            status.textContent = await getString('lookupfound', 'tiny_chemjax',
                {name, formula, iupac: iupac || name, cid});
        } catch (err) {
            status.className = 'small mt-1 tiny_chemjax_lookupstatus text-danger';
            status.textContent = await getString(err.message === 'notfound' ? 'lookupnotfound' : 'lookupfailed',
                'tiny_chemjax', name);
        }
    };
    if (compound) {
        compound.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                lookup();
            }
        });
    }

    root.addEventListener('click', (e) => {
        const templatebutton = e.target.closest('[data-action="template"]');
        const snippetbutton = e.target.closest('[data-action="snippet"]');
        if (templatebutton) {
            e.preventDefault();
            textarea.value = templatebutton.dataset.formula;
            textarea.focus();
            textarea.setSelectionRange(textarea.value.length, textarea.value.length);
            refreshNow();
        } else if (snippetbutton) {
            e.preventDefault();
            insertSnippet(textarea, snippetbutton.dataset.snippet,
                parseInt(snippetbutton.dataset.caret ?? '-1', 10), snippetbutton.dataset.bond === '1');
            // Reuse the debounced preview path the keyboard input uses.
            textarea.dispatchEvent(new Event('input', {bubbles: true}));
        } else if (e.target.closest('[data-action="save"]')) {
            e.preventDefault();
            const tex = textarea.value.trim();
            if (tex !== '') {
                // Insert as plain text: encode entities so the notation survives as-is.
                editor.selection.setContent(editor.dom.encode(tex));
            }
            modal.destroy();
        } else if (e.target.closest('[data-action="lookup"]')) {
            e.preventDefault();
            lookup();
        } else if (e.target.closest('[data-action="help"]')) {
            e.preventDefault();
            showHelp().catch(Notification.exception);
        }
    });
};
