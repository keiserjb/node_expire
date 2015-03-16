<?php

/**
 * @file
 * CommonHookHandler class.
 */

namespace Drupal\node_expire\Hook;

use Drupal\node_expire\Config\ConfigHandler;
use Drupal\node_expire\Db\DbHandler;

/**
 * CommonHookHandler class.
 */
class CommonHookHandler {

  /**
   * Implements hook_cron().
   */
  public static function hookCron() {
    $handle_content_expiry = ConfigHandler::getHandleContentExpiry();
    if ($handle_content_expiry != 2) {
      $result = db_query('SELECT n.nid FROM {node} n
      JOIN {node_expire} ne ON n.nid = ne.nid
      WHERE ne.expire <= :ne_expire',
        array(':ne_expire' => REQUEST_TIME));
    }
    else {
      $result = db_query('SELECT n.nid FROM {node} n
      JOIN {node_expire} ne ON n.nid = ne.nid
      WHERE ne.expire <= :ne_expire AND ne.expired = 0',
        array(':ne_expire' => REQUEST_TIME));
    }
    // $nids = array();
    foreach ($result as $record) {
      // $nids[] = $record->nid;
      DbHandler::setExpired($record->nid);
      $node = node_load($record->nid);
      rules_invoke_event('node_expired', $node);
    }
  }

  /**
   * Implements hook_menu().
   */
  public static function hookMenu() {
    $items['admin/config/workflow/node_expire/settings'] = array(
      'title' => 'Node Expire',
      'description' => 'Configure node expire settings.',
      'page callback' => 'drupal_get_form',
      'page arguments' => array('node_expire_admin_settings'),
      'access arguments' => array('administer site configuration'),
      'type' => MENU_NORMAL_ITEM,
      'file' => 'node_expire.admin.inc',
      'weight' => 2,
    );

    return $items;
  }

  /**
   * Implements hook_permission().
   */
  public static function hookPermission() {
    return array(
      'administer node expire' => array(
        'title' => t('Administer node expire'),
        'description' => t('Administer node expire functionality.'),
      ),
      'edit node expire' => array(
        'title' => t('Edit node expire'),
        'description' => t('Edit node expiration dates.'),
      ),
    );
  }

}
