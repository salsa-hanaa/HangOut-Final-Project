<?php

namespace App\Controllers;

use App\Models\CommunityModel;
use App\Models\CommunityMemberModel;
use App\Models\EventModel;

class CommunityController extends BaseController
{
    public function index()
    {
        $model = model(CommunityModel::class)->withDetails()->orderBy('communities.community_name');

        return $this->render('public/communities', [
            'title'       => 'Jelajahi Komunitas',
            'communities' => $model->paginate(12),
            'pager'       => $model->pager,
        ]);
    }

    public function show(string $slug)
    {
        $community = model(CommunityModel::class)->findBySlug($slug);
        if (! $community) {
            return $this->notFound('Komunitas tidak ditemukan.');
        }

        $events = model(EventModel::class)->published()
            ->where('events.community_id', $community['id'])
            ->orderBy('events.event_date')
            ->findAll(12);
        $isMember = $this->user
            ? model(CommunityMemberModel::class)->isMember((int) $community['id'], (int) $this->user['id'])
            : false;

        return $this->render('public/community_detail', [
            'title'     => $community['community_name'],
            'community' => $community,
            'events'    => $events,
            'isMember'  => $isMember,
        ]);
    }

    public function join(string $slug)
    {
        $community = model(CommunityModel::class)->where('slug', $slug)->first();
        if (! $community) {
            return $this->notFound('Komunitas tidak ditemukan.');
        }

        try {
            service('communityService')->join((int) $community['id'], (int) $this->user['id']);
        } catch (\RuntimeException $e) {
            return redirect()->to('/communities/' . $slug)->with('error', $e->getMessage());
        }

        return redirect()->to('/communities/' . $slug)->with('success', 'Anda sudah bergabung dengan komunitas ini.');
    }

    public function leave(string $slug)
    {
        $community = model(CommunityModel::class)->where('slug', $slug)->first();
        if (! $community) {
            return $this->notFound('Komunitas tidak ditemukan.');
        }
        try {
            service('communityService')->leave((int) $community['id'], (int) $this->user['id']);
        } catch (\RuntimeException $e) {
            return redirect()->to('/communities/' . $slug)->with('error', $e->getMessage());
        }

        return redirect()->to('/communities/' . $slug)->with('success', 'Anda telah keluar dari komunitas ini.');
    }
}
