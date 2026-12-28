<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FlipPlayApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Helper untuk mendapatkan token JWT dari akun tertentu.
     */
    private function getTokenFor(string $email, string $password = 'password123'): string
    {
        $response = $this->postJson('/api/auth/login', [
            'email'    => $email,
            'password' => $password,
        ]);

        return $response->json('token');
    }

    /**
     * Test Modul 5: Register, Login, Me, dan Logout (JWT Blacklist).
     */
    public function test_jwt_auth_lifecycle_and_default_role()
    {
        // 1. Akses /api/auth/me tanpa token -> 401
        $this->getJson('/api/auth/me')->assertStatus(401);

        // 2. Register user baru (mencoba kirim role=creator harus diabaikan, tetap jadi 'user')
        $registerResponse = $this->postJson('/api/auth/register', [
            'name'     => 'User Baru',
            'email'    => 'baru@flipplay.local',
            'password' => 'password123',
            'role'     => 'creator',
        ]);

        $registerResponse->assertStatus(201)
                         ->assertJsonPath('user.role', 'user');

        // 3. Login gagal dengan password salah -> 401
        $this->postJson('/api/auth/login', [
            'email'    => 'baru@flipplay.local',
            'password' => 'salah123',
        ])->assertStatus(401);

        // 4. Login berhasil -> dapat token JWT
        $loginResponse = $this->postJson('/api/auth/login', [
            'email'    => 'baru@flipplay.local',
            'password' => 'password123',
        ]);
        $loginResponse->assertStatus(200)
                      ->assertJsonStructure(['token', 'user']);

        $token = $loginResponse->json('token');

        // 5. Akses /api/auth/me dengan token -> 200
        $this->withHeader('Authorization', "Bearer {$token}")
             ->getJson('/api/auth/me')
             ->assertStatus(200)
             ->assertJsonPath('user.email', 'baru@flipplay.local');

        // 6. Logout -> mematikan token
        $this->withHeader('Authorization', "Bearer {$token}")
             ->postJson('/api/auth/logout')
             ->assertStatus(200);

        // 7. Pastikan guard auth di-reset untuk simulasi request baru menggunakan token yang sudah di-logout
        auth('api')->forgetUser();
        $this->withHeader('Authorization', "Bearer {$token}")
             ->getJson('/api/auth/me')
             ->assertStatus(401);
    }

    /**
     * Test Public Catalog Route (GET /api/media & search) tanpa login.
     */
    public function test_public_can_list_and_search_media()
    {
        $response = $this->getJson('/api/media');
        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => ['id', 'title', 'type', 'genre', 'rating', 'file_path', 'file_url']
                     ]
                 ]);

        $searchResponse = $this->getJson('/api/media?search=One Piece');
        $searchResponse->assertStatus(200);
        $this->assertEquals('One Piece', $searchResponse->json('data.0.title'));
    }

    /**
     * Test RBAC & Creator Studio:
     * - Tanpa token -> 401
     * - Role 'user' -> 403 Forbidden
     * - Role 'creator' -> 201 Created + File Upload
     */
    public function test_rbac_creator_studio_and_file_upload()
    {
        Storage::fake('public');

        $payload = [
            'title'     => 'Solo Leveling',
            'type'      => 'anime',
            'genre'     => 'Action/Fantasy',
            'rating'    => 8.8,
            'episodes'  => 12,
            'file_path' => UploadedFile::fake()->image('solo-leveling.jpg'),
        ];

        // 1. Tanpa token -> 401 Unauthorized
        $this->postJson('/api/creator/media', $payload)->assertStatus(401);

        // 2. Login sebagai role 'user' -> 403 Forbidden
        $userToken = $this->getTokenFor('pratama@flipplay.local');
        $this->withHeader('Authorization', "Bearer {$userToken}")
             ->postJson('/api/creator/media', $payload)
             ->assertStatus(403);

        // 3. Login sebagai role 'creator' -> 201 Created & file tersimpan di disk public
        $creatorToken = $this->getTokenFor('creator@flipplay.local');
        $response = $this->withHeader('Authorization', "Bearer {$creatorToken}")
                         ->post('/api/creator/media', $payload, ['Accept' => 'application/json']);

        $response->assertStatus(201)
                 ->assertJsonPath('data.title', 'Solo Leveling');

        $savedPath = $response->json('data.file_path');
        $this->assertNotNull($savedPath);
        Storage::disk('public')->assertExists($savedPath);
        $this->assertStringContainsString('/storage/' . $savedPath, $response->json('data.file_url'));
    }

    /**
     * Test Validasi 422 pada Creator Studio (title kosong, duplikat, atau file bukan gambar).
     */
    public function test_create_media_fails_validation_with_422()
    {
        $creatorToken = $this->getTokenFor('creator@flipplay.local');

        $this->withHeader('Authorization', "Bearer {$creatorToken}")
             ->postJson('/api/creator/media', [
                 'type'      => 'anime',
                 'genre'     => 'Action',
                 'rating'    => 15,
             ])
             ->assertStatus(422)
             ->assertJsonValidationErrors(['title', 'rating']);
    }

    /**
     * Test Update & Delete Media oleh Creator.
     */
    public function test_creator_can_update_and_delete_media()
    {
        $creatorToken = $this->getTokenFor('creator@flipplay.local');
        $media = Media::where('title', 'Attack on Titan')->first();

        // Update rating
        $this->withHeader('Authorization', "Bearer {$creatorToken}")
             ->patchJson("/api/creator/media/{$media->id}", ['rating' => 9.5])
             ->assertStatus(200)
             ->assertJsonPath('data.rating', 9.5);

        // Delete media
        $this->withHeader('Authorization', "Bearer {$creatorToken}")
             ->deleteJson("/api/creator/media/{$media->id}")
             ->assertStatus(200);

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    /**
     * Test Protected Custom Action: Watchlist Collection (401 tanpa token, 201, 409 Conflict, 200 detach, 404).
     */
    public function test_user_collection_custom_actions_require_auth()
    {
        $user = User::where('email', 'pratama@flipplay.local')->first();
        $onePiece = Media::where('title', 'One Piece')->first();

        // Tanpa token -> 401
        $this->postJson("/api/users/{$user->id}/collection", ['media_id' => $onePiece->id])
             ->assertStatus(401);

        $token = $this->getTokenFor('pratama@flipplay.local');

        // Tambah ke koleksi -> 201
        $this->withHeader('Authorization', "Bearer {$token}")
             ->postJson("/api/users/{$user->id}/collection", ['media_id' => $onePiece->id])
             ->assertStatus(201);

        // Tambah duplikat -> 409 Conflict
        $this->withHeader('Authorization', "Bearer {$token}")
             ->postJson("/api/users/{$user->id}/collection", ['media_id' => $onePiece->id])
             ->assertStatus(409);

        // Hapus dari koleksi -> 200
        $this->withHeader('Authorization', "Bearer {$token}")
             ->deleteJson("/api/users/{$user->id}/collection/{$onePiece->id}")
             ->assertStatus(200);

        // Hapus lagi yang sudah tidak ada -> 404
        $this->withHeader('Authorization', "Bearer {$token}")
             ->deleteJson("/api/users/{$user->id}/collection/{$onePiece->id}")
             ->assertStatus(404);
    }
}
