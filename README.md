# ChemJax TinyMCE Plugin

A TinyMCE editor plugin for Moodle that provides a dialog for inserting ChemJax chemistry notation with live preview support.

## Features

- Insert chemistry notation using ChemJax syntax directly into text editors
- Live preview of rendered chemistry formulas
- Template gallery: start from a ready-made structure (ethane, ethanol, acetic acid,
  3-methylbutanoic acid, benzene, cyclohexane, a skeletal formula, a ring, tryptophan)
- Bond and snippet palette: insert single, double and triple bonds, angled bonds, a branch,
  a benzene ring, a subscript or a charge at the cursor, with the preview updating as you go
- Integration with the ChemJax filter for consistent rendering across Moodle

## Requirements

- Moodle 5.0 to 5.3
- ChemJax filter plugin version 2.0.0 or later

## Installation

1. Place the plugin directory in `lib/editor/tiny/plugins/chemjax` of your Moodle installation (under the `public/` docroot on Moodle 5.x).
2. Visit Site administration > Notifications to complete the upgrade.
3. Navigate to Site Administration > Plugins > Plugin Overview to confirm ChemJax appears as installed.

## Usage

Once installed, users with the `tiny/chemjax:use` capability can access the ChemJax formula dialog through the TinyMCE editor.

## License

This plugin is licensed under the GPL v3 license.
