# Changelog

All notable changes to the ChemJax TinyMCE plugin will be documented in this file.

## [Unreleased]

### Added

- Moodle 5.3 support (`$plugin->supported = [500, 503]`)
- Template gallery in the insert/edit dialog (ethane, ethanol, acetic acid, 3-methylbutanoic acid,
  benzene, cyclohexane, skeletal formula, ring structure, tryptophan) that replaces the notation and
  refreshes the preview
- Bond and snippet palette that inserts at the cursor: single, double and triple bonds, up and
  down bonds, a 30° bond, a relative 60° bond, a branch, a benzene ring, a subscript and a charge
- English and Japanese strings for the new controls
- "Find a compound": PubChem name lookup that draws the compound as editable ChemJax notation,
  with an admin setting to switch it off and a privacy provider declaring PubChem

- Live notation help: every example drawn, sections for ring shorthand, aromatic rings and wedge
  bonds, and a "Use this example" button
- Wedge and hashed bonds from PubChem's stereochemistry in "Find a compound"

### Changed

- The preview is drawn by the ChemJax filter's own engine in the dialog (no iframe, no MathJax 2),
  with the molecular formula or the reason the notation cannot be drawn
- The button is shown only where the ChemJax filter is on
- Hydrogens on end groups found by name are written away from the bond (`HO`, `H_2N`)
- Requires filter_chemjax 2026121800
- Help pictures (`pix/fig*.png`) removed; the examples are drawn live

### Fixed

- Help example 1 used `#[2]` (triple bond) for the methyl branch; now `-[2]`

## [0.1.0] - 2026-07-16

### Added

- Initial TinyMCE implementation of the ChemJax editor plugin
- Dialog interface for entering ChemJax chemistry notation
- Live preview of rendered formulas using the ChemJax filter
- Multi-language support (English and Japanese)
- Capability-based permission system (`tiny/chemjax:use`)
- Privacy provider for GDPR compliance
- Example image resources for documentation
