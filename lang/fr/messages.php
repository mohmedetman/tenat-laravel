<?php

use App\Helpers\BaseTranslationHelper;
use Modules\Calls\Helpers\CallTranslationHelper;
use Modules\FcmNotification\Helpers\NotificationTranslationHelper;
use Modules\ModelParent\Helpers\ModelParentTranslationHelper;
use Modules\Student\Helpers\StudentTranslationHelper;
use Modules\Subscription\Helpers\SubscriptionTranslationHelper;

use Modules\Term\Helpers\TermTranslationHelper;

use Modules\Advertisement\Helpers\AdvertisementTranslationHelper;
use Modules\ContactUs\Helpers\ContactUsTranslationHelper;
use Modules\PrivacyPolicy\Helpers\PrivacyPolicyTranslationHelper;

use Modules\Footer\Helpers\FooterTranslationHelper;

use Modules\AboutUs\Helpers\AboutTranslationHelper;
use Modules\Auth\Helpers\AuthTranslationHelper;
use Modules\Employee\Helpers\EmployeeTranslationHelper;
use Modules\Help\Helpers\HelpTranslationHelper;
use Modules\School\Helpers\SchoolTranslationHelper;
use Modules\SmsMessage\Helpers\SmsMessageTranslationHelper;
use Modules\Supervisor\Helpers\SupervisorTranslationHelper;
use Modules\Tenant\Helpers\TenantTranslationHelper;

return [
    'created' => 'créé avec succès',
    'updated' => 'mis à jour avec succès',
    'deleted' => 'supprimé avec succès',
    'created_female' => 'créée avec succès',
    'updated_female' => 'mise à jour avec succès',
    'deleted_female' => 'supprimée avec succès',
    'accepted' => 'a été accepté',
    'rejected' => 'a été rejeté',
    'reset' => 'réinitialisé avec succès',
    'logged' => 'connecté avec succès',
    'logged_out' => 'déconnecté avec succès',
    'wrong_credentials' => 'Identifiants incorrects',
    'verified' => 'Vérifié avec succès',
    'profile' => 'Profil',
    'handle' => 'Gérer',
    'password_reset_sent' => 'Lien de réinitialisation du mot de passe envoyé',
    'pass_code' => 'Code de passe',
    'pass_code_created_before' => 'Code de passe créé précédemment',
    'wrong_pass_code' => 'Code de passe incorrect',
    'mark_all_as_read' => 'Tous les messages marqués comme lus avec succès',
    'chat' => 'Chat',
    'price_plan' => 'Plan tarifaire',
    'credit_card' => 'Carte de crédit',
    'customer' => 'Client',
    'invalid_stripe_token' => 'Jeton de carte de crédit invalide',
    'stripe_token_used_before' => 'Jeton Stripe utilisé précédemment',
    'frozen' => 'Est gelé',
    'active' => 'Est maintenant actif',
    'banned' => 'Est gelé',
    'cannot_move_to_same_plan' => 'Impossible de passer au même plan tarifaire',
    'cannot_upgrade_to_free_trial' => 'Impossible de passer à l\'essai gratuit',
    'customer_credit_card_not_found' => 'Carte de crédit du client introuvable',
    'plan_changed_successfully' => 'Plan modifié avec succès',
    'group' => 'Groupe',
    'post' => 'Publication',
    'member' => 'Membre',
    'contract' => 'Contrat',
    'department' => 'Département',
    'department_manger' => 'Responsable de département',
    'appointment' => 'Rendez-vous',
    'setting' => 'Paramètre',
    'forbidden' => 'Accès refusé',
    'notifications' => 'Notifications',
    'read' => 'Lu avec succès',
    'failed_to_read_file' => 'Échec de la lecture de la facture',
    'invoice' => 'Facture',
    'paid' => 'Payé avec succès',
    'sent' => 'Envoyé avec succès',
    'terms' => 'Termes et conditions',
    'access_denied' => 'Accès refusé',
    'cannot_proceed' => 'Impossible de continuer',
    'status' => 'Statut',
    'finished' => 'Terminé avec succès',
    'record_not_found' => 'Impossible de trouver la ressource demandée',
    'maintenance_mode' => 'Nous sommes actuellement en maintenance, veuillez réessayer plus tard',
    'added_to_favorites' => 'Le blog a été ajouté à vos favoris',
    'blog_author' => 'Auteur du blog',
    'author' => 'Auteur',
    'blog' => 'Blog',
    'company_achievement' => 'Réalisations de l\'entreprise',
    'external_user' => 'utilisateur externe',
    'user_details' => 'détails_de_l utilisateur',
    'user' => 'utilisatrice',
    'our_package' => 'NotrePackage',
    'OurPlatformSlider' => 'NotrePlateforme',
    'OurPlatform' => 'NotrePlateforme',
    'position' => 'position',
    'delete_ids' => 'veuillez sélectionner les identifiants',
    'has_renew_subscription' => 'Vous avez un abonnement en cours',
    'invalid_package_duration' => 'La durée de la forfait est invalide',
    'added' => 'ajouté avec succès',
    ...BaseTranslationHelper::fr(),
    ...ModelParentTranslationHelper::fr(),
    ...StudentTranslationHelper::fr(),
    ...SubscriptionTranslationHelper::fr(),
    ...TermTranslationHelper::fr(),
    ...AdvertisementTranslationHelper::fr(),
    ...ContactUsTranslationHelper::fr(),
    ...PrivacyPolicyTranslationHelper::fr(),
    ...FooterTranslationHelper::fr(),
    ...AboutTranslationHelper::fr(),
    ...HelpTranslationHelper::fr(),
    ...EmployeeTranslationHelper::fr(),
    ...SupervisorTranslationHelper::fr(),
    ...SmsMessageTranslationHelper::fr(),
    ...TenantTranslationHelper::fr(),
    ...SchoolTranslationHelper::fr(),
    ...AuthTranslationHelper::fr(),
    ...CallTranslationHelper::fr(),
    ...NotificationTranslationHelper::fr(),

];
