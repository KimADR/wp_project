<?php
if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class LP_User_Quiz_Table extends WP_List_Table {

    public function get_columns() {
        return [
            'user'   => 'Utilisateur',
            'quiz'   => 'QCM',
            'course' => 'Cours',
            'status' => 'Statut',
            'score'  => 'Score(%)',
            'date'   => 'Date',
        ];
    }

    public function get_sortable_columns() {
        return [
            'user'  => ['user', false],
            'quiz'  => ['quiz', false],
            'score' => ['score', false],
            'date'  => ['date', false],
        ];
    }

    public function prepare_items() {
        global $wpdb;

        $items_table   = $wpdb->prefix . 'learnpress_user_items';
        $results_table = $wpdb->prefix . 'learnpress_user_item_results';

        // Pagination
        $per_page = 20;
        $current_page = $this->get_pagenum();
        $offset = ($current_page - 1) * $per_page;

        // Tri sécurisé
        $orderby = !empty($_GET['orderby']) ? $_GET['orderby'] : 'user';
        $order   = !empty($_GET['order']) ? $_GET['order'] : 'ASC';
        $order   = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        switch ($orderby) {
            case 'user':
                $sql_order = 'ui.user_id';
                break;
            case 'quiz':
                $sql_order = 'ui.item_id';
                break;
            case 'date':
                $sql_order = 'ui.start_time';
                break;
            default:
                $sql_order = 'ui.user_id';
        }

        // Requête principale avec résultats
        $results = $wpdb->get_results($wpdb->prepare("
            SELECT ui.*, uir.result
            FROM $items_table AS ui
            LEFT JOIN $results_table AS uir
                ON ui.user_item_id = uir.user_item_id
            WHERE ui.item_type = 'lp_quiz'
            ORDER BY $sql_order $order
            LIMIT %d OFFSET %d
        ", $per_page, $offset));

        $total = $wpdb->get_var("
            SELECT COUNT(*)
            FROM $items_table
            WHERE item_type = 'lp_quiz'
        ");

        $data = [];

        foreach ($results as $row) {

            $user = get_user_by('id', $row->user_id);
            $quiz_title = get_the_title($row->item_id);

            // 🔽 Récup module + cours
            $section = $wpdb->get_row($wpdb->prepare("
                SELECT s.section_name, s.section_course_id
                FROM {$wpdb->prefix}learnpress_section_items si
                JOIN {$wpdb->prefix}learnpress_sections s 
                    ON si.section_id = s.section_id
                WHERE si.item_id = %d
                LIMIT 1
            ", $row->item_id));

            $module_name = $section ? $section->section_name : '';
            $course_title = $section ? get_the_title($section->section_course_id) : '';

            // 🔽 Score (JSON)
            $score = '-';
            if (!empty($row->result)) {
                $result_data = json_decode($row->result, true);
                if (isset($result_data['result'])) {
                    $score = $result_data['result'];
                }
            }

            $data[] = [
                'user'   => $user ? $user->display_name : 'Inconnu',
                'quiz'   => $quiz_title,
                'course' => $course_title,
                'status' => $row->status,
                'score'  => $score,
                'date'   => $row->start_time,
            ];
        }

        if (!in_array($orderby, ['user'])) {
            usort($data, function ($a, $b) use ($orderby, $order) {
                $valA = $a[$orderby] ?? '';
                $valB = $b[$orderby] ?? '';
                if ($orderby === 'score') {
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
            'total_items' => $total,
            'per_page'    => $per_page,
            'total_pages' => ceil($total / $per_page),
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

    public function export_excel() {

        if (!current_user_can('manage_options')) {
            return;
        }

        global $wpdb;

        $items_table   = $wpdb->prefix . 'learnpress_user_items';
        $results_table = $wpdb->prefix . 'learnpress_user_item_results';

        $orderby = !empty($_GET['orderby']) ? $_GET['orderby'] : 'date';
        $order   = !empty($_GET['order']) ? $_GET['order'] : 'DESC';
        $order   = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        switch ($orderby) {
            case 'user':
                $sql_order = 'ui.user_id';
                break;
            case 'quiz':
                $sql_order = 'ui.item_id';
                break;
            case 'date':
            default:
                $sql_order = 'ui.start_time';
                break;
        }

        $results = $wpdb->get_results("
        SELECT ui.*, uir.result
        FROM $items_table AS ui
        LEFT JOIN $results_table AS uir
            ON ui.user_item_id = uir.user_item_id
        WHERE ui.item_type = 'lp_quiz'
        ORDER BY $sql_order $order
    ");

        // 🔽 Headers CSV
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=export_quiz.csv');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        // 🔽 Entêtes
        fputcsv($output, [
            'Utilisateur',
            'Quiz',
            'Cours',
            'Statut',
            'Score',
            'Date'
        ], ';');

        foreach ($results as $row) {

            $user = get_user_by('id', $row->user_id);
            $quiz_title = get_the_title($row->item_id);

            // 🔽 Module + cours
            $section = $wpdb->get_row($wpdb->prepare("
            SELECT s.section_name, s.section_course_id
            FROM {$wpdb->prefix}learnpress_section_items si
            JOIN {$wpdb->prefix}learnpress_sections s 
                ON si.section_id = s.section_id
            WHERE si.item_id = %d
            LIMIT 1
        ", $row->item_id));

            $module_name  = $section ? $section->section_name : '';
            $course_title = $section ? get_the_title($section->section_course_id) : '';

            $score = '-';
            if (!empty($row->result)) {
                $result_data = json_decode($row->result, true);
                if (isset($result_data['result'])) {
                    $score = $result_data['result'] . '%';
                }
            }

            fputcsv($output, [
                $user ? $user->display_name : 'Inconnu',
                $quiz_title,
                $course_title,
                $row->status,
                $score,
                $row->start_time
            ], ';');
        }

        fclose($output);
        exit;
    }
}