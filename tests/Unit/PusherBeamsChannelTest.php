<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Notifications\Channels\PusherBeamsChannel;
use App\Notifications\Messages\PushMessage;
use App\Notifications\PostLiked;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Illuminate\Notifications\Notification;
use Psr\Http\Message\RequestInterface;
use Psr\Log\NullLogger;
use Tests\Support\BuildsDomain;
use Tests\TestCase;

final class PusherBeamsChannelTest extends TestCase
{
    use BuildsDomain;

    /** @var list<array{request: RequestInterface}> */
    private array $requests = [];

    public function test_it_publishes_the_push_message_to_pusher_beams(): void
    {
        config(['services.pusher_beams.instance_id' => 'instance-test', 'services.pusher_beams.secret_key' => 'secret-test']);
        $author = $this->createUser();
        $notification = $this->likeNotification($author);

        $this->channel(new Response(200, [], '{"publishId":"pub-1"}'))->send($author, $notification);

        $this->assertCount(1, $this->requests);
        $request = $this->requests[0]['request'];
        $this->assertSame('POST', $request->getMethod());
        $this->assertStringContainsString('instance-test', (string) $request->getUri());
        $this->assertSame('Bearer secret-test', $request->getHeaderLine('Authorization'));

        /** @var array{interests: list<string>, fcm: array{notification: array{title: string}}} $body */
        $body = json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame(['user-' . $author->id], $body['interests']);
        $this->assertSame('Nouveau like', $body['fcm']['notification']['title']);
    }

    public function test_it_does_nothing_when_pusher_beams_is_not_configured(): void
    {
        config(['services.pusher_beams.instance_id' => null, 'services.pusher_beams.secret_key' => null]);
        $author = $this->createUser();

        $this->channel(new Response(200))->send($author, $this->likeNotification($author));

        $this->assertCount(0, $this->requests);
    }

    public function test_it_ignores_notifications_without_push_message(): void
    {
        config(['services.pusher_beams.instance_id' => 'instance-test', 'services.pusher_beams.secret_key' => 'secret-test']);

        $this->channel(new Response(200))->send($this->createUser(), new class extends Notification {});

        $this->assertCount(0, $this->requests);
    }

    public function test_push_message_payload_targets_web_android_and_ios(): void
    {
        $payload = (new PushMessage('user-1', 'Titre', 'Corps'))->payload();

        $this->assertSame(['title' => 'Titre', 'body' => 'Corps'], $payload['web']['notification']);
        $this->assertSame(['title' => 'Titre', 'body' => 'Corps'], $payload['fcm']['notification']);
        $this->assertSame(['title' => 'Titre', 'body' => 'Corps'], $payload['apns']['aps']['alert']);
    }

    private function channel(Response $response): PusherBeamsChannel
    {
        $stack = HandlerStack::create(new MockHandler([$response]));
        $stack->push(Middleware::history($this->requests));

        return new PusherBeamsChannel(config(), new NullLogger(), new Client(['handler' => $stack]));
    }

    private function likeNotification(\App\Models\User $author): PostLiked
    {
        $fan = $this->createUser();
        $post = $this->createAction($author);

        return new PostLiked($fan, $post, $this->like($fan, $post));
    }
}
