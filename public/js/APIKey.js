import { SessionTimeOutError } from './SessionTimeOutError.js';

/**
 * Hide away the details of working with the REST API
 */
export class APIKey {
	/**
	 * Get a list of api keys
	 *
	 * @return {APIKey[]} a list of api keys
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async list() {
		const response = await fetch("/api/v2/api-keys.php", { "credentials": "same-origin" });

		if(response.ok) {
			return await response.json();
		}

		if(403 == response.status) {
			throw new SessionTimeOutError();
		}

		throw new Error(
			"API was unable to list api keys",
			{ cause: await response.text() }
		);
	}

	/**
	 * Get an api key by id
	 *
	 * @param {int} id the unique id of the APIKey to retrieve
	 * @return {APIKey} specified by the id
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async read(id) {
		const response = await fetch("/api/v2/api-keys.php?id=" + id, { "credentials": "same-origin" });

		if(response.ok) {
			return await response.json();
		}

		if(403 == response.status) {
			throw new SessionTimeOutError();
		}

		throw new Error(
			"API was unable to find api key: " + id,
			{ cause: await response.text() }
		);
	}

	/**
	 * Add api key to those tracked by API
	 *
	 * @return {APIKey} as tracked by API
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async create(data) {
		const response = await fetch("/api/v2/api-keys.php", {
			body: JSON.stringify(data),
			credentials: "include",
			headers: {
				"Content-Type": "application/json"
			},
			method: "PUT"
		});

		if(response.ok) {
			return await response.json();
		}

		if(403 == response.status) {
			throw new SessionTimeOutError();
		}

		throw new Error(
			"API was unable to save new api key",
			{ cause: await response.text() }
		);
	}

	/**
	 * Modify the api key specified by id
	 *
	 * @param {int} id the unique id of the APIKey to modify
	 * @return {APIKey} specified by the id
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async modify(id, data) {
		const response = await fetch("/api/v2/api-keys.php?id=" + id, {
			body: JSON.stringify(data),
			credentials: "include",
			headers: {
				"Content-Type": "application/json"
			},
			method: "POST"
		});

		if(response.ok) {
			return await response.json();
		}

		if(403 == response.status) {
			throw new SessionTimeOutError();
		}

		throw new Error(
			"API was unable to save api key",
			{ cause: await response.text() }
		);
	}

	/**
	 * Delete the api key specified by id
	 *
	 * @param {int} id the unique id of the APIKey to delete
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async delete(id) {
		const response = await fetch("/api/v2/api-keys.php?id=" + id, {
			credentials: "include",
			method: "DELETE"
		});

		if(response.ok) {
			return await response.json();
		}

		if(403 == response.status) {
			throw new SessionTimeOutError();
		}

		throw new Error(
			"API was unable to delete API key",
			{ cause: await response.text() }
		);
	}
}
