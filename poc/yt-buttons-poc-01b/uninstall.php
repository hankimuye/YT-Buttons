<?php
// SPDX-License-Identifier: GPL-3.0-only
if (!defined('WP_UNINSTALL_PLUGIN')) exit;
// Explicit deletion only. A normal deactivation retains the sample.
delete_option('ytbp01b_sample');
