<?php
declare(strict_types=1);

/** Thrown anywhere; turned into the JSON envelope by the front controller. */
final class HttpError extends RuntimeException
{
    /** @param array<string,string> $errors */
    public function __construct(
        string $message,
        int $status = 400,
        public readonly array $errors = []
    ) {
        parent::__construct($message, $status);
    }
}
