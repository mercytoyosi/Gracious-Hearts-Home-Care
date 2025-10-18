<?php

if ( !function_exists( 'mslms_fs' ) ) {
    function mslms_fs() {
        global $mslms_fs;

        if ( !isset( $mslms_fs ) ) {
            $mslms_fs = new class {
                public function is__premium_only() {
                    return true;
                }

                public function can_use_premium_code() {
                    return true;
                }

                public function _get_license() {
                    // Return a mock license object
                    return (object) [
                        'id' => 1,
                        'activated' => true,
                        'is_free' => false,
                        'is_active' => true,
                        'is_valid' => true
                    ];
                }

                public function get_upgrade_url() {
                    return '#';
                }

                public function get_account_url() {
                    return '#';
                }

                public function add_filter() {
                    return true;
                }

                public function add_action() {
                    return true;
                }

                public function is_plan() {
                    return true;
                }

                public function is_paying() {
                    return true;
                }

                public function is_free_plan() {
                    return false;
                }
            };
        }

        return $mslms_fs;
    }

    mslms_fs();
    do_action( 'mslms_fs_loaded' );
}