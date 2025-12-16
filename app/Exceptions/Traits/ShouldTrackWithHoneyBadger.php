<?php

namespace App\Exceptions\Traits;

use App\Support\String\StringHelper;
use Throwable;
use Honeybadger\Contracts\Reporter;
use ECidade\V3\Extension\Registry;

/**
 * This trait is used to track exceptions with Honeybadger that is not handled by the framework.
 * Framework exceptions are handled by the framework and are not tracked by this trait.
 */
trait ShouldTrackWithHoneyBadger
{
    /**
     * @param string $message
     * @param int $code
     * @param Throwable|null $previous
     * @param array $context
     */
    public function __construct(
        string $message = '',
        int $code = 0,
        Throwable $previous = null,
        array $context = []
    ) {
        /**
         * ensure that the message is in UTF-8 to be compatible with Honeybadger
         */
        $message = StringHelper::convertToUtf8($message);
        parent::__construct($message, $code, $previous);

        try {
            $reporter = app(Reporter::class);
            $defaultSession = Registry::get('app.request')->session();
            $reporter->context('session', $defaultSession->all());

            if (!empty($context)) {
                $reporter->context($context);
            }

            $reporter->notify($this);
        } catch (Throwable $e) {
            logger()->error('Falha ao notificar Honeybadger pela PixException', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
