<?php

namespace Pop\Mail\Test;

use Pop\Mail\Client;
use PHPUnit\Framework\TestCase;

class ClientTest extends TestCase
{

    public function testConstructor()
    {
        $client = new Client\Imap('domain.com', 993);
        $client->setUsername('me@domain.com')
            ->setPassword('12test34');

        $client->setFolder('INBOX');
        $this->assertInstanceOf('Pop\Mail\Client\Imap', $client);
        $this->assertEquals('domain.com', $client->getHost());
        $this->assertEquals(993, $client->getPort());
        $this->assertEquals('INBOX', $client->getFolder());
        $this->assertEquals('me@domain.com', $client->getUsername());
        $this->assertEquals('12test34', $client->getPassword());
        $this->assertEquals('domain.com', $client->getHost());
        $this->assertEquals('imap', $client->getService());
    }

    public function testPopConstructor()
    {
        $client = new Client\Pop('domain.com', 993);
        $this->assertEquals('pop3', $client->getService());
    }

    public function testImapClient()
    {
        $client = new Client\Imap('domain.com', 993);
        $this->assertNull($client->connection());
        $this->assertFalse($client->isOpen());
        $this->assertNull($client->getConnectionString());
    }

    public function testIsOpenWithOpenConnection()
    {
        $client = new Client\Imap('domain.com', 993);
        $this->assertFalse($client->isOpen());

        // imap_open() returns an IMAP\Connection object as of PHP 8.1, not a resource.
        // A stand-in object is used here because IMAP\Connection is an internal class
        // that cannot be instantiated without a live mailbox server.
        $connection = new \ReflectionProperty($client, 'connection');
        $connection->setValue($client, new \stdClass());
        $this->assertTrue($client->isOpen());
    }

    public function testIsOpenWithFailedConnection()
    {
        $client = new Client\Imap('domain.com', 993);

        // imap_open() returns false when the connection could not be established
        $connection = new \ReflectionProperty($client, 'connection');
        $connection->setValue($client, false);
        $this->assertFalse($client->isOpen());
    }

}
