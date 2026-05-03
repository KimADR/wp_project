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
            'status'  => ['status', false],
            'login_count'  => ['login_count', false],
        ];
    }

    public function prepare_items() {

        $per_page     = 20;
        $current_page = $this->get_pagenum();

        $orderby       = $_GET['orderby'] ?? 'username';
        $order         = strtolower($_GET['order'] ?? 'asc');
        $status_filter = $_GET['status'] ?? '';

        $args = [
            'number' => -1, // nécessaire pour champs calculés
        ];

        // =========================
        // TRI SQL UNIQUEMENT SI POSSIBLE
        // =========================
        $sql_sort = true;

        switch ($orderby) {

            case 'username':
                $args['orderby'] = 'login';
                break;

            case 'last_login':
                $args['meta_key'] = 'last_login';
                $args['orderby']  = 'meta_value';
                break;

            case 'status':
                $sql_sort = false;
                break;

            case 'login_count':
                $sql_sort = false;
                break;

            default:
                $args['orderby'] = 'login';
        }

        if ($sql_sort) {
            $args['order'] = strtoupper($order);
        }

        $users = (new WP_User_Query($args))->get_results();

        $data = [];

        foreach ($users as $user) {

            $last_login  = get_user_meta($user->ID, 'last_login', true);

            $login_count = (int) get_user_meta($user->ID, 'login_count', true);

            $login_count = $login_count ?: 0;

            $status = $this->get_status($last_login);

            if ($status_filter && strtolower($status) !== strtolower($status_filter)) {
                continue;
            }

            $data[] = [
                'username'    => $user->user_login,
                'last_login'  => $last_login ?: 'Jamais',
                'status'      => $status,
                'login_count' => $login_count,
            ];
        }

        $status_filter = $_GET['status'] ?? '';

        if (!empty($status_filter)) {

            $status_filter = strtoupper($status_filter);

            $data = array_filter($data, function ($item) use ($status_filter) {
                return strtoupper($item['status'] ?? '') === $status_filter;
            });

            $data = array_values($data);
        }

        $offset = ($current_page - 1) * $per_page;
        $data   = array_slice($data, $offset, $per_page);

        // =========================
        // TRI PHP si nécessaire
        // =========================
        if ($orderby === 'login_count' || $orderby === 'status') {

            usort($data, function ($a, $b) use ($order) {

                $result = ($a['login_count'] <=> $b['login_count']);

                return ($order === 'asc') ? $result : -$result;
            });
        }

        // =========================
        // PAGINATION APRÈS TRI
        // =========================
        $total_items = count($data);

        $offset = ($current_page - 1) * $per_page;
        $data   = array_slice($data, $offset, $per_page);

        // =========================
        // OUTPUT
        // =========================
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

    public function export_excel() {

        if (!current_user_can('manage_options')) {
            return;
        }

        $orderby = $_GET['orderby'] ?? 'username';
        $order   = $_GET['order'] ?? 'asc';
        $status_filter = $_GET['status'] ?? '';

        $args = [
            'number' => -1,
            'order'  => strtoupper($order) === 'DESC' ? 'DESC' : 'ASC',
            'fields' => ['ID', 'user_login'],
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

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=engagements_utilisateur.csv');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($output, [
            'Utilisateur',
            'Dernière connexion',
            'Statut',
            'Nombre de connexions'
        ], ';');

        foreach ($users as $user) {

            $last_login  = get_user_meta($user->ID, 'last_login', true);
            $login_count = get_user_meta($user->ID, 'login_count', true);

            $status = $this->get_status($last_login);

            if ($status_filter && strtolower($status) !== strtolower($status_filter)) {
                continue;
            }

            $last_login_formatted = $last_login
                ? date_i18n('Y-m-d H:i:s', strtotime($last_login))
                : 'Jamais';

            fputcsv($output, [
                $user->user_login,
                $last_login_formatted,
                $status,
                $login_count ? (int)$login_count : 0
            ], ';');
        }

        fclose($output);
        exit;
    }

}