<?php

declare(strict_types = 1);

namespace Thauritna\Core\Core\Permissions\Roles;


final class ModeratorRole
{
    public function register(): void
    {
        add_role('moderator', 'Moderator');

        $role = get_role('moderator');

        if($role === null){
            return;
        }

        foreach(self::getCapabilities() as $capability){
            $role->add_cap($capability);
        }
    }

    public static function getCapabilities(): array
    {
        return [
                    'read',
                    // Stories
                    'edit_stories',
                    'edit_others_stories',
                    'edit_published_stories',
                    'publish_stories',
                    'delete_stories',
                    'delete_others_stories',
                    'delete_published_stories',
                    'read_private_stories',
                    'edit_private_stories',
                    'delete_private_stories',

                    // Martyrs
                    'edit_martyrs',
                    'edit_others_martyrs',
                    'edit_published_martyrs',
                    'publish_martyrs',
                    'delete_martyrs',
                    'delete_others_martyrs',
                    'delete_published_martyrs',
                    'read_private_martyrs',
                    'edit_private_martyrs',
                    'delete_private_martyrs',

                    // Missing People
                    'edit_missing_people',
                    'edit_others_missing_people',
                    'edit_published_missing_people',
                    'publish_missing_people',
                    'delete_missing_people',
                    'delete_others_missing_people',
                    'delete_published_missing_people',
                    'read_private_missing_people',
                    'edit_private_missing_people',
                    'delete_private_missing_people'
                ];
    }


}
