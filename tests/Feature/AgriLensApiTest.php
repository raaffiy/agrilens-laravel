<?php

namespace Tests\Feature;

use App\Models\Discussion;
use App\Models\Module;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AgriLensApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_login_access_profile_and_logout_with_token(): void
    {
        // Register
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'Petani Muda',
            'email' => 'petani@agrilens.test',
            'password' => 'password123',
        ]);

        $registerResponse->assertCreated()
            ->assertJsonStructure(['success', 'message', 'token', 'token_type', 'user' => ['id', 'name', 'email']]);

        // Login
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'petani@agrilens.test',
            'password' => 'password123',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['token', 'user']);

        $token = $loginResponse->json('token');

        // Protected /api/me without token should fail 401
        $this->getJson('/api/me')->assertUnauthorized();

        // Protected /api/me with Bearer token
        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'petani@agrilens.test');

        // Update Profile
        $this->withToken($token)
            ->postJson('/api/update-profile', ['name' => 'Petani Hebat'])
            ->assertOk()
            ->assertJsonPath('user.name', 'Petani Hebat');

        // Update Password
        $this->withToken($token)
            ->postJson('/api/update-password', [
                'old_password' => 'password123',
                'new_password' => 'newpassword123',
            ])
            ->assertOk();

        // Logout revokes token
        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk();
    }

    public function test_modules_crud_relations_validation_and_file_upload(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['password' => bcrypt('password123')]);
        $token = $user->createToken('test-token')->plainTextToken;

        // Unauthenticated create must fail
        $this->postJson('/api/modules', ['title' => 'Tomat', 'category' => 'Panduan Menanam'])
            ->assertUnauthorized();

        // Validation failure (missing title and invalid category)
        $this->withToken($token)
            ->postJson('/api/modules', ['title' => '', 'category' => 'InvalidCategory'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'category']);

        // Create with image and PDF document upload
        $image = UploadedFile::fake()->image('tomat.png', 600, 400);
        $document = UploadedFile::fake()->create('panduan-tomat.pdf', 120, 'application/pdf');

        $createResponse = $this->withToken($token)->post('/api/modules', [
            'title' => 'Tomat Organik',
            'category' => 'Panduan Menanam',
            'image' => $image,
            'document' => $document,
            'short_desc' => 'Panduan menanam tomat organik di polybag.',
            'long_desc' => 'Langkah lengkap menanam tomat organik dari semai hingga panen.',
        ], ['Accept' => 'application/json']);

        $createResponse->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user_id', $user->id);

        $moduleId = $createResponse->json('data.id');
        $imagePath = str_replace('/storage/', '', $createResponse->json('data.image'));
        $docPath = str_replace('/storage/', '', $createResponse->json('data.document'));
        Storage::disk('public')->assertExists($imagePath);
        Storage::disk('public')->assertExists($docPath);

        // Read list & single
        $this->getJson('/api/modules')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/modules/{$moduleId}")
            ->assertOk()
            ->assertJsonPath('data.user.id', $user->id);

        // Update with replacement image
        $newImage = UploadedFile::fake()->image('tomat-v2.jpg', 800, 600);
        $updateResponse = $this->withToken($token)->post("/api/modules/{$moduleId}", [
            '_method' => 'PUT',
            'title' => 'Tomat Organik Revisi',
            'category' => 'Panduan Menanam',
            'image' => $newImage,
        ], ['Accept' => 'application/json']);

        $updateResponse->assertOk()
            ->assertJsonPath('data.title', 'Tomat Organik Revisi');

        Storage::disk('public')->assertMissing($imagePath);

        // Delete removes model and files
        $this->withToken($token)
            ->deleteJson("/api/modules/{$moduleId}")
            ->assertOk();

        $this->assertDatabaseMissing('modules', ['id' => $moduleId]);
    }

    public function test_news_crud_validation_and_file_upload(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['password' => bcrypt('password123')]);
        $token = $user->createToken('test-token')->plainTextToken;

        // Validation error on invalid date and empty required fields
        $this->withToken($token)
            ->postJson('/api/news', ['title' => 'A', 'post_date' => 'not-a-date'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'category', 'post_date', 'long_desc']);

        // Create news with image upload
        $image = UploadedFile::fake()->image('berita-panen.jpg', 800, 500);
        $createResponse = $this->withToken($token)->post('/api/news', [
            'title' => 'Panen Raya Padi Organik 2026',
            'category' => 'Teknologi',
            'post_date' => '2026-12-04',
            'long_desc' => 'Petani berhasil meningkatkan hasil panen padi organik hingga 25 persen.',
            'image' => $image,
        ], ['Accept' => 'application/json']);

        $createResponse->assertCreated()
            ->assertJsonPath('data.user_id', $user->id);

        $newsId = $createResponse->json('data.id');
        $imagePath = str_replace('/storage/', '', $createResponse->json('data.image'));
        Storage::disk('public')->assertExists($imagePath);

        // Read
        $this->getJson('/api/news')->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/news/{$newsId}")->assertOk()->assertJsonPath('data.title', 'Panen Raya Padi Organik 2026');

        // Update
        $this->withToken($token)
            ->putJson("/api/news/{$newsId}", [
                'title' => 'Panen Raya Padi Organik Update',
                'category' => 'Harga Pasar',
            ])
            ->assertOk()
            ->assertJsonPath('data.category', 'Harga Pasar');

        // Delete
        $this->withToken($token)->deleteJson("/api/news/{$newsId}")->assertOk();
        $this->assertDatabaseMissing('news', ['id' => $newsId]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_discussions_crud_and_ai_endpoints(): void
    {
        $user = User::factory()->create();
        $module = Module::query()->create([
            'user_id' => $user->id,
            'title' => 'Jagung',
            'category' => 'Panduan Menanam',
        ]);
        $token = $user->createToken('test-token')->plainTextToken;

        // Public validation error
        $this->postJson('/api/discussions', ['content' => 'ab'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['content']);

        // Public create linked to module
        $createRes = $this->postJson('/api/discussions', [
            'content' => 'Berapa jarak tanam jagung yang ideal?',
            'module_id' => $module->id,
        ]);
        $createRes->assertCreated()->assertJsonPath('data.module.id', $module->id);
        $discId = $createRes->json('data.id');

        // Admin reply (requires token)
        $this->putJson("/api/discussions/{$discId}", ['answer' => '75 x 25 cm.'])->assertUnauthorized();

        $this->withToken($token)
            ->putJson("/api/discussions/{$discId}", ['answer' => 'Jarak tanam ideal adalah 75 x 25 cm.'])
            ->assertOk()
            ->assertJsonPath('data.answer', 'Jarak tanam ideal adalah 75 x 25 cm.');

        // Delete discussion
        $this->withToken($token)->deleteJson("/api/discussions/{$discId}")->assertOk();
        $this->assertSame(0, Discussion::query()->count());

        // AI analyze-image validation & mocked response
        $this->postJson('/api/analyze-image', [])->assertUnprocessable();

        Http::fake([
            'https://api.groq.com/*' => Http::response([
                'choices' => [['message' => ['content' => 'Tanaman cabai tampak sehat.']]],
            ], 200),
        ]);

        $this->post('/api/analyze-image', [
            'image' => UploadedFile::fake()->image('leaf.jpg'),
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('text', 'Tanaman cabai tampak sehat.');

        // Quiz endpoint
        $this->getJson('/api/generate-quiz')
            ->assertOk()
            ->assertJsonPath('success', true);
    }
}

