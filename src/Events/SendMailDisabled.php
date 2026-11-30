<?php

declare(strict_types=1);

namespace Simtabi\Laranail\Barua\Events;

use Illuminate\Mail\Mailable;
use Illuminate\Foundation\Events\Dispatchable;
use Simtabi\Laranail\Barua\Builders\DataBuilder;
use Simtabi\Laranail\Barua\Builders\MailBuilder;
use Simtabi\Laranail\Barua\Builders\ErrorBuilder;

/**
 * Dispatched instead of sending when `laranail.barua.enable_send_mail` (or MailSender::setSendMail) is off.
 */
final class SendMailDisabled
{
    use Dispatchable;

    public function __construct(
        public readonly MailBuilder $mailBuilder,
        public readonly DataBuilder $dataBuilder,
        public readonly Mailable $mailable,
        public readonly ErrorBuilder $errorBuilder,
    ) {}
}
