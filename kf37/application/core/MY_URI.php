<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Custom URI class extending CodeIgniter's CI_URI
 */
class MY_URI extends CI_URI {
    /**
     * Config property
     *
     * @var object|null
     */
    public $config;
}