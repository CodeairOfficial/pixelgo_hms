<?php

namespace Tests\Unit\Controllers;

use App\Models\SupportTicket;
use App\Models\User;
use App\Traits\SupportTicketManager;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Phase 7 fixes: the guest ticket list (SupportTicketManager::
 * supportTicket) and the guest v1 controller's show/reply/close/
 * download all read the user captured in the controller constructor,
 * which is null for Sanctum calls, so an authenticated guest got a 404
 * (list) or HTTP 200 {"remark":"unauthorized"} (the rest). Each method
 * now falls back to auth()->user() at call time, like the Phase 7
 * ticket-create fix.
 *
 * Runs against the local MySQL database with two fixture guests and
 * one fixture ticket each (emails phase7fixes-guest*@example.test);
 * tearDown deletes every fixture row it created. This VM has no
 * pdo_sqlite driver, so the repo's sqlite :memory: pattern cannot
 * run here, and the app DB user cannot CREATE DATABASE, so there is
 * no scratch database either.
 */
class Phase7FixesTicketFallbackTest extends TestCase
{
    protected int $user1Id;
    protected int $user2Id;
    protected int $ticket1Id;
    protected int $ticket2Id;

    protected function setUp(): void
    {
        parent::setUp();

        config(['cache.default' => 'array']);
        Cache::put('GeneralSetting', (object) ['paginate_number' => 15]);

        $this->user1Id = DB::table('users')->insertGetId([
            'firstname' => 'Phase7Fixes', 'lastname' => 'Guest1',
            'username' => 'p7f-guest1', 'email' => 'phase7fixes-guest1@example.test',
            'password' => Hash::make('password'), 'status' => 1, 'ev' => 1, 'sv' => 1,
        ]);
        $this->user2Id = DB::table('users')->insertGetId([
            'firstname' => 'Phase7Fixes', 'lastname' => 'Guest2',
            'username' => 'p7f-guest2', 'email' => 'phase7fixes-guest2@example.test',
            'password' => Hash::make('password'), 'status' => 1, 'ev' => 1, 'sv' => 1,
        ]);
        $this->ticket1Id = DB::table('support_tickets')->insertGetId([
            'user_id' => $this->user1Id, 'ticket' => '991001',
            'name' => 'Phase7Fixes Guest1', 'email' => 'phase7fixes-guest1@example.test',
            'subject' => 'Phase7Fixes fixture ticket 1', 'status' => 0, 'priority' => 2,
        ]);
        $this->ticket2Id = DB::table('support_tickets')->insertGetId([
            'user_id' => $this->user2Id, 'ticket' => '991002',
            'name' => 'Phase7Fixes Guest2', 'email' => 'phase7fixes-guest2@example.test',
            'subject' => 'Phase7Fixes fixture ticket 2', 'status' => 0, 'priority' => 2,
        ]);
    }

    protected function tearDown(): void
    {
        DB::table('support_attachments')->whereIn(
            'support_message_id',
            DB::table('support_messages')->whereIn('support_ticket_id', [$this->ticket1Id, $this->ticket2Id])->pluck('id')
        )->delete();
        DB::table('support_messages')->whereIn('support_ticket_id', [$this->ticket1Id, $this->ticket2Id])->delete();
        DB::table('support_tickets')->whereIn('id', [$this->ticket1Id, $this->ticket2Id])->delete();
        DB::table('users')->whereIn('id', [$this->user1Id, $this->user2Id])->delete();
        parent::tearDown();
    }

    private function ticketListDouble(): object
    {
        return new class {
            use SupportTicketManager;

            public function __construct()
            {
                $this->userType = 'user';
                $this->column = 'user_id';
                $this->apiRequest = true;
            }
        };
    }

    public function test_trait_list_returns_json_unauthorized_when_no_user(): void
    {
        $response = $this->ticketListDouble()->supportTicket();

        $this->assertSame('unauthorized', $response->getData(true)['remark']);
    }

    public function test_trait_list_returns_only_the_authenticated_guests_tickets(): void
    {
        $this->actingAs(User::find($this->user1Id), 'sanctum');

        $data = $this->ticketListDouble()->supportTicket()->getData(true);

        $this->assertSame('tickets', $data['remark']);
        $ids = collect($data['data']['tickets']['data'])->pluck('id')->all();
        $this->assertSame([$this->ticket1Id], $ids);
    }

    public function test_guest_list_returns_only_own_tickets(): void
    {
        $response = $this->actingAs(User::find($this->user1Id), 'sanctum')->getJson('/api/v1/user/tickets');

        $response->assertOk()->assertJsonPath('remark', 'tickets');
        $ids = collect($response->json('data.tickets.data'))->pluck('id')->all();
        $this->assertSame([$this->ticket1Id], $ids);
    }

    public function test_guest_show_own_ticket_but_not_another_guests(): void
    {
        $this->actingAs(User::find($this->user1Id), 'sanctum')->getJson("/api/v1/user/tickets/{$this->ticket1Id}")
            ->assertOk()->assertJsonPath('remark', 'ticket');
        $this->actingAs(User::find($this->user1Id), 'sanctum')->getJson("/api/v1/user/tickets/{$this->ticket2Id}")
            ->assertOk()->assertJsonPath('remark', 'not_found');
    }

    public function test_guest_reply_own_ticket_but_not_another_guests(): void
    {
        $this->actingAs(User::find($this->user1Id), 'sanctum')
            ->postJson("/api/v1/user/tickets/{$this->ticket1Id}/reply", ['message' => 'Hello from guest 1'])
            ->assertOk()->assertJsonPath('remark', 'reply_sent');
        $this->assertDatabaseHas('support_messages', [
            'support_ticket_id' => $this->ticket1Id, 'message' => 'Hello from guest 1',
        ]);

        $this->actingAs(User::find($this->user1Id), 'sanctum')
            ->postJson("/api/v1/user/tickets/{$this->ticket2Id}/reply", ['message' => 'Must not land'])
            ->assertOk()->assertJsonPath('remark', 'not_found');
        $this->assertDatabaseMissing('support_messages', ['message' => 'Must not land']);
    }

    public function test_guest_close_own_ticket_but_not_another_guests(): void
    {
        $this->actingAs(User::find($this->user1Id), 'sanctum')
            ->postJson("/api/v1/user/tickets/{$this->ticket1Id}/close")
            ->assertOk()->assertJsonPath('remark', 'ticket_closed');
        $this->assertSame(3, SupportTicket::find($this->ticket1Id)->status);

        $this->actingAs(User::find($this->user1Id), 'sanctum')
            ->postJson("/api/v1/user/tickets/{$this->ticket2Id}/close")
            ->assertOk()->assertJsonPath('remark', 'not_found');
        $this->assertSame(0, SupportTicket::find($this->ticket2Id)->status);
    }

    public function test_guest_reply_with_attachment_stores_file_and_downloads(): void
    {
        $file = UploadedFile::fake()->create('proof.pdf', 10, 'application/pdf');
        $this->actingAs(User::find($this->user1Id), 'sanctum')
            ->post("/api/v1/user/tickets/{$this->ticket1Id}/reply", [
                'message' => 'Reply with file', 'attachments' => [$file],
            ])
            ->assertOk()->assertJsonPath('remark', 'reply_sent');

        $messageId = DB::table('support_messages')
            ->where('support_ticket_id', $this->ticket1Id)
            ->where('message', 'Reply with file')->value('id');
        $this->assertNotNull($messageId);
        $attachment = DB::table('support_attachments')->where('support_message_id', $messageId)->first();
        $this->assertNotNull($attachment);
        $path = getFilePath('ticket') . '/' . $attachment->attachment;
        $this->assertFileExists($path);

        $this->actingAs(User::find($this->user1Id), 'sanctum')
            ->get("/api/v1/user/tickets/{$this->ticket1Id}/download/{$attachment->id}")
            ->assertOk()->assertDownload($attachment->attachment);

        unlink($path);
        if (is_dir(getFilePath('ticket')) && count(scandir(getFilePath('ticket'))) === 2) {
            rmdir(getFilePath('ticket'));
        }
    }

    public function test_guest_download_scopes_to_own_ticket(): void
    {
        // Other guest's ticket: rejected before any attachment lookup.
        $this->actingAs(User::find($this->user1Id), 'sanctum')
            ->getJson("/api/v1/user/tickets/{$this->ticket2Id}/download/1")
            ->assertOk()->assertJsonPath('message.error.0', 'Ticket not found');

        // Own ticket, attachment row exists but the file does not: the
        // ownership check passed, the file check is what fails.
        $messageId = DB::table('support_messages')->insertGetId([
            'support_ticket_id' => $this->ticket1Id, 'message' => 'with attachment',
        ]);
        $attachmentId = DB::table('support_attachments')->insertGetId([
            'support_message_id' => $messageId, 'attachment' => 'phase7fixes-missing.txt',
        ]);
        $this->actingAs(User::find($this->user1Id), 'sanctum')
            ->getJson("/api/v1/user/tickets/{$this->ticket1Id}/download/{$attachmentId}")
            ->assertOk()->assertJsonPath('message.error.0', 'File not found');

        // Own ticket with a real file on disk: the download succeeds.
        // Add a second message first: the attachment lookup subquery
        // returns one id per message, and '=' on a multi-row subquery
        // 500d (1242) on any replied-to ticket.
        DB::table('support_messages')->insert([
            'support_ticket_id' => $this->ticket1Id, 'message' => 'second message',
        ]);
        $path = getFilePath('ticket');
        $createdDirs = [];
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
            $createdDirs[] = $path;
        }
        file_put_contents($path . '/phase7fixes-proof.txt', 'phase7fixes-download-proof');
        $realId = DB::table('support_attachments')->insertGetId([
            'support_message_id' => $messageId, 'attachment' => 'phase7fixes-proof.txt',
        ]);
        $response = $this->actingAs(User::find($this->user1Id), 'sanctum')
            ->get("/api/v1/user/tickets/{$this->ticket1Id}/download/{$realId}");
        $response->assertOk()->assertDownload('phase7fixes-proof.txt');
        // BinaryFileResponse streams the file; read it back through the response.
        $this->assertSame(
            'phase7fixes-download-proof',
            file_get_contents($response->getFile()->getPathname())
        );
        unlink($path . '/phase7fixes-proof.txt');
        foreach (array_reverse($createdDirs) as $dir) {
            if (is_dir($dir) && count(scandir($dir)) === 2) {
                rmdir($dir);
            }
        }
    }
}
