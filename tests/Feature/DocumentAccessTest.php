<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentAccessTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Document $document;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->document = Document::factory()->create();
    }

    /**
     * Test: Usuario no logueado no puede ver catálogo
     */
    public function test_unauthenticated_user_cannot_access_documents()
    {
        $response = $this->get('/documents');

        $response->assertRedirect('/login');
    }

    /**
     * Test: Usuario logueado puede ver catálogo
     */
    public function test_authenticated_user_can_view_catalog()
    {
        $response = $this->actingAs($this->user)->get('/documents');

        $response->assertStatus(200);
    }

    /**
     * Test: Usuario sin compra no puede ver documento
     */
    public function test_user_without_purchase_cannot_view_document()
    {
        $response = $this->actingAs($this->user)
            ->get('/documents/' . $this->document->id);

        $response->assertStatus(403);
    }

    /**
     * Test: Usuario con compra aprobada puede ver documento
     */
    public function test_user_with_approved_purchase_can_view_document()
    {
        // Crear compra aprobada
        $purchase = \App\Models\Purchase::create([
            'user_id' => $this->user->id,
            'document_id' => $this->document->id,
            'price' => $this->document->price,
            'status' => 'approved',
        ]);

        // Crear acceso
        \App\Models\DocumentAccess::create([
            'user_id' => $this->user->id,
            'document_id' => $this->document->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)
            ->get('/documents/' . $this->document->id);

        $response->assertStatus(200);
    }

    /**
     * Test: Usuario desactivado no puede acceder
     */
    public function test_deactivated_user_is_logged_out()
    {
        $this->actingAs($this->user);

        $this->user->deactivate();

        $response = $this->get('/dashboard');

        $response->assertRedirect('/');
    }
}
