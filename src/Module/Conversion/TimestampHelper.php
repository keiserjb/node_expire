<?php

/**
 * @file
 * TimestampHelper class.
 */

namespace Drupal\node_expire\Module\Conversion;

use Drupal\node_expire\Module\Exception\NodeExpireException;

/**
 * TimestampHelper class.
 */
class TimestampHelper {

  /**
   * Converts timestamp to string.
   */
  public static function timestampToString($format, $timestamp) {
    $dt = new \DateTime();
    $dt->setTimestamp($timestamp);
    $str = $dt->format($format);
    if (!$str) {
      throw new NodeExpireException(t('Wrong timestamp or format.'));
    }
    return $str;
  }

  /**
   * Converts string to timestamp.
   */
  public static function stringToTimestamp($format, $str) {
    $dt = \DateTime::createFromFormat('!' . $format, $str);
    if (!$dt) {
      throw new NodeExpireException(t('Wrong datetime string.'));
    }
    $timestamp = $dt->getTimestamp();
    return $timestamp;
  }

  /**
   * Check is the string an interval.
   */
  public static function isInterval($str) {

    $str1 = trim($str);

    if (empty($str1)) {
      return false;
    }

    $str2 = substr($str1, 0, 1);
    if (($str2 == '+') || ($str2 == '-')) {
      // Continue.
    }
    else {
      return false;
    }

    // Try if string is an interval.
    $dt = new \DateTime();
    $dt->modify($str1);
    if (!$dt) {
      return false;
    }
    else {
      return true;
    }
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
