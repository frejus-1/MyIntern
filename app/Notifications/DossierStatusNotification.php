<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Dossier;

class DossierStatusNotification extends Notification
{
    use Queueable;

    protected $dossier;

    public function __construct(Dossier $dossier)
    {
        $this->dossier = $dossier;
    }

    /**
     * Détermine les canaux d'envoi (Base de données + Email)
     */
    public function via($notifiable): array
    {
        $channels = ['database'];

        // On ajoute le canal 'mail' uniquement si le dossier est accepté ou rejeté
        if (in_array($this->dossier->statut, ['accepte', 'rejete'])) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * Génère l'e-mail reçu par le stagiaire (Rendu HTML Fixé)
     */
    public function toMail($notifiable): MailMessage
    {
        $stagiaireName = $notifiable->name ?? 'Stagiaire';
        $email = new MailMessage;

        // 1. Préparation des variables selon l'état du dossier
        if ($this->dossier->statut === 'accepte') {
            $subject = "🎉 Votre dossier d'inscription a été accepté !";
            $greeting = "Bonjour {$stagiaireName},";
            $introLines = [
                "Excellente nouvelle ! Votre dossier a été validé par notre équipe.",
                "Un administrateur va désormais pouvoir procéder à l'activation définitive de votre compte MyIntern."
            ];
            $actionText = "Accéder à mon espace MyIntern";
            $actionUrl = url('/dossier');
            $outroLines = ["Félicitations, votre profil est parfaitement conforme ! À très vite."];
            $level = 'success'; // Sera traduit en couleur par défaut sécurisée
        } elseif ($this->dossier->statut === 'rejete') {
            $motif = $this->dossier->motif_rejet ?? 'Non spécifié';
            $subject = "❌ Action requise : Dossier d'inscription refusé";
            $greeting = "Bonjour {$stagiaireName},";
            $introLines = [
                "Après étude de votre dossier d'inscription, celui-ci a été refusé car il nécessite des corrections.",
                "<strong style='color: #dc2626;'>Motif du refus :</strong> {$motif}"
            ];
            $actionText = "Corriger mon dossier";
            $actionUrl = url('/dossier');
            $outroLines = ["Merci de mettre à jour les informations ou pièces manquantes pour que nous puissions réexaminer votre demande."];
            $level = 'error';
        } else {
            $subject = "Mise à jour de votre dossier";
            $greeting = "Bonjour,";
            $introLines = ["Votre dossier a changé de statut."];
            $actionText = null;
            $actionUrl = null;
            $outroLines = [];
            $level = 'primary';
        }

        // 2. Envoi direct sans risques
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
     * Données stockées en Base de données (pour le système de topbar)
     */
    public function toArray($notifiable): array
    {
        $stagiaireName = $this->dossier->user ? $this->dossier->user->name : 'Un stagiaire';

        if ($this->dossier->statut === 'accepte') {
            $title = "Dossier d'inscription accepté ! 🎉";
            $messageStagiaire = "Excellente nouvelle ! Votre dossier a été validé. Un administrateur va pouvoir activer votre compte.";
            $messageAdmin = "Le dossier de {$stagiaireName} a été accepté.";
            $feedback = "Félicitations, votre profil est conforme.";
            $statut = "valide";
            $icon = "check-circle";
        } elseif ($this->dossier->statut === 'rejete') {
            $title = "Dossier d'inscription refusé ❌";
            $messageStagiaire = "Votre dossier nécessite des corrections.";
            $messageAdmin = "Le dossier de {$stagiaireName} a été rejeté.";
            $feedback = "Motif : " . ($this->dossier->motif_rejet ?? 'Non spécifié');
            $statut = "refuse";
            $icon = "alert-triangle";
        } else {
            $title = "Dossier mis en réexamen 🔄";
            $messageStagiaire = "Votre dossier est repassé en cours d'étude par l'équipe pédagogique.";
            $messageAdmin = "Le dossier de {$stagiaireName} a été remis en attente.";
            $feedback = "En attente de relecture.";
            $statut = "en_cours";
            $icon = "refresh-cw";
        }

        return [
            'type' => 'dossier',
            'type_notification' => 'statut_dossier',
            'title' => $title,
            'message' => $messageAdmin,
            'message_stagiaire' => $messageStagiaire,
            'feedback' => $feedback,
            'statut' => $statut,
            'icon' => $icon,
            'action_url' => '/dossier',
            'dossier_id' => $this->dossier->id
        ];
    }
}
