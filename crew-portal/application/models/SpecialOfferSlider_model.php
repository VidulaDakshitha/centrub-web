<?php

class SpecialOfferSlider_model extends MY_Model
{


    var $_table = "specialofferSlider",
        $primary_key = "SpecialOfferSliderID";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];
}