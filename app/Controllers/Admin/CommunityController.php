<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CommunityMemberModel;
use App\Models\CommunityModel;
use App\Models\UserModel;

class CommunityController extends BaseController
{
    public function index()
    {
        return $this->render('admin/communities/index', [
            'title'       => 'Kelola Komunitas',
            'communities' => model(CommunityModel::class)->withDetails()->scopeFor($this->user)
                ->orderBy('communities.community_name')->findAll(),
        ]);
    }

    public function new()
    {
        return $this->renderForm(null);
    }

    public function create()
    {
        return $this->save();
    }

    public function edit(int $id)
    {
        return $this->renderForm($this->ownedCommunity($id));
    }

    public function update(int $id)
    {
        return $this->save($this->ownedCommunity($id));
    }

    public function delete(int $id)
    {
        $community = $this->ownedCommunity($id);
        if (db_connect()->table('events')->where('community_id', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', 'Komunitas masih terhubung dengan acara. Lepaskan acara terlebih dahulu.');
        }

        model(CommunityModel::class)->delete($id);
        log_activity('community.delete', "Menghapus komunitas: {$community['community_name']}");

        return redirect()->to('/admin/communities')->with('success', 'Komunitas dihapus.');
    }

    private function renderForm(?array $community)
    {
        return $this->render('admin/communities/form', [
            'title'      => $community ? 'Ubah Komunitas' : 'Tambah Komunitas',
            'community'  => $community,
            'organizers' => array_merge(
                model(UserModel::class)->byRole('organizer'),
                model(UserModel::class)->byRole('admin')
            ),
        ]);
    }

    private function save(?array $community = null)
    {
        $rules = [
            'community_name' => 'required|min_length[3]|max_length[120]',
            'description'    => 'permit_empty|max_length[5000]',
        ];
        if ($this->user['role'] === 'admin') {
            $rules['owner_id'] = 'permit_empty|is_not_unique[users.id]';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $ownerId = $this->user['role'] === 'admin'
            ? (int) ($this->request->getPost('owner_id') ?: $this->user['id'])
            : (int) $this->user['id'];
        $owner   = model(UserModel::class)->findWithRole($ownerId);
        if (! $owner || ! in_array($owner['role_name'], ['admin', 'organizer'], true) || $owner['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Pemilik komunitas harus akun admin atau organizer yang aktif.');
        }

        $name = trim((string) $this->request->getPost('community_name'));
        $data = [
            'owner_id'       => $ownerId,
            'community_name' => $name,
            'slug'           => model(CommunityModel::class)->makeSlug($name, $community ? (int) $community['id'] : null),
            'description'    => trim((string) $this->request->getPost('description')) ?: null,
        ];

        $db = db_connect();
        $db->transBegin();
        $communities = model(CommunityModel::class);
        if ($community) {
            $communities->update($community['id'], $data);
            $communityId = (int) $community['id'];
        } else {
            $communityId = (int) $communities->insert($data);
        }

        $members = model(CommunityMemberModel::class);
        if (! $members->isMember($communityId, $ownerId)) {
            $members->insert([
                'community_id' => $communityId,
                'user_id'      => $ownerId,
                'joined_at'    => date('Y-m-d H:i:s'),
            ]);
        }
        if (! $db->transStatus()) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Komunitas tidak dapat disimpan. Silakan coba lagi.');
        }
        $db->transCommit();

        log_activity($community ? 'community.update' : 'community.create', "Menyimpan komunitas: {$name}");

        return redirect()->to('/admin/communities')->with('success', 'Komunitas berhasil disimpan.');
    }

    private function ownedCommunity(int $id): array
    {
        $community = model(CommunityModel::class)->scopeFor($this->user)->find($id);
        if (! $community) {
            $this->notFound('Komunitas tidak ditemukan.');
        }

        return $community;
    }
}
