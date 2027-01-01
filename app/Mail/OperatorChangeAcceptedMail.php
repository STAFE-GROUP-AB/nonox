<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Tells the company's owner that someone accepted the change of operator early (App\Support\Legal\Operator). */
class OperatorChangeAcceptedMail extends Mailable
{
    use Queueable;

    public function __construct(
        public readonly string $companyName,
        public readonly string $operatorName,
        public readonly string $date,
        public readonly string $acceptedBy,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('Företagets avtal om NONOX har förts över till :operator', ['operator' => $this->operatorName]));
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.operator-change-accepted', with: [
            'companyName' => $this->companyName,
            'operatorName' => $this->operatorName,
            'date' => $this->date,
            'acceptedBy' => $this->acceptedBy,
        ]);
    }
}
