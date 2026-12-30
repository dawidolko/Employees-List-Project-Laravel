# Changelog

What changed for the people who use the project. Versions follow [SemVer](https://semver.org).

## Unreleased

- The share pictures carry the new dawidolko.pl logo.

### Fixed
- `composer install` works on PHP 8.2 and 8.3 again: the lock file had been made on PHP 8.4 and asked for packages those versions cannot run.

## 2.0.0 (2026-12-26)

A new look around a career line for every person, a comparison of the departments, and a public demo.

### Added
- A new look, with a light and a dark theme, and the directory itself as the home page.
- Search by name or employee number while typing.
- A career line for every person in the list: all of them on one time axis, with every position.
- Filters that show how many people each choice leaves, a histogram of the pay, and chips that take a filter away.
- Sorting by name, position, department, day of joining and pay.
- A page that compares the departments: head count over the years, pay range, median and commonest positions.
- On the page of a person: pay, positions and departments on one axis with a reading line, the raise of every year, the place of the pay in the department, and colleagues in the same position.
- Pages for an address that does not exist and for a failure.
- Sample data without MySQL: a migration for the employee tables and a seeder with 3000 made-up employees.
- Public demo in one container (`deploy/`), with a notice on every page.
- Messages on the page for a wrong filter and for an export that is refused.
- Shared links show a picture of the employee list above a band with the logo, the name and the address.
- Tests for the list, the filters, the employee page and the exports.

### Changed
- Filters by department and pay use the last known value, so they also find people who have left. Before, they left them out.
- Nobody is ticked at the start. An export takes the whole filtered list or the ticked people, and says how many.
- A wrong filter is explained and left out, and the other filters stay.
- A refused export goes back to the list with its filters.
- The PDF files show the status, dates and pay in a readable form, and the record of a person has the departments.
- Own CSS and JavaScript instead of Bootstrap; Sofia Sans instead of Open Sans.
- The salary chart is drawn on the server. Salaries no longer go to quickchart.io.
- The font and the icons come from the application, not from Google Fonts and a CDN.
- All texts are in English; some were in Polish.
- The CSV file is written row by row, and a list that is too long for a PDF is refused before it is loaded.
- Exports are limited to 20 a minute for each visitor (`EXPORTS_PER_MINUTE`).

### Removed
- The slider with generated pictures, the generated logo and the links to empty social media pages.

### Fixed
- On a phone the filters, the page numbers and the footer were hidden, and the table did not fit.
- The footer covered the text of the home page.
- With no row ticked, an export held every employee.
- A PDF list left out the department, title and salary of people who had left.
- The salary and title history on the employee page had dark text on a dark ground.
- An employee can be opened with the keyboard.

**Live demo:** https://employees.dawidolko.pl

**Full changelog:** https://github.com/dawidolko/Employees-List-Project-Laravel/compare/ver1.1...v2.0.0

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
