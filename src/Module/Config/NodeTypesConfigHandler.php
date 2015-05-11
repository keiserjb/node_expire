<?php
/**
 * Created by PhpStorm.
 * User: root
 * Date: 08/04/15
 * Time: 4:39 PM
 */

namespace Drupal\node_expire\Module\Config;


class NodeTypesConfigHandler {

  /**
   * Period.
   *
   * @var array
   */
  protected $nodeTypeConfigs;

  /**
   * Constructs a NodeTypeConfigHandler object.
   */
  public function __construct() {
    $this->loadConfig();
  }

  /**
   * Constructs a NodeTypeConfigHandler object.
   *
   * @param string $node_type
   *   Node type.
   */
  public function example($node_type) {
    $this->nodeType = $node_type;
    $this->loadConfig();
  }

  /**
   * Loads configuration array.
   */
  public function loadConfig() {
    $this->nodeTypeConfigs = variable_get('node_expire_ntypes', array());
  }

  /**
   * Saves configuration array.
   */
  public function saveConfig() {
    variable_set('node_expire_ntypes', $this->nodeTypeConfigs);
  }

  /**
   * Returns single node type config.
   *
   * @param string $node_type
   *   Node type.
   */
  public function getNodeTypeConfig($node_type) {
    if ((isset($this->nodeTypeConfigs[$node_type]))
      and ($n_type_config = $this->nodeTypeConfigs[$node_type])) {
      return $n_type_config;
    }
    else {
      return $this->getNodeTypeConfigDefault();
    }
  }

  /**
   * Returns default node type config.
   */
  protected function getNodeTypeConfigDefault() {
    $config_default = array(
      'enabled' => 1,
      'default' => '2016-01-01',
      'max' => '',
      'required' => 0,
      'action_type' => 0,
    );

    return $config_default;
  }

  /**
   * Returns action type.
   *
   * @param string $node_type
   *   Node type.
   */
  public function getActionType($node_type) {
    $config = $this->getNodeTypeConfig($node_type);
    if (isset($config['action_type'])) {
      $action_type = $config['action_type'];
    }
    else {
      $action_type = 0;
    }

    return $action_type;
  }


//  /**
//   * Returns update expiry start.
//   */
//  public function getUpdateExpiryStart() {
//    $config = $this->getNodeTypeConfig();
//    if (isset($config['update_expiry_start'])) {
//      return $config['update_expiry_start'];
//    }
//    else {
//      return 1;
//    }
//  }
//
//  /**
//   * Returns update expiry interval.
//   */
//  public function getUpdateExpiryInterval() {
//    $config = $this->getNodeTypeConfig();
//    if (isset($config['update_expiry_interval'])) {
//      return $config['update_expiry_interval'];
//    }
//    else {
//      return 4;
//    }
//  }
//
//  /**
//   * Returns update expiry multiplier.
//   */
//  public function getUpdateExpiryMultiplier() {
//    $config = $this->getNodeTypeConfig();
//    if (isset($config['update_expiry_multiplier'])) {
//      return $config['update_expiry_multiplier'];
//    }
//    else {
//      return 1;
//    }
//  }

}
