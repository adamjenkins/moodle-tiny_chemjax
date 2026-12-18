# ChemJax TinyMCE Plugin

A TinyMCE editor plugin for Moodle that provides a dialog for writing ChemJax chemistry notation, `\cjx{...}`, with a live drawing as you type. It needs the ChemJax filter (`filter_chemjax`), whose drawing engine it shares; the button is shown only where that filter is on.

## Features

- Insert chemistry notation using ChemJax syntax directly into text editors
- Live preview drawn as you type, with the molecular formula, or the reason the notation cannot be drawn yet
- Template gallery: start from a ready-made structure (ethane, ethanol, acetic acid,
  3-methylbutanoic acid, benzene, cyclohexane, a skeletal formula, a ring, tryptophan)
- Bond and snippet palette: insert single, double and triple bonds, angled bonds, a branch,
  a benzene ring, a subscript or a charge at the cursor, with the preview updating as you go
- Find a compound: type a name (aspirin, caffeine, testosterone...) and its structure is drawn
  from PubChem as editable ChemJax notation, with solid and hashed wedges where PubChem records
  stereochemistry
- Notation help with every example drawn live and a *Use this example* button
- Integration with the ChemJax filter for consistent rendering across Moodle

## Requirements

- Moodle 5.0 to 5.3
- ChemJax filter plugin (`filter_chemjax`) 3.0.0 or later (version 2026121801)

## Installation

1. Place the plugin directory in `lib/editor/tiny/plugins/chemjax` of your Moodle installation (under the `public/` docroot on Moodle 5.x).
2. Visit Site administration > Notifications to complete the upgrade.
3. Navigate to Site Administration > Plugins > Plugin Overview to confirm ChemJax appears as installed.

## Usage

Once installed, users with the `tiny/chemjax:use` capability can access the ChemJax formula dialog through the TinyMCE editor.

## Privacy and external services

*Find a compound* sends the compound name the author types, from the author's browser, to
[PubChem](https://pubchem.ncbi.nlm.nih.gov/) (US National Library of Medicine) to fetch the 2-D
structure. As with any web request, PubChem also sees the author's IP address and, in the
request's Origin header, this site's address. No cookies, referrer, user name or id are sent, and
nothing is stored. The lookup is on by default and is offered only in the dialog. A request that
takes longer than 15 seconds is abandoned, and structures with more than 150 atoms besides
hydrogen are not drawn. Switch it off at Site administration >
Plugins > Text editors > TinyMCE editor > ChemJax (*Compound lookup (PubChem)*).

## Credits

This plugin is inspired by the work of **Kenichi Miura** and **Takayuki Matsuki** of Tokyo Kasei
University, who created ChemJax with a Moodle Association of Japan research grant (MAJ Best
Innovation award, 2017 and 2018): the ChemJax filter, its notation, and Miura's Atto editor plugin
`atto_chemjaxpv`, whose dialog, templates and notation help this plugin carries forward to
TinyMCE. Their work inspired both this plugin and the new version of the
[ChemJax filter](https://github.com/adamjenkins/moodle-filter_chemjax) that draws what it inserts.

### In memory of Takayuki Matsuki

Takayuki Matsuki was for many years the president of the Moodle Association of Japan. He has since
passed away. This plugin is dedicated to him, with thanks for his leadership and for his
dedication and devotion to improving education through Moodle.

## License

GNU GPL v3 or later (http://www.gnu.org/copyleft/gpl.html).
