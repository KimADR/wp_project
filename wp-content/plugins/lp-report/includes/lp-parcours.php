<?php
// Classe WP_List_Table
if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class LP_User_Parcours_Table extends WP_List_Table {

    public function get_columns() {
        return [
            'user'        => 'Utilisateur',
            'email'       => 'Email',
            'parcours'   => 'Parcours',
            'completed'   => 'Module terminé',
            'total'   => 'ModuleTotal',
            'progression'   => 'Progression(%)',
        ];
    }

    public function get_sortable_columns() {
        return [
            'user'  => ['user', false],
            'email' => ['email', false],
            'parcours' => ['parcours', false],
            'completed' => ['completed', false],
            'progression' => ['progression', true],
        ];
    }

    function get_user_main_category($user, $map) {
        foreach ($user->roles as $role) {
            if (isset($map[$role])) {
                return $map[$role];
            }
        }
        return null;
    }
    public function prepare_items() {

        global $wpdb;

        $table = $wpdb->prefix . 'learnpress_user_items';

        $per_page     = 20;
        $current_page = $this->get_pagenum();

        $search  = isset($_REQUEST['s']) ? sanitize_text_field($_REQUEST['s']) : '';
        $orderby = $_GET['orderby'] ?? 'user';
        $order   = strtolower($_GET['order'] ?? 'asc');

        $parent_categories = get_terms([
            'taxonomy'   => 'course_category',
            'parent'     => 0,
            'hide_empty' => false,
        ]);

        $role_category_map = [
            'um_g_elec'  => 15,
            'um_g_maint' => 16,
        ];

        $dataCategories = [];

        foreach ($parent_categories as $parent) {

            $children = get_term_children($parent->term_id, 'course_category');
            $all_terms = array_merge([$parent->term_id], $children);

            $placeholders = implode(',', array_fill(0, count($all_terms), '%d'));

            $query = $wpdb->prepare("
            SELECT COUNT(DISTINCT p.ID)
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
            INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
            WHERE p.post_type = 'lp_course'
            AND p.post_status = 'publish'
            AND tt.taxonomy = 'course_category'
            AND tt.term_id IN ($placeholders)
        ", $all_terms);

            $dataCategories[] = [
                'id'    => $parent->term_id,
                'name'  => $parent->name,
                'count' => (int) $wpdb->get_var($query),
            ];
        }

        $args = [
            'number' => -1,
        ];

        if (!empty($search)) {
            $args['search'] = '*' . $search . '*';
        }

        if (isset($_GET["parcours"])) {
            $args["role"] = $_GET["parcours"];
        }

        if ($orderby === 'user') {
            $args['orderby'] = 'user';
        } elseif ($orderby === 'email') {
            $args['orderby'] = 'user_email';
        }

        $users = (new WP_User_Query($args))->get_results();

        $data = [];

        foreach ($users as $user) {

            $user_category_id = $this->get_user_main_category($user, $role_category_map);

            $currentCategory = array_values(array_filter($dataCategories, function ($item) use ($user_category_id) {
                    return $item['id'] == $user_category_id;
                }))[0] ?? null;

            $categorieParentName = $currentCategory['name'] ?? '';
            $user_course_total   = (int) ($currentCategory['count'] ?? 0);

            $all_completed = $wpdb->get_results($wpdb->prepare("
            SELECT item_id
            FROM $table
            WHERE user_id = %d
            AND item_type = 'lp_course'
            AND graduation IN ('passed', 'completed', 'finished')
        ", $user->ID));

            $completed_count = count($all_completed);

            // progression safe
            if ($completed_count === 0 || $user_course_total === 0) {
                $progression = 0;
            } else {
                $progression = round(($completed_count / $user_course_total) * 100, 2);
            }

            $data[] = [
                'user'        => $user->display_name,
                'email'       => $user->user_email,
                'parcours'    => $categorieParentName,
                'completed'   => $completed_count,
                'total'       => $user_course_total,
                'progression' => $progression,
            ];
        }

        if (!in_array($orderby, ['user', 'email'])) {

            usort($data, function ($a, $b) use ($orderby, $order) {

                $valA = $a[$orderby] ?? 0;
                $valB = $b[$orderby] ?? 0;

                if (is_numeric($valA) && is_numeric($valB)) {
                    $result = $valA <=> $valB;
                } else {
                    $result = strcasecmp((string)$valA, (string)$valB);
                }

                return $order === 'asc' ? $result : -$result;
            });
        }

        $total_items = count($data);

        $offset = ($current_page - 1) * $per_page;
        $data   = array_slice($data, $offset, $per_page);

        $this->items = $data;

        $this->set_pagination_args([
            'total_items' => $total_items,
            'per_page'    => $per_page,
            'total_pages' => ceil($total_items / $per_page),
        ]);

        $this->_column_headers = [
            $this->get_columns(),
            [],
            $this->get_sortable_columns(),
        ];
    }
    public function prepare_items_old() {
        global $wpdb;

        $parent_categories = get_terms([
            'taxonomy'   => 'course_category',
            'parent'     => 0,
            'hide_empty' => false,
        ]);

        $role_category_map = [
            'um_g_elec'  => 15,
            'um_g_maint' => 16,
        ];

        $dataCategories = [];

        foreach ($parent_categories as $parent) {

            $children = get_term_children($parent->term_id, 'course_category');
            $all_terms = array_merge([$parent->term_id], $children);

            if (empty($all_terms)) {
                $count = 0;
            } else {

                $placeholders = implode(',', array_fill(0, count($all_terms), '%d'));

                $query = $wpdb->prepare("
                    SELECT COUNT(DISTINCT p.ID)
                    FROM {$wpdb->posts} p
                    INNER JOIN {$wpdb->term_relationships} tr 
                        ON p.ID = tr.object_id
                    INNER JOIN {$wpdb->term_taxonomy} tt 
                        ON tr.term_taxonomy_id = tt.term_taxonomy_id
                    WHERE p.post_type = 'lp_course'
                    AND p.post_status = 'publish'
                    AND tt.taxonomy = 'course_category'
                    AND tt.term_id IN ($placeholders)
                ", $all_terms);

                $count = (int) $wpdb->get_var($query);
            }

            $dataCategories[] = [
                'id'    => $parent->term_id,
                'name'  => $parent->name,
                'count' => $count,
            ];
        }

        $table = $wpdb->prefix . 'learnpress_user_items';

        $per_page     = 20;
        $current_page = $this->get_pagenum();
        $search       = isset($_REQUEST['s']) ? sanitize_text_field($_REQUEST['s']) : '';

        $orderby = isset($_GET['orderby']) ? sanitize_text_field($_GET['orderby']) : 'user';
        $order   = (isset($_GET['order']) && $_GET['order'] === 'desc') ? 'DESC' : 'ASC';

        $args = [
            'number' => $per_page,
            'offset' => ($current_page - 1) * $per_page,
            'order'  => $order,
        ];

        // Mapping colonnes → WP_User_Query
        if ($orderby === 'user') {
            $args['orderby'] = 'display_name';
        } elseif ($orderby === 'email') {
            $args['orderby'] = 'user_email';
        }

        if (!empty($search)) {
            $args['search'] = '*' . $search . '*';
        }

        if ( isset($_GET["parcours"]))
            $args["role"] = $_GET["parcours"];

        $user_query = new WP_User_Query($args);
        $users = $user_query->get_results();
        $total_users = $user_query->get_total();

        $data = [];

        $progression = 0;

        foreach ($users as $user) {
            $user_category_id = $this->get_user_main_category($user, $role_category_map);
            $currentCategory = array_filter($dataCategories, function ($item) use ($user_category_id) {
                return isset($item['id']) && $item['id'] == $user_category_id;
            });
            $currentCategory = reset($currentCategory);
            $categorieParentName  = $currentCategory["name"] ?? '';
            $user_course_total = $currentCategory["count"] ?? 0;

            $all_completed = $wpdb->get_results($wpdb->prepare("
                SELECT item_id
                FROM $table
                WHERE user_id = %d
                AND item_type = 'lp_course'
                AND graduation IN ('passed', 'completed', 'finished')
            ", $user->ID));

            if ( count($all_completed) == 0 || $user_course_total == 0 )
            {
                $progression = 0;
            }else{
                $progression = round(count($all_completed) / $user_course_total,2) * 100;
            }

            $data[] = [
                'user'        => $user->display_name,
                'email'       => $user->user_email,
                'parcours'   => $categorieParentName,
                'completed'   => count($all_completed),
                'total'   => $user_course_total,
                'progression'   => $progression,
            ];
        }

        if (!in_array($orderby, ['user', 'email'])) {
            usort($data, function ($a, $b) use ($orderby, $order) {
                $valA = $a[$orderby] ?? '';
                $valB = $b[$orderby] ?? '';
                if ($orderby === 'progression' || $orderby === 'completed') {
                    $valA = (float) $valA;
                    $valB = (float) $valB;

                    $result = $valA <=> $valB;
                } else {
                    $result = strcasecmp($valA, $valB);
                }

                return ($order === 'ASC') ? $result : -$result;
            });
        }

        $this->items = $data;

        $this->set_pagination_args([
            'total_items' => $total_users,
            'per_page'    => $per_page,
        ]);

        $this->_column_headers = [
            $this->get_columns(),
            [],
            $this->get_sortable_columns(),
        ];
    }

    public function export_excel() {
        if (!current_user_can('manage_options')) {
            return;
        }

        global $wpdb;

        $parent_categories = get_terms([
            'taxonomy'   => 'course_category',
            'parent'     => 0,
            'hide_empty' => false,
        ]);

        $role_category_map = [
            'um_g_elec'  => 15,
            'um_g_maint' => 16,
        ];

        $dataCategories = [];

        foreach ($parent_categories as $parent) {
            $children = get_term_children($parent->term_id, 'course_category');
            $all_terms = array_merge([$parent->term_id], $children);

            if (empty($all_terms)) {
                $count = 0;
            } else {
                $placeholders = implode(',', array_fill(0, count($all_terms), '%d'));

                $query = $wpdb->prepare("
                SELECT COUNT(DISTINCT p.ID)
                FROM {$wpdb->posts} p
                INNER JOIN {$wpdb->term_relationships} tr 
                    ON p.ID = tr.object_id
                INNER JOIN {$wpdb->term_taxonomy} tt 
                    ON tr.term_taxonomy_id = tt.term_taxonomy_id
                WHERE p.post_type = 'lp_course'
                AND p.post_status = 'publish'
                AND tt.taxonomy = 'course_category'
                AND tt.term_id IN ($placeholders)
            ", $all_terms);

                $count = (int) $wpdb->get_var($query);
            }

            $dataCategories[] = [
                'id'    => $parent->term_id,
                'name'  => $parent->name,
                'count' => $count,
            ];
        }

        $user_query = new WP_User_Query([
            'number' => -1,
        ]);

        $users = $user_query->get_results();

        $table = $wpdb->prefix . 'learnpress_user_items';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=progressions_generales.csv');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));


        fputcsv($output, [
            'Utilisateur',
            'Email',
            'Parcours',
            'Complétés',
            'Total',
            'Progression'
        ], ';');

        foreach ($users as $user) {

            $user_category_id = $this->get_user_main_category($user, $role_category_map);

            $currentCategory = array_filter($dataCategories, function ($item) use ($user_category_id) {
                return isset($item['id']) && $item['id'] == $user_category_id;
            });

            $currentCategory = reset($currentCategory);

            $categorieParentName = $currentCategory["name"] ?? '';
            $user_course_total   = $currentCategory["count"] ?? 0;

            $all_completed = $wpdb->get_results($wpdb->prepare("
            SELECT item_id
            FROM $table
            WHERE user_id = %d
            AND item_type = 'lp_course'
            AND graduation IN ('passed', 'completed', 'finished')
        ", $user->ID));

            if (count($all_completed) == 0 || $user_course_total == 0) {
                $progression = 0;
            } else {
                $progression = round(count($all_completed) / $user_course_total, 2) * 100;
            }

            fputcsv($output, [
                $user->display_name,
                $user->user_email,
                $categorieParentName,
                count($all_completed),
                $user_course_total,
                $progression . '%'
            ], ';');
        }

        fclose($output);
        exit;
    }

    protected function column_default($item, $column_name) {
        return $item[$column_name] ?? '';
    }

/*    protected function column_completed($item) {
        return $item['completed'];
    }*/

}
