<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentAlphaAlert extends Notification
{
    use Queueable;

    protected $student;
    protected $alphaCount;
    protected $classroom;

    /**
     * Create a new notification instance.
     */
    public function __construct($student, $alphaCount, $classroom)
    {
        $this->student = $student;
        $this->alphaCount = $alphaCount;
        $this->classroom = $classroom;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database']; // Kita fokus pada database notification untuk CMS
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'student_id'   => $this->student->id,
            'student_name' => $this->student->name,
            'classroom'    => $this->classroom->name,
            'alpha_count'  => $this->alphaCount,
            'message'      => "Siswa {$this->student->name} ({$this->classroom->name}) telah mencapai {$this->alphaCount} Alpha bulan ini.",
            'type'         => 'alpha_alert',
            'icon'         => 'fa-triangle-exclamation',
            'color'        => 'text-rose-500'
        ];
    }
}
