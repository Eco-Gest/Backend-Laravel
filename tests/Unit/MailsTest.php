<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Mail\ReportMail;
use App\Mail\ResetPasswordMail;
use Tests\TestCase;

final class MailsTest extends TestCase
{
    public function test_report_mail_renders_the_report(): void
    {
        config(['mail.from.address' => 'noreply@ecogest.dev']);
        $mail = new ReportMail(['ID' => 105, 'title' => 'Vélotaf', 'authorID' => 12, 'result' => 'Spam', 'content' => 'Détail']);

        $html = $mail->render();

        $this->assertStringContainsString('Vélotaf', $html);
        $mail->assertHasSubject('Ecogest : vous avez un nouveau signalement');
    }

    public function test_reset_password_mail_renders(): void
    {
        $mail = new ResetPasswordMail(['email' => 'camille@example.com', 'token' => 'abc']);

        $this->assertNotSame('', $mail->render());
        $mail->assertHasSubject('Ecogest mot de passe oublié ?');
    }
}
