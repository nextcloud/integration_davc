<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\DAVC\Tests\Unit\Utile;

use OCA\DAVC\Utile\Sanitizer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SanitizerTest extends TestCase {

	private const OUTLOOK_UID = '040000008200E00074C5B7101A82E0080000000000000000000000000000000000000000'
		. '340000004D14C68E6D285940B19A7D3D1DC1F8D265356566633562362D326566382D34313'
		. '8362D623133382D623834616663393537663862';

	/**
	 * Outlook UID wrapping a foreign (vCal-Uid) UID, which hex encodes and so doubles its length
	 */
	private static function outlookWrappedUid(): string {
		return '040000008200E00074C5B7101A82E00800000000000000000000000000000000000000004C0000007643616C2D55696400000001000000'
			. strtoupper(bin2hex('7kukuqrfedlm2f9t6vsbd8cphj_R20260105T090000_r20260601T090000@group.calendar.google.com')) . '00';
	}

	public static function preservedUidProvider(): array {
		return [
			'uuid' => ['e5efc5b6-2ef8-4186-b138-b84afc957f8b'],
			'email style' => ['20260101T000000Z-1234@example.com'],
			'outlook' => [self::OUTLOOK_UID],
			'outlook wrapped foreign uid' => [self::outlookWrappedUid()],
			'column length' => [str_repeat('a', 512)],
		];
	}

	#[DataProvider('preservedUidProvider')]
	public function testObjectNamePreservesUid(string $uid): void {
		$this->assertSame($uid, Sanitizer::objectName($uid));
	}

	public static function hashedUidProvider(): array {
		return [
			'slash' => ['abc/def+ghi=='],
			'leading slash' => ['/event-1'],
		];
	}

	#[DataProvider('hashedUidProvider')]
	public function testObjectNameHashesUidWithSlash(string $uid): void {
		$this->assertSame(hash('sha256', $uid), Sanitizer::objectName($uid));
	}
}
