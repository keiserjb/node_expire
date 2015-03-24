<?php

/**
 * @file
 * Utils class.
 */

namespace Drupal\node_expire\Expire;

use Drupal\node_expire\Config\ConfigHandler;

/**
 * Utils class.
 */
class Utils {

  /**
   * Convert date string to timestamp int.
   *
   * @param string $date_in
   *   String date representation for UI:
   *   not set, non-date string, date string.
   * @param object $ntype
   *   Node expire configuration for particular node type.
   *
   * @return int
   *   Timestamp (int) date representation for DB:
   *   timestamp int, NODE_EXPIRE_NO_EXPIRE as a special value.
   */
  // function _node_expire_date_str_to_db($date_in, $ntype) {
  public static function dateStrToDb($date_in, $ntype) {
    if (!isset($date_in)) {
      $date_out = NODE_EXPIRE_NO_EXPIRE;
      return $date_out;
    }

    $date_inner = trim($date_in);
    if (!strtotime($date_inner)) {
      // Make a valid date string.
      if (isset($ntype) &&
        !empty($ntype->default) &&
        (strtotime($ntype->default))) {
        $date_inner = $ntype->default;
      }
      else {
        $date_out = NODE_EXPIRE_NO_EXPIRE;
        return $date_out;
      }
    }

    $date_out = strtotime($date_inner);

    return $date_out;
  }

  /**
   * Convert timestamp int to date string.
   *
   * @param int $date_in
   *   Timestamp (int) date representation for DB:
   *   not set, timestamp int.
   * @param object $ntype
   *   Node expire configuration for particular node type.
   *
   * @return string
   *   String date representation for UI:
   *   date string or ''.
   */
  // function _node_expire_date_db_to_str($date_in, $ntype) {
  public static function dateDbToStr($date_in, $ntype) {
    $date_inner = $date_in;
    if ((empty($date_inner)) ||
//    (!(_node_expire_is_valid_time_stamp($date_inner)))) {
      (!(self::isValidTimeStamp($date_inner)))) {
      if (isset($ntype) &&
        !empty($ntype->default) &&
        (strtotime($ntype->default))) {
        $date_out = $ntype->default;
      }
      else {
        $date_out = '';
      }
    }
    elseif ($date_inner >= NODE_EXPIRE_NO_EXPIRE) {
      $date_out = '';
    }
    else {
      $date_out = date(ConfigHandler::getDateFormat(), $date_inner);
    }
    return $date_out;
  }

  /**
   * Checks timestamp to be valid.
   */
  public static function isValidTimeStamp($timestamp) {
    return ((string) (int) $timestamp === $timestamp)
    && ($timestamp <= PHP_INT_MAX)
    && ($timestamp >= ~PHP_INT_MAX);
  }

  /**
   * Utility function to display debug info.
   *
   * Display debug info and write it into log.
   *
   * @param object $data
   *   Data to display.
   */
  public static function debug($data = array()) {
    drupal_set_message(filter_xss_admin('<pre>' . print_r($data, TRUE) . '</pre>'));
    watchdog('node_expire', '<pre>' . print_r($data, TRUE) . '</pre>');
  }

}
