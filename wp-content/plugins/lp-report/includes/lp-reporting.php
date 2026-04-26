<?php
// Classe WP_List_Table
if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class LP_User_Progress_Table extends WP_List_Table {

    public function get_columns() {
        return [
            'user'        => 'Utilisateur',
            'email'       => 'Email',
            'in_progress' => 'Module En cours / Avancement',
            'termine'   => 'Module(s) terminé(s)',
            'termine_details'   => 'Détails Module(s) terminé(s)',
        ];
    }

    public function get_sortable_columns() {
        return [
            'user'  => ['user', false],
            'email' => ['email', false],
        ];
    }

    public function prepare_items() {
        global $wpdb;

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

        foreach ($users as $user) {

            $lp_user = function_exists('learn_press_get_user')
                ? learn_press_get_user($user->ID)
                : null;

            $last_course_id = $wpdb->get_var($wpdb->prepare("
                SELECT item_id
                FROM $table
                WHERE user_id = %d
                AND item_type = 'lp_course'
                AND status = 'enrolled'
                AND graduation = 'in-progress'
                ORDER BY start_time DESC
                LIMIT 1
            ", $user->ID));

            $all_completed = $wpdb->get_results($wpdb->prepare("
                SELECT item_id
                FROM $table
                WHERE user_id = %d
                AND item_type = 'lp_course'
                AND graduation IN ('passed', 'completed', 'finished')
            ", $user->ID));

            $progress = 0;
            $in_progress = '';
            $passed = [];
            if ( $all_completed && $lp_user ) {
                foreach ($all_completed as $row) {
                    if ( get_the_title($row->item_id) != "" )
                        array_push($passed, get_the_title($row->item_id));
                }
            }

            if ($last_course_id && $lp_user) {
                $course_title = get_the_title($last_course_id) ?? "-";
                $course_data = $lp_user->get_course_data($last_course_id);

                if ($course_data) {
                    $progress = $course_data->get_result('result');
                }

                $in_progress = $course_title . ' ' . $progress . '%';
            }

            $data[] = [
                'user'        => $user->display_name,
                'email'       => $user->user_email,
                'in_progress' => $in_progress,
                'termine'   => count($all_completed),
                'termine_details'   => implode(',',$passed),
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

    protected function column_completed($item) {
        return $item['completed'];
    }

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

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=suivi_utilisateurs.csv');
        if (ob_get_length()) {
            ob_end_clean();
        }
        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // En-têtes
        fputcsv($output, ['Utilisateur', 'Email', 'Module', 'Progression'],';');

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
            $progress = 0;
            if ($last_course_id && $lp_user) {
                $course_title = get_the_title($last_course_id) ?? '-';
                $course_data = $lp_user->get_course_data($last_course_id);

                $progress = $course_data ? $course_data->get_result('result') : 0;
                $in_progress = $course_title;
            }


            fputcsv($output, [
                $user->display_name,
                $user->user_email,
                $in_progress,
                $progress.' %'
            ],';');
        }

        fclose($output);
        exit;
    }
}
