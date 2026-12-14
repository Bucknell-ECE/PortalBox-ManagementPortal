<?php

declare(strict_types=1);

namespace Test\Portalbox\Model;

use PHPUnit\Framework\TestCase;
use Portalbox\Config;
use Portalbox\Enumeration\ChargePolicy;
use Portalbox\Model\EquipmentTypeModel;
use Portalbox\Model\UserModel;
use Portalbox\Query\UserQuery;
use Portalbox\Type\EquipmentType;
use Portalbox\Type\Role;
use Portalbox\Type\User;

final class UserModelTest extends TestCase {
	/** An equipment type which exists in the db */
	private static $type;

	/** The configuration */
	private static Config $config;

	public static function setUpBeforeClass(): void {
		parent::setUpBeforeClass();
		self::$config = Config::config();

		// provision an equipment type in the db
		$model = new EquipmentTypeModel(self::$config);

		$name = 'Floodlight';
		$requires_training = false;
		$charge_policy = ChargePolicy::NO_CHARGE;

		$type = (new EquipmentType())
			->set_name($name)
			->set_requires_training($requires_training)
			->set_charge_policy($charge_policy)
			->set_allow_proxy(false);

		self::$type = $model->create($type);
	}

	public static function tearDownAfterClass(): void {
		// deprovision an equipment type in the db
		$model = new EquipmentTypeModel(self::$config);
		$model->delete(self::$type->id());

		parent::tearDownAfterClass();
	}

	public function test_create_read_update_delete(): void {
		$model = new UserModel(self::$config);

		$role_id = 3;	// default id of system defined admin role

		$role = (new Role())
			->set_id($role_id);

		$name = 'Tom Egan';
		$email = 'tom@ficticious.tld';
		$comment = 'Test Monkey';
		$active = false;
		$authorizations = [self::$type->id()];
		$num_authorizations = count($authorizations);

		$user = $model->create(
			(new User())
				->set_name($name)
				->set_email($email)
				->set_comment($comment)
				->set_is_active($active)
				->set_role($role)
				->set_authorizations($authorizations)
		);

		$user_id = $user->id();
		self::assertIsInt($user_id);
		self::assertEquals($name, $user->name());
		self::assertEquals($email, $user->email());
		self::assertEquals($comment, $user->comment());
		self::assertEquals($active, $user->is_active());
		self::assertNull($user->pin());
		self::assertEquals($role_id, $user->role()->id());
		self::assertIsIterable($user->authorizations());
		self::assertCount($num_authorizations, $user->authorizations());
		self::assertContains(self::$type->id(), $user->authorizations());

		$user = $model->read($user_id);

		self::assertNotNull($user);
		self::assertEquals($user_id, $user->id());
		self::assertEquals($name, $user->name());
		self::assertEquals($email, $user->email());
		self::assertEquals($comment, $user->comment());
		self::assertEquals($active, $user->is_active());
		self::assertNull($user->pin());
		self::assertEquals($role_id, $user->role()->id());
		self::assertIsIterable($user->authorizations());
		self::assertCount($num_authorizations, $user->authorizations());
		self::assertContains(self::$type->id(), $user->authorizations());

		$name = 'Matt Lamparter';
		$email = 'matt@ficticious.tld';
		$comment = 'Test Hominid';
		$active = true;
		$pin = '2345';

		$user = $model->update(
			$user
				->set_name($name)
				->set_email($email)
				->set_comment($comment)
				->set_is_active($active)
				->set_pin($pin)
		);

		self::assertNotNull($user);
		self::assertEquals($user_id, $user->id());
		self::assertEquals($name, $user->name());
		self::assertEquals($email, $user->email());
		self::assertEquals($comment, $user->comment());
		self::assertEquals($active, $user->is_active());
		self::assertEquals($pin, $user->pin());
		self::assertEquals($role_id, $user->role()->id());

		$user = $model->read($user_id);

		self::assertNotNull($user);
		self::assertEquals($user_id, $user->id());
		self::assertEquals($name, $user->name());
		self::assertEquals($email, $user->email());
		self::assertEquals($comment, $user->comment());
		self::assertEquals($active, $user->is_active());
		self::assertEquals($pin, $user->pin());
		self::assertEquals($role_id, $user->role()->id());
		self::assertIsIterable($user->authorizations());
		self::assertCount($num_authorizations, $user->authorizations());
		self::assertContains(self::$type->id(), $user->authorizations());

		$user = $model->delete($user_id);

		self::assertNotNull($user);
		self::assertEquals($user_id, $user->id());
		self::assertEquals($name, $user->name());
		self::assertEquals($email, $user->email());
		self::assertEquals($comment, $user->comment());
		self::assertEquals($active, $user->is_active());
		self::assertEquals($pin, $user->pin());
		self::assertEquals($role_id, $user->role()->id());
		self::assertIsIterable($user->authorizations());
		self::assertCount($num_authorizations, $user->authorizations());
		self::assertContains(self::$type->id(), $user->authorizations());

		self::assertNull($model->read($user_id));
	}

	public function test_search(): void {
		$model = new UserModel(self::$config);

		$role_id = 3;	// default id of system defined admin role

		$role = (new Role())
			->set_id($role_id);

		$name1 = 'Tom Egan';
		$email1 = 'tom@ficticious.tld';
		$comment1 = 'Test Monkey';

		$name2 = 'Matt Lamparter';
		$email2 = 'matt@ficticious.tld';
		$comment2 = 'Test Hominid';

		$name3 = 'Alan  Cheville';
		$email3 = 'alan@ficticious.tld';
		$comment3 = 'Test Sponsor';

		$name4 = 'Alan Turing';
		$email4 = 'alan@ficticious.uk';
		$comment4 = 'Test Sponsor';

		$user_id_1 = $model->create(
			(new User())
				->set_name($name1)
				->set_email($email1)
				->set_comment($comment1)
				->set_is_active(false)
				->set_role($role)
				->set_authorizations([])
		)->id();

		$user_id_2 = $model->create(
			(new User())
				->set_name($name2)
				->set_email($email2)
				->set_comment($comment2)
				->set_is_active(true)
				->set_role($role)
				->set_authorizations([])
		)->id();

		$user_id_3 = $model->create(
			(new User())
				->set_name($name3)
				->set_email($email3)
				->set_comment($comment3)
				->set_is_active(true)
				->set_role($role)
				->set_authorizations([])
		)->id();

		$user_id_4 = $model->create(
			(new User())
				->set_name($name4)
				->set_email($email4)
				->set_comment($comment4)
				->set_is_active(true)
				->set_role($role)
				->set_authorizations([])
		)->id();

		// check that we can read all users
		$users = $model->search();

		self::assertIsIterable($users);
		self::assertNotEmpty($users);
		self::assertContainsOnly(User::class, $users);

		$ids = array_map(
			fn (User $user) => $user->id(),
			$users
		);

		self::assertContains($user_id_1, $ids);
		self::assertContains($user_id_2, $ids);
		self::assertContains($user_id_3, $ids);
		self::assertContains($user_id_4, $ids);

		// check that we can filter users by name
		$query = (new UserQuery())
			->set_name('Alan');
		$ids = array_map(
			fn (User $user) => $user->id(),
			$model->search($query)
		);

		self::assertNotContains($user_id_1, $ids);
		self::assertNotContains($user_id_2, $ids);
		self::assertContains($user_id_3, $ids);
		self::assertContains($user_id_4, $ids);

		// check that spaces in the middle of a name are ignored
		$query = (new UserQuery())
			->set_name('Alan Cheville');
		$ids = array_map(
			fn (User $user) => $user->id(),
			$model->search($query)
		);

		self::assertNotContains($user_id_1, $ids);
		self::assertNotContains($user_id_2, $ids);
		self::assertContains($user_id_3, $ids);
		self::assertNotContains($user_id_4, $ids);

		// check that we can filter users by email address
		$query = (new UserQuery())
			->set_email($email2);
		$ids = array_map(
			fn (User $user) => $user->id(),
			$model->search($query)
		);

		self::assertNotContains($user_id_1, $ids);
		self::assertContains($user_id_2, $ids);
		self::assertNotContains($user_id_3, $ids);
		self::assertNotContains($user_id_4, $ids);

		// cleanup
		$model->delete($user_id_1);
		$model->delete($user_id_2);
		$model->delete($user_id_3);
		$model->delete($user_id_4);
	}
}
