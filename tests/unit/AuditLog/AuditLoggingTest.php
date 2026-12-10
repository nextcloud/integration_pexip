<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Pexip\Tests\AuditLog;

use OCA\Pexip\AuditLog\Operation;
use OCA\Pexip\Controller\ConfigController;
use OCA\Pexip\Db\Call;
use OCA\Pexip\Db\CallMapper;
use OCA\Pexip\Service\PexipService;
use OCP\Collaboration\Reference\IReferenceManager;
use OCP\EventDispatcher\IEventDispatcher;
use OCP\IAppConfig;
use OCP\IRequest;
use OCP\Log\Audit\CriticalActionPerformedEvent;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class AuditLoggingTest extends TestCase {

	private IAppConfig&MockObject $appConfig;
	private CallMapper&MockObject $callMapper;
	private IEventDispatcher&MockObject $eventDispatcher;
	/** @var list<CriticalActionPerformedEvent> */
	private array $events = [];

	protected function setUp(): void {
		parent::setUp();
		$this->appConfig = $this->createMock(IAppConfig::class);
		$this->callMapper = $this->createMock(CallMapper::class);
		$this->eventDispatcher = $this->createMock(IEventDispatcher::class);
		$this->eventDispatcher->method('dispatchTyped')
			->willReturnCallback(function (object $event): void {
				$this->assertInstanceOf(CriticalActionPerformedEvent::class, $event);
				$this->events[] = $event;
			});
	}

	private function service(): PexipService {
		return new PexipService($this->appConfig, $this->createMock(IReferenceManager::class), $this->callMapper, $this->eventDispatcher);
	}

	public function testAdminConfigLogsChangedKeysOnly(): void {
		$controller = new ConfigController('integration_pexip', $this->createMock(IRequest::class), $this->appConfig, 'admin', $this->eventDispatcher);

		$controller->setAdminConfig(['pexip_url' => 'https://pexip.example.com']);

		$this->assertCount(1, $this->events);
		$this->assertSame(['changedKeys' => 'pexip_url'], $this->events[0]->getParameters());
		$this->assertOperation(Operation::AdminConfigUpdated, $this->events[0]);
	}

	public function testCreateCallLogsCallWithoutPins(): void {
		$call = new Call();
		$call->setPexipId('abc');
		$this->callMapper->method('createCall')->willReturn($call);

		$this->service()->createCall('alice', 'Weekly', '1234', '5678', true, true);

		$this->assertCount(1, $this->events);
		$parameters = $this->events[0]->getParameters();
		$this->assertSame(['pexipId', 'userId', 'allowGuests'], array_keys($parameters));
		$this->assertSame('alice', $parameters['userId']);
		$this->assertSame('allowed', $parameters['allowGuests']);
		$this->assertNotContains('1234', $parameters);
		$this->assertNotContains('5678', $parameters);
		$this->assertOperation(Operation::CallCreated, $this->events[0]);
	}

	public function testFailedCreateCallLogsNothing(): void {
		$this->callMapper->method('createCall')->willThrowException(new \Exception('db'));

		$this->service()->createCall('alice', 'Weekly');

		$this->assertCount(0, $this->events);
	}

	public function testDeleteCallLogsDeletion(): void {
		$this->callMapper->method('deleteUserCallFromPexipId')->willReturn(new Call());

		$this->assertTrue($this->service()->deleteCall('alice', 'abc'));

		$this->assertCount(1, $this->events);
		$this->assertSame(['pexipId' => 'abc', 'userId' => 'alice'], $this->events[0]->getParameters());
		$this->assertOperation(Operation::CallDeleted, $this->events[0]);
	}

	public function testDeleteOfUnknownCallLogsNothing(): void {
		$this->callMapper->method('deleteUserCallFromPexipId')->willReturn(null);

		$this->assertFalse($this->service()->deleteCall('alice', 'abc'));

		$this->assertCount(0, $this->events);
	}

	private function assertOperation(Operation $operation, CriticalActionPerformedEvent $event): void {
		if (method_exists($event, 'getOperation')) {
			$this->assertSame($operation->value, $event->getOperation());
		}
	}
}
