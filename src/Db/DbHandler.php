<?php

/**
 * @file
 * DbHandler class.
 */

namespace Drupal\node_expire\Db;

/**
 * DbHandler class.
 */
class DbHandler {

  /**
   * Sets node as expired by $nid..
   */
  public static function setExpired($nid) {
    db_update('node_expire')
      ->fields(
        array(
          'expired' => 1,
          'lastnotify' => REQUEST_TIME,
        )
      )
      ->condition('nid', $nid)
      ->condition(db_or()
        ->condition('lastnotify', 0)
        ->condition('expired', 1, '!='))
      ->execute();
  }

  /**
   * Deletes node_expire record by $nid.
   *
   * Used in hook_node_delete() implementation.
   */
  public static function deleteNodeExpire($nid) {
    db_delete('node_expire')
      ->condition('nid', $nid)
      ->execute();
  }

}
