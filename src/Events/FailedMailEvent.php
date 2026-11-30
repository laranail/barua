<?php

declare(strict_types=1);

namespace Simtabi\Laranail\Barua\Events;

use Throwable;
use Illuminate\Mail\Mailable;
use Illuminate\Foundation\Events\Dispatchable;
use Simtabi\Laranail\Barua\Builders\DataBuilder;
use Simtabi\Laranail\Barua\Builders\MailBuilder;
use Simtabi\Laranail\Barua\Builders\ErrorBuilder;

/**
 * Dispatched when handing a message to the mailer threw.
 */
final class FailedMailEvent
{
    use Dispatchable;

    public function __construct(
        public readonly MailBuilder $mailBuilder,
        public readonly DataBuilder $dataBuilder,
        public readonly Mailable $mailable,
        public readonly ErrorBuilder $errorBuilder,
        public readonly Throwable $exception,
    ) {}
}
