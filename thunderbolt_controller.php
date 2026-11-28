<?php 

/**
 * Thunderbolt module class
 *
 * @package munkireport
 * @author tuxudo
 **/
class Thunderbolt_controller extends Module_controller
{
    
    /*** Protect methods with auth! ****/
    function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
    }

    /**
     * Default method
     * @author avb
     *
     **/
    function index()
    {
        echo "You've loaded the thunderbolt module!";
    }

   /**
     * Get Thunderbolt device names for widget
     *
     * @return void
     * @author tuxudo
     **/
     public function get_thunderbolt_devices()
     {
        $sql = "SELECT COUNT(CASE WHEN name <> '' AND name IS NOT NULL THEN 1 END) AS count, name 
                FROM thunderbolt
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                GROUP BY name
                ORDER BY count DESC";

        $out = array();
        $queryobj = new Thunderbolt_model;
        foreach ($queryobj->query($sql) as $obj) {
            // SQL only selects count + name (widget search_key/badge).
            // Do not touch $obj->type — undefined under display_errors breaks JSON.
            if ("$obj->count" !== "0") {
                $out[] = $obj;
            }
        }

        jsonView($out);
     }

   /**
     * Retrieve data in json format
     *
     * @return void
     * @author tuxudo
     **/
    public function get_data($serial_number = '')
    {
        // Sanitize input - fix regex pattern and validate
        $serial_number = preg_replace("/[^A-Za-z0-9_\-]+/", '', $serial_number);
        
        if (empty($serial_number)) {
            $obj = new View();
            $obj->view('json', array('msg' => []));
            return;
        }

        // Use parameterized query to prevent SQL injection
        $sql = "SELECT `name`, `connected`, `vendor`, `current_speed`, `device_serial_number`, `timestamp`
                        FROM thunderbolt 
                        WHERE serial_number = ?";

        $obj = new View();        
        $queryobj = new Thunderbolt_model();
        $thunderbolt_tab = $queryobj->query($sql, [$serial_number]);
        $obj->view('json', array('msg' => current(array('msg' => $thunderbolt_tab)))); 
    }
} // End class Thunderbolt_controller
