<?php

/**
 * @file
 * NodeHookHandler class.
 */

namespace Drupal\node_expire\Hook;
use Drupal\node_expire\Db\DbHandler;
use Drupal\node_expire\Expire\Utils;

/**
 * NodeHookHandler class.
 */
class NodeHookHandler {

  /**
   * Implements hook_node_load().
   */
  public static function hookNodeLoad($nodes, $types) {
    self::doNodeLoad($nodes, $types);
  }

  /**
   * Implements hook_node_prepare().
   */
  public static function hookNodePrepare($node) {
    // Only deal with node types that have the Node expire feature enabled.
    $ntypes = variable_get('node_expire_ntypes', array());
    if (!isset($ntypes[$node->type])) {
      return;
    }
    if (!$ntype = $ntypes[$node->type]) {
      return;
    }
    self::doNodePrepare($ntype, $node);
  }

  /**
   * Implements hook_node_load().
   */
  private static function doNodeLoad($nodes, $types) {
    // Only deal with node types that have the Node expire feature enabled.
    $ntypes = variable_get('node_expire_ntypes', array());
    $node_expire_enabled = array();

    // Check if node_expire are enabled for each node.
    // If node_expires are not enabled, do nothing.
    foreach ($nodes as $node) {
      // Store whether node_expires are enabled for this node.
      if ((isset($ntypes[$node->type])) and ($ntypes = $ntypes[$node->type])) {
        $node_expire_enabled[] = $node->nid;
      }
    }

    // For nodes with node_expire enabled, fetch information from the database.
    if (!empty($node_expire_enabled)) {
      $handle_content_expiry = variable_get('node_expire_handle_content_expiry', 2);
      $result = db_query(
        'SELECT n.nid, n.type, expire, expired, lastnotify
       FROM {node} n
         INNER JOIN {node_expire} ne
           ON n.nid = ne.nid
       WHERE n.nid
         IN (:node_expire_enabled)',
        array(':node_expire_enabled' => $node_expire_enabled));
      foreach ($result as $record) {
        if ($handle_content_expiry == 0) {
          $nodes[$record->nid]->expire = $record->expire;
        }
        else {
          $ntype = isset($ntypes[$record->type]) ? $ntypes[$record->type] : NULL;
          $nodes[$record->nid]->expire = Utils::dateDbToStr($record->expire, $ntype);
        }
        $nodes[$record->nid]->expired = $record->expired;
        $nodes[$record->nid]->lastnotify = $record->lastnotify;
      }
    }
  }

  /**
   * Implements hook_node_prepare().
   */
  private static function doNodePrepare(&$ntype, $node) {
    // To prevent default value 1969-12-31 check also $ntypes['default'].
    if (!isset($node->expire) && $ntype['default']) {
      $node->expire = format_date(strtotime($ntype['default']), 'custom', NODE_EXPIRE_FORMAT);
    }
    // This gives a way to users without edit exipration permission
    // to update nodes with default expiration.
    if (isset($node->expire) && !user_access('edit node expire')) {
      $node->expire = format_date(strtotime($ntype['default']), 'custom', NODE_EXPIRE_FORMAT);
    }
  }

}
