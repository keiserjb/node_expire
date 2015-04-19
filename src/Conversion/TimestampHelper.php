<?php

/**
 * @file
 * TimestampHelper class.
 */

namespace Drupal\node_expire\Conversion;

use Drupal\node_expire\Exception\NodeExpireException;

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
   * Converts string to timestamp with interval option checking.
   */
  public static function stringToTimestampAdv($format, $str) {
    $dt = \DateTime::createFromFormat('!' . $format, $str);
    if (!$dt) {
      // Try if string is an interval.
      $dt = new \DateTime();
      $dt->modify($str);
      if (!$dt) {
        throw new NodeExpireException(t('Wrong datetime/interval string.'));
      }
    }
    $timestamp = $dt->getTimestamp();
    return $timestamp;
  }

  /**
   * Converts string to timestamp with interval option checking.
   */
  public static function stringToTimestampAdvConfig($format, $str) {
    $dt = \DateTime::createFromFormat('!' . $format, $str);
    if (!$dt) {
      // Try if string is an interval.
      $dt = new \DateTime();
      $dt->modify($str);
      if (!$dt) {
        throw new NodeExpireException(t('Wrong datetime/interval string.'));
      }
      else {
        return $str;
      }
    }
    $timestamp = $dt->getTimestamp();
    return $timestamp;
  }

  /**
   * Check is the string an interval.
   */
  public static function isInterval($str) {
    // Try if string is an interval.
    $dt = new \DateTime();
    $dt->modify($str);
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
