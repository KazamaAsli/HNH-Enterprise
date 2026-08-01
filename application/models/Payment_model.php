<?php
/*
  ###########################################################
  # PRODUCT NAME: 	Door Knock
  ###########################################################
  # AUTHER:		HNH Enterprise
  ###########################################################
  # EMAIL:		info@hnh-enterprise.com
  ###########################################################
  # COPYRIGHTS:		RESERVED BY HNH ENTERPRISE
  ###########################################################
  # WEBSITE:		https://hnh-enterprise.com
  ###########################################################
  # This is Payment_model Model
  ###########################################################
 */
if (!defined('BASEPATH'))
	exit('No direct script access allowed');

class Payment_model extends CI_Model {

	function __construct() {
		parent::__construct();
	}
    /**
     * payment configration
     * @access public
     * @param int
     */
	function paymentConfig($payment_name) {
        $paymentSetting = paymentSetting();
        if($payment_name=="paypal"){
            if(APPLICATION_MODE == 'demo')
            {
                return [$paymentSetting->field_2_v,$paymentSetting->field_2_key_1,$paymentSetting->field_2_key_2];
            }else{
                return [$paymentSetting->field_2_v,$paymentSetting->field_2_key_1,$paymentSetting->field_2_key_2];
            }


        }
	}

}