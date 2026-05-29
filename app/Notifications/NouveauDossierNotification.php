<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage; // Import indispensable !
use App\Models\Dossier;
use App\Models\User;

class NouveauDossierNotification extends Notification
{
    use Queueable;

    protected $stagiaire;
    protected $dossier;
    protected $typeAction;

    public function __construct(User $stagiaire, Dossier $dossier, string $typeAction = 'creation')
    {
        $this->stagiaire = $stagiaire;
        $this->dossier = $dossier;
        $this->typeAction = $typeAction;
    }

    /**
     * Détermine les canaux d'envoi (Base de données + Email)
     */
    public function via($notifiable): array
    {
        // On envoie en base de données ET par mail à l'admin
        return ['database', 'mail'];
    }

    /**
     * Génère l'e-mail reçu par l'administrateur (Rendu HTML Fixé)
     */
    public function toMail($notifiable): MailMessage
    {
        $estModification = $this->typeAction === 'modification';
        $email = new MailMessage;

        // 1. Préparation des variables selon le type d'action (Création ou Correction)
        if ($estModification) {
            $subject = "📝 Dossier corrigé : {$this->stagiaire->name}";
            $greeting = "Bonjour Admin,";
            $introLines = [
                "Le stagiaire <strong style='color: #4F46E5;'>{$this->stagiaire->name}</strong> a mis à jour et corrigé son dossier d'inscription suite à un précédent refus.",
                "Le dossier est repassé en attente de relecture."
            ];
            $actionText = "Examiner le dossier corrigé";
            $outroLines = ["Merci de vérifier les modifications pour valider ou rejeter son accès."];
            $level = 'default';
        } else {
            // Cas d'une nouvelle création de dossier
            $subject = "📁 Nouveau dossier soumis : {$this->stagiaire->name}";
            $greeting = "Bonjour Admin,";
            $introLines = [
                "Un nouveau dossier d'inscription a été soumis sur la plateforme MyIntern.",
                "Le candidat <strong style='color: #4F46E5;'>{$this->stagiaire->name}</strong> attend la validation de ses documents."
            ];
            $actionText = "Voir le dossier du candidat";
            $outroLines = ["Une action de votre part est requise pour étudier ce profil."];
            $level = 'default';
        }

        $actionUrl = url('/admin/dossiers/' . $this->dossier->id);

        // 2. Envoi direct à la vue personnalisée épurée
        return $email
            ->subject($subject)
            ->view('vendor.notifications.email', [
                'greeting'   => $greeting,
                'introLines' => $introLines,
                'actionText' => $actionText,
                'actionUrl'  => $actionUrl,
                'outroLines' => $outroLines,
                'level'      => $level,
                'salutation' => "Cordialement,<br><span style='color: #4F46E5;'>L'équipe MyIntern</span>"
            ]);
    }

    /**
     * Données stockées en Base de données (pour la topbar Admin)
     */
    public function toArray($notifiable): array
    {
        $estModification = $this->typeAction === 'modification';

        $title = $estModification ? 'Dossier corrigé 📝' : 'Nouveau dossier 📁';
        $message = $estModification
            ? $this->stagiaire->name . " a mis à jour et corrigé son dossier d'inscription."
            : $this->stagiaire->name . " a soumis un nouveau dossier d'inscription.";

        return [
            'type' => 'dossier',
            'type_notification' => 'gestion_dossier',
            'title' => $title,
            'message' => $message,
            'feedback' => $estModification ? 'À relire pour validation.' : 'Nouveau candidat en attente.',
            'statut' => 'en_cours',
            'icon' => 'folder-open',
            'action_url' => '/admin/dossiers/' . $this->dossier->id,
            'stagiaire_id' => $this->stagiaire->id
        ];
    }
}
