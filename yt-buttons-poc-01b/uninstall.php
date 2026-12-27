<?php
// SPDX-License-Identifier: GPL-3.0-only
if (!defined('WP_UNINSTALL_PLUGIN')) exit;
// Legacy sample option from the superseded native-button probe.
// Layouts are never altered or deleted by the plugin.
delete_option('ytbp01b_sample');
