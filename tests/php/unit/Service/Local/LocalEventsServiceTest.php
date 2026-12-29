<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\DAVC\Tests\Unit\Service\Local;

use OCA\DAVC\Models\Calendars\Entity;
use OCA\DAVC\Service\Local\LocalEventsService;
use PHPUnit\Framework\TestCase;

class LocalEventsServiceTest extends TestCase {

	private function entity(string $uid): Entity {
		$entity = new Entity();
		$entity->localCollectionId = 1;
		$entity->remoteCollectionId = '/calendars/user/personal/';
		$entity->remoteEntityId = 'event-1.ics';
		$entity->data = "BEGIN:VCALENDAR\r\n"
			. "VERSION:2.0\r\n"
			. "PRODID:-//Test//Test//EN\r\n"
			. "BEGIN:VEVENT\r\n"
			. "UID:{$uid}\r\n"
			. "DTSTAMP:20260101T000000Z\r\n"
			. "DTSTART:20260101T100000Z\r\n"
			. "DTEND:20260101T110000Z\r\n"
			. "END:VEVENT\r\n"
			. "END:VCALENDAR\r\n";
		return $entity;
	}

	public function testFromEntityModelUsesUidAsUuid(): void {
		$result = (new LocalEventsService())->fromEntityModel($this->entity('event-1@example.com'));

		$this->assertSame('event-1@example.com', $result->getUuid());
	}

	public function testFromEntityModelHashesUidWithSlash(): void {
		$result = (new LocalEventsService())->fromEntityModel($this->entity('abc/def+ghi=='));

		$this->assertSame(hash('sha256', 'abc/def+ghi=='), $result->getUuid());
	}
}
