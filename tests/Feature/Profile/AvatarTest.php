<?php

namespace Tests\Feature\Profile;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AvatarTest extends TestCase
{
    use RefreshDatabase;

    #[DataProvider('maliciousAvatarProvider')]
    public function test_malicious_avatar_is_rejected(string $contents, string $filename, string $mime): void
    {
        Storage::fake('avatars');
        $user = User::factory()->create();
        $path = tempnam(sys_get_temp_dir(), 'avatar');
        file_put_contents($path, $contents);

        $this->actingAs($user)->put('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => new UploadedFile($path, $filename, $mime, null, true),
        ])->assertSessionHasErrors('avatar');

        $this->assertNull($user->fresh()->avatar_path);
        Storage::disk('avatars')->assertDirectoryEmpty('');

        @unlink($path);
    }

    public static function maliciousAvatarProvider(): array
    {
        return [
            'PHP disguised as JPG' => ['<?php echo "harmless";', 'avatar.jpg', 'image/jpeg'],
            'unsupported SVG' => ['<svg xmlns="http://www.w3.org/2000/svg"></svg>', 'avatar.svg', 'image/svg+xml'],
        ];
    }

    public function test_valid_avatar_is_reencoded_and_stored_privately(): void
    {
        Storage::fake('avatars');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put('/profile', [
                'name' => 'Updated Name',
                'email' => $user->email,
                'avatar' => $this->createTestPng(),
            ])
            ->assertRedirect('/profile/edit');

        $path = $user->fresh()->avatar_path;
        $this->assertSame('Updated Name', $user->fresh()->name);
        $this->assertIsString($path);
        $this->assertMatchesRegularExpression('/^avatars\/[0-9a-f-]+\.jpg$/', $path);
        Storage::disk('avatars')->assertExists($path);

        $decoded = getimagesizefromstring(Storage::disk('avatars')->get($path));
        $this->assertSame([400, 400], [$decoded[0], $decoded[1]]);
        $this->assertSame('image/jpeg', $decoded['mime']);
    }

    public function test_oversized_avatar_is_rejected(): void
    {
        Storage::fake('avatars');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $this->createTestPng(2049, 2049),
            ])
            ->assertSessionHasErrors('avatar');

        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_replacing_avatar_removes_previous_file(): void
    {
        Storage::fake('avatars');
        $user = User::factory()->create();
        Storage::disk('avatars')->put('avatars/old.jpg', $this->createJpegBytes());
        $user->update(['avatar_path' => 'avatars/old.jpg']);

        $this->actingAs($user)
            ->put('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $this->createTestPng(),
            ])
            ->assertRedirect('/profile/edit');

        Storage::disk('avatars')->assertMissing('avatars/old.jpg');

        $this->assertNotSame('avatars/old.jpg', $user->fresh()->avatar_path);
    }

    public function test_missing_avatar_returns_not_found(): void
    {
        Storage::fake('avatars');
        $user = User::factory()->create();

        $this->actingAs($user)->get('/profile/avatar')->assertNotFound();
    }

    public function test_user_can_view_own_avatar(): void
    {
        Storage::fake('avatars');
        $user = User::factory()->create();
        $image = $this->createJpegBytes();
        Storage::disk('avatars')->put('avatars/current.jpg', $image);
        Storage::disk('avatars')->put('avatars/other.jpg', 'not the user avatar');
        $user->update(['avatar_path' => 'avatars/current.jpg']);

        $this->actingAs($user)
            ->get('/profile/avatar?path=avatars/other.jpg')
            ->assertOk()
            ->assertStreamedContent($image);
    }

    public function test_avatar_response_has_safe_headers(): void
    {
        Storage::fake('avatars');
        $user = User::factory()->create();
        Storage::disk('avatars')->put('avatars/current.jpg', $this->createJpegBytes());
        $user->update(['avatar_path' => 'avatars/current.jpg']);

        $this->actingAs($user)
            ->get('/profile/avatar')
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeaderContains('Cache-Control', 'private')
            ->assertHeaderContains('Cache-Control', 'no-store')
            ->assertHeaderContains('Cache-Control', 'no-cache')
            ->assertHeaderContains('Cache-Control', 'must-revalidate')
            ->assertHeader('Pragma', 'no-cache');
    }

    public function test_guest_cannot_view_avatar(): void
    {
        $this->get('/profile/avatar')
            ->assertRedirect(route('login'));
    }

    private function createTestPng(int $width = 600, int $height = 400): UploadedFile
    {
        $image = imagecreatetruecolor($width, $height);
        $color = imagecolorallocate($image, 20, 120, 80);
        imagefill($image, 0, 0, $color);

        $path = tempnam(sys_get_temp_dir(), 'avatar');
        imagepng($image, $path);
        imagedestroy($image);

        return new UploadedFile($path, 'avatar.png', 'image/png', null, true);
    }

    private function createJpegBytes(): string
    {
        $image = imagecreatetruecolor(400, 400);
        ob_start();
        imagejpeg($image, null, 90);
        imagedestroy($image);

        return (string) ob_get_clean();
    }
}
