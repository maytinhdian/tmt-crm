<?php
namespace TMT\CRM\Cron;

use TMT\CRM\Domain\Repositories\Interaction_Repository;

class Reminders
{
    public static function boot(): void
    {
        add_action('tmt_crm_reminder_event', [self::class,'run']);
        if (!wp_next_scheduled('tmt_crm_reminder_event')) {
            wp_schedule_event(time()+300, 'hourly', 'tmt_crm_reminder_event');
        }
    }

    public static function run(): void
    {
        global $wpdb; $repo = new Interaction_Repository($wpdb);
        $items = $repo->due_tasks();
        foreach ($items as $it) {
            $user = get_user_by('id',(int)$it['by_user_id']);
            if ($user && $user->user_email) {
                wp_mail(
                    $user->user_email,
                    '[CRM] Nhắc việc khách #'.$it['customer_id'],
                    "Tương tác cần xử lý:\n".$it['content']."\nDue: ".$it['due_at']
                );
            }
        }
    }
}