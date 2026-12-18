<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Pexip\AuditLog;

/**
 * Admin audit log operations of the app.
 */
enum Operation: string {
	case AdminConfigUpdated = 'integration_pexip.admin_config.updated';
	case CallCreated = 'integration_pexip.call.created';
	case CallDeleted = 'integration_pexip.call.deleted';
}
