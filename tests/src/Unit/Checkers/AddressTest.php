<?php

declare(strict_types=1);

namespace Spiral\Validator\Tests\Unit\Checkers;

use Spiral\Validator\Checker\AddressChecker;
use Testo\Assert;
use Testo\Test;

#[Test]
final class AddressTest
{
    public function testEmail(): void
    {
        $checker = new AddressChecker();

        Assert::true($checker->email('test@email.com'));
        Assert::true($checker->email('te.st@email.uk'));

        Assert::false($checker->email('test#email.com'));
        Assert::false($checker->email('test.email.com'));
    }

    public function testUrlWithSchema(): void
    {
        $checker = new AddressChecker();

        Assert::true($checker->url('http://domain.com', ['http']));
        Assert::true($checker->url('http://domain.com', ['http', 'https']));
        Assert::true($checker->url('http://domain.com', ['http://']));
        //No schema requirements
        Assert::true($checker->url('http://domain.com', []));
        Assert::true($checker->url('http://domain.com'));

        //Schema mismatch
        Assert::false($checker->url('http://domain.com', ['https']));
        Assert::false($checker->url('http://domain.com', ['']));
        Assert::false($checker->url('hhttp://domain.com', ['http']));
        //Invalid required schema
        Assert::false($checker->url('http://domain.com', ['http:/']));
    }

    public function testUrlWithoutSchema(): void
    {
        $checker = new AddressChecker();

        Assert::true($checker->url('//domain.com', ['http', 'https'], 'http'));
        Assert::true($checker->url('domain.com', ['http', 'https'], 'http'));
        Assert::true($checker->url('domain.com', [], 'http'));
        Assert::true($checker->url('domain.com', null, 'http'));
        Assert::true($checker->url('domain', null, 'http'));
        Assert::true($checker->url('http/domain.com', ['http'], 'http'));

        //Invalid URL
        Assert::false($checker->url('://domain.com', ['http']));
        Assert::false($checker->url('://domain.com', ['http'], 'http'));
        Assert::false($checker->url('http:/domain.com', ['http']));
        Assert::false($checker->url('http/domain.com', ['http']));
        Assert::false($checker->url('/domain.com', ['http', 'https']));
        Assert::false($checker->url('/domain.com', ['http', 'https'], 'http'));
        //No default schema
        Assert::false($checker->url('//domain.com', ['http', 'https']));
        //No schema
        Assert::false($checker->url('domain.com'));
    }

    public function testUri(): void
    {
        $checker = new AddressChecker();
        $longUri = 'https://john.doe:pwd@www.example.com:123/forum/questions/?tag=networking&order=newest#top';
        Assert::true($checker->uri($longUri));
    }
}
