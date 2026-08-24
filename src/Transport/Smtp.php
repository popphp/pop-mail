<?php
declare(strict_types=1);
/**
 * Pop PHP Framework (https://www.popphp.org/)
 *
 * @link       https://github.com/popphp/popphp-framework
 * @author     Nick Sagona, III <nick@popphp.org>
 * @copyright  Copyright (c) 2009-2026 Nick Sagona, III
 * @license    https://www.popphp.org/license     New BSD License
 */

/**
 * @namespace
 */
namespace Pop\Mail\Transport;

use Pop\Mail\Message;
use Pop\Mail\Transport\Smtp\Stream\BufferInterface;

/**
 * SMTP transport class
 *
 * @category   Pop
 * @package    Pop\Mail
 * @author     Nick Sagona, III <nick@popphp.org>
 * @copyright  Copyright (c) 2009-2026 Nick Sagona, III
 * @license    https://www.popphp.org/license     New BSD License
 * @version    5.0.0
 */
class Smtp extends Smtp\EsmtpTransport implements TransportInterface
{

    /**
     * Create a new SMTP transport
     *
     * Accepts either positional arguments or an options array as the first argument,
     * keyed by 'host', 'port', 'username', 'password' and 'encryption'.
     *
     * @param array|string     $host
     * @param int              $port
     * @param ?string          $security
     * @param ?BufferInterface $buffer
     * @param ?array           $handlers
     */
    public function __construct(
        array|string $host = 'localhost', int $port = 25, ?string $security = null, ?BufferInterface $buffer = null,
        ?array $handlers = null
    )
    {
        $options = [];

        // Accept an options array as the first argument, matching how the API-driven
        // transports (Mailgun, Sendgrid, Ses) are constructed and how the README
        // documents the SMTP transport
        if (is_array($host)) {
            $options  = $host;
            $host     = $options['host'] ?? 'localhost';
            $port     = (int)($options['port'] ?? $port);
            $security = $options['encryption'] ?? $security;
        }

        parent::__construct($buffer, $handlers);

        $this->setHost($host);
        $this->setPort($port);
        if ($security !== null) {
            $this->setEncryption($security);
        }
        if (!empty($options['username'])) {
            $this->setUsername($options['username']);
        }
        if (!empty($options['password'])) {
            $this->setPassword($options['password']);
        }
    }


    /**
     * Create the SMTP transport
     *
     * @param  array $options
     * @throws Exception
     * @return Smtp
     */
    public static function create(array $options): Smtp
    {
        if (empty($options['host']) || empty($options['port']) || empty($options['username']) || empty($options['password'])) {
            throw new Exception('Error: The required credentials were not provided.');
        }

        return new Smtp($options);
    }

    /**
     * Send the message
     *
     * @param  Message $message
     * @return int
     */
    public function send(Message $message): int
    {
        return parent::send($message);
    }

}
