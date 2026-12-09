<?php

declare(strict_types=1);

namespace Test\Portalbox\Service;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Portalbox\Enumeration\CardType;
use Portalbox\Enumeration\Permission;
use Portalbox\Exception\AuthenticationException;
use Portalbox\Exception\AuthorizationException;
use Portalbox\Exception\NotFoundException;
use Portalbox\Model\CardModel;
use Portalbox\Model\UserModel;
use Portalbox\Query\CardQuery;
use Portalbox\Service\CardService;
use Portalbox\Session;
use Portalbox\Type\EquipmentType;
use Portalbox\Type\ProxyCard;
use Portalbox\Type\Role;
use Portalbox\Type\ShutdownCard;
use Portalbox\Type\User;
use Portalbox\Type\UserCard;

final class CardServiceTest extends TestCase {
	#region test create()

	public function testCreateThrowsWhenNotAuthenticated() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(null);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(AuthenticationException::class);
		self::expectExceptionMessage(CardService::ERROR_UNAUTHENTICATED_CREATE);
		$service->create('not a file path');
	}

	public function testCreateThrowsWhenNotAuthorized() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role((new Role())->set_id(2))
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(AuthorizationException::class);
		self::expectExceptionMessage(CardService::ERROR_UNAUTHORIZED_CREATE);
		$service->create('not a file path');
	}

	public function testCreateThrowsWhenFileIsNotReadable() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_INVALID_CARD_DATA);
		// PHP warning is intentionally suppressed in next line for testing
		@$service->create('file_does_not_exist.json');
	}

	public function testCreateThrowsWhenDataIsNotArray() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_INVALID_CARD_DATA);
		$service->create(realpath(__DIR__ . '/CardServiceTestData/CreateThrowsWhenDataIsNotArray.json'));
	}

	public function testCreateThrowsWhenIdIsNotSpecified() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_CARD_ID_IS_REQUIRED);
		$service->create(realpath(__DIR__ . '/CardServiceTestData/CreateThrowsWhenIdIsNotSpecified.json'));
	}

	public function testCreateThrowsWhenIdIsInvalid() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_CARD_ID_IS_REQUIRED);
		$service->create(realpath(__DIR__ . '/CardServiceTestData/CreateThrowsWhenIdIsInvalid.json'));
	}

	public function testCreateThrowsWhenTypeIsNotSpecified() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_CARD_TYPE_IS_REQUIRED);
		$service->create(realpath(__DIR__ . '/CardServiceTestData/CreateThrowsWhenTypeIsNotSpecified.json'));
	}

	public function testCreateThrowsWhenTypeIsNotInt() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_CARD_TYPE_IS_REQUIRED);
		$service->create(realpath(__DIR__ . '/CardServiceTestData/CreateThrowsWhenTypeIsNotInt.json'));
	}

	public function testCreateThrowsWhenTypeIsInvalid() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_CARD_TYPE_IS_INVALID);
		$service->create(realpath(__DIR__ . '/CardServiceTestData/CreateThrowsWhenTypeIsInvalid.json'));
	}

	public function testCreateThrowsWhenUserIsNotSpecified() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_USER_ID_IS_REQUIRED);
		$service->create(realpath(__DIR__ . '/CardServiceTestData/CreateThrowsWhenUserIsNotSpecified.json'));
	}

	public function testCreateThrowsWhenUserIdIsInvalid() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_USER_ID_IS_REQUIRED);
		$service->create(realpath(__DIR__ . '/CardServiceTestData/CreateThrowsWhenUserIdIsInvalid.json'));
	}

	public function testCreateThrowsWhenUserDoesNotExist() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);

		$userModel = $this->createStub(UserModel::class);
		$userModel->method('read')->willReturn(null);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_USER_ID_IS_INVALID);
		$service->create(realpath(__DIR__ . '/CardServiceTestData/CreateThrowsWhenUserDoesNotExist.json'));
	}

	public function testCreateUserCardSuccess() {
		// some data that matches values in the json file
		$id = 123456789;
		$user_id = 12;

		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createMock(CardModel::class);
		$cardModel->expects($this->once())->method('create')->with(
			$this->callback(
				fn($card) =>
					$card->type() === CardType::USER
					&& $card->id() === $id
					&& $card->user_id() === $user_id
			)
		)
		->willReturnArgument(0);

		$userModel = $this->createStub(UserModel::class);
		$userModel->method('read')->willReturn(new User());

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		$card = $service->create(realpath(__DIR__ . '/CardServiceTestData/CreateUserCardSuccess.json'));

		self::assertInstanceOf(UserCard::class, $card);
		self::assertSame($id, $card->id());
		self::assertSame($user_id, $card->user_id());
	}

	public function testCreateShutdownCardSuccess() {
		// some data that matches values in the json file
		$id = 123456789;

		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createMock(CardModel::class);
		$cardModel->expects($this->once())->method('create')->with(
			$this->callback(
				fn($card) =>
					$card->type() === CardType::SHUTDOWN
					&& $card->id() === $id
			)
		)
		->willReturnArgument(0);

		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		$card = $service->create(realpath(__DIR__ . '/CardServiceTestData/CreateShutdownCardSuccess.json'));

		self::assertInstanceOf(ShutdownCard::class, $card);
		self::assertSame($id, $card->id());
	}

	public function testCreateProxyCardSuccess() {
		// some data that matches values in the json file
		$id = 123456789;

		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::CREATE_CARD])
				)
		);

		$cardModel = $this->createMock(CardModel::class);
		$cardModel->expects($this->once())->method('create')->with(
			$this->callback(
				fn($card) =>
					$card->type() === CardType::PROXY
					&& $card->id() === $id
			)
		)
		->willReturnArgument(0);

		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		$card = $service->create(realpath(__DIR__ . '/CardServiceTestData/CreateProxyCardSuccess.json'));

		self::assertInstanceOf(ProxyCard::class, $card);
		self::assertSame($id, $card->id());
	}

	#endregion test create()

	#region test read()

	public function testReadThrowsWhenNotAuthenticated() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(null);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(AuthenticationException::class);
		self::expectExceptionMessage(CardService::ERROR_UNAUTHENTICATED_READ);
		$service->read(123456789);
	}

	public function testReadThrowsWhenNotAuthorized() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role((new Role())->set_id(2))
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(AuthorizationException::class);
		self::expectExceptionMessage(CardService::ERROR_UNAUTHORIZED_READ);
		$service->read(123456789);
	}

	public function testReadThrowsWhenCardDoesNotExist() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::READ_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$cardModel->method('read')->willReturn(null);

		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(NotFoundException::class);
		self::expectExceptionMessage(CardService::ERROR_CARD_NOT_FOUND);
		$service->read(123456789);
	}

	public function testReadSuccess() {
		$card = new ProxyCard();

		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::READ_CARD])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$cardModel->method('read')->willReturn($card);

		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::assertSame($card, $service->read(123456789));
	}

	#endregion test read()

	#region test readAll()

	public function testReadAllThrowsWhenNotAuthenticated() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(null);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(AuthenticationException::class);
		self::expectExceptionMessage(CardService::ERROR_UNAUTHENTICATED_READ);
		$service->readAll([]);
	}

	public function testReadAllThrowsWhenIdFilterIsNotInteger() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role((new Role())->set_id(2))
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_ID_FILTER_MUST_BE_INT);
		$service->readAll(['card' => 'meh']);
	}

	public function testReadAllThrowsWhenUserFilterIsNotInteger() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role((new Role())->set_id(2))
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_USER_FILTER_MUST_BE_INT);
		$service->readAll(['user_id' => 'meh']);
	}

	public function testReadAllThrowsWhenTypeFilterIsNotInteger() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role((new Role())->set_id(2))
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_TYPE_FILTER_MUST_BE_INT);
		$service->readAll(['type' => 'meh']);
	}

	public function testReadAllThrowsWhenTypeFilterIsNotCardType() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role((new Role())->set_id(2))
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(InvalidArgumentException::class);
		self::expectExceptionMessage(CardService::ERROR_TYPE_FILTER_MUST_BE_INT);
		$service->readAll(['type' => '6502']);
	}

	public function testReadAllThrowsWhenNotAuthorized() {
		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role((new Role())->set_id(2))
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(AuthorizationException::class);
		self::expectExceptionMessage(CardService::ERROR_UNAUTHORIZED_READ);
		$service->readAll([]);
	}

	public function testReadAllThrowsWhenUserTriesToReadOtherUsersCards() {
		$authenticatedUserId = 123;

		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_id($authenticatedUserId)
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::LIST_OWN_CARDS])
				)
		);

		$cardModel = $this->createStub(CardModel::class);
		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::expectException(AuthorizationException::class);
		self::expectExceptionMessage(CardService::ERROR_UNAUTHORIZED_READ);
		$service->readAll(['user_id' => (string)($authenticatedUserId + 1)]);
	}

	public function testReadAllSuccessForUserReadingOwnCards() {
		$authenticatedUserId = 123;
		$cards = [
			new UserCard()
		];

		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_id($authenticatedUserId)
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::LIST_OWN_CARDS])
				)
		);

		$cardModel = $this->createMock(CardModel::class);
		$cardModel->expects($this->once())->method('search')->with(
			$this->callback(
				fn(CardQuery $query) => $query->user_id() === $authenticatedUserId
			)
		)
		->willReturn($cards);

		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::assertSame(
			$cards,
			$service->readAll(['user_id' => (string)($authenticatedUserId)])
		);
	}

	#[DataProvider('getReadAllFilters')]
	public function testReadAllSuccessForAllCards(
		$filters,
		$user_id,
		$id,
		$type
	) {
		$cards = [
			new UserCard()
		];

		$session = $this->createStub(Session::class);
		$session->method('get_authenticated_user')->willReturn(
			(new User())
				->set_role(
					(new Role())
						->set_id(2)
						->set_permissions([Permission::LIST_CARDS])
				)
		);

		$cardModel = $this->createMock(CardModel::class);
		$cardModel->expects($this->once())->method('search')->with(
			$this->callback(
				fn(CardQuery $query) =>
					$query->user_id() === $user_id
					&& $query->id() === $id
					&& $query->type() === $type
			)
		)
		->willReturn($cards);

		$userModel = $this->createStub(UserModel::class);

		$service = new CardService(
			$session,
			$cardModel,
			$userModel
		);

		self::assertSame(
			$cards,
			$service->readAll($filters)
		);
	}

	public static function getReadAllFilters(): iterable {
		yield [
			[],
			NULL,
			NULL,
			NULL
		];

		yield [
			['user_id' => '123'],
			123,
			NULL,
			NULL
		];

		yield [
			['card' => '12'],
			NULL,
			12,
			NULL
		];

		yield [
			['type' => CardType::USER->value],
			NULL,
			NULL,
			CardType::USER
		];
	}

	#endregion test readAll()
}
