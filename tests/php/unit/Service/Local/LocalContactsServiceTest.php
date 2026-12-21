<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\DAVC\Tests\Unit\Service\Local;

use OCA\DAVC\Models\Contacts\Entity;
use OCA\DAVC\Service\Local\LocalContactsService;
use PHPUnit\Framework\TestCase;

class LocalContactsServiceTest extends TestCase {

	private function entity(string $uid): Entity {
		$entity = new Entity();
		$entity->localCollectionId = 1;
		$entity->remoteCollectionId = '/addressbooks/user/contacts/';
		$entity->remoteEntityId = 'contact-1.vcf';
		$entity->data = "BEGIN:VCARD\r\n"
			. "VERSION:3.0\r\n"
			. "UID:{$uid}\r\n"
			. "FN:Jane Doe\r\n"
			. "END:VCARD\r\n";
		return $entity;
	}

	public function testFromEntityModelUsesUidAsUuid(): void {
		$result = (new LocalContactsService())->fromEntityModel($this->entity('contact-1@example.com'));

		$this->assertSame('contact-1@example.com', $result->getUuid());
	}

	public function testFromEntityModelHashesUidWithSlash(): void {
		$result = (new LocalContactsService())->fromEntityModel($this->entity('abc/def+ghi=='));

		$this->assertSame(hash('sha256', 'abc/def+ghi=='), $result->getUuid());
	}
}
