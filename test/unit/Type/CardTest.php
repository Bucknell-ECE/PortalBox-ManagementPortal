<?php

declare(strict_types=1);

namespace Test\Portalbox\Type;

use PHPUnit\Framework\TestCase;
use Portalbox\Enumeration\CardType;
use Portalbox\Type\ProxyCard;
use Portalbox\Type\ShutdownCard;
use Portalbox\Type\UserCard;

final class CardTest extends TestCase {
	public function testAgreement(): void {
		$id = 987654321;
		$equipment_type_id = 42;
		$user_id = 34;

		$card = (new ShutdownCard())->set_id($id);

		self::assertEquals($id, $card->id());
		self::assertEquals(CardType::SHUTDOWN, $card->type());

		$card = (new ProxyCard())->set_id($id);

		self::assertEquals($id, $card->id());
		self::assertEquals(CardType::PROXY, $card->type());

		$card = (new UserCard())
			->set_id($id)
			->set_user_id($user_id);

		self::assertEquals($id, $card->id());
		self::assertEquals(CardType::USER, $card->type());
		self::assertEquals($user_id, $card->user_id());
	}
}
