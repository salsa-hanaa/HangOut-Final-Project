<?php

namespace App\Models;

use CodeIgniter\Model;

class CommunityModel extends Model
{
    protected $table         = 'communities';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['owner_id', 'community_name', 'slug', 'description'];

    public function withDetails()
    {
        return $this->select('communities.*,
                users.name AS owner_name,
                (SELECT COUNT(*) FROM community_members cm WHERE cm.community_id = communities.id) AS member_count,
                (SELECT COUNT(*) FROM events e WHERE e.community_id = communities.id AND e.deleted_at IS NULL) AS event_count', false)
            ->join('users', 'users.id = communities.owner_id', 'left');
    }

    public function scopeFor(array $user)
    {
        if ($user['role'] === 'organizer') {
            $this->where('communities.owner_id', $user['id']);
        }

        return $this;
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->withDetails()->where('communities.slug', $slug)->first();
    }

    public function makeSlug(string $name, ?int $ignoreId = null): string
    {
        helper('text');
        $base = url_title(convert_accented_characters($name), '-', true) ?: 'komunitas';
        $slug = $base;
        $i    = 2;

        while (true) {
            $query = $this->where('slug', $slug);
            if ($ignoreId) {
                $query->where('id !=', $ignoreId);
            }
            if ($query->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
