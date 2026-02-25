<?php

/**
 * @file
 * Rules module integration.
 */

require_once __DIR__ . '/node_expire.autoload.inc';

use Drupal\node_expire\Module\Hook\RulesHookHandler;

/**
 * Implements hook_rules_action_info().
 *
 * @ingroup rules
 */
function node_expire_rules_action_info() {
  return RulesHookHandler::hookRulesActionInfo();
}

/**
 * Implements hook_rules_condition_info().
 *
 * @ingroup rules
 */
function node_expire_rules_condition_info() {
  return RulesHookHandler::hookRulesConditionInfo();
}

/**
 * Implements hook_rules_event_info().
 *
 * @ingroup rules
 */
function node_expire_rules_event_info() {
  return RulesHookHandler::hookRulesEventInfo();
}

/**
 * Checks if the node has the the "Expired" flag on.
 *
 * @param object $node
 *   The Node object.
 */
function node_expire_rules_expired_check($node) {
  return (!empty($node->expire) && $node->expire <= REQUEST_TIME && $node->expired == 1);
}

/**
 * Checks lastnotify.
 *
 * Checks if the node has the the "Expired" flag on
 * and lastnotify greater than or equal to 2 weeks.
 *
 * @param object $node
 *   The Node object.
 */
function node_expire_rules_expired_check_lastnotify($node) {
  return (!empty($node->expire) && $node->expire <= REQUEST_TIME && $node->expired == 1 && $node->lastnotify <= (REQUEST_TIME - (14 * 24 * 60 * 60)));
}

/**
 * Checks lastnotify is set.
 *
 * Checks if the node has the the "Expired" flag on
 * and lastnotify is set.
 *
 * @param object $node
 *   The Node object.
 */
function node_expire_rules_expired_check_lastnotify_is_set($node) {
  return (!empty($node->expire) && $node->expire <= time() && $node->expired == 1 && $node->lastnotify != 0);
}

/**
 * Unsets the "Expired" flag on nodes.
 *
 * @param object $node
 *   The Node object with all node IDs
 *   that should unset the expired flag.
 */
function node_expire_unset_expired($node) {
  $nid = _node_expire_extract_nid($node);
  if (!$nid) {
    return;
  }

  db_update('node_expire')
    ->fields(array(
      'expired' => 0,
      'lastnotify' => 0,
    ))
    ->condition('nid', $nid)
    ->execute();
}

/**
 * Updates lastnotify on nodes.
 *
 * @param object $node
 *   The Node object with all node IDs
 *   that should update lastnotify.
 */
function node_expire_update_lastnotify($node) {
  $nid = _node_expire_extract_nid($node);
  if (!$nid) {
    return;
  }

  db_update('node_expire')
    ->fields(array(
      'lastnotify' => REQUEST_TIME,
    ))
    ->condition('nid', $nid)
    ->execute();
}

/**
 * Extracts a nid from supported Rules node values.
 *
 * @param mixed $node
 *   A node object or nid.
 *
 * @return int
 *   The node ID, or 0 when unavailable.
 */
function _node_expire_extract_nid($node) {
  if (is_numeric($node)) {
    return (int) $node;
  }

  if (is_object($node) && !empty($node->nid)) {
    return (int) $node->nid;
  }

  return 0;
}
