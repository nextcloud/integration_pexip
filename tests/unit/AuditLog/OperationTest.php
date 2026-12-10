<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Pexip\Tests\AuditLog;

use OCA\Pexip\AuditLog\Operation;
use OCP\Log\Audit\CriticalActionPerformedEvent;
use PHPUnit\Framework\TestCase;

class OperationTest extends TestCase {

	public function testOperationIdsMatchServerFormat(): void {
		foreach (Operation::cases() as $operation) {
			$this->assertMatchesRegularExpression('/^[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*$/', $operation->value);
		}
	}

	public function testEventCarriesMessageParametersAndOperation(): void {
		$event = Operation::CallDeleted->event('Message %s', ['pexipId' => 'alice']);

		$this->assertSame('Message %s', $event->getLogMessage());
		$this->assertSame(['pexipId' => 'alice'], $event->getParameters());
		$this->assertFalse($event->getObfuscateParameters());
		$this->assertOperation(Operation::CallDeleted, $event);
	}

	public function testNullParameterBecomesEmptyString(): void {
		$event = Operation::CallDeleted->event('Message %s', ['pexipId' => null]);

		$this->assertSame(['pexipId' => ''], $event->getParameters());
	}

	private function assertOperation(Operation $operation, CriticalActionPerformedEvent $event): void {
		if (method_exists($event, 'getOperation')) {
			$this->assertSame($operation->value, $event->getOperation());
		}
	}

}
