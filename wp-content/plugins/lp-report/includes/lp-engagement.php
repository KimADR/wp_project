<?php
if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}
class LP_Engagement_Table extends WP_List_Table {

    public function get_columns() {
        return [
            'username'     => 'Utilisateur',
            'last_login'   => 'Dernière connexion',
            'status'       => 'Statut',
            'login_count'  => 'Connexions',
        ];
    }

    public function get_sortable_columns() {
        return [
            'username'  => ['username', false],
        ];
    }

    public function prepare_items() {

        $per_page = 20;
        $current_page = $this->get_pagenum();

        $orderby = $_GET['orderby'] ?? 'username';
        $order   = $_GET['order'] ?? 'asc';
        $status_filter = $_GET['status'] ?? '';

        $args = [
            'number' => $per_page,
            'offset' => ($current_page - 1) * $per_page,
            'order'  => strtoupper($order),
        ];

        switch ($orderby) {
            case 'username':
                $args['orderby'] = 'login';
                break;

            case 'last_login':
                $args['meta_key'] = 'last_login';
                $args['orderby']  = 'meta_value';
                break;

            case 'login_count':
                $args['meta_key'] = 'login_count';
                $args['orderby']  = 'meta_value_num';
                break;

            default:
                $args['orderby'] = 'login';
        }

        $user_query = new WP_User_Query($args);
        $users = $user_query->get_results();
        $total_users = $user_query->get_total();

        $data = [];

        foreach ($users as $user) {
            $last_login  = get_user_meta($user->ID, 'last_login', true);
            $login_count = get_user_meta($user->ID, 'login_count', true);

            $status = $this->get_status($last_login);

            if ($status_filter && strtolower($status) !== strtolower($status_filter)) {
                continue;
            }

            $data[] = [
                'username'    => $user->user_login,
                'last_login'  => $last_login ? $last_login : 'Jamais',
                'status'      => $status,
                'login_count' => $login_count ? $login_count : 0,
            ];
        }

        $this->items = $data;

        $this->set_pagination_args([
            'total_items' => $total_users, // important avec filtre
            'per_page'    => $per_page,
            'total_pages' => ceil($total_users / $per_page),
        ]);

        $this->_column_headers = [
            $this->get_columns(),
            [],
            $this->get_sortable_columns(),
        ];
    }

    private function get_status($last_login) {
        if (!$last_login) {
            return 'Moyen';
        }

        $last = strtotime($last_login);
        $week_ago = strtotime('-7 days');

        if (date('Y-m-d', $last) === date('Y-m-d')) {
            return 'Excellent';
        }

        if ($last >= $week_ago) {
            return 'Bon';
        }

        return 'Moyen';
    }

    public function column_default($item, $column_name) {
        return $item[$column_name] ?? '';
    }
    public function export_csv() {

        if (!isset($_POST['export_users_csv'])) {
            return;
        }

        if (!current_user_can('manage_options')) {
            return;
        }

        if (
            !isset($_POST['export_users_csv_nonce']) ||
            !wp_verify_nonce($_POST['export_users_csv_nonce'], 'export_users_csv_action')
        ) {
            return;
        }

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=users-login.csv');

        $output = fopen('php://output', 'w');

        // Colonnes
        fputcsv($output, ['Utilisateur', 'Dernière connexion', 'Statut', 'Connexions']);

        $users = get_users();

        foreach ($users as $user) {
            $last_login  = get_user_meta($user->ID, 'last_login', true);
            $login_count = get_user_meta($user->ID, 'login_count', true);

            $status = $this->get_status($last_login);

            fputcsv($output, [
                $user->user_login,
                $last_login ? $last_login : 'Jamais',
                $status,
                $login_count ? $login_count : 0
            ]);
        }

        fclose($output);
        exit;
    }
}