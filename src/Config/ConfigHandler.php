<?php

/**
 * @file
 * ConfigHandler class.
 */

namespace Drupal\node_expire\Config;

/**
 * ConfigHandler class.
 */
class ConfigHandler {

  /**
   * Returns HandleContentExpiry configuration value.
   */
  public static function getHandleContentExpiry() {
    $val = variable_get('node_expire_handle_content_expiry', 2);
    return $val;
  }

}
