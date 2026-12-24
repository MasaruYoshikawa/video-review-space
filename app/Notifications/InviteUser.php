<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class InviteUser extends Notification
{
    use Queueable;

    public $user;
    public $group_name;
    public ?string $registrationUrl;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $user, $group_name, ?string $registrationUrl = null)
    {
        $this->user = $user;
        $this->group_name = $group_name;
        $this->registrationUrl = $registrationUrl;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $appName = config('app.name');

        if ($this->registrationUrl) {
            return (new MailMessage)
                ->subject($appName . 'グループ招待')
                ->greeting('')
                ->line($this->user->name . 'さんより' . $appName . 'のグループ「' . $this->group_name . '」への招待が来ています!')
                ->line('まだアカウントをお持ちでない場合は、下のボタンから無料登録するとそのままグループに参加できます。')
                ->line('（Googleアカウントでの登録・ログインにも対応しています。）')
                ->action($appName . 'に無料登録して参加', $this->registrationUrl);
        }

        return (new MailMessage)
            ->subject($appName . 'グループ招待')
            ->greeting('')
            ->line($this->user->name . 'さんより'. $appName . 'のグループ' . $this->group_name . 'への招待が来ています!')
            ->line('参加する場合、Dashboardメニューから、グループへ参加して下さい。')
            ->action($appName . 'へログイン' , url('/login'));

    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
