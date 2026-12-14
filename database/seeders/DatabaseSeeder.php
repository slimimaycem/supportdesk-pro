<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\StatusLog;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Deskflow!2026');
        $admin = User::updateOrCreate(['email' => 'admin@deskflow.test'], ['name' => 'Slimi Maycem', 'password' => $password, 'role' => 'admin', 'is_active' => true]);
        $agents = collect([
            ['name' => 'Thomas Bernard', 'email' => 'thomas@deskflow.test'],
            ['name' => 'Léa Petit', 'email' => 'lea@deskflow.test'],
            ['name' => 'Yanis Robert', 'email' => 'yanis@deskflow.test'],
        ])->map(fn (array $agent) => User::updateOrCreate(['email' => $agent['email']], [...$agent, 'password' => $password, 'role' => 'agent', 'is_active' => true]));
        $clients = collect([
            ['name' => 'Sophie Martin', 'email' => 'sophie@atelier.test'],
            ['name' => 'Lucas Dubois', 'email' => 'lucas@atelier.test'],
            ['name' => 'Emma Laurent', 'email' => 'emma@atelier.test'],
            ['name' => 'Nathan Michel', 'email' => 'nathan@atelier.test'],
            ['name' => 'Inès Garcia', 'email' => 'ines@atelier.test'],
        ])->map(fn (array $client) => User::updateOrCreate(['email' => $client['email']], [...$client, 'password' => $password, 'role' => 'client', 'is_active' => true]));

        $categories = collect([
            ['name' => 'Postes de travail', 'description' => 'Ordinateurs, écrans et périphériques', 'color' => '#2563eb'],
            ['name' => 'Réseau & accès', 'description' => 'Connexion, Wi-Fi et accès aux outils', 'color' => '#0f766e'],
            ['name' => 'Logiciels', 'description' => 'Applications métiers et licences', 'color' => '#7c3aed'],
            ['name' => 'Messagerie', 'description' => 'E-mail, calendrier et visioconférence', 'color' => '#d97706'],
            ['name' => 'Sécurité', 'description' => 'Mots de passe et signalements de sécurité', 'color' => '#dc2626'],
        ])->map(fn (array $category) => Category::updateOrCreate(['name' => $category['name']], $category));

        $titles = [
            'Impossible de se connecter au Wi-Fi du bureau',
            'Accès à mon compte de messagerie bloqué',
            'Installation de la nouvelle suite bureautique',
            'Mon écran externe ne détecte plus le portable',
            'Demande de réinitialisation de mot de passe',
            'Le VPN se déconnecte régulièrement',
            'Créer un accès pour le nouvel arrivant',
            'Ordinateur particulièrement lent depuis hier',
            'Erreur lors de l’impression du devis',
            'Mise à jour du logiciel de comptabilité',
            'Récupération d’un fichier supprimé par erreur',
            'Caméra non détectée en visioconférence',
            'Demande d’un deuxième écran',
            'Suspicion de courriel frauduleux',
            'Accès au dossier partagé de l’équipe',
            'Configurer la signature e-mail',
            'Clavier sans fil qui ne répond plus',
            'Application métier indisponible',
            'Synchronisation du calendrier en retard',
            'Connexion impossible après changement de téléphone',
            'Vérifier les sauvegardes du poste',
            'Droits d’accès au nouvel espace projet',
            'Son absent pendant les réunions',
            'Demande de prêt d’un ordinateur portable',
        ];
        $statuses = ['open', 'in_progress', 'pending', 'resolved', 'closed'];
        $priorities = ['low', 'medium', 'medium', 'urgent'];

        foreach ($titles as $index => $title) {
            $status = $statuses[$index % count($statuses)];
            $createdAt = now()->subDays(1 + (($index * 3) % 25))->subHours($index % 8);
            $reference = 'DF-DEMO-'.str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
            $ticket = Ticket::updateOrCreate(['reference' => $reference], [
                'requester_id' => $clients[$index % $clients->count()]->id,
                'assigned_agent_id' => $agents[$index % $agents->count()]->id,
                'category_id' => $categories[$index % $categories->count()]->id,
                'title' => $title,
                'description' => 'Bonjour, je rencontre ce problème dans le cadre de mon travail. Pouvez-vous m’aider à le résoudre ? Le souci est apparu récemment et bloque une partie de mon activité.',
                'priority' => $priorities[$index % count($priorities)],
                'status' => $status,
                'due_at' => $index % 4 === 0 ? now()->subHours(6 + $index) : now()->addDays(1 + ($index % 4)),
                'resolved_at' => in_array($status, ['resolved', 'closed'], true) ? $createdAt->copy()->addHours(4 + ($index % 20)) : null,
                'closed_at' => $status === 'closed' ? $createdAt->copy()->addDays(1) : null,
            ]);
            $ticket->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt->copy()->addHours(2 + ($index % 5))])->saveQuietly();
            StatusLog::firstOrCreate(
                ['ticket_id' => $ticket->id, 'event' => 'created'],
                ['user_id' => $admin->id, 'new_value' => 'Ticket de démonstration créé', 'created_at' => $createdAt, 'updated_at' => $createdAt],
            );
            Comment::firstOrCreate(
                ['ticket_id' => $ticket->id, 'user_id' => $ticket->requester_id, 'body' => 'Bonjour, merci de prendre en charge ma demande.'],
                ['is_internal' => false, 'created_at' => $createdAt->copy()->addMinutes(15), 'updated_at' => $createdAt->copy()->addMinutes(15)],
            );
            if ($index % 3 === 0) {
                Comment::firstOrCreate(
                    ['ticket_id' => $ticket->id, 'user_id' => $ticket->assigned_agent_id, 'body' => 'Diagnostic initial effectué, je poursuis la vérification.'],
                    ['is_internal' => true, 'created_at' => $createdAt->copy()->addHour(), 'updated_at' => $createdAt->copy()->addHour()],
                );
            }
        }

        foreach ([
            ['Bien démarrer avec votre compte', 'Les premières étapes pour sécuriser et configurer votre compte professionnel.'],
            ['Se connecter au Wi-Fi et au VPN', 'Retrouvez les étapes de connexion au réseau du bureau et à distance.'],
            ['Protéger votre compte avec un mot de passe robuste', 'Choisissez une phrase secrète unique et ne la partagez jamais.'],
            ['Signaler un e-mail suspect', 'Ne cliquez pas sur les liens et transmettez le message à l’équipe support.'],
            ['Préparer une demande de support efficace', 'Ajoutez le contexte, les étapes déjà tentées et une capture si elle ne contient aucune donnée sensible.'],
            ['Accéder aux dossiers partagés', 'Les droits sont accordés selon votre équipe et votre espace de travail.'],
        ] as [$title, $body]) {
            Article::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($title)], [
                'author_id' => $admin->id,
                'title' => $title,
                'excerpt' => $body,
                'body' => $body."\n\nSi le problème persiste, créez un ticket dans SupportDesk Pro. Notre équipe vous répondra dès que possible.",
                'status' => 'published',
                'published_at' => now()->subDays(rand(1, 50)),
            ]);
        }
    }
}
