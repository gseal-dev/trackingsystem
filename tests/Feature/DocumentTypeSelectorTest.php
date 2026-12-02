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

    private User $admin;
    private User $staff;
    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = $this->makeUser('Admin', 'admin-user');
        $this->staff = $this->makeUser('Staff', 'staff-user');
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
            'ownerID' => $this->staff->userID,
            'currentDepartmentID' => $this->department->depID,
            'type' => $type,
        ]);
    }

    public function test_both_document_pages_show_a_selector_linking_to_their_type_filtered_lists(): void
    {
        $staffPage = $this->actingAs($this->staff)->get(route('staff.documents.types'))
            ->assertOk()
            ->assertSee('Incoming')
            ->assertSee('Outgoing')
            ->assertSee(route('staff.documents', ['type' => 'incoming']), false)
            ->assertSee(route('staff.documents', ['type' => 'outgoing']), false);

        $this->assertStringContainsString('col-12 col-md-6', $staffPage->getContent());

        $this->actingAs($this->admin)->get(route('admin.documents.types'))
            ->assertOk()
            ->assertSee(route('admin.documents', ['type' => 'incoming']), false)
            ->assertSee(route('admin.documents', ['type' => 'outgoing']), false);
    }

    public function test_filtered_lists_keep_the_back_option_and_show_only_the_selected_type(): void
    {
        $this->makeDocument('IN-2026-001', 'incoming');
        $this->makeDocument('OUT-2026-001', 'outgoing');

        $this->actingAs($this->staff)->get(route('staff.documents', ['type' => 'incoming']))
            ->assertOk()
            ->assertSee('IN-2026-001')
            ->assertDontSee('OUT-2026-001')
            ->assertSee(route('staff.documents.types'), false);

        $this->actingAs($this->admin)->get(route('admin.documents', ['type' => 'outgoing']))
            ->assertOk()
            ->assertSee('OUT-2026-001')
            ->assertDontSee('IN-2026-001')
            ->assertSee(route('admin.documents.types'), false);
    }
}
