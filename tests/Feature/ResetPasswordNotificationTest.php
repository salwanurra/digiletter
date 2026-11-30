<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Tests\TestCase;

class ResetPasswordNotificationTest extends TestCase
{
    public function test_reset_password_email_uses_the_standard_indonesian_notification(): void
    {
        $user = User::factory()->make([
            'email' => 'pengguna@example.com',
        ]);

        $notification = new ResetPasswordNotification('reset-token');
        $message = $notification->toMail($user);

        $this->assertInstanceOf(ShouldQueue::class, $notification);
        $this->assertInstanceOf(MailMessage::class, $message);
        $this->assertSame('Atur Ulang Kata Sandi Digiletter', $message->subject);
        $this->assertSame('Atur Ulang Kata Sandi', $message->actionText);
        $this->assertStringContainsString('/reset-password/reset-token', $message->actionUrl);
        $this->assertStringContainsString('email=pengguna%40example.com', $message->actionUrl);
        $this->assertContains(
            'Anda menerima email ini karena kami menerima permintaan untuk mengatur ulang kata sandi akun Anda.',
            $message->introLines,
        );
    }
}
