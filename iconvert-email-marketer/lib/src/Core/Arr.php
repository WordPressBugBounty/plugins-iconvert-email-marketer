<?php

namespace IconvertEmailMarketer\Core;

use ArrayAccess;
use Closure;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dot-notation array helpers.
 *
 * Ports the subset of IlluminateAgnostic\Arr\Support\Arr ( pragmarx/ia-arr ) the plugin uses, with the same behaviour.
 * The package was dropped because its signatures raise PHP 8.4+ deprecations on every load.
 */
class Arr {

	public static function accessible( $value ) {
		return is_array( $value ) || $value instanceof ArrayAccess;
	}

	public static function exists( $array, $key ) {
		if ( $array instanceof ArrayAccess ) {
			return $array->offsetExists( $key );
		}

		return array_key_exists( $key, $array );
	}

	public static function get( $array, $key, $default = null ) {
		if ( ! static::accessible( $array ) ) {
			return static::value( $default );
		}

		if ( is_null( $key ) ) {
			return $array;
		}

		if ( static::exists( $array, $key ) ) {
			return $array[ $key ];
		}

		if ( strpos( (string) $key, '.' ) === false ) {
			return $array[ $key ] ?? static::value( $default );
		}

		foreach ( explode( '.', $key ) as $segment ) {
			if ( static::accessible( $array ) && static::exists( $array, $segment ) ) {
				$array = $array[ $segment ];
			} else {
				return static::value( $default );
			}
		}

		return $array;
	}

	public static function set( &$array, $key, $value ) {
		if ( is_null( $key ) ) {
			$array = $value;

			return $array;
		}

		$keys = explode( '.', $key );

		while ( count( $keys ) > 1 ) {
			$segment = array_shift( $keys );

			// create the missing levels, then keep digging
			if ( ! isset( $array[ $segment ] ) || ! is_array( $array[ $segment ] ) ) {
				$array[ $segment ] = array();
			}

			$array = &$array[ $segment ];
		}

		$array[ array_shift( $keys ) ] = $value;

		return $array;
	}

	public static function has( $array, $keys ) {
		$keys = (array) $keys;

		if ( ! $array || array() === $keys ) {
			return false;
		}

		foreach ( $keys as $key ) {
			$sub_key_array = $array;

			if ( static::exists( $array, $key ) ) {
				continue;
			}

			foreach ( explode( '.', $key ) as $segment ) {
				if ( static::accessible( $sub_key_array ) && static::exists( $sub_key_array, $segment ) ) {
					$sub_key_array = $sub_key_array[ $segment ];
				} else {
					return false;
				}
			}
		}

		return true;
	}

	public static function forget( &$array, $keys ) {
		$original = &$array;
		$keys     = (array) $keys;

		if ( count( $keys ) === 0 ) {
			return;
		}

		foreach ( $keys as $key ) {
			// if the exact key exists in the top-level, remove it
			if ( static::exists( $array, $key ) ) {
				unset( $array[ $key ] );

				continue;
			}

			$parts = explode( '.', $key );

			// clean up before each pass
			$array = &$original;

			while ( count( $parts ) > 1 ) {
				$part = array_shift( $parts );

				if ( isset( $array[ $part ] ) && is_array( $array[ $part ] ) ) {
					$array = &$array[ $part ];
				} else {
					continue 2;
				}
			}

			unset( $array[ array_shift( $parts ) ] );
		}
	}

	public static function except( $array, $keys ) {
		static::forget( $array, $keys );

		return $array;
	}

	public static function isAssoc( array $array ) {
		$keys = array_keys( $array );

		return array_keys( $keys ) !== $keys;
	}

	private static function value( $value ) {
		return $value instanceof Closure ? $value() : $value;
	}
}
