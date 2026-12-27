<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class StudentProject extends Model
{
    protected $table = 'student_projects';

    protected $fillable = [
        'title',
        'slug',
        'student_name',
        'description',
        'thumbnail',
        'project_url',
    ];

    /**
     * Relasi many-to-many ke model Tag melalui tabel pivot project_tag.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tag::class,
            'project_tag',
            'student_project_id',
            'tag_id'
        );
    }

    /**
     * Scope pencarian aman untuk MySQL (LIKE) dan PostgreSQL (ILIKE).
     */
    public function scopeSearch(Builder $query, string $keyword): Builder
    {
        $keyword = trim($keyword);
        if ($keyword === '') {
            return $query;
        }

        $operator = $query->getConnection()->getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';

        return $query->where(function (Builder $q) use ($keyword, $operator) {
            $q->where('title', $operator, "%{$keyword}%")
                ->orWhere('student_name', $operator, "%{$keyword}%")
                ->orWhere('description', $operator, "%{$keyword}%");
        });
    }

    /**
     * Scope filter multi-tag: proyek harus memiliki semua tag pada daftar slug.
     */
    public function scopeWithAllTagSlugs(Builder $query, array $tagSlugs): Builder
    {
        $slugs = array_values(array_unique(array_filter($tagSlugs)));

        foreach ($slugs as $slug) {
            $query->whereHas('tags', fn (Builder $q) => $q->where('slug', $slug));
        }

        return $query;
    }

    /**
     * Membuat slug unik otomatis dari judul proyek.
     */
    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'proyek-mahasiswa';
        $slug = $baseSlug;
        $counter = 2;

        while (
            static::query()
                ->when($ignoreId, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
