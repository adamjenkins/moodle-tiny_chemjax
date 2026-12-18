# ChemJax TinyMCE Plugin - Changes

## Unreleased

- The preview is drawn by the ChemJax filter's new engine directly in the dialog (no iframe,
  no MathJax 2) as you type, with the molecular formula below it, or the reason the notation
  cannot be drawn yet.
- Find a compound now keeps PubChem's stereochemistry: wedge and hashed bonds are written as
  `<` and `<:`. Hydrogens on end groups are written on the side away from the bond (`HO`, `H_2N`).
- Notation help draws every example live, adds sections for ring shorthand, aromatic rings and
  wedge bonds, and has a *Use this example* button that puts the example in the dialog. The help
  pictures (`pix/fig*.png`) are removed.
- The ChemJax button is shown only where the ChemJax filter is on (test `plugininfo_test`).
- Japanese translation of help example 2.
- Requires filter_chemjax 2026121800.
- Moodle 5.3 is now a supported version (`$plugin->supported = [500, 503]`).
- Template gallery in the dialog: a row of buttons that replaces the notation with a ready-made
  structure (ethane, ethanol, acetic acid, 3-methylbutanoic acid, benzene, cyclohexane, a skeletal
  formula, a ring and tryptophan) and refreshes the preview at once.
- Bond and snippet palette above the notation box: single, double and triple bonds, up, down,
  30° and relative 60° bonds, a branch (cursor placed inside), a benzene ring, a subscript and a
  positive charge, inserted at the cursor; an empty box gets a `\cjx{}` wrapper first.
- English and Japanese strings for every new button and label.
- Find a compound: type a compound name in the dialog and its 2-D structure is fetched from
  PubChem (pubchem.ncbi.nlm.nih.gov) and written out as editable ChemJax notation. Only the typed
  name is sent, from the author's browser. Admins can switch it off with the new setting
  *Compound lookup (PubChem)*; the privacy provider now declares PubChem as an external location.
- Help: the first example used `#[2]` (a triple bond) for the methyl branch; it is now `-[2]`.

## 0.1.0 (2026-07-16)

Initial TinyMCE rewrite of the legacy Atto ChemJax plugin. This version scaffolds the plugin structure with:

- TinyMCE plugin interface implementation
- ChemJax formula dialog with live preview
- Integration with the ChemJax filter for rendering
- Multi-language support (English, Japanese)
- Capability-based access control
- Privacy provider implementation
