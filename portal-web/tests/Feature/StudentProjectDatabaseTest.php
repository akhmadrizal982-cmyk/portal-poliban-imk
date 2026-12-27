<?php

namespace Tests\Feature;

use App\Http\Requests\StudentProjectRequest;
use App\Http\Requests\TagRequest;
use App\Models\StudentProject;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StudentProjectDatabaseTest extends TestCase
{
    use RefreshDatabase;
    public function test_database_tables_and_columns_exist(): void
    {
        $this->assertTrue(Schema::hasTable('student_projects'));
        $this->assertTrue(Schema::hasTable('tags'));
        $this->assertTrue(Schema::hasTable('project_tag'));

        $this->assertTrue(Schema::hasColumns('student_projects', [
            'id', 'title', 'slug', 'student_name', 'description', 'thumbnail', 'project_url', 'created_at', 'updated_at',
        ]));
        $this->assertTrue(Schema::hasColumns('tags', [
            'id', 'name', 'slug', 'created_at', 'updated_at',
        ]));
        $this->assertTrue(Schema::hasColumns('project_tag', [
            'student_project_id', 'tag_id',
        ]));
    }

    public function test_many_to_many_relationship_and_cascade_delete(): void
    {
        $tagA = Tag::create(['name' => 'Test Tag Alpha', 'slug' => 'test-tag-alpha']);
        $tagB = Tag::create(['name' => 'Test Tag Beta', 'slug' => 'test-tag-beta']);

        $project = StudentProject::create([
            'title' => 'Proyek Uji Relasi Tag',
            'slug' => 'proyek-uji-relasi-tag',
            'student_name' => 'Mahasiswa Uji',
            'description' => 'Deskripsi minimal dua puluh karakter untuk pengujian relasi many to many.',
            'thumbnail' => 'images/proyek-barito.png',
            'project_url' => 'https://example.test/demo',
        ]);

        $project->tags()->sync([$tagA->id, $tagB->id]);

        $this->assertCount(2, $project->fresh()->tags);
        $this->assertTrue($tagA->fresh()->studentProjects->contains('id', $project->id));

        // Hapus proyek -> baris pivot harus ikut terhapus otomatis (cascadeOnDelete)
        $projectId = $project->id;
        $project->delete();

        $this->assertSame(0, DB::table('project_tag')->where('student_project_id', $projectId)->count());

        // Bersihkan tag uji
        $tagA->delete();
        $tagB->delete();
    }

    public function test_validation_rules_for_project_and_tag(): void
    {
        $projectReq = new StudentProjectRequest();
        $invalidProject = Validator::make([
            'title' => 'A',
            'student_name' => '',
            'description' => 'Pendek',
            'project_url' => 'bukan-url',
            'tags' => [],
        ], $projectReq->rules(), $projectReq->messages());

        $this->assertTrue($invalidProject->fails());
        $this->assertArrayHasKey('title', $invalidProject->errors()->toArray());
        $this->assertArrayHasKey('student_name', $invalidProject->errors()->toArray());
        $this->assertArrayHasKey('description', $invalidProject->errors()->toArray());
        $this->assertArrayHasKey('project_url', $invalidProject->errors()->toArray());
        $this->assertArrayHasKey('tags', $invalidProject->errors()->toArray());

        $tagReq = new TagRequest();
        $invalidTag = Validator::make(['name' => ''], $tagReq->rules(), $tagReq->messages());
        $this->assertTrue($invalidTag->fails());
        $this->assertArrayHasKey('name', $invalidTag->errors()->toArray());
    }
}
