<?php

namespace TMT\CRM;

final class Plugin
{
    private static string $baseDir;

    // public static function init(): void
    // {
    //     self::$baseDir = dirname(__DIR__);
    //     self::register_autoloader();
    //     add_action('init', [self::class, 'load_textdomain']);
    //     add_action('init', [self::class, 'boot_modules']);
    // }


    public static function init(): void
    {
        self::$baseDir = dirname(__DIR__);
        self::register_autoloader();

        // ĐẢM BẢO CẤP QUYỀN SỚM MỖI LẦN CHẠY
        add_action('init', [self::class, 'ensure_caps'], 5);

        // chạy trước khi load các module
        add_action('admin_init', [self::class, 'ensure_tables'], 1);

        add_action('init', [self::class, 'load_textdomain']);
        add_action('init', [self::class, 'boot_modules']);
    }



    /** Đảm bảo role có các quyền CRM (idempotent) */
    public static function ensure_caps(): void
    {
        // Administrator: full
        if ($admin = get_role('administrator')) {
            foreach (['crm_read', 'crm_edit'] as $cap) {
                if (!$admin->has_cap($cap)) $admin->add_cap($cap);
            }
        }
        // Editor: chỉ đọc (tuỳ ý)
        if ($editor = get_role('editor')) {
            if (!$editor->has_cap('crm_read')) $editor->add_cap('crm_read');
        }
    }


    public static function load_textdomain(): void
    {
        load_plugin_textdomain('tmt-crm', false, basename(self::$baseDir) . '/languages');
    }

    public static function boot_modules(): void
    {
        if (is_admin() && class_exists(\TMT\CRM\Admin\Admin::class)) {
            \TMT\CRM\Admin\Admin::boot();
        }
        if (class_exists(\TMT\CRM\REST\Rest_Routes::class)) {
            \TMT\CRM\REST\Rest_Routes::boot();
        }
        if (class_exists(\TMT\CRM\Cron\Reminders::class)) {
            \TMT\CRM\Cron\Reminders::boot();
        }
        if (class_exists(\TMT\CRM\Integrations\WooCommerce::class) && class_exists('WooCommerce')) {
            \TMT\CRM\Integrations\WooCommerce::boot();
        }
    }

    private static function register_autoloader(): void
    {
        spl_autoload_register(function ($class) {
            $prefix = 'TMT\\CRM\\';
            $len = strlen($prefix);
            if (strncmp($prefix, $class, $len) !== 0) return;
            $relative = substr($class, $len);
            $relativePath = str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';
            $file = self::$baseDir . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . $relativePath;
            if (is_file($file)) require_once $file;
        });
    }

    public static function activate(): void
    {
        self::$baseDir = dirname(__DIR__);
        self::register_autoloader();
        self::run_migrations();

        // // Grant custom caps
        // $admin = get_role('administrator');
        // if ($admin) {
        //     $admin->add_cap('crm_read');
        //     $admin->add_cap('crm_edit');
        // }
        // // (tuỳ chọn) cho Editor quyền xem
        // $editor = get_role('editor');
        // if ($editor) {
        //     $editor->add_cap('crm_read');
        // }
    }

    public static function deactivate(): void
    {
        // (tuỳ chọn) unschedule cron tại đây nếu muốn
    }

    private static function run_migrations(): void
    {
        global $wpdb;
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        $charset = $wpdb->get_charset_collate();
        $customers = $wpdb->prefix . 'crm_customers';
        $companies = $wpdb->prefix . 'crm_companies';
        $interacts = $wpdb->prefix . 'crm_interactions';

        $sql = [];
        $sql[] = "CREATE TABLE {$companies} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            name VARCHAR(191) NOT NULL,
            tax_code VARCHAR(64) NULL,
            website VARCHAR(191) NULL,
            address TEXT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY tax_code (tax_code)
        ) {$charset};";

        $sql[] = "CREATE TABLE {$customers} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            type VARCHAR(20) NOT NULL,
            company_id BIGINT UNSIGNED NULL,
            full_name VARCHAR(191) NOT NULL,
            email VARCHAR(191) NULL,
            phone VARCHAR(50) NULL,
            source VARCHAR(50) NULL,
            owner_user_id BIGINT UNSIGNED NULL,
            wp_user_id BIGINT UNSIGNED NULL,
            notes LONGTEXT NULL,
            created_at DATETIME NOT NULL,
            updated_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY company_id (company_id),
            KEY email (email),
            KEY phone (phone)
        ) {$charset};";

        $sql[] = "CREATE TABLE {$interacts} (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            customer_id BIGINT UNSIGNED NOT NULL,
            type VARCHAR(20) NOT NULL,
            content LONGTEXT NULL,
            by_user_id BIGINT UNSIGNED NOT NULL,
            due_at DATETIME NULL,
            done_at DATETIME NULL,
            created_at DATETIME NOT NULL,
            PRIMARY KEY (id),
            KEY customer_id (customer_id),
            KEY type (type),
            KEY due_at (due_at),
            KEY done_at (done_at)
        ) {$charset};";

        foreach ($sql as $q) {
            dbDelta($q);
        }
    }
    public static function ensure_tables(): void
    {
        global $wpdb;
        $customers = $wpdb->prefix . 'crm_customers';
        $companies = $wpdb->prefix . 'crm_companies';
        $interacts = $wpdb->prefix . 'crm_interactions';

        // Nếu thiếu bất kỳ bảng nào -> chạy migration
        $need = false;
        foreach ([$customers, $companies, $interacts] as $tbl) {
            $exists = $wpdb->get_var($wpdb->prepare("SHOW TABLES LIKE %s", $tbl));
            if ($exists !== $tbl) {
                $need = true;
                break;
            }
        }
        if ($need) {
            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
            self::run_migrations();
        }
    }
}
