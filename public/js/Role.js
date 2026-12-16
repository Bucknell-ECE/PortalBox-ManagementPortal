import { SessionTimeOutError } from './SessionTimeOutError.js';

/**
 * Hide away the details of working with the REST API
 */
export class Role {
	/**
	 * Get a list of roles matching a query
	 *
	 * @param {String} query - a url query string of search parameters
	 * @return {Array<Role>} a list of roles that match the query
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async list(query = '') {
		const response = await fetch("/api/v2/roles.php?" + query, { "credentials": "same-origin" });

		if(response.ok) {
			return await response.json();
		}

		if(403 == response.status) {
			throw new SessionTimeOutError();
		}

		throw new Error(
			"API was unable to list roles",
			{ cause: await response.text() }
		);
	}

	/**
	 * Get a role by id
	 *
	 * @param {int} id - the unique id of the Role to retrieve
	 * @return {Role} - the role specified by the id
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async read(id) {
		const response = await fetch("/api/v2/roles.php?id=" + id, { "credentials": "same-origin" });

		if(response.ok) {
			return await response.json();
		}

		if(403 == response.status) {
			throw new SessionTimeOutError();
		}

		throw new Error(
			"API was unable to find role: " + id,
			{ cause: await response.text() }
		);
	}

	/**
	 * Add role to those tracked by API
	 *
	 * @param {Object} data - a dictionary representation of the Role
	 * @return {Role} as tracked by API
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async create(data) {
		const response = await fetch("/api/v2/roles.php", {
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
			"API was unable to save new role",
			{ cause: await response.text() }
		);
	}

	/**
	 * Modify the role specified by id
	 *
	 * @param {int} id - the unique id of the Role to modify
	 * @param {Object} data - a dictionary representation of the Role
	 * @return {Role} as tracked by API
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async modify(id, data) {
		const response = await fetch("/api/v2/roles.php?id=" + id, {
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
			"API was unable to save role",
			{ cause: await response.text() }
		);
	}
}
