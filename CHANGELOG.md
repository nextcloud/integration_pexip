<!--
  - SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->
# Change Log
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [Unreleased]

## 3.1.0 – 2026-12-18

### Added

- Support Nextcloud 36 @janepie [#31](https://github.com/nextcloud/integration_pexip/pull/31)
- Audit logging @AndyScherzinger [#30](https://github.com/nextcloud/integration_pexip/pull/30)

### Changed
- updated dependencies @janepie [#31](https://github.com/nextcloud/integration_pexip/pull/31)


## 3.0.0 – 2026-07-24

### Changed

- Support Nextcloud 35 @julien-nc [#27](https://github.com/nextcloud/integration_pexip/pull/27)
- Update CI workflows @nickvergessen [#16](https://github.com/nextcloud/integration_pexip/pull/16)
- Require Node 22 and npm 12, update npm and composer dependencies @julien-nc [#27](https://github.com/nextcloud/integration_pexip/pull/27)
- Fix app home URL @nickvergessen [#16](https://github.com/nextcloud/integration_pexip/pull/16)

### Fixed

- Fix translation string @nickvergessen @julien-nc @Antreesy [#12](https://github.com/nextcloud/integration_pexip/pull/12)
- Fix "created by" translation message @nickvergessen [#13](https://github.com/nextcloud/integration_pexip/pull/13)
- Fix DB compatibility with MySQL and Oracle @nickvergessen [#16](https://github.com/nextcloud/integration_pexip/pull/16)
- Make new migration rerunnable @nickvergessen [#18](https://github.com/nextcloud/integration_pexip/pull/18)

## 2.0.2 – 2026-04-08

### Added

- Migrate to Vue 3
- Modernize admin settings, fix picker submit
- Add psalm CI
- Add more CI actions

### Changed

- Use IAppConfig instead of AppConfig
- Use IReferenceManager instead of ReferenceManager
- Use PHP 8.2 in phpunit action
- Add reuse headers and fix REUSE compliance
- Remove copyright doc blocks

### Fixed

- Fix psalm issues
- Fix entity attr names, fix guest pin ui field

### Other

- Add licenses, ignore vendor dirs for l10n
- Add pr-feedback action

## 1.0.4 – 2023-10-03

### Changed

- update npm pkgs

### Fixed

- append "/express" to links, adjust reference provider

## 1.0.3 – 2023-08-22

### Fixed

- Broken DB insertion when using postgres

## 1.0.1 – 2023-08-04

### Changed

- use NC user name as participant name when joining a pexip call

### Fixed

- fix validity check on pins
- fix scrolling in the picker component
- fix RichContenteditable placeholder position when scrolling

## 1.0.0 – 2023-04-01
### Added
* the app
