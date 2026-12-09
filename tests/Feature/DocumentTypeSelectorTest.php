<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Document;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DocumentTypeSelectorTest extends TestCase
{
    use RefreshDatabase;

    private User $incomingStaff;
    private User $outgoingStaff;
    private User $admin;
    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->incomingStaff = $this->makeUser('Staff Incoming', 'incoming-user');
        $this->outgoingStaff = $this->makeUser('Staff Outgoing', 'outgoing-user');
        $this->admin = $this->makeUser('Admin', 'admin-user');
        $this->department = Department::firstOrCreate(
            ['depName' => 'Engineering Division'],
            ['description' => 'Engineering Division']
        );
    }

    private function makeUser(string $roleName, string $username): User
    {
        return User::create([
            'username' => $username,
            'email' => $username . '@example.com',
            'password' => 'password',
            'firstName' => ucfirst($username),
            'lastName' => 'Tester',
            'roleID' => Role::where('roleName', $roleName)->value('roleID'),
        ]);
    }

    private function makeDocument(string $number, string $type): void
    {
        Document::create([
            'documentId' => (string) Str::uuid(),
            'documentNo' => $number,
            'title' => $number,
            'ownerID' => $this->admin->userID,
            'currentDepartmentID' => $this->department->depID,
            'type' => $type,
        ]);
    }

    public function test_incoming_staff_sees_only_incoming_documents(): void
    {
        $this->makeDocument('IN-2026-001', 'incoming');
        $this->makeDocument('OUT-2026-001', 'outgoing');

        $this->actingAs($this->incomingStaff)->get(route('staff.documents'))
            ->assertOk()
            ->assertSee('IN-2026-001')
            ->assertDontSee('OUT-2026-001')
            ->assertSee('Incoming');
    }

    public function test_outgoing_staff_sees_only_outgoing_documents(): void
    {
        $this->makeDocument('IN-2026-001', 'incoming');
        $this->makeDocument('OUT-2026-001', 'outgoing');

        $this->actingAs($this->outgoingStaff)->get(route('staff.documents'))
            ->assertOk()
            ->assertSee('OUT-2026-001')
            ->assertDontSee('IN-2026-001')
            ->assertSee('Outgoing');
    }

    public function test_staff_documents_types_redirects_to_the_role_scoped_list(): void
    {
        $this->actingAs($this->incomingStaff)->get(route('staff.documents.types'))
            ->assertRedirect(route('staff.documents', ['type' => 'incoming']));

        $this->actingAs($this->outgoingStaff)->get(route('staff.documents.types'))
            ->assertRedirect(route('staff.documents', ['type' => 'outgoing']));
    }

    public function test_admin_can_still_view_both_document_types(): void
    {
        $this->makeDocument('IN-2026-001', 'incoming');
        $this->makeDocument('OUT-2026-001', 'outgoing');

        $this->actingAs($this->admin)->get(route('admin.documents.types'))
            ->assertOk()
            ->assertSee(route('admin.documents', ['type' => 'incoming']), false)
            ->assertSee(route('admin.documents', ['type' => 'outgoing']), false);
    }
}
