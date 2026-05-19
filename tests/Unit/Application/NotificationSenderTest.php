<?php

namespace Tests\Unit\Application;

use Application\Services\NotificationSender;
use Domain\Contracts\EmailGatewayInterface;
use Domain\Contracts\SmsGatewayInterface;
use Domain\Models\Notification;
use Domain\Repositories\NotificationRepositoryInterface;
use Domain\ValueObjects\NotificationPriority;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Facades\Cache;
use Mockery;
use Psr\Log\LoggerInterface;
use Tests\TestCase;

class NotificationSenderTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_send_batch_sorts_by_priority_descending(): void
    {
        Cache::flush();

        $repo = Mockery::mock(NotificationRepositoryInterface::class);
        $log = Mockery::mock(LoggerInterface::class);
        $smsGateway = Mockery::mock(SmsGatewayInterface::class);
        $emailGateway = Mockery::mock(EmailGatewayInterface::class);
        $events = Mockery::mock(Dispatcher::class);

        $repo->shouldReceive('save')->times(3);
        $events->shouldReceive('dispatch')->times(3);
        $log->shouldReceive('info')->zeroOrMoreTimes();
        $log->shouldReceive('warning')->zeroOrMoreTimes();
        $emailGateway->shouldReceive('send')->never();

        $callOrder = [];
        $smsGateway->shouldReceive('send')->times(3)->andReturnUsing(function (string $to, string $message) use (&$callOrder): bool {
            $callOrder[] = $to;

            return true;
        });

        $service = new NotificationSender($repo, $log, $smsGateway, $emailGateway, $events);

        $low = new Notification('low-user', 'sms', 'low', NotificationPriority::LOW);
        $urgent = new Notification('urgent-user', 'sms', 'urgent', NotificationPriority::URGENT);
        $high = new Notification('high-user', 'sms', 'high', NotificationPriority::HIGH);

        $service->sendBatch([$low, $urgent, $high]);

        $this->assertSame(['urgent-user', 'high-user', 'low-user'], $callOrder);
    }

    public function test_it_uses_email_gateway_for_email_channel(): void
    {
        Cache::flush();

        $repo = Mockery::mock(NotificationRepositoryInterface::class);
        $log = Mockery::mock(LoggerInterface::class);
        $smsGateway = Mockery::mock(SmsGatewayInterface::class);
        $emailGateway = Mockery::mock(EmailGatewayInterface::class);
        $events = Mockery::mock(Dispatcher::class);

        $repo->shouldReceive('save')->once();
        $events->shouldReceive('dispatch')->once();
        $log->shouldReceive('info')->zeroOrMoreTimes();
        $log->shouldReceive('warning')->zeroOrMoreTimes();

        $smsGateway->shouldReceive('send')->never();
        $emailGateway->shouldReceive('send')->once()->with('user@example.com', 'email-body')->andReturn(true);

        $service = new NotificationSender($repo, $log, $smsGateway, $emailGateway, $events);

        $notification = new Notification(
            recipientId: 'user@example.com',
            channel: 'email',
            message: 'email-body',
            priority: NotificationPriority::NORMAL
        );

        $service->sendOne($notification);

        $this->assertSame('sent', $notification->getStatus()->value);
    }
}
