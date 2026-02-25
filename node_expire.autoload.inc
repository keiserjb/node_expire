<?php

/**
 * @file
 * Autoload helpers for the Node Expire module.
 */

/**
 * Registers a PSR-4 style autoloader for Node Expire classes.
 */
function _node_expire_register_autoload() {
  static $registered = FALSE;

  if ($registered) {
    return;
  }

  $autoloaders = spl_autoload_functions();
  if (!is_array($autoloaders) || !in_array('_node_expire_autoload', $autoloaders, TRUE)) {
    spl_autoload_register('_node_expire_autoload');
  }
  $registered = TRUE;
}

/**
 * Autoload callback for Node Expire classes.
 */
function _node_expire_autoload($class) {
  $prefix = 'Drupal\\node_expire\\';
  $prefix_len = strlen($prefix);
  if (strncmp($class, $prefix, $prefix_len) !== 0) {
    return;
  }

  $relative_class = substr($class, $prefix_len);
  if ($relative_class === FALSE || $relative_class === '') {
    return;
  }

  $file = __DIR__ . '/src/' . str_replace('\\', '/', $relative_class) . '.php';
  if (is_file($file)) {
    require_once $file;
  }
}

_node_expire_register_autoload();
