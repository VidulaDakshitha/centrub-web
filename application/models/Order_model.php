<?php

class Order_model extends MY_Model
{
    var $_table = "order",
        $primary_key = "OrderId";

    var $before_create = ['prop_data_before_create'];
    var $before_update = ['prop_data_before_update'];
}