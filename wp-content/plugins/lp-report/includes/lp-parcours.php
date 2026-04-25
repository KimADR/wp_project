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
            'progression'   => 'Progression',
        ];
    }

    public function get_sortable_columns() {
        return [
            'user'  => ['user', false],
            'email' => ['email', false],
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
            $categorieParentName  = $currentCategory["name"];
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
                'progression'   => $progression . '%',
            ];
        }

        // 🔽 TRI fallback (si colonne non SQL un jour)
        if (!in_array($orderby, ['user', 'email'])) {
            usort($data, function ($a, $b) use ($orderby, $order) {
                $valA = $a[$orderby] ?? '';
                $valB = $b[$orderby] ?? '';
                return ($order === 'ASC' ? 1 : -1) * strcasecmp($valA, $valB);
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

    protected function column_default($item, $column_name) {
        return $item[$column_name] ?? '';
    }

/*    protected function column_completed($item) {
        return $item['completed'];
    }*/

    public function export_excel() {
        global $wpdb;

        $table = $wpdb->prefix . 'learnpress_user_items';

        $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';

        // TRI
        $orderby = isset($_GET['orderby']) ? sanitize_text_field($_GET['orderby']) : 'user';
        $order   = (isset($_GET['order']) && $_GET['order'] === 'desc') ? 'DESC' : 'ASC';

        $args = [
            'number' => -1, // 👉 tous les users
            'order'  => $order,
        ];

        if ($orderby === 'user') {
            $args['orderby'] = 'display_name';
        } elseif ($orderby === 'email') {
            $args['orderby'] = 'user_email';
        }

        if (!empty($search)) {
            $args['search'] = '*' . $search . '*';
        }

        $user_query = new WP_User_Query($args);
        $users = $user_query->get_results();

        // 👉 headers CSV (Excel)
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=learnpress_export.csv');
        if (ob_get_length()) {
            ob_end_clean();
        }
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // En-têtes
        fputcsv($output, ['Utilisateur', 'Email', 'Cours en cours', 'Cours terminés']);

        foreach ($users as $user) {

            $lp_user = function_exists('learn_press_get_user')
                ? learn_press_get_user($user->ID)
                : null;

            $last_course_id = $wpdb->get_var($wpdb->prepare("
            SELECT item_id FROM $table
            WHERE user_id = %d
            AND item_type = 'lp_course'
            AND status = 'in-progress'
            ORDER BY start_time DESC
            LIMIT 1
        ", $user->ID));

            $in_progress = '';

            if ($last_course_id && $lp_user) {
                $course_title = get_the_title($last_course_id);
                $course_data = $lp_user->get_course_data($last_course_id);

                $progress = $course_data ? $course_data->get_result('result') : 0;
                $in_progress = $course_title . " ({$progress}%)";
            }

            $completed_courses = $wpdb->get_col($wpdb->prepare("
            SELECT item_id FROM $table
            WHERE user_id = %d
            AND item_type = 'lp_course'
            AND status = 'completed'
        ", $user->ID));

            $completed = [];

            if (!empty($completed_courses)) {
                foreach ($completed_courses as $course_id) {
                    $completed[] = get_the_title($course_id);
                }
            }

            fputcsv($output, [
                $user->display_name,
                $user->user_email,
                $in_progress,
                implode(' | ', $completed)
            ]);
        }

        fclose($output);
        exit;
    }
}
