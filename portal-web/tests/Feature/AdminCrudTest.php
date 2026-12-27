<?php

namespace Tests\Feature;

use App\Models\StudentProject;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminUser(): User
    {
        return User::factory()->create([
            'password' => Hash::make('secret-pass-test'),
        ]);
    }

    public function test_guest_cannot_access_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/projects')->assertRedirect('/admin/login');
        $this->get('/admin/projects/create')->assertRedirect('/admin/login');
        $this->get('/admin/tags')->assertRedirect('/admin/login');
        $this->get('/admin/tags/create')->assertRedirect('/admin/login');
        $this->post('/admin/projects', [])->assertRedirect('/admin/login');
        $this->post('/admin/tags', [])->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_and_logout(): void
    {
        $admin = $this->createAdminUser();

        // Gagal jika password salah
        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Berhasil jika password benar
        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'secret-pass-test',
        ])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')->assertOk()->assertSee('Dashboard Admin');

        // Logout
        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->assertGuest();
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_crud_for_tags(): void
    {
        $admin = $this->createAdminUser();
        $this->actingAs($admin);

        // Create
        $this->post('/admin/tags', [
            'name' => 'Docker',
        ])->assertRedirect('/admin/tags');

        $tag = Tag::where('slug', 'docker')->firstOrFail();
        $this->assertSame('Docker', $tag->name);

        // Read
        $this->get('/admin/tags')->assertOk()->assertSee('Docker');

        // Update
        $this->put("/admin/tags/{$tag->id}", [
            'name' => 'Docker Compose',
            'slug' => 'docker-compose',
        ])->assertRedirect('/admin/tags');

        $this->assertDatabaseHas('tags', [
            'id' => $tag->id,
            'name' => 'Docker Compose',
            'slug' => 'docker-compose',
        ]);

        // Delete
        $this->delete("/admin/tags/{$tag->id}")->assertRedirect('/admin/tags');
        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
    }

    public function test_admin_crud_for_student_projects_with_tags_and_thumbnail(): void
    {
        Storage::fake('public');
        $admin = $this->createAdminUser();
        $this->actingAs($admin);

        $tag1 = Tag::create(['name' => 'Laravel', 'slug' => 'laravel']);
        $tag2 = Tag::create(['name' => 'Tailwind CSS', 'slug' => 'tailwind-css']);

        // Create
        $response = $this->post('/admin/projects', [
            'title' => 'Aplikasi Inventaris Lab Informatika',
            'student_name' => 'Akhmad Rizal',
            'description' => 'Sistem pencatatan peminjaman perangkat laboratorium berbasis Laravel dan Tailwind CSS.',
            'project_url' => 'https://example.test/inventaris-lab',
            'thumbnail_file' => UploadedFile::fake()->image('thumb.jpg', 800, 500),
            'tags' => [$tag1->id, $tag2->id],
        ]);
        $response->assertRedirect('/admin/projects');

        $project = StudentProject::where('slug', 'aplikasi-inventaris-lab-informatika')->firstOrFail();
        $this->assertCount(2, $project->tags);
        $this->assertStringStartsWith('storage/thumbnails/', $project->thumbnail);

        // Read di Admin & Publik
        $this->get('/admin/projects')->assertOk()->assertSee('Aplikasi Inventaris Lab Informatika');
        $this->get('/portofolio')->assertOk()->assertSee('Aplikasi Inventaris Lab Informatika');

        // Update (ganti judul & lepas 1 tag)
        $this->put("/admin/projects/{$project->id}", [
            'title' => 'Sistem Inventaris Lab Terpadu',
            'slug' => 'sistem-inventaris-lab-terpadu',
            'student_name' => 'Akhmad Rizal',
            'description' => 'Pembaruan deskripsi sistem inventaris laboratorium terpadu dengan minimal dua puluh karakter.',
            'project_url' => 'https://example.test/inventaris-terpadu',
            'tags' => [$tag1->id],
        ])->assertRedirect('/admin/projects');

        $project->refresh();
        $this->assertSame('Sistem Inventaris Lab Terpadu', $project->title);
        $this->assertCount(1, $project->tags);

        // Delete
        $this->delete("/admin/projects/{$project->id}")->assertRedirect('/admin/projects');
        $this->assertDatabaseMissing('student_projects', ['id' => $project->id]);
        $this->assertDatabaseMissing('project_tag', ['student_project_id' => $project->id]);
    }
}
