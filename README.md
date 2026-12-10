<!--
  - SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
  - SPDX-License-Identifier: AGPL-3.0-or-later
-->
# Pexip integration in Nextcloud

https://www.pexip.com

Quickly create Pexip meetings from Nextcloud.
This app adds a Smart Picker provider to create or pick a previously created meeting.

This app implements the Pexip external policy API.
https://docs.pexip.com/admin/external_policy.htm

## 🔧 Configuration

### Admin settings

There is a "Connected accounts" **admin** settings section to set your Pexip base URL.
More instructions about configuration steps on the Pexip side can be found in this Nextcloud settings section.

## Audit log

When the `admin_audit` app is enabled, these actions are written to the audit log. Meeting PINs are never logged.

| Operation | Logged when |
|---|---|
| `integration_pexip.admin_config.updated` | An admin changes the Pexip settings (only the names of the changed settings are logged) |
| `integration_pexip.call.created` | A user creates a Pexip meeting |
| `integration_pexip.call.deleted` | A user deletes a Pexip meeting |
