<?php

namespace Modules\FcmNotification\Helpers;

class NotificationTranslationHelper
{
    public static function en(): array
    {
        return [

            // admin notification
            'school_deleted_title' => 'A School Deleted: :name',
            'school_deleted_body' => 'The Account Associated With :user_name  Has Been Permanently Deleted.',

            'school_added_title' => 'A New School as Been Added: :name',
            'school_added_body' => 'The Status Is Pending —— Please Check The Data .',

            'contact_us_title' => 'New Contact Us',
            'contact_us_body' => 'you Have Received A New Message From The Contact Form. Please Check Message Details',


            'ad_title' => 'New Advertising',
            'ad_body' => 'you Have Advertising , Please Check Message Details',


            //school notification

            'child_added_title_school' => 'New Child Registered: :name Has Joined The Platform!',
            'child_added_body_school' => 'The Status Is Pending —— Please Check His Data.',


            'child_added_title' => 'Your child has been added.',
            'child_added_body' => 'Your child was successfully added. Now You can access on his acctivities.',


            'notification_massage' => 'notification massage',

            'child_removed_title_school' => 'Child (:name) Removed!',
            'child_removed_body_school' => 'The Child :name (Grade :age_stage) Has Been Removed From The Platform By His (:parent) ',

            'child_removed_title' => 'Your child has been removed.',
            'child_removed_body' => 'Your child was removed from your access.',


            'password_change_title' => 'Password Changed',
            'password_change_body' => 'You Password Has Been Successfully Changed , now You Can access on activity',


            'subscription_expired_title' => 'Reminder Subscription School',
            'subscription_expired_body' => 'Your Subscription for :name (Grade :age_stage) is expired . Go to Payment',


            'ad_activated_title' => 'Advertising Activation !',
            'ad_activated_body' => 'Your Ad ":name"  has been successfully activated and is now visible to users.',

            'ad_rejected_title' => 'Ad Rejected',
            'ad_rejected_body' => 'Your ad ":name" was rejected Reason: :reason .',


            'child_pickup_title' => 'Child pickup.',
            'child_pickup_body' => 'Your child is ready for pickup.',


            'parent_register_title' => 'New Parent registered: :name has joined the platform!',
            'parent_register_body' => 'The status is pending — please check his data .',


            'you_have_new_message' => 'New Message',
            'notification' => 'Notification',
            'notifications' => 'Notifications',

        ];
    }

    public static function ar(): array
    {
        return [
            "ad_title" => "إعلان جديد," ,
            "ad_body" => "لديك إعلان، يرجى التحقق من تفاصيل الرسالة" ,


            'school_deleted_title' => 'تم حذف المدرسة: :school.!"',
            'school_deleted_body' => 'تم حذف الحساب المرتبط بـ: :user_name بشكل دائم.',

            'school_added_title' => 'تمت إضافة مدرسة: :name .!"',
            'school_added_body' => 'الحالة قيد الانتظار - يرجى مراجعة البيانات.',


            'notification_massage' => 'رسالة إشعار',
            'child_removed_title_school' => 'تمت إزالة الطفل (:name)!',
            'child_removed_body_school' => 'تمت إزالة الطفل :name (:age_stage) من المنصة بواسطة :parent.',

            'child_removed_title' => 'تمت إزالة طفلك!',
            'child_removed_body' => 'تمت إزالة الطفل :name من الوصول.',

            'child_added_title' => 'تمت إضافة طفلك',
            'child_added_body' => 'تمت إضافة طفلك :name بنجاح، الآن يمكنك الوصول إلى الأنشطة.',

            'password_change_title' => 'تم تغيير كلمة المرور',
            'password_change_body' => 'تم تغيير كلمة المرور الخاصة بك بنجاح، الآن يمكنك الوصول إلى الأنشطة.',


            'subscription_expired_title' => 'تذكير باشتراك المدرسة',
            'subscription_expired_body' => 'اشتراكك لـ :name (الصف :age_stage) قد انتهى. اذهب إلى الدفع.',


            'ad_activated_title' => 'تم تفعيل إعلانك',
            'ad_activated_body' => 'تم تفعيل إعلانك ":name" بنجاح.',

            'ad_rejected_title' => 'تم رفض الإعلان',
            'ad_rejected_body' => 'تم رفض إعلانك ":name".',


            'parent_register_title' => 'تم تسجيل ولي أمر جديد: :name انضم إلى المنصة!',
            'parent_register_body' => 'الحالة قيد الانتظار - يرجى مراجعة بياناته.',

            'child_added_title_school' => 'تسجيل طفل جديد: :name انضم إلى المنصة!',
            'child_added_body_school' => 'الحالة قيد الانتظار - يرجى مراجعة بياناته.',
            'contact_us_title' => 'رسالة جديدة من تواصل معنا!',
            'contact_us_body' => 'لقد تلقيت رسالة جديدة من نموذج الاتصال. يرجى مراجعة تفاصيل الرسالة.',

            'child_pickup_title' => 'استلام الطفل',
            'child_pickup_body' => 'طفلك :name جاهز للاستلام.',

            'you_have_new_message' => 'رسالة جديدة',
            'notification' => 'إشعار',
            'notifications' => 'إشعارات',

        ];
    }

    public static function fr(): array
    {
        return [

            'school_deleted_title' => 'Une école a été supprimée : :school.!"',
            'school_deleted_body' => 'Le compte associé à :user_name a été supprimé définitivement.',

            'school_added_title' => 'Une école a été ajoutée : :name .!"',
            'school_added_body' => 'Le statut est en attente - Veuillez vérifier les données.',


            'notification_massage' => 'Message de notification',
            'child_removed_title_school' => 'Enfant (:name) retiré !',
            'child_removed_body_school' => 'L\'enfant :name (:age_stage) a été retiré de la plateforme par son :parent.',

            'child_removed_title' => 'Votre enfant a été retiré !',
            'child_removed_body' => 'L\'accès de l\'enfant :name a été retiré.',

            'child_added_title' => 'Votre enfant a été ajouté',
            'child_added_body' => 'Votre enfant :name a été ajouté avec succès, vous pouvez maintenant accéder aux activités.',

            'password_change_title' => 'Mot de passe modifié',
            'password_change_body' => 'Votre mot de passe a été modifié avec succès, vous pouvez maintenant accéder aux activités.',


            'subscription_expired_title' => 'Rappel d\'abonnement d\'école',
            'subscription_expired_body' => 'Votre abonnement pour :name (Niveau :age_stage) a expiré. Allez à la page de paiement.',


            'ad_activated_title' => 'Votre annonce a été activée',
            'ad_activated_body' => 'Votre annonce ":name" a été activée avec succès.',

            'ad_rejected_title' => 'Annonce rejetée',
            'ad_rejected_body' => 'Votre annonce ":name" a été rejetée.',


            'child_added_title_school' => 'Nouvel enfant inscrit : :name a rejoint la plateforme !',
            'child_added_body_school' => 'Le statut est en attente - Veuillez vérifier ses données.',
            'contact_us_title' => 'Nouveau contact !',
            'contact_us_body' => 'Vous avez reçu un nouveau message du formulaire de contact. Veuillez vérifier les détails du message.',

            'child_pickup_title' => 'Récupération de l\'enfant',
            'child_pickup_body' => 'Votre enfant :name est prêt à être récupéré.',

            'you_have_new_message' => 'Nouveau message',
            'notification' => 'Notification',
            'notifications' => 'Notifications',

        ];
    }
}
