<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Pexip\Tests\Unit\AuditLog;

use OCA\Pexip\AuditLog\AuditLogger;
use OCA\Pexip\AuditLog\Operation;
use OCP\EventDispatcher\IEventDispatcher;
use OCP\Log\Audit\CriticalActionPerformedEvent;
use PHPUnit\Framework\MockObject\MockObject;
use Test\TestCase;

class AuditLogTest extends TestCase {
	private IEventDispatcher&MockObject $eventDispatcher;
	/** @var list<CriticalActionPerformedEvent> */

	protected function setUp(): void {
		parent::setUp();
		$this->eventDispatcher = $this->createMock(IEventDispatcher::class);
		$this->auditLogger = new AuditLogger($this->eventDispatcher);
	}

	private static function hasOperation(CriticalActionPerformedEvent $event, string $operation): bool {
		return !method_exists($event, 'getOperation') || $event->getOperation() === $operation;
	}

	private function expectAuditEvent(string $operation, string $message, array $parameters): void {
		$this->eventDispatcher->expects($this->once())
			->method('dispatchTyped')
			->with($this->callback(function (CriticalActionPerformedEvent $event) use ($operation, $message, $parameters): bool {
				$this->assertTrue($this->hasOperation($event, $operation));
				$this->assertSame($message, $event->getLogMessage());
				$this->assertSame($parameters, $event->getParameters());
				$this->assertFalse($event->getObfuscateParameters());
				return true;
			}));
	}

	public function testLog(): void {
		$this->expectAuditEvent('integration_pexip.admin_config.updated', 'Pexip admin settings were changed: %s', ['keys' => 'value 1, value 2']);

		$this->auditLogger->log(Operation::AdminConfigUpdated, 'Pexip admin settings were changed: %s',
			['keys' => 'value 1, value 2']);
	}

	public function testNullParameterBecomesEmptyString(): void {
		$this->expectAuditEvent('integration_pexip.call.deleted', 'Pexip call %s was deleted', ['pexipId' => '']);

		$this->auditLogger->log(Operation::CallDeleted, 'Pexip call %s was deleted',
			['pexipId' => null]);
	}
}
