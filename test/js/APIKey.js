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
});