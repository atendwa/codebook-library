# Changelog

All notable changes to `atendwa/codebook-library` are documented here, in the form of [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [Unreleased]

### Changed

- The covers on the shelf have many more colours. Projects that belong together, by their folder or the first word of their name, share one.

## [0.2.4] - 2026-12-31

### Changed

- Comes with Codebook 0.3.7, which has newer versions of the parts inside the pages. Books look the same.

### Security

- Updates the packages for Markdown and email addresses, which had reported vulnerabilities.

## [0.2.3] - 2026-12-29

### Added

- A button on each book to mark it as read, and tabs for what is still to read and what you have read.

### Changed

- Comes with Codebook 0.3.6, which has the same button inside the books.

## [0.2.2] - 2026-12-27

### Fixed

- The books stand on the squares of the page, also in height. The row with the tabs and the search was not a whole number of squares high.

## [0.2.1] - 2026-12-27

### Changed

- Comes with Codebook 0.3.5. When a book's pages cannot be written, the page says so and names the folder, and the pages use version 6 of their fonts.

## [0.2.0] - 2026-12-26

### Added

- A tab for each kind of project, a tag on each book, and a search over names, summaries and folders.

### Changed

- Needs PHP 8.4. The locked packages already did, so an installation on PHP 8.3 failed. Docker is not affected.

### Fixed

- A `book.json` with fields of the wrong kind no longer breaks the first page.
- A style or picture that does not exist gives "not found" instead of an error.

## [0.1.0] - 2026-12-25

- First release.

[0.2.0]: https://github.com/atendwa/codebook-library/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/atendwa/codebook-library/releases/tag/v0.1.0
