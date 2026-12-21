<?php
declare(strict_types=1);

namespace Mpf\Tests;

use Mpf\Core\Event;
use PHPUnit\Framework\TestCase;

final class EventTest extends TestCase
{
    public function testPriorityOrderAndOnce(): void
    {
        $event = new Event();
        $calls = [];
        $event->on('demo', function () use (&$calls) { $calls[] = 'low'; }, 0, 0);
        $event->on('demo', function () use (&$calls) { $calls[] = 'high'; }, 0, 10);
        $event->once('demo', function () use (&$calls) { $calls[] = 'once'; }, 5);
        $event->emit('demo');
        $event->emit('demo');
        $this->assertSame(['high', 'once', 'low', 'high', 'low'], $calls);
    }

    public function testOffRemovesListener(): void
    {
        $event = new Event();
        $called = 0;
        $listener = function () use (&$called) { $called++; };
        $event->on('demo', $listener);
        $event->off('demo', $listener);
        $event->emit('demo');
        $this->assertSame(0, $called);
    }

    public function testOnTickDoesNotRaiseWarning(): void
    {
        $event = new Event();
        $event->onTick(function () {}, 2);
        $this->assertInstanceOf(Event::class, $event);
    }

    public function testScheduleListener(): void
    {
        $event = new Event();
        $called = 0;
        $event->onSchedule('* * * * * *', function () use (&$called) { $called++; });
        $event->emitSchedule();
        $this->assertSame(1, $called);
    }
}
