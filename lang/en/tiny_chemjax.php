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
 * English language strings for ChemJax TinyMCE plugin.
 *
 * @package    tiny_chemjax
 * @copyright  2018 Kenichi Miura (miura-k@tokyo-kasei.ac.jp)
 * @copyright  2026 Adam Jenkins <adam@wisecat.net>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['chemjax:use'] = 'Use the ChemJax formula dialog';
$string['dialogtitle'] = 'ChemJax formula';
$string['formulalabel'] = 'Molecular formula:';
$string['help_intro'] = 'ChemJax draws chemical structural formulas from a chemfig-like notation written inside a \\cjx{...} command.';
$string['help_sec01_example'] = '\cjx{CH_3 -CH (-[2]CH_3) -CH_2 -C (=[:60]O) -[:-60]O -H}';
$string['help_sec01_title'] = 'A simple example';
$string['help_sec02_body'] = '<ul><li>Options may be omitted from the right: -[4,2] sets angle and length ratio only. Use empty commas to skip earlier options, e.g. -[,,1,2].</li><li>Bond types: single "-", double "=", triple "#".</li><li>Line break between formulas: \\\\ (e.g. \cjx{CH3 -CH} \\\\ \cjx{-CH_2 -OH}).</li></ul>';
$string['help_sec02_example'] = '-[angle, length ratio, from-atom number, to-atom number]';
$string['help_sec02_title'] = 'Bond options';
$string['help_sec03_body'] = '<ul><li>Multiples of 45°: [2] means 90°.</li><li>Absolute angle: [:90].</li><li>Relative angle: [::30].</li></ul>';
$string['help_sec03_example'] = '-[2]  -[:90]  -[::30]';
$string['help_sec03_title'] = 'Option 1: bond angle';
$string['help_sec04_example'] = '\cjx{C -C -[::20]C -[::20]C -[::20]C}';
$string['help_sec04_title'] = 'Relative angles';
$string['help_sec05_example'] = '\cjx{CH_3 -[,2]CH (-[2,1.5]CH3) -CH2^2+ -C (=[:30]O) -[:-60]O -H}';
$string['help_sec05_title'] = 'Option 2: bond length ratio';
$string['help_sec06_example'] = '\cjx{CH_3CH_2 -[:-90,,3]OH}';
$string['help_sec06_title'] = 'Options 3 and 4: bonded atom numbers';
$string['help_sec07_example'] = '\cjx{CH_3 -CH (-[2]CH (-CH3) -[2]CH3) -CH3}';
$string['help_sec07_title'] = 'Branches: (...)';
$string['help_sec08_example'] = '\cjx{-[:-30] -[::60] (=[2]O) -[::-60] =[::60] (-[::60]) -[::-60]}';
$string['help_sec08_title'] = 'Omitting carbon atoms';
$string['help_sec09_example'] = '\cjx{H2C (-[-2,,2,2]H2C -[0]CH2 -[2]CH2) -CH2}';
$string['help_sec09_title'] = 'Ring structures';
$string['help_sec10_body'] = 'Dewar benzene example.';
$string['help_sec10_example'] = '\cjx{C =[6]C -[::60]C -[::60]C =[::60]C -[::60]C (-[-2,2]\phantom{X}) -[::60]\phantom{X}}';
$string['help_sec10_title'] = 'Molecules with several rings';
$string['help_sec11_example'] = '\cjx{-[:-30] =[::60] -[::60] =[::60] -[::60] =[::60]}';
$string['help_sec11_title'] = 'Regular-polygon rings';
$string['help_sec12_body'] = 'The benzene above rotated by -30°. Set the second option of the first bond to 0 to make it a rotation anchor.';
$string['help_sec12_example'] = '\cjx{-[:-30,0] -[::-30] =[::60] -[::60] =[::60] -[::60] =[::60]}';
$string['help_sec12_title'] = 'Rotating the whole structure';
$string['help_sec13_body'] = '<code>*6( ... )</code> draws a ring of six atoms: write one bond for each side, with atoms and branches between them. A branch inside a ring points outwards by itself. <code>*5</code> gives a five-membered ring, and so on from 3 to 12.';
$string['help_sec13_example'] = '\cjx{*6(-=-=(-OH)-=)}';
$string['help_sec13_title'] = 'Rings in one step';
$string['help_sec14_body'] = 'Two stars, <code>**6( ... )</code>, draw the ring with a circle inside, the other common way to show benzene.';
$string['help_sec14_example'] = '\cjx{**6(------)}';
$string['help_sec14_title'] = 'Aromatic rings';
$string['help_sec15_body'] = '<code>&lt;</code> is a solid wedge (the bond comes towards the reader) and <code>&lt;:</code> a hashed wedge (it goes away); both start narrow at the atom written first. <code>&gt;</code> and <code>&gt;:</code> are the same wedges the other way round.';
$string['help_sec15_example'] = '\cjx{C (<[:30]OH) (<:[:150]CH_3) (-[:-90]H) -[:0]COOH}';
$string['help_sec15_title'] = 'Stereochemistry: wedge bonds';
$string['helpbutton'] = 'Notation help';
$string['helptitle'] = 'How to write ChemJax notation';
$string['insert'] = 'Insert';
$string['lookupbutton'] = 'Find';
$string['lookupfailed'] = 'PubChem could not be reached. Check the connection and try again.';
$string['lookupfound'] = '{$a->iupac} ({$a->formula}), PubChem CID {$a->cid}. Edit the notation below or insert it as it is.';
$string['lookuphelp'] = 'Type a compound name (aspirin, caffeine, glucose...). The structure is drawn from PubChem, a free database of the US National Library of Medicine. Your browser sends it the name you type, and with it, as with any website, your IP address and this site\'s address.';
$string['lookuplabel'] = 'Find a compound';
$string['lookupnotfound'] = 'PubChem has no compound called "{$a->name}".';
$string['lookupplaceholder'] = 'e.g. aspirin';
$string['lookupsearching'] = 'Looking up "{$a}" in PubChem...';
$string['lookuptimeout'] = 'PubChem did not answer in time. Try again later.';
$string['lookuptoolarge'] = 'This compound is too large to draw: it has more than {$a->max} atoms besides hydrogen.';
$string['lookupunsupported'] = 'PubChem found "{$a->name}", but has no 2-D structure for it that ChemJax can draw.';
$string['notationlabel'] = 'ChemJax notation';
$string['pluginname'] = 'ChemJax';
$string['previewerror'] = 'Cannot draw this yet:';
$string['previewlabel'] = 'Preview';
$string['privacy:metadata:pubchem'] = 'When an author uses "Find a compound", their browser sends the compound name to PubChem (pubchem.ncbi.nlm.nih.gov) to fetch the structure. Like any web request, it also reveals the author\'s IP address and this site\'s address. No name, account, user id or cookie is sent, and nothing is stored.';
$string['privacy:metadata:pubchem:compoundname'] = 'The compound name typed by the author.';
$string['privacy:metadata:pubchem:ipaddress'] = 'The IP address of the author\'s browser, seen by PubChem as by any website.';
$string['privacy:metadata:pubchem:siteaddress'] = 'The address of this Moodle site, sent by the browser in the Origin header of the request.';
$string['pubchemlookup'] = 'Compound lookup (PubChem)';
$string['pubchemlookup_desc'] = 'Offer "Find a compound" in the ChemJax dialog: authors type a compound name and the structure is drawn from PubChem. The author\'s browser sends the name to pubchem.ncbi.nlm.nih.gov (US National Library of Medicine), together with the author\'s IP address and this site\'s address, as any web request does; switch this off if your site must not contact outside services.';
$string['snippet_abs30'] = 'Bond at 30°';
$string['snippet_benzene'] = 'Benzene ring';
$string['snippet_branch'] = 'Branch (cursor goes inside the brackets)';
$string['snippet_charge'] = 'Positive charge';
$string['snippet_double'] = 'Double bond';
$string['snippet_down'] = 'Bond pointing down (270°)';
$string['snippet_rel60'] = 'Bond turned 60° from the previous bond';
$string['snippet_single'] = 'Single bond';
$string['snippet_subscript'] = 'Subscript';
$string['snippet_triple'] = 'Triple bond';
$string['snippet_up'] = 'Bond pointing up (90°)';
$string['snippetslabel'] = 'Insert at the cursor';
$string['template_aceticacid'] = 'Acetic acid';
$string['template_benzene'] = 'Benzene';
$string['template_cyclohexane'] = 'Cyclohexane';
$string['template_ethane'] = 'Ethane';
$string['template_ethanol'] = 'Ethanol';
$string['template_methylbutanoicacid'] = '3-Methylbutanoic acid';
$string['template_ring'] = 'Ring structure example';
$string['template_skeletal'] = 'Skeletal formula example';
$string['template_tryptophan'] = 'Tryptophan';
$string['templateshelp'] = 'Choosing a template replaces the notation below.';
$string['templateslabel'] = 'Templates';
$string['update'] = 'Update';
$string['useexample'] = 'Use this example';
