<?php

namespace App\Security;

// See roles in API Token
class SecureRules
{
    // =========================================================================
    // 1. SECURITY EXPRESSIONS (Used in 'security')
    // =========================================================================

    /**
     * Open access to everyone (e.g., Registration)
     */
    public const PUBLIC_ACCESS = "is_granted('PUBLIC_ACCESS')";

    /**
     * Standard read: Requires being logged in
     */
    public const USER_READ = "is_granted('ROLE_USER')";

    /**
     * Profile modification: Requires being the owner or an admin
     */
    public const USER_EDIT = "is_granted('ROLE_USER_EDIT')";

    /**
     * Content creation (Paths, Quiz, Rooms...)
     */
    public const PARCOURS_CREATE = "is_granted('ROLE_PARCOURS_CREATE')";

    /**
     * Editing existing content
     */
    public const PARCOURS_EDIT = "is_granted('ROLE_PARCOURS_EDIT')";

    /**
     * Critical administration (Deletion, API Token management)
     */
    public const ADMIN_ONLY = "is_granted('ROLE_ADMIN')";


    // =========================================================================
    // 2. ERROR MESSAGES (Used in 'securityMessage')
    // =========================================================================

    public const MSG_USER_READ = "You must be logged in to view this data.";

    public const MSG_USER_EDIT = "You are not authorized to modify this user profile.";

    public const MSG_PARCOURS_CREATE = "Your rights do not allow you to create new paths or content.";

    public const MSG_PARCOURS_EDIT = "You do not have the required editing rights to modify this content.";

    public const MSG_ADMIN_ONLY = "Action denied: administrator privileges required.";
}
