# Changelog

What changed for the people who use the project. Versions follow [SemVer](https://semver.org).

## Unreleased

### Added
- Sample data without MySQL: a migration for the employee tables and a seeder with 3000 made-up employees.
- Public demo in one container (`deploy/`), with a notice on every page.
- Messages on the page for a wrong filter and for an export that is refused.
- Shared links show a picture of the employee list above a band with the logo, the name and the address.
- Tests for the list, the filters, the employee page and the exports.

### Changed
- The salary chart is drawn on the server. Salaries no longer go to quickchart.io.
- The font and the icons come from the application, not from Google Fonts and a CDN.
- All texts are in English; some were in Polish.
- The CSV file is written row by row, and a list that is too long for a PDF is refused before it is loaded.
- Exports are limited to 20 a minute for each visitor (`EXPORTS_PER_MINUTE`).

### Fixed
- On a phone the filters, the page numbers and the footer were hidden, and the table did not fit.
- The arrows of the slider did nothing.
- The footer covered the text of the home page.
- With no row ticked, an export held every employee.
- A PDF list left out the department, title and salary of people who had left.
- The salary and title history on the employee page had dark text on a dark ground.
- An employee can be opened with the keyboard.

## 1.1 (2026-12-07)

The employee list moves to Laravel 12 with patched dependencies and gets the shared accessibility panel.

### Highlights
- Laravel 12 with vulnerable dependencies updated.
- Shared accessibility panel.
- README rewritten in the shared format, with a demo video.

### Added
- Shared accessibility panel.
- Demo video in the README.

### Changed
- README rewritten in the shared house format; code comments in English.
- Obsolete database scripts and test files removed.

### Fixed
- Vulnerable dependencies updated and the app moved to Laravel 12.
- Table creation scripts.

**Live demo:** https://youtu.be/IrXowM1RJ0U (video)

**Full changelog:** https://github.com/dawidolko/Employees-List-Project-Laravel/compare/ver1.0...ver1.1

## 1.0 (2026-02-15)

First release of the employee list, a Laravel back-end app on a MySQL database.

### Highlights
- Employee list with filtering and a count of matching records.
- Detail page for each employee.
- Checkboxes to select employees, a chart and validation with a progress bar.
- Docker setup.

### Added
- Employee detail subpage, selection checkboxes and record count for filtered data.
- Chart and form validation with a progress bar.
- Docker setup with a project name.

### Fixed
- Docker port conflicts.

**Live demo:** https://youtu.be/IrXowM1RJ0U (video)

**Full changelog:** https://github.com/dawidolko/Employees-List-Project-Laravel/commits/ver1.0
