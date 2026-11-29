<?php
/**
 * Mdm_status module class
 *
 * @package munkireport
 * @author
 **/
class Mdm_status_controller extends Module_controller
{

    /*** Protect methods with auth! ****/
    public function __construct()
    {
        // Store module path
        $this->module_path = dirname(__FILE__);
    }
    /**
     * Default method
     *
     * @author eholtam
     **/
    public function index()
    {
        echo "You've loaded the mdm_status module!";
    }

    public function get_mdm_enrolled_via_dep_stats()
    {
        $sql = "SELECT COUNT(CASE WHEN mdm_enrolled_via_dep = 'Yes' THEN 1 END) AS dep_enrolled,
            COUNT(CASE WHEN mdm_enrolled_via_dep = 'No' THEN 1 END) AS not_dep_enrolled
            FROM mdm_status
            LEFT JOIN reportdata USING (serial_number)
            ".get_machine_group_filter();

        $out = [];
        $queryobj = new Mdm_status_model();
        foreach($queryobj->query($sql)[0] as $label => $value){
                $out[] = ['label' => $label, 'count' => $value];
        }

        jsonView($out);
    }

    public function get_mdm_legacy_stats()
    {

        $sql = "SELECT COUNT(CASE WHEN mdm_enrolled = 'No' THEN 1 END) AS mdm_no,
            COUNT(CASE WHEN mdm_enrolled = 'Yes' THEN 1 END) AS non_uamdm, 
            COUNT(CASE WHEN mdm_enrolled = 'Yes (User Approved)' AND mdm_enrolled_via_dep <> 'Yes' THEN 1 END) AS uamdm,
            COUNT(CASE WHEN mdm_enrolled = 'Yes (User Approved)' AND mdm_enrolled_via_dep = 'Yes' THEN 1 END) AS dep_enrolled
            FROM mdm_status
            LEFT JOIN reportdata USING (serial_number)
            ".get_machine_group_filter();

        $obj = new View();
        $mdm_status = new Mdm_status_model;
        jsonView($mdm_status->query($sql)[0]);
    }

    public function get_mdm_stats()
    {
         $sql = "SELECT COUNT(CASE WHEN mdm_enrolled = 'No' THEN 1 END) AS mdm_no,
            COUNT(CASE WHEN mdm_enrolled = 'Yes' THEN 1 END) AS non_uamdm, 
            COUNT(CASE WHEN mdm_enrolled = 'Yes (User Approved)' AND mdm_enrolled_via_dep <> 'Yes' THEN 1 END) AS uamdm,
            COUNT(CASE WHEN mdm_enrolled = 'Yes (User Approved)' AND mdm_enrolled_via_dep = 'Yes' THEN 1 END) AS dep_enrolled
            FROM mdm_status
            LEFT JOIN reportdata USING (serial_number)
            ".get_machine_group_filter();

        $out = [];
        $queryobj = new Mdm_status_model();
        foreach($queryobj->query($sql)[0] as $label => $value){
                $out[] = ['label' => $label, 'count' => $value];
        }

        jsonView($out);
    }

    public function get_mdm_server_url()
    {
        $sql = "SELECT COUNT(CASE WHEN mdm_server_url <> '' AND mdm_server_url IS NOT NULL THEN 1 END) AS count, mdm_server_url
                FROM mdm_status
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                GROUP BY mdm_server_url
                ORDER BY count DESC";

        $out = [];
        $queryobj = new Mdm_status_model;
        foreach ($queryobj->query($sql) as $obj) {
            if ("$obj->count" !== "0") {
                $obj->key = str_replace(['https://','.com/mdm'], ['','.com'], $obj->mdm_server_url ? $obj->mdm_server_url : 'Unknown');
                $out[] = $obj;
            }
        }

        jsonView($out);
    }

    // Get organization name for graph widget
    public function get_org_name()
    {
        $sql = "SELECT COUNT(CASE WHEN org_name <> '' AND org_name IS NOT NULL THEN 1 END) AS count, org_name
                FROM mdm_status
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                GROUP BY org_name
                ORDER BY count DESC";

        $out = [];
        $queryobj = new Mdm_status_model;
        foreach ($queryobj->query($sql) as $obj) {
            if ("$obj->count" !== "0") {
                $obj->key = $obj->org_name ? $obj->org_name : 'Unknown';
                $out[] = $obj;
            }
        }

        jsonView($out);
    }

    // Get organization department for graph widget
    public function get_org_department()
    {
        $sql = "SELECT COUNT(CASE WHEN org_department <> '' AND org_department IS NOT NULL THEN 1 END) AS count, org_department
                FROM mdm_status
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                GROUP BY org_department
                ORDER BY count DESC";

        $out = [];
        $queryobj = new Mdm_status_model;
        foreach ($queryobj->query($sql) as $obj) {
            if ("$obj->count" !== "0") {
                $obj->key = $obj->org_department ? $obj->org_department : 'Unknown';
                $out[] = $obj;
            }
        }

        jsonView($out);
    }

    /**
     * Columns allowed for get_button_widget (identifier spliced into SQL).
     *
     * @return array
     */
    private function button_widget_allowed_columns()
    {
        return [
            'is_supervised',
            'is_user_enrollment',
            'denies_activation_lock',
            'activation_lock_manageable',
            'is_user_approved',
            'enrolled_in_dep',
            'managed_via_mdm',
        ];
    }

    /**
     * Columns allowed for get_scroll_widget (identifier spliced into SQL).
     *
     * @return array
     */
    private function scroll_widget_allowed_columns()
    {
        return [
            'org_name',
            'org_department',
            'mdm_server_url',
            'mdm_server_url_full',
            'mdm_enrolled',
            'mdm_enrolled_via_dep',
            'org_city',
            'org_country',
            'org_email',
            'org_support_email',
            'org_phone',
            'org_zip_code',
            'org_address',
            'original_os_version',
        ];
    }

    /**
     * Sanitize and allowlist a widget column name.
     *
     * @param string $column
     * @param array $allowed
     * @return string|null
     */
    private function sanitize_widget_column($column, array $allowed)
    {
        $column = preg_replace('/[^A-Za-z0-9_]+/', '', (string) $column);
        if ($column === '' || ! in_array($column, $allowed, true)) {
            return null;
        }

        return $column;
    }

    /**
     * Get data for button widget
     *
     * @return void
     * @author tuxudo
     **/
    public function get_button_widget($column)
    {
        $column = $this->sanitize_widget_column($column, $this->button_widget_allowed_columns());
        if ($column === null) {
            jsonView([]);
            return;
        }

        $sql = "SELECT COUNT(CASE WHEN `".$column."` = '1' THEN 1 END) AS Yes,
            COUNT(CASE WHEN `".$column."` = '0' THEN 1 END) AS No
            FROM mdm_status
            LEFT JOIN reportdata USING (serial_number)
            ".get_machine_group_filter();

        $out = [];
        $queryobj = new Mdm_status_model();
        foreach($queryobj->query($sql)[0] as $label => $value){
                $out[] = ['label' => $label, 'count' => $value];
        }

        jsonView($out);
    }
    
    /**
     * Get data for scroll widget
     *
     * @author tuxudo
     **/
    public function get_scroll_widget($column)
    {
        $column = $this->sanitize_widget_column($column, $this->scroll_widget_allowed_columns());
        if ($column === null) {
            jsonView([]);
            return;
        }

        $sql = "SELECT COUNT(CASE WHEN `".$column."` <> '' AND `".$column."` IS NOT NULL THEN 1 END) AS count, `".$column."` 
                FROM mdm_status
                LEFT JOIN reportdata USING (serial_number)
                ".get_machine_group_filter()."
                AND `".$column."` <> '' AND `".$column."` IS NOT NULL 
                GROUP BY `".$column."`
                ORDER BY count DESC";

        $queryobj = new Mdm_status_model;
        jsonView($queryobj->query($sql));
    }

    /**
     * Get tab data for serial_number
     *
     * @param string $serial serial number
     **/
    public function get_data($serial = '')
    {
        // Remove non-serial number characters
        $serial = preg_replace("/[^A-Za-z0-9_\-]/", '', $serial);

        $out = array();

        $prm = new Mdm_status_model;
        foreach ($prm->retrieve_records($serial) as $mdm_status) {
            $out[] = $mdm_status->rs;
        }

        $obj = new View();
        $obj->view('json', array('msg' => $out));
    }

    /**
     * Retrieve data in json format
     * @author tuxudo
     *
     **/
    public function get_tab_data($serial_number = '')
    {
        // Remove non-serial number characters
        $serial_number = preg_replace("/[^A-Za-z0-9_\-]/", '', $serial_number);
        
        $sql = "SELECT  `mdm_enrolled`, `is_user_approved`, `is_supervised`, `mdm_enrolled_via_dep`, `is_user_enrollment`, `denies_activation_lock`, `mdm_server_url`, `last_mdm_kickstart`, `last_software_update_kickstart`, `org_name`, `org_department`, `org_phone`, `org_email`, `org_support_email`, `org_address_full`, `org_country`, `original_os_version`
                    FROM `mdm_status`
                    LEFT JOIN reportdata USING (serial_number)
                    ".get_machine_group_filter()."
                    AND `serial_number` = '$serial_number'";
        
        $queryobj = new Mdm_status_model();
        $obj = new View();
        $obj->view('json', array('msg' => current(array('msg' => $queryobj->query($sql))))); 
    }
} // END class Mdm_status_controller
