<?php

namespace App\Services;

use App\Models\CommunityMemberModel;
use App\Models\CommunityModel;
use RuntimeException;

class CommunityService
{
    public function join(int $communityId, int $userId): void
    {
        $community = model(CommunityModel::class)->find($communityId);
        if (! $community) {
            throw new RuntimeException('Komunitas tidak ditemukan.');
        }

        $members = model(CommunityMemberModel::class);
        if ($members->isMember($communityId, $userId)) {
            return;
        }

        db_connect()->table('community_members')->ignore()->insert([
            'community_id' => $communityId,
            'user_id'      => $userId,
            'joined_at'    => date('Y-m-d H:i:s'),
        ]);
        log_activity('community.join', "Bergabung dengan komunitas: {$community['community_name']}");
    }

    public function leave(int $communityId, int $userId): void
    {
        $community = model(CommunityModel::class)->find($communityId);
        if (! $community) {
            throw new RuntimeException('Komunitas tidak ditemukan.');
        }
        if ((int) $community['owner_id'] === $userId) {
            throw new RuntimeException('Pemilik komunitas tidak dapat keluar dari komunitasnya sendiri.');
        }

        $members = model(CommunityMemberModel::class);
        if (! $members->isMember($communityId, $userId)) {
            throw new RuntimeException('Anda belum bergabung dengan komunitas ini.');
        }

        $members->where('community_id', $communityId)->where('user_id', $userId)->delete();
        log_activity('community.leave', "Keluar dari komunitas: {$community['community_name']}");
    }
}
