<?php

/**
 * @file
 * TimestampHelper class.
 */

namespace Drupal\node_expire\Conversion;

/**
 * TimestampHelper class.
 */
class TimestampHelper {

  /**
   * Converts timestamp to string.
   */
  public static function timestampToString($format, $timestamp) {
    $dt = new \DateTime('@' . $timestamp);
    $str = $dt->format($format);
    if (!$str) {
      throw new \Exception(t('Wrong timestamp or format.'));
    }
    return $str;
  }

  /**
   * Converts string to timestamp.
   */
  public static function stringToTimestamp($format, $str) {
    $dt = \DateTime::createFromFormat('!' . $format, $str);
    if (!$dt) {
      throw new \Exception(t('Wrong datetime string.'));
    }
    $timestamp = $dt->getTimestamp();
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
