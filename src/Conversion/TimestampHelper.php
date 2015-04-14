<?php
/**
 * Created by PhpStorm.
 * User: root
 * Date: 26/03/15
 * Time: 10:32 AM
 */

namespace Drupal\node_expire\Conversion;

class TimestampHelper {

  /**
   * Converts timestamp to string.
   */
  public static function timestampToString($format, $timestamp) {
    $dt = new \DateTime('@' . $timestamp);
    $str = $dt->format($format);
    return $str;
  }

  /**
   * Converts string to timestamp.
   */
  public static function stringToTimestamp($format, $str) {
    $timestamp
      = \DateTime::createFromFormat('!' . $format, $str)->getTimestamp();
    return $timestamp;
  }

  /**
   * Checks timestamp to be valid.
   */
  public static function isValidTimestamp($timestamp) {
    return ((string) (int) $timestamp === $timestamp)
    && ($timestamp <= PHP_INT_MAX)
    && ($timestamp >= ~PHP_INT_MAX);
  }

}
