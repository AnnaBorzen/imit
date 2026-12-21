<?php

namespace App\Services;

use App\Models\DocumentsVk;
use App\Models\DocumentVk;
use App\Models\Gallery;
use App\Models\GroupVk;
use App\Models\Image;
use App\Models\News;
use VK\Client\VKApiClient;
class VkService
{
    public static function getGroupInfo($groupId)
    {
        $vk = new VKApiClient();
        $vk_token = config('services.vk_token');

        return $vk->groups()->getById($vk_token, [
            'group_id' => $groupId,
            'fields' => 'name, members_count'
        ]);
    }

    public static function getGroupPosts($groupId, $count = 25)
    {
        $vk = new VKApiClient();
        $vk_token = config('services.vk_token');

        return $vk->wall()->get($vk_token, [
            'owner_id' => -$groupId,
            'count' => $count,
        ]);
    }

    public static function saveDBNewsVk($groupId){
        $posts = self::getGroupPosts($groupId);
        $groups = self::getGroupInfo($groupId);

        foreach ($groups as $group) {
            $group = GroupVk::updateOrCreate(
                ['url' => $group['screen_name']],
                ['name' => $group['name']]
            );
        }

        foreach ($posts['items'] as $post) {
            $text = $post['text'];
            $views = $post['views']['count'];
            $datePublish = date('Y-m-d H:i:s', $post['date']);
            $new_id_vk = $post['id'];
            $gallery = null;
            foreach ($post['attachments'] as $attachment) {
                $gallery = Gallery::updateOrCreate(
                    ['new_id' => $new_id_vk],
                );

                $documents_vk = DocumentsVk::updateOrCreate(
                    ['new_id' => $new_id_vk],
                );

                if($attachment['type'] == 'photo') {
                    $url_photo = $attachment['photo']['orig_photo']['url'];
                    Image::updateOrCreate(
                        ['url' => $url_photo],
                        ['gallery_id' => $gallery->id]
                    );
                } elseif ($attachment['type'] == 'doc') {
                    $url_doc = $attachment['doc']['url'];
                    DocumentVk::updateOrCreate(
                        ['url' => $url_doc],
                        ['docks_vk_id' => $documents_vk->id, 'name' => $attachment['doc']['title']]
                    );
                }
            }

            News::updateOrCreate(
                ['post_vk_id' => $post['id']], // uri
                [
                    'date_publish' => $datePublish,
                    'text' => $text,
                    'views_count' => $views,
                    'group_vk_id' => $group->id,
                    'gallery_id' => $gallery->id ?? null,
                    'doc_id' => $documents_vk->id,
                ]
            );
        }
    }
}
