<?php

/**
 * @file
 * NodeExpireException class.
 */

namespace Drupal\node_expire\Module\Exception;

/**
 * NodeExpireException class.
 */
class NodeExpireException extends \Exception {

  /**
   * Constructs a NodeExpireException object.
   */
  public function __construct($message, $code = 0, \Exception $previous = NULL) {
    // Make sure everything is assigned properly.
    parent::__construct($message, $code, $previous);
  }

}
