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

  /**
   * Returns TRUE for node types that have the Node expire feature enabled.
   */
  public static function isExpirable($node_type) {
    $ntypes = variable_get('node_expire_ntypes', array());
    if (!isset($ntypes[$node_type])) {
      return FALSE;
    }
    if (!$ntype = $ntypes[$node_type]) {
      return FALSE;
    }
    return TRUE;
  }

}
