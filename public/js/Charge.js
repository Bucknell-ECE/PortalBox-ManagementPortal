import { SessionTimeOutError } from './SessionTimeOutError.js';

/**
 * Hide away the details of working with the REST API
 */
export class Charge {
	/**
	 * Get a list of charges matching a query
	 *
	 * @param {String} query a url query string of search parameters
	 * @return {Charge[]} a list of charges that match the query
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async list(query = '') {
		const response = await fetch("/api/v2/charges.php?" + query, { "credentials": "same-origin" });

		if(response.ok) {
			return await response.json();
		}

		if(403 == response.status) {
			throw new SessionTimeOutError();
		}

		throw new Error(
			"API was unable to list charges",
			{ cause: await response.text() }
		);
	}

	/**
	 * Get a charge by id
	 *
	 * @param {int} id the unique id of the Charge to retrieve
	 * @return {Charge} specified by the id
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async read(id) {
		const response = await fetch("/api/v2/charges.php?id=" + id, { "credentials": "same-origin" });

		if(response.ok) {
			return await response.json();
		}

		if(403 == response.status) {
			throw new SessionTimeOutError();
		}

		throw new Error(
			"API was unable to find charge: " + id,
			{ cause: await response.text() }
		);
	}
}
