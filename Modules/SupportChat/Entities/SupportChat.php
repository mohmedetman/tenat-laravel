<?php

namespace Modules\SupportChat\Entities;

use App\Traits\PaginationTrait;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Modules\Chat\Helpers\ChatHelper;
use Modules\Chat\Traits\ChatRelationTrait;
use Modules\SupportChat\Entities\Builders\SupportChatQueryBuilder;
use Modules\Tenant\Traits\TenantSwitcher;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * Modules\SupportChat\Entities\SupportChat
 *
 * @property string $id
 * @property string|null $from_user_id
 * @property string|null $to_user_id
 * @property string|null $body
 * @property int $seen
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $message_deleted_by
 * @property string|null $chat_deleted_by
 * @property int $deleted_by_support is that message deleted by support team
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @property-read \App\Models\User|null $receiverUser
 * @property-read \App\Models\User|null $senderUser
 *
 * @method static SupportChatQueryBuilder|SupportChat excludeSoftDeletedChat($userID)
 * @method static SupportChatQueryBuilder|SupportChat excludeSoftDeletedMessages($userID)
 * @method static SupportChatQueryBuilder|SupportChat formatResult()
 * @method static SupportChatQueryBuilder|SupportChat newModelQuery()
 * @method static SupportChatQueryBuilder|SupportChat newQuery()
 * @method static SupportChatQueryBuilder|SupportChat onlyUnseenMessages($toUserId, $otherUserID = null)
 * @method static SupportChatQueryBuilder|SupportChat paginatedCollection()
 * @method static SupportChatQueryBuilder|SupportChat query()
 * @method static SupportChatQueryBuilder|SupportChat unseenMessagesCount($userId)
 * @method static SupportChatQueryBuilder|SupportChat whereBetweenUser(string $firstUserId, $secondUserId)
 * @method static SupportChatQueryBuilder|SupportChat whereBody($value)
 * @method static SupportChatQueryBuilder|SupportChat whereChatDeletedBy($value)
 * @method static SupportChatQueryBuilder|SupportChat whereCommonMessages($userId, $loggedUserID)
 * @method static SupportChatQueryBuilder|SupportChat whereCreatedAt($value)
 * @method static SupportChatQueryBuilder|SupportChat whereDeletedBySupport($value)
 * @method static SupportChatQueryBuilder|SupportChat whereFromUserId($value)
 * @method static SupportChatQueryBuilder|SupportChat whereId($value)
 * @method static SupportChatQueryBuilder|SupportChat whereMessageDeletedBy($value)
 * @method static SupportChatQueryBuilder|SupportChat whereSeen($value)
 * @method static SupportChatQueryBuilder|SupportChat whereToUserId($value)
 * @method static SupportChatQueryBuilder|SupportChat whereUpdatedAt($value)
 * @method static SupportChatQueryBuilder|SupportChat withAttachments()
 * @method static SupportChatQueryBuilder|SupportChat withOtherUserOnly($userId = null, $otherUserID = null)
 *
 * @mixin \Eloquent
 */
class SupportChat extends Model implements HasMedia
{
    use ChatRelationTrait, InteractsWithMedia, PaginationTrait,TenantSwitcher; //, UsesTenantConnection

    private string $userModel;

    private string $usersTable;

    public $table = 'messages';

    public function __construct()
    {
        parent::__construct();

        $this->userModel = ChatHelper::userModel();
        $this->usersTable = (new $this->userModel)->getTable();
    }

    protected $fillable = [
        'from_user_id',
        'to_user_id',
        'body',
        'seen',
        'message_deleted_by',
        'chat_deleted_by',
        'deleted_by_support',
    ];

    public function newEloquentBuilder($query): SupportChatQueryBuilder
    {
        return new SupportChatQueryBuilder($query);
    }
}
