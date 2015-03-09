<?php

/**
 * @file
 * HookHandler class.
 */

namespace Drupal\node_expire\Hook;

/**
 * HookHandler class.
 */
class HookHandler {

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
