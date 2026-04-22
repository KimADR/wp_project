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
            'score'  => 'Score',
            'date'   => 'Date',
        ];
    }

    public function get_sortable_columns() {
        return [
            'user' => ['user', false],
            'quiz' => ['quiz', false],
            'score' => ['score', false],
        ];
    }

    public function prepare_items() {
        global $wpdb;

        $items_table = $wpdb->prefix . 'learnpress_user_items';
        $meta_table  = $wpdb->prefix . 'learnpress_user_itemmeta';

        // 🔽 pagination 2 lignes
        $per_page = 20;
        $current_page = $this->get_pagenum();
        $offset = ($current_page - 1) * $per_page;

        // 🔽 tri sécurisé (sans JOIN SQL)
        $orderby = !empty($_GET['orderby']) ? $_GET['orderby'] : 'date';
        $order   = !empty($_GET['order']) ? $_GET['order'] : 'DESC';

        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        switch ($orderby) {
            case 'user':
                $sql_order = 'user_id';
                break;
            case 'quiz':
                $sql_order = 'item_id';
                break;
            case 'date':
            default:
                $sql_order = 'start_time';
                break;
        }

        // 🔽 requête principale (SAFE)
        $results = $wpdb->get_results($wpdb->prepare("
        SELECT *
        FROM $items_table
        WHERE item_type = 'lp_quiz'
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

            $course_id = $wpdb->get_var($wpdb->prepare("
            SELECT parent_id
            FROM {$wpdb->prefix}learnpress_section_items
            WHERE item_id = %d
            LIMIT 1
        ", $row->item_id));

            $course_title = $course_id ? get_the_title($course_id) : '';

            $score = $wpdb->get_var($wpdb->prepare("
            SELECT meta_value
            FROM $meta_table
            WHERE learnpress_user_item_id = %d
            AND meta_key = 'grade'
        ", $row->id));

            $data[] = [
                'user'   => $user ? $user->display_name : 'Inconnu',
                'quiz'   => $quiz_title,
                'course' => $course_title,
                'status' => $row->status,
                'score'  => $score ? $score . '%' : '-',
                'date'   => $row->start_time,
            ];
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

    public function export_csv() {
        global $wpdb;

        $items_table = $wpdb->prefix . 'learnpress_user_items';
        $meta_table  = $wpdb->prefix . 'learnpress_user_itemmeta';

        $results = $wpdb->get_results("
        SELECT *
        FROM $items_table
        WHERE item_type = 'lp_quiz'
    ");

        if (ob_get_length()) {
            ob_end_clean();
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=learnpress_quiz_export.csv');

        $output = fopen('php://output', 'w');

        // UTF-8 Excel fix
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($output, ['Utilisateur', 'QCM', 'Cours', 'Statut', 'Score', 'Date'], ';');

        foreach ($results as $row) {

            $user = get_user_by('id', $row->user_id);
            $quiz_title = get_the_title($row->item_id);

            $course_id = $wpdb->get_var($wpdb->prepare("
            SELECT parent_id
            FROM {$wpdb->prefix}learnpress_section_items
            WHERE item_id = %d
            LIMIT 1
        ", $row->item_id));

            $course_title = $course_id ? get_the_title($course_id) : '';

            $score = $wpdb->get_var($wpdb->prepare("
            SELECT meta_value
            FROM $meta_table
            WHERE learnpress_user_item_id = %d
            AND meta_key = 'grade'
        ", $row->id));

            fputcsv($output, [
                $user ? $user->display_name : '',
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