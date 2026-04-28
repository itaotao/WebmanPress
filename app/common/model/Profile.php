<?php

namespace app\common\model;

use support\Model;
use app\common\model\UserMeta;

class Profile extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';

    public static function getUser($userId)
    {
        $user = self::find($userId);
        if (!$user) {
            return null;
        }

        $meta = UserMeta::getAllMeta($userId);

        return [
            'id' => $user->id,
            'user_login' => $user->user_login,
            'user_email' => $user->user_email,
            'display_name' => $user->display_name,
            'user_registered' => $user->user_registered,
            'meta' => $meta
        ];
    }

    public static function updateProfile($userId, $data)
    {
        $user = self::find($userId);
        if (!$user) {
            return false;
        }

        if (isset($data['display_name'])) {
            $user->display_name = $data['display_name'];
            $user->save();
        }

        if (isset($data['nickname'])) {
            UserMeta::updateMeta($userId, 'nickname', $data['nickname']);
        }

        if (isset($data['avatar_url'])) {
            UserMeta::updateMeta($userId, 'avatar_url', $data['avatar_url']);
        }

        if (isset($data['description'])) {
            UserMeta::updateMeta($userId, 'description', $data['description']);
        }

        return true;
    }

    public static function updatePassword($userId, $currentPassword, $newPassword)
    {
        $user = self::find($userId);
        if (!$user) {
            return false;
        }

        if (!password_verify($currentPassword, $user->user_pass)) {
            return false;
        }

        $user->user_pass = password_hash($newPassword, PASSWORD_DEFAULT);
        return $user->save();
    }
}