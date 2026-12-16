import { SessionTimeOutError } from './SessionTimeOutError.js';

/**
 * Hide away the details of working with the REST API
 */
export class Payment {
	/**
	 * Get a list of payments matching a query
	 *
	 * @param {String} query - a url query string of search parameters
	 * @return {Payment[]} a list of payments that match the query
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async list(query = '') {
		const response = await fetch("/api/v2/payments.php?" + query, { "credentials": "same-origin" });

		if(response.ok) {
			return await response.json();
		}

		if(403 == response.status) {
			throw new SessionTimeOutError();
		}

		throw new Error(
			"API was unable to list payments",
			{ cause: await response.text() }
		);
	}

	/**
	 * Add payment to those tracked by API
	 *
	 * @return {Payment} as tracked by API
	 * @throws {SessionTimeOutError} if the user session has expired
	 * @throws {Error} if any other error occurs
	 */
	static async create(data) {
		const response = await fetch("/api/v2/payments.php", {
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
			"API was unable to save new payment",
			{ cause: await response.text() }
		);
	}
}
