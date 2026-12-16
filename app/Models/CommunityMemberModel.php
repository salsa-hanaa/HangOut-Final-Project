<?php

namespace App\Models;

use CodeIgniter\Model;

class CommunityMemberModel extends Model
{
    protected $table         = 'community_members';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['community_id', 'user_id', 'joined_at'];

    public function isMember(int $communityId, int $userId): bool
    {
        return $this->where('community_id', $communityId)
            ->where('user_id', $userId)
            ->countAllResults() > 0;
    }
}
