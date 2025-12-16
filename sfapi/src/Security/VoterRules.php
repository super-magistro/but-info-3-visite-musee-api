<?php

namespace App\Security;

// Voir les roles dans API Token
class VoterRules
{
    // =========================================================================
    // 1. EXPRESSIONS DE SÉCURITÉ (Utilisées dans 'security')
    // =========================================================================

    /**
     * Accès ouvert à tous (ex: Inscription)
     */
    public const PUBLIC_ACCESS = "is_granted('PUBLIC_ACCESS')";

    /**
     * Lecture standard : Nécessite d'être connecté
     */
    public const USER_READ = "is_granted('ROLE_USER')";

    /**
     * Modification de profil : Nécessite d'être le propriétaire ou un admin
     */
    public const USER_EDIT = "is_granted('ROLE_USER_EDIT')";

    /**
     * Création de contenu (Parcours, Quiz, Salles...)
     */
    public const PARCOURS_CREATE = "is_granted('ROLE_PARCOURS_CREATE')";

    /**
     * Édition de contenu existant
     */
    public const PARCOURS_EDIT = "is_granted('ROLE_PARCOURS_EDIT')";

    /**
     * Administration critique (Suppression, Gestion API Tokens)
     */
    public const ADMIN_ONLY = "is_granted('ROLE_ADMIN')";


    // =========================================================================
    // 2. MESSAGES D'ERREUR (Utilisés dans 'securityMessage')
    // =========================================================================

    public const MSG_USER_READ = "Vous devez être connecté pour consulter ces données.";

    public const MSG_USER_EDIT = "Vous n'avez pas l'autorisation de modifier ce profil utilisateur.";

    public const MSG_PARCOURS_CREATE = "Vos droits ne vous permettent pas de créer de nouveaux parcours ou contenus.";

    public const MSG_PARCOURS_EDIT = "Vous n'avez pas les droits d'édition requis pour modifier ce contenu.";

    public const MSG_ADMIN_ONLY = "Action refusée : privilèges d'administrateur requis.";
}
