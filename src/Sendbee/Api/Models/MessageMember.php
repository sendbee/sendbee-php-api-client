<?php


namespace Sendbee\Api\Models;


use Sendbee\Api\Support\Model;

/**
 * Class MessageMember
 * @package Sendbee\Api\Models
 *
 * Who sent an outbound message (Message::$member).
 * - Team member or AI assistant: id is the team member UUID (same as Member::$id,
 *   accepted as agent_id when sending), name is their name. id is null when the
 *   member no longer exists; name is still set.
 * - Sender type: id is null, name is one of "broadcast", "bot", "flow", "api",
 *   "front", "zapier". Messages sent through the API show "api", even when
 *   agent_id was set.
 *
 * @property string|null $id Team member UUID, or null for sender types and deleted members
 * @property string $name Team member / AI assistant name, or sender type
 */
class MessageMember extends Model
{
    protected function getFieldSpecification(){
        return [
            'id'    => self::fieldNullableUUID(),
            'name'  => self::fieldText(),
        ];
    }
}
