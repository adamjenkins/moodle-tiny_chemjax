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
 * Look a compound up in PubChem and turn its 2-D depiction into ChemJax notation.
 *
 * PubChem's PUG REST service returns, for a compound name, the atoms, bonds and 2-D
 * coordinates of its standard depiction. toCjx() walks that bond graph and writes each bond
 * with its absolute angle and relative length, so ChemJax redraws the same picture:
 * skeletal formula (carbons unlabelled), heteroatoms labelled with their hydrogens and charge,
 * ring bonds closed by short branches that end on the ring atom.
 *
 * The request goes from the author's browser to pubchem.ncbi.nlm.nih.gov. It carries the typed
 * name and, as every web request does, the browser's IP address and the site's address (the
 * Origin header); no cookies and no referrer. Nothing is stored. An administrator can switch the
 * lookup off.
 *
 * @module      tiny_chemjax/pubchem
 * @copyright   2026 Adam Jenkins <adam@wisecat.net>
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const PUG = 'https://pubchem.ncbi.nlm.nih.gov/rest/pug/compound/name/';

// Element symbols by atomic number (index 0 unused).
const SYMBOLS = ('- H He Li Be B C N O F Ne Na Mg Al Si P S Cl Ar K Ca Sc Ti V Cr Mn Fe Co Ni Cu Zn Ga Ge As Se'
    + ' Br Kr Rb Sr Y Zr Nb Mo Tc Ru Rh Pd Ag Cd In Sn Sb Te I Xe Cs Ba La Ce Pr Nd Pm Sm Eu Gd Tb Dy Ho Er'
    + ' Tm Yb Lu Hf Ta W Re Os Ir Pt Au Hg Tl Pb Bi Po At Rn Fr Ra Ac Th Pa U Np Pu Am Cm Bk Cf Es Fm Md No'
    + ' Lr Rf Db Sg Bh Hs Mt Ds Rg Cn Nh Fl Mc Lv Ts Og').split(' ');

// Larger structures than this are refused: the notation would be unreadable and the drawing
// unhelpful (vitamin B12 has 93 heavy atoms).
export const MAX_ATOMS = 150;

// A lookup that takes longer than this is abandoned.
const TIMEOUT_MS = 15000;

const BONDS = {'1': '-', '2': '=', '3': '~'};

/**
 * Fetch a compound's 2-D record by name.
 *
 * @param {string} name compound name, e.g. "aspirin"
 * @param {AbortSignal} [signal] aborts the request (a newer lookup started, or the dialog closed)
 * @returns {Promise<{record: Object, cid: number}>}
 */
export const lookup = async(name, signal) => {
    const url = PUG + encodeURIComponent(name.trim()) + '/JSON?record_type=2d';
    const timeout = new AbortController();
    const timer = setTimeout(() => timeout.abort(), TIMEOUT_MS);
    if (signal) {
        signal.addEventListener('abort', () => timeout.abort());
    }
    let response;
    try {
        response = await fetch(url, {credentials: 'omit', referrerPolicy: 'no-referrer', signal: timeout.signal});
    } finally {
        clearTimeout(timer);
    }
    if (!response.ok) {
        throw new Error(response.status === 404 ? 'notfound' : 'service');
    }
    const data = await response.json();
    const record = data && data.PC_Compounds && data.PC_Compounds[0];
    if (!record) {
        throw new Error('notfound');
    }
    return {record, cid: record.id && record.id.id ? record.id.id.cid : 0};
};

/**
 * Read one string property (e.g. "Molecular Formula", or "IUPAC Name" / "Preferred").
 *
 * @param {Object} record
 * @param {string} label
 * @param {string} [name]
 * @returns {string}
 */
export const property = (record, label, name) => {
    const prop = (record.props || []).find((p) => p.urn && p.urn.label === label && (!name || p.urn.name === name));
    return prop && prop.value ? String(prop.value.sval || '') : '';
};

/**
 * The parts of a record that toCjx() reads, checked: PubChem's answer is outside data.
 *
 * @param {Object} record
 * @returns {{atoms: Object, coords: Object, conformer: Object}}
 * @throws {Error} 'unsupported' without a usable 2-D depiction, 'toolarge' past MAX_ATOMS
 */
const usable = (record) => {
    const isarray = (a) => Array.isArray(a);
    const atoms = record && record.atoms;
    const coords = record && isarray(record.coords) && record.coords[0];
    const conformer = coords && isarray(coords.conformers) && coords.conformers[0];
    if (!atoms || !isarray(atoms.aid) || !isarray(atoms.element) || !coords || !isarray(coords.aid)
            || !conformer || !isarray(conformer.x) || !isarray(conformer.y)) {
        throw new Error('unsupported');
    }
    if (atoms.element.filter((e) => e !== 1).length > MAX_ATOMS) {
        throw new Error('toolarge');
    }
    return {atoms, coords, conformer};
};

/**
 * Convert a PubChem 2-D record into \cjx{...} notation.
 *
 * @param {Object} record one PC_Compounds entry with record_type=2d coordinates
 * @returns {string} the notation, or '' if the record has no drawable structure
 * @throws {Error} 'unsupported' if the record has no usable 2-D depiction, 'toolarge' past MAX_ATOMS
 */
export const toCjx = (record) => {
    const {atoms, coords, conformer} = usable(record);
    const aids = atoms.aid;
    const element = {};
    aids.forEach((aid, i) => {
        element[aid] = atoms.element[i];
    });
    const charge = {};
    (atoms.charge || []).forEach((c) => {
        charge[c.aid] = c.value;
    });
    const pos = {};
    coords.aid.forEach((aid, i) => {
        pos[aid] = {x: conformer.x[i], y: conformer.y[i]};
    });

    // Stereo bonds of the depiction: PubChem annotation 5 = wedge, 6 = hashed wedge, both
    // narrow at aid1. A hydrogen drawn with one is kept as an atom, as chemists draw it.
    const stereo = {};
    const style = conformer.style || {annotation: [], aid1: [], aid2: []};
    (style.annotation || []).forEach((ann, i) => {
        if (ann === 5 || ann === 6) {
            stereo[style.aid1[i] + '-' + style.aid2[i]] = {narrow: style.aid1[i], hashed: ann === 6};
            stereo[style.aid2[i] + '-' + style.aid1[i]] = {narrow: style.aid1[i], hashed: ann === 6};
        }
    });
    const keepH = new Set();
    Object.keys(stereo).forEach((k) => {
        k.split('-').map(Number).forEach((a) => {
            if (element[a] === 1) {
                keepH.add(a);
            }
        });
    });

    // Heavy-atom graph (plus stereo hydrogens); other hydrogens only counted.
    const hcount = {};
    const adj = {};
    aids.filter((a) => element[a] !== 1 || keepH.has(a)).forEach((a) => {
        adj[a] = [];
        hcount[a] = 0;
    });
    const b = record.bonds || {aid1: [], aid2: [], order: []};
    b.aid1.forEach((a1, i) => {
        const a2 = b.aid2[i];
        const order = b.order[i];
        if (adj[a1] && adj[a2]) {
            adj[a1].push({to: a2, order, id: i});
            adj[a2].push({to: a1, order, id: i});
        } else if (element[a1] === 1 && adj[a2]) {
            hcount[a2]++;
        } else if (element[a2] === 1 && adj[a1]) {
            hcount[a1]++;
        }
    });
    const heavy = Object.keys(adj).map(Number);
    if (!heavy.length) {
        return '';
    }

    // Keep the largest connected fragment (salts, hydrates).
    const seen = new Set();
    let fragment = [];
    heavy.forEach((start) => {
        if (seen.has(start)) {
            return;
        }
        const comp = [];
        const stack = [start];
        seen.add(start);
        while (stack.length) {
            const a = stack.pop();
            comp.push(a);
            adj[a].forEach((e) => {
                if (!seen.has(e.to)) {
                    seen.add(e.to);
                    stack.push(e.to);
                }
            });
        }
        if (comp.length > fragment.length) {
            fragment = comp;
        }
    });

    // Typical bond length of this depiction = the unit length.
    const lengths = [];
    fragment.forEach((a) => adj[a].forEach((e) => {
        lengths.push(Math.hypot(pos[e.to].x - pos[a].x, pos[e.to].y - pos[a].y));
    }));
    lengths.sort((p, q) => p - q);
    const unit = lengths.length ? lengths[Math.floor(lengths.length / 2)] : 1;

    const label = (a) => {
        // '?' only for an atomic number past 118.
        const sym = SYMBOLS[element[a]] || '?';
        const h = hcount[a];
        const q = charge[a] || 0;
        const qs = q === 0 ? '' : '^{' + (Math.abs(q) > 1 ? Math.abs(q) : '') + (q > 0 ? '+' : '-') + '}';
        if (sym === 'C' && q === 0 && adj[a].length > 0) {
            return '';
        }
        let hs = '';
        if (h === 1) {
            hs = 'H';
        } else if (h > 1) {
            hs = 'H_' + h;
        }
        // Hydrogens go on the side away from the bond, as chemists write them: HO- and H_2N-
        // when the bond leaves to the right, H_2O and H_2S on their own.
        const nb = adj[a];
        const lone = nb.length === 0 && (sym === 'O' || sym === 'S');
        const leftend = nb.length === 1 && pos[nb[0].to].x - pos[a].x > 0.3 * unit;
        if (hs && (lone || leftend)) {
            return hs + sym + qs;
        }
        return sym + hs + qs;
    };

    const bondToken = (from, e) => {
        const dx = pos[e.to].x - pos[from].x;
        const dy = pos[e.to].y - pos[from].y;
        const angle = Math.round(Math.atan2(dy, dx) * 180 / Math.PI);
        const ratio = Math.round(Math.hypot(dx, dy) / unit * 100) / 100;
        const len = Math.abs(ratio - 1) < 0.05 ? '' : ',' + ratio;
        const st = stereo[from + '-' + e.to];
        let kind = BONDS[e.order] || '-';
        if (st && e.order === 1) {
            kind = (st.narrow === from ? '<' : '>') + (st.hashed ? ':' : '');
        }
        return kind + '[:' + angle + len + ']';
    };

    // 1. Depth-first spanning tree; bonds back to an already placed atom close rings.
    const visited = new Set();
    const used = new Set();
    const build = (a) => {
        visited.add(a);
        const node = {atom: a, closures: [], children: []};
        adj[a].forEach((e) => {
            if (used.has(e.id)) {
                return;
            }
            used.add(e.id);
            if (visited.has(e.to)) {
                node.closures.push(e);
            } else {
                node.children.push({edge: e, node: build(e.to)});
            }
        });
        node.ring = node.closures.length > 0 || node.children.some((c) => c.node.ring);
        return node;
    };

    // 2. Write it out: at every atom, ring-free branches first, then the closing bonds, and
    // the subtree that carries a ring last, as the plain continuation (keeps nesting shallow).
    const emit = (node) => {
        const plain = node.children.filter((c) => !c.node.ring);
        const ringy = node.children.filter((c) => c.node.ring);
        const sub = (c) => bondToken(node.atom, c.edge) + label(c.node.atom) + emit(c.node);
        const items = [];
        const ordered = plain.concat(ringy);
        const last = ordered.pop();
        ordered.forEach((c) => items.push('(' + sub(c) + ')'));
        // A closing bond ends on \vphantom{X}, as in Miura's own examples: an empty point that the
        // engine merges with the ring atom it lands on.
        node.closures.forEach((e) => items.push('(' + bondToken(node.atom, e) + '\\vphantom{X})'));
        if (last) {
            items.push(sub(last));
        }
        return items.map((x) => ' ' + x).join('');
    };

    // Start from a terminal atom, preferring a labelled one, so the main chain reads naturally.
    const ends = fragment.filter((a) => adj[a].length === 1);
    const pick = ends.find((a) => label(a) !== '') || ends[0] || fragment[0];
    const body = (label(pick) + emit(build(pick))).trim();
    return '\\cjx{' + body + '}';
};
