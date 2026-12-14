import assert from "node:assert";
import fetchMock from 'fetch-mock';
import { APIKey } from "../../public/js/APIKey.js";

fetchMock.config.allowRelativeUrls = true;
fetchMock.mockGlobal();

describe("APIKey", () => {
	beforeEach(() => {
		fetchMock
			.clearHistory()
			.removeRoutes();
	});

	it("APIKey::list throws on API error", async () => {
		const cause = "Root cause from API";

		fetchMock.route(
			"/api/v2/api-keys.php",
			{
				status: 401,
				body: cause
			}
		);

		assert.rejects(
			async () => { await APIKey.list() },
			{
				name: "Error",
				message: "API was unable to list api keys",
				cause
			}
		);
	});

	it("APIKey::list returns list of objects when successful", async () => {
		const id = 7;
		const name = "Google Apps Integration";
		const token = "56789-ABCDEF-1234-1234";
		const permissions = [55, 57];

		fetchMock.route(
			"/api/v2/api-keys.php",
			JSON.stringify([{
				id,
				name,
				token,
				permissions
			}]),
			"list"
		);

		const keys = await APIKey.list();

		assert(fetchMock.callHistory.called("list"));
		const call = fetchMock.callHistory.lastCall("list");
		assert.strictEqual(call.options.method, "get");

		assert(Array.isArray(keys));
		assert.strictEqual(keys.length, 1);
		assert.strictEqual(keys[0].id, id);
		assert.strictEqual(keys[0].name, name);
		assert.strictEqual(keys[0].token, token);
		assert.deepStrictEqual(keys[0].permissions, permissions);
	});

	it("APIKey::read throws on API error", async () => {
		const cause = "Root cause from API";
		const id = 1;

		fetchMock.route(
			"/api/v2/api-keys.php?id=" + id,
			{
				status: 401,
				body: cause
			}
		);

		assert.rejects(
			async () => { await APIKey.read(id) },
			{
				name: "Error",
				message: "API was unable to find api key: " + id,
				cause
			}
		);
	});

	it("APIKey::read returns object when found", async () => {
		const id = 7;
		const name = "Google Apps Integration";
		const token = "56789-ABCDEF-1234-1234";
		const permissions = [55, 57];

		fetchMock.route(
			"/api/v2/api-keys.php?id=" + id,
			JSON.stringify({
				id,
				name,
				token,
				permissions
			}),
			"read"
		);

		const key = await APIKey.read(id);

		assert(fetchMock.callHistory.called("read"));
		const call = fetchMock.callHistory.lastCall("read");
		assert.strictEqual(call.options.method, "get");

		assert.strictEqual(key.id, id);
		assert.strictEqual(key.name, name);
		assert.strictEqual(key.token, token);
		assert.deepStrictEqual(key.permissions, permissions);
	});

	it("APIKey::create throws on API error", async () => {
		const cause = "Root cause from API";

		const name = "Google Apps Integration";
		const token = "56789-ABCDEF-1234-1234";
		const permissions = [55, 57];

		fetchMock.route(
			"/api/v2/api-keys.php",
			{
				status: 401,
				body: cause
			}
		);

		assert.rejects(
			async () => {
				await APIKey.create({
					name,
					token,
					permissions
				})
			},
			{
				name: "Error",
				message: "API was unable to save new api key",
				cause
			}
		);
	});

	it("APIKey::create returns object when successful", async () => {
		const id = 7;
		const name = "Google Apps Integration";
		const token = "56789-ABCDEF-1234-1234";
		const permissions = [55, 57];

		const payload = {
			name,
			token,
			permissions
		};

		fetchMock.route(
			"/api/v2/api-keys.php",
			JSON.stringify({
				id,
				name,
				token,
				permissions
			}),
			"create"
		);

		const key = await APIKey.create(payload);

		assert(fetchMock.callHistory.called("create"));
		const call = fetchMock.callHistory.lastCall("create");
		assert.strictEqual(call.options.method, "put");
		assert.strictEqual(call.options.body, JSON.stringify(payload));

		assert.strictEqual(key.id, id);
		assert.strictEqual(key.name, name);
		assert.strictEqual(key.token, token);
		assert.deepStrictEqual(key.permissions, permissions);
	});

	it("APIKey::modify throws on API error", async () => {
		const cause = "Root cause from API";

		const id = 7;
		const name = "Google Apps Integration";
		const token = "56789-ABCDEF-1234-1234";
		const permissions = [55, 57];

		fetchMock.route(
			"/api/v2/api-keys.php?id=" + id,
			{
				status: 401,
				body: cause
			}
		);

		assert.rejects(
			async () => {
				await APIKey.modify(id, {
					name,
					token,
					permissions
				})
			},
			{
				name: "Error",
				message: "API was unable to save api key",
				cause
			}
		);
	});

	it("APIKey::modify returns object when successful", async () => {
		const id = 7;
		const name = "Google Apps Integration";
		const token = "56789-ABCDEF-1234-1234";
		const permissions = [55, 57];

		const payload = {
			id,
			name,
			token,
			permissions
		};

		fetchMock.route(
			"/api/v2/api-keys.php?id=" + id,
			JSON.stringify({
				id,
				name,
				token,
				permissions
			}),
			"modify"
		);

		const key = await APIKey.modify(id, payload);

		assert(fetchMock.callHistory.called("modify"));
		const call = fetchMock.callHistory.lastCall("modify");
		assert.strictEqual(call.options.method, "post");
		assert.strictEqual(call.options.body, JSON.stringify(payload));

		assert.strictEqual(key.id, id);
		assert.strictEqual(key.name, name);
		assert.strictEqual(key.token, token);
		assert.deepStrictEqual(key.permissions, permissions);
	});

	it("APIKey::delete throws on API error", async () => {
		const cause = "Root cause from API";

		const id = 7;

		fetchMock.route(
			"/api/v2/api-keys.php?id=" + id,
			{
				status: 401,
				body: cause
			}
		);

		assert.rejects(
			async () => { await APIKey.delete(id) },
			{
				name: "Error",
				message: "API was unable to delete API key",
				cause
			}
		);
	});

	it("APIKey::delete returns object when successful", async () => {
		const id = 7;
		const name = "Google Apps Integration";
		const token = "56789-ABCDEF-1234-1234";
		const permissions = [55, 57];

		fetchMock.route(
			"/api/v2/api-keys.php?id=" + id,
			JSON.stringify({
				id,
				name,
				token,
				permissions
			}),
			"delete"
		);

		const key = await APIKey.delete(id);

		assert(fetchMock.callHistory.called("delete"));
		const call = fetchMock.callHistory.lastCall("delete");
		assert.strictEqual(call.options.method, "delete");

		assert.strictEqual(key.id, id);
		assert.strictEqual(key.name, name);
		assert.strictEqual(key.token, token);
		assert.deepStrictEqual(key.permissions, permissions);
	});
});