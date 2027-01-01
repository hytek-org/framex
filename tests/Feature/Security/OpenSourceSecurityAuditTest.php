<?php

use App\FrameX\Modules\ContentStudio\Models\Media;
use App\FrameX\Modules\ContentStudio\Models\MediaFolder;
use App\FrameX\Modules\Forms\Models\Form;
use App\Models\Team;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('media index does not leak folder metadata belonging to another team', function () {
    $user = User::factory()->create();
    $teamA = Team::factory()->create();
    $teamB = Team::factory()->create();
    $teamA->members()->attach($user, ['role' => 'owner', 'permissions' => json_encode(['*'])]);
    $user->update(['current_team_id' => $teamA->id]);

    $otherFolder = MediaFolder::create([
        'team_id' => $teamB->id,
        'name' => 'Secret Team B Folder',
    ]);

    $this->actingAs($user)
        ->get(route('media.index', [
            'current_team' => $teamA->slug,
            'folder_id' => $otherFolder->id,
        ]))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->where('currentFolder', null)
        );
});

test('media upload rejects cross-tenant folder_id and dangerous executable files', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $teamA = Team::factory()->create();
    $teamB = Team::factory()->create();
    $teamA->members()->attach($user, ['role' => 'owner', 'permissions' => json_encode(['*'])]);
    $user->update(['current_team_id' => $teamA->id]);

    $otherFolder = MediaFolder::create([
        'team_id' => $teamB->id,
        'name' => 'Team B Folder',
    ]);

    $this->actingAs($user)
        ->postJson(route('media.store', ['current_team' => $teamA->slug]), [
            'file' => UploadedFile::fake()->image('safe.png'),
            'folder_id' => $otherFolder->id,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['folder_id']);

    $this->actingAs($user)
        ->postJson(route('media.store', ['current_team' => $teamA->slug]), [
            'file' => UploadedFile::fake()->create('exploit.php', 10, 'application/x-php'),
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['file']);
});

test('media update and folder creation reject cross-tenant folder references', function () {
    $user = User::factory()->create();
    $teamA = Team::factory()->create();
    $teamB = Team::factory()->create();
    $teamA->members()->attach($user, ['role' => 'owner', 'permissions' => json_encode(['*'])]);
    $user->update(['current_team_id' => $teamA->id]);

    $otherFolder = MediaFolder::create([
        'team_id' => $teamB->id,
        'name' => 'Team B Folder',
    ]);

    $media = Media::create([
        'team_id' => $teamA->id,
        'user_id' => $user->id,
        'disk' => 'public',
        'filename' => 'photo.png',
        'path' => 'media/'.$teamA->id.'/photo.png',
        'mime_type' => 'image/png',
        'size' => 1024,
    ]);

    $this->actingAs($user)
        ->patchJson(route('media.update', [
            'current_team' => $teamA->slug,
            'media' => $media->id,
        ]), [
            'folder_id' => $otherFolder->id,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['folder_id']);

    $this->actingAs($user)
        ->postJson(route('media.folders.store', ['current_team' => $teamA->slug]), [
            'name' => 'Nested Attack',
            'parent_id' => $otherFolder->id,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['parent_id']);
});

test('webhook endpoint rejects non-http url schemes', function () {
    $user = User::factory()->create();
    $team = Team::factory()->create();
    $team->members()->attach($user, ['role' => 'owner', 'permissions' => json_encode(['*'])]);
    $user->update(['current_team_id' => $team->id]);

    $this->actingAs($user)
        ->post(route('webhooks.store', ['current_team' => $team->slug]), [
            'name' => 'Invalid Scheme Hook',
            'url' => 'ftp://example.com/hook',
            'events' => ['content.published'],
        ])
        ->assertSessionHasErrors(['url']);
});

test('form redirect_url rejects non-http url schemes', function () {
    $user = User::factory()->create();
    $team = Team::factory()->create();
    $team->members()->attach($user, ['role' => 'owner', 'permissions' => json_encode(['*'])]);
    $user->update(['current_team_id' => $team->id]);

    $this->actingAs($user)
        ->post(route('forms.store', ['current_team' => $team->slug]), [
            'name' => 'Unsafe Redirect Form',
            'fields' => [
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
            ],
            'redirect_url' => 'javascript:alert(1)',
        ])
        ->assertSessionHasErrors(['redirect_url']);

    $this->assertDatabaseMissing(Form::class, ['name' => 'Unsafe Redirect Form']);
});
