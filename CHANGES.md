# ChemJax TinyMCE Plugin - Changes

## 0.2.0 (2026-12-18)

- The preview is drawn by the ChemJax filter's new engine directly in the dialog (no iframe,
  no MathJax 2) as you type, with the molecular formula below it, or the reason the notation
  cannot be drawn yet.
- Find a compound now keeps PubChem's stereochemistry: wedge and hashed bonds are written as
  `<` and `<:`. Hydrogens on end groups are written on the side away from the bond (`HO`, `H_2N`).
- Notation help draws every example live, adds sections for ring shorthand, aromatic rings and
  wedge bonds, and has a *Use this example* button that puts the example in the dialog. The help
  pictures (`pix/fig*.png`) are removed.
- The ChemJax button is shown only where the ChemJax filter is on (test `plugininfo_test`).
- Requires filter_chemjax 3.0.0 (2026121801).
- Moodle 5.3 is now a supported version (`$plugin->supported = [500, 503]`).
- Template gallery in the dialog: a row of buttons that replaces the notation with a ready-made
  structure (ethane, ethanol, acetic acid, 3-methylbutanoic acid, benzene, cyclohexane, a skeletal
  formula, a ring and tryptophan) and refreshes the preview at once.
- Bond and snippet palette above the notation box: single, double and triple bonds, up, down,
  30° and relative 60° bonds, a branch (cursor placed inside), a benzene ring, a subscript and a
  positive charge, inserted at the cursor; an empty box gets a `\cjx{}` wrapper first.
- English strings for every new button and label.
- The Japanese language pack is no longer shipped in the plugin (only English, as the Moodle
  Plugins directory asks); it is kept for contribution through AMOS, Moodle's translation tool.
- Find a compound: type a compound name in the dialog and its 2-D structure is fetched from
  PubChem (pubchem.ncbi.nlm.nih.gov) and written out as editable ChemJax notation. Only the typed
  name is sent, from the author's browser. Admins can switch it off with the new setting
  *Compound lookup (PubChem)*; the privacy provider now declares PubChem as an external location.
- Help: the first example used `#[2]` (a triple bond) for the methyl branch; it is now `-[2]`.
- Find a compound draws every element: atoms outside a list of 22 elements (platinum in
  cisplatin, silver, arsenic, cobalt) were drawn as "?".
- Find a compound tells apart "not found", "no 2-D structure ChemJax can draw", "too large" (more
  than 150 atoms besides hydrogen) and "no answer in time" (15 seconds); an unusable record was
  reported as "PubChem could not be reached".
- Only the latest lookup fills the dialog: a slower answer to an earlier search no longer
  overwrites it, and closing the dialog cancels a running lookup.
- Update no longer replaces formatted text around a formula: it updates the selection only when
  the selection is one formula; otherwise the new formula goes after the selection.
- Privacy: the help text, the setting, the privacy provider and this README now say that PubChem
  also sees the author's IP address and the site's address, as with any web request.
- Strings shown inside attributes (placeholder, button labels) are escaped (`{{#cleanstr}}`).
- The README credits Kenichi Miura and Takayuki Matsuki, whose ChemJax inspired this plugin, and
  is dedicated to the memory of Takayuki Matsuki.
