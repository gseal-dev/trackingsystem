<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Document;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class DocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->staff = User::create([
            'username' => 'uploader',
            'email' => 'uploader@example.com',
            'password' => 'password',
            'firstName' => 'Test',
            'lastName' => 'Uploader',
            'roleID' => Role::where('roleName', 'Staff')->value('roleID'),
        ]);
    }

    public function test_upload_stores_a_private_file_and_redirects_to_the_selected_type(): void
    {
        Storage::fake('local');
        $file = UploadedFile::fake()->create('Incoming notice.pdf', 50, 'application/pdf');

        $response = $this->actingAs($this->staff)->post(route('staff.document.store'), [
            'documentNo' => 'IN-2026-001',
            'fromOffice' => 'Engineering Division',
            'documentDate' => '2026-12-02',
            'title' => 'Incoming notice',
            'type' => 'incoming',
            'file' => $file,
        ]);

        $response->assertRedirect(route('staff.documents', ['type' => 'incoming']))
            ->assertSessionHas('success', 'Document added successfully!');

        $document = Document::firstOrFail();
        $this->assertSame('incoming', $document->type);
        $this->assertSame('Incoming notice.pdf', $document->file_name);
        $this->assertStringStartsWith('documents/incoming/', $document->file_path);
        Storage::disk('local')->assertExists($document->file_path);

        $this->get(route('staff.documents', ['type' => 'incoming']))
            ->assertOk()
            ->assertSee('1 Documents Found')
            ->assertSee('Incoming notice.pdf')
            ->assertSee(route('document.view', $document->documentId), false);

        $this->get(route('document.view', $document->documentId))->assertOk();
        $this->get(route('document.download', $document->documentId))->assertOk();
    }

    public function test_upload_rejects_non_pdf_files(): void
    {
        Storage::fake('local');

        $this->actingAs($this->staff)
            ->from(route('staff.document.create', ['type' => 'incoming']))
            ->post(route('staff.document.store'), [
                'documentNo' => 'IN-2026-003',
                'fromOffice' => 'Engineering Division',
                'documentDate' => '2026-12-02',
                'title' => 'Not a PDF',
                'type' => 'incoming',
                'file' => UploadedFile::fake()->create('notice.png', 50, 'image/png'),
            ])
            ->assertRedirect(route('staff.document.create', ['type' => 'incoming']))
            ->assertSessionHasErrors(['file']);

        $this->assertDatabaseMissing('documents', ['documentNo' => 'IN-2026-003']);
    }

    public function test_type_query_prefills_the_upload_form_and_type_filter_excludes_other_documents(): void
    {
        $department = Department::firstOrCreate(
            ['depName' => 'Engineering Division'],
            ['description' => 'Engineering Division']
        );

        Document::create([
            'documentId' => (string) Str::uuid(),
            'documentNo' => 'IN-2026-002',
            'title' => 'Incoming subject',
            'ownerID' => $this->staff->userID,
            'currentDepartmentID' => $department->depID,
            'type' => 'incoming',
        ]);
        Document::create([
            'documentId' => (string) Str::uuid(),
            'documentNo' => 'OUT-2026-001',
            'title' => 'Outgoing subject',
            'ownerID' => $this->staff->userID,
            'currentDepartmentID' => $department->depID,
            'type' => 'outgoing',
        ]);

        $this->actingAs($this->staff)->get(route('staff.document.create', ['type' => 'outgoing']))
            ->assertOk()
            ->assertSee('name="type" value="outgoing"', false)
            ->assertSee('<div class="document-type-value">Outgoing</div>', false);

        $this->get(route('staff.documents', ['type' => 'incoming']))
            ->assertOk()
            ->assertSee('1 Documents Found')
            ->assertSee('IN-2026-002')
            ->assertDontSee('OUT-2026-001');
    }
}
