<?php

namespace Modules\Chat\Contracts;

interface ChatInterface
{
    public function whereUserExists($userId);

    public function whereActive();

    public function userChatInfo($userID = null, $otherUserID = null);

    public function withAvatar();
}
