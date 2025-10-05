<?php

namespace Modules\Chat\Entities;

use App\Traits\PaginationTrait;
use Illuminate\Database\Eloquent\Model;
use Modules\Chat\Entities\Builders\ChatQueryBuilder;
use Modules\Chat\Helpers\ChatHelper;
use Modules\Chat\Traits\ChatRelationTrait;
use Modules\FcmNotification\Traits\DeleteNotificationOnDelete;
use Modules\Tenant\Traits\TenantSwitcher;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

/**
 * Modules\Chat\Entities\Message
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
 * @method static ChatQueryBuilder|Message excludeSoftDeletedChat($userID = null)
 * @method static ChatQueryBuilder|Message excludeSoftDeletedMessages($userID = null)
 * @method static ChatQueryBuilder|Message formatResult()
 * @method static ChatQueryBuilder|Message getLatestMessageForAllUsers($loggedUserID = null, $otherUserID = null)
 * @method static ChatQueryBuilder|Message newModelQuery()
 * @method static ChatQueryBuilder|Message newQuery()
 * @method static ChatQueryBuilder|Message onlyUnseenMessages($toUserId = null, $otherUserID = null)
 * @method static ChatQueryBuilder|Message paginatedCollection()
 * @method static ChatQueryBuilder|Message query()
 * @method static ChatQueryBuilder|Message unseenMessagesCount($userId = null)
 * @method static ChatQueryBuilder|Message whereBetweenUser(?mixed $firstUserId, ?mixed $secondUserId = null)
 * @method static ChatQueryBuilder|Message whereBody($value)
 * @method static ChatQueryBuilder|Message whereChatDeletedBy($value)
 * @method static ChatQueryBuilder|Message whereCommonMessages($userId, $loggedUserID = null)
 * @method static ChatQueryBuilder|Message whereCreatedAt($value)
 * @method static ChatQueryBuilder|Message whereDeletedBySupport($value)
 * @method static ChatQueryBuilder|Message whereFromUserId($value)
 * @method static ChatQueryBuilder|Message whereId($value)
 * @method static ChatQueryBuilder|Message whereMessageDeletedBy($value)
 * @method static ChatQueryBuilder|Message whereSeen($value)
 * @method static ChatQueryBuilder|Message whereToUserId($value)
 * @method static ChatQueryBuilder|Message whereUpdatedAt($value)
 * @method static ChatQueryBuilder|Message withAttachments()
 * @method static ChatQueryBuilder|Message withOtherUserOnly($userId = null, $otherUserID = null)
 *
 * @mixin \Eloquent
 */
class Message extends Model implements HasMedia
{
    use ChatRelationTrait, DeleteNotificationOnDelete, InteractsWithMedia, PaginationTrait, TenantSwitcher;

    private string $userModel;

    private string $usersTable;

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
    ];

    public function newEloquentBuilder($query): ChatQueryBuilder
    {
        return new ChatQueryBuilder($query);
    }
}
