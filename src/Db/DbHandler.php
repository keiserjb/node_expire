<?php

/**
 * @file
 * DbHandler class.
 */

namespace Drupal\node_expire\Db;

class DbHandler {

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

}
