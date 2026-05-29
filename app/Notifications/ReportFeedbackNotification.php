<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use App\Models\Rapport;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ReportFeedbackNotification extends Notification
{
    use Queueable;

    protected $rapport;

    // Le constructeur reçoit le rapport mis à jour
    public function __construct(Rapport $rapport)
    {
        $this->rapport = $rapport;
    }

    // On définit les canaux (Mail + Cloche sur le site)
    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Contenu du Mail envoyé au stagiaire (Rendu HTML Fixé)
     */
    public function toMail($notifiable): MailMessage
    {
        $statut = $this->rapport->statut; // 'valide' ou 'rejete' / 'correction'
        $estValide = in_array($statut, ['valide', 'validé']);

        $subject = $estValide ? "✅ Votre rapport de stage a été validé !" : "⚠️ Correction requise sur votre rapport de stage";
        $greeting = "Bonjour " . $notifiable->name . ",";

        // Style de couleur dynamique pour le statut dans le mail
        $statutCouleur = $estValide ? '#10B981' : '#F59E0B';
        $statutTexte = $estValide ? 'VALIDÉ' : 'CORRECTION DEMANDÉE';
        $commentaire = $this->rapport->feedback ?? 'Aucun commentaire laissé.';
        $dateRapport = \Carbon\Carbon::parse($this->rapport->date)->format('d/m/Y');

        // Isolation des lignes pour la vue
        $introLines = [
            "Votre rapport journalier du <strong>{$dateRapport}</strong> a été examiné par l'administrateur.",
            "Statut : <strong style='color: {$statutCouleur};'>{$statutTexte}</strong>",
            "Commentaire de l'encadrant : <em>\"{$commentaire}\"</em>"
        ];

        $actionText = 'Voir mon rapport';
        $actionUrl = url('/stagiaire/rapports/' . $this->rapport->id);
        $outroLines = ['Merci de votre assiduité et de votre réactivité !'];

        // Envoi direct à la vue personnalisée sans passer par le parseur Markdown
        return (new MailMessage)
            ->subject($subject)
            ->view('vendor.notifications.email', [
                'greeting'   => $greeting,
                'introLines' => $introLines,
                'actionText' => $actionText,
                'actionUrl'  => $actionUrl,
                'outroLines' => $outroLines,
                'level'      => $estValide ? 'success' : 'error',
                'salutation' => "Cordialement,<br><span style='color: #4F46E5;'>L'équipe MyIntern</span>"
            ]);
    }

    /**
     * Contenu stocké en BDD pour la cloche de notifications du site (Dashboard Stagiaire)
     */
    public function toArray($notifiable): array
    {
        $estValide = $this->rapport->statut === 'valide' || $this->rapport->statut === 'validé';

        $title = $estValide ? 'Rapport validé ! ✅' : 'Correction demandée ⚠️';

        return [
            'type' => 'rapport', // Flux rapport pour le stagiaire
            'type_notification' => 'feedback_rapport',
            'title' => $title,
            'message' => "Votre rapport du " . \Carbon\Carbon::parse($this->rapport->date)->format('d/m/Y') . " a été examiné.",
            'feedback' => $this->rapport->feedback ?? 'Aucun commentaire laissé.',
            'statut' => $estValide ? 'valide' : 'correction', // Aligné sur la condition de ton dashboard
            'icon' => $estValide ? 'check' : 'refresh-cw',
            'action_url' => '/stagiaire/rapports/' . $this->rapport->id,
            'rapport_id' => $this->rapport->id,
        ];
    }
}
