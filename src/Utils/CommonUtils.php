<?php

/**
 * @file
 * CommonUtils class.
 */

namespace Drupal\node_expire\Utils;

use Drupal\node_expire\Config\ConfigHandler;
use Drupal\node_expire\Conversion\TimestampHelper;

/**
 * CommonUtils class.
 */
class CommonUtils {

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
  public static function dateStrToDb($date_in, $ntype) {
    if (!isset($date_in)) {
      $date_out = NODE_EXPIRE_NO_EXPIRE;
      return $date_out;
    }

    $date_inner = trim($date_in);
    /*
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
    */
    $date_out = self::strToTimestamp($date_inner);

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
  public static function dateDbToStr($date_in, $ntype) {
    $date_inner = $date_in;
    if ((empty($date_inner)) ||
      (!(TimestampHelper::isValidTimestamp($date_inner)))) {
      if (isset($ntype) && !empty($ntype['default'])) {
        $default = $ntype['default'];
        $date_out = self::getDateStrFromDefault($default);
      }
      else {
        $date_out = '';
      }
    }
    elseif ($date_inner >= NODE_EXPIRE_NO_EXPIRE) {
      $date_out = '';
    }
    else {
      // $date_out = date(ConfigHandler::getDateFormat(), $date_inner);
      $date_out = self::timestampToStr($date_inner);
    }
    return $date_out;
  }

  public static function getDateStrFromDefault($default) {
    if (is_int($default)) {
      // It is timestamp, handle it.
      $date_out = self::timestampToStr($default);
    }
    elseif (TimestampHelper::isInterval($default)) {
      $date_out = $default;
    }
    else {
      // Maybe legacy string from old version.
      try {
        $format = 'Y-m-d';
        $timestamp = TimestampHelper::stringToTimestamp($format, $default);
        $date_out = self::timestampToStr($timestamp);
      }
      catch (\Exception $e) {
        $date_out = '';
      }
    }

    return $date_out;
  }

  /**
   * Converts date string to timestamp int.
   *
   * NODE_EXPIRE_NO_EXPIRE and '' are used as special values.
   */
  public static function strToTimestamp($date_in) {
    // Can be placed into exception. Leaved here for faster execution.
    if (!isset($date_in)) {
      $timestamp = NODE_EXPIRE_NO_EXPIRE;
      return $timestamp;
    }

    $date_inner = trim($date_in);
    try {
      $format = ConfigHandler::getDateFormat();
      $timestamp = TimestampHelper::stringToTimestamp($format, $date_inner);
    }
    catch (\Exception $e) {
      $timestamp = NODE_EXPIRE_NO_EXPIRE;
    }

    return $timestamp;
  }

  /**
   * Converts date string to timestamp int.
   *
   * NODE_EXPIRE_NO_EXPIRE and '' are used as special values.
   * Intervals are accepted as well.
   */
  public static function strToTimestampConfig($date_in) {
    // Can be placed into exception. Leaved here for faster execution.
    if (!isset($date_in)) {
      $timestamp = NODE_EXPIRE_NO_EXPIRE;
      return $timestamp;
    }

    $date_inner = trim($date_in);
    try {
      $format = ConfigHandler::getDateFormat();
      $timestamp = TimestampHelper::stringToTimestampAdvConfig($format, $date_inner);
    }
    catch (\Exception $e) {
      $timestamp = NODE_EXPIRE_NO_EXPIRE;
    }

    return $timestamp;
  }

  /**
   * Converts timestamp int to date string.
   *
   * NODE_EXPIRE_NO_EXPIRE and '' are used as special values.
   */
  public static function timestampToStr($date_in) {
    $date_inner = $date_in;
    if (empty($date_inner)) {
      $str = '';
    }
    elseif ($date_inner >= NODE_EXPIRE_NO_EXPIRE) {
      $str = '';
    }
    else {
      try {
        $format = ConfigHandler::getDateFormat();
        $str = TimestampHelper::timestampToString($format, $date_inner);
      }
      catch (\Exception $e) {
        $str = '';
      }
    }
    return $str;
  }

  /*
   * Cleans up variables by template.
   */
  public static function doVariablesCleanupByTemplate($template) {
    $result = db_query("
    SELECT name FROM {variable}
    WHERE name LIKE '" . $template . "'");
    foreach ($result as $row) {
      variable_del($row->name);
    }
  }

  /*
   * Cleans up redundant plain variables.
   */
  public static function doVariablesCleanup() {
    // TODO: Optimize and find out source of node_expire_page	N; .
    // TODO: Add some common name like node_expire_type_cfg_
    // for easy cleanup.
    // Delete node type related variables.
    self::doVariablesCleanupByTemplate('node_expire_type_cfg_%');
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
