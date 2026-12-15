<?php

namespace Portalbox;

use InvalidArgumentException;
use Portalbox\Exception\AuthenticationException;
use Portalbox\Exception\AuthorizationException;
use Portalbox\Exception\NotFoundException;
use Portalbox\Exception\OutOfServiceDeviceException;
use Portalbox\Transform\NullOutputTransformer;
use Portalbox\Transform\OutputTransformer;
use Throwable;

/**
 * Use a transformer to convert data to an HTTP response
 */
class ResponseHandler {
	public const GENERIC_ERROR_MESSAGE = 'An error occurred and unfortunately, we don\'t know how to describe it.';

	/**
	 * Encodes and sends data to the requester
	 *
	 * @param Portalbox\Type\*|array $data - an object or list of objects to
	 *     render into an HTTP response
	 * @param OutputTransformer|null $transformer - a transformer which can
	 *     transform the $data object into a dictionary whose values
	 *     are null, string, int, float, dictionaries, or arrays with the
	 *     compound types having the same restrictions when $traverse is
	 *     true or a dictionary whose values are null, string, int, and float
	 *     otherwise
	 */
	public static function render($data, ?OutputTransformer $transformer = null): void {
		if (null === $transformer) {
			$transformer = new NullOutputTransformer();
		}

		if (null === $data) {
			throw new InvalidArgumentException('Unable to transform NULL value into response data');
		} else if (is_iterable($data)) {
			self::render_list_response($transformer, $data);
		} else {
			self::render_object_response($transformer, $data);
		}
	}

	/**
	 * Set the HTTP response code based on exception type
	 */
	public static function setResponseCode(Throwable $t) {
		switch ($t::class) {
			case InvalidArgumentException::class:
				http_response_code(400);
				break;
			case AuthenticationException::class:
				http_response_code(401);
				break;
			case AuthorizationException::class:
				http_response_code(403);
				break;
			case NotFoundException::class:
				http_response_code(404);
				break;
			case OutOfServiceDeviceException::class:
				http_response_code(409);
				break;
			default:
				http_response_code(500);
		}
	}

	/**
	 * Decide on the encoding for the response and render the data into
	 * the response accordingly
	 *
	 * @param iterable $data - the list of objects to render into the response
	 */
	private static function render_list_response(OutputTransformer $transformer, iterable $data): void {
		// check request for desired encoding
		switch ($_SERVER['HTTP_ACCEPT'] ?? 'application/json') {
			case 'text/csv':
				header('Content-Type: text/csv');
				$out = fopen('php://output', 'w');
				fputcsv($out, $transformer->get_column_headers(), escape: '');
				foreach ($data as $list_item) {
					fputcsv($out, array_values($transformer->serialize($list_item)), escape: '');
				}
				fclose($out);
				break;
			case 'application/json':
			default:
				$is_first_element = true;

				header('Content-Type: application/json');

				// not a fan of writing json literals but it does allow us
				// to stream items
				echo '[';
				foreach ($data as $list_item) {
					if (!$is_first_element ) {
						echo ',';
					} else {
						$is_first_element = false;
					}
					echo json_encode($transformer->serialize($list_item));
					
				}
				echo ']';
		}
	}

	/**
	 * Render the data into the response
	 *
	 * @param Portalbox\Type\* $data - the object to render into the response
	 */
	private static function render_object_response(OutputTransformer $transformer, $data): void {
		$encoded = json_encode($transformer->serialize($data, true));

		if (false !== $encoded) {
			header('Content-Type: application/json');
			echo $encoded;
		} else {
			http_response_code(500);
			die(json_last_error_msg());
		}
	}
}
