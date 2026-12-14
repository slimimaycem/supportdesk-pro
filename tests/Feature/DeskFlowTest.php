<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\StatusLog;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function makeTicket(User $requester, ?User $agent = null): Ticket
{
    $category = Category::firstOrCreate(['name' => 'Assistance']);

    return Ticket::create([
        'requester_id' => $requester->id,
        'assigned_agent_id' => $agent?->id,
        'category_id' => $category->id,
        'title' => 'Accès au réseau',
        'description' => 'La connexion est indisponible.',
        'priority' => 'medium',
        'status' => 'open',
    ]);
}

it('registers new accounts as clients only', function () {
    $this->post(route('register.store'), [
        'name' => 'Camille Test',
        'email' => 'camille@example.test',
        'password' => 'VerySecurePass123',
        'password_confirmation' => 'VerySecurePass123',
        'role' => 'admin',
    ])->assertRedirect(route('dashboard'));

    expect(User::where('email', 'camille@example.test')->value('role'))->toBe('client');
});

it('requires ticket subjects to contain at least twenty characters', function () {
    $client = User::factory()->create(['role' => 'client']);
    $category = Category::create(['name' => 'Assistance']);

    $this->actingAs($client)->from(route('tickets.create'))->post(route('tickets.store'), [
        'title' => 'Problème PC',
        'description' => 'Mon poste de travail ne démarre plus.',
        'category_id' => $category->id,
        'priority' => 'medium',
    ])->assertSessionHasErrors('title');
});

it('creates a support ticket with the selected category and priority', function () {
    $client = User::factory()->create(['role' => 'client']);
    $category = Category::create(['name' => 'Réseau']);

    $this->actingAs($client)->get(route('tickets.create'))->assertOk()
        ->assertSee('Pour mieux vous aider')
        ->assertSee('name="priority"', false);

    $response = $this->post(route('tickets.store'), [
        'title' => 'Connexion VPN indisponible au bureau',
        'description' => 'Le VPN ne répond plus depuis ce matin.',
        'category_id' => $category->id,
        'priority' => 'urgent',
    ]);

    $ticket = Ticket::where('title', 'Connexion VPN indisponible au bureau')->firstOrFail();

    $response->assertRedirect(route('tickets.show', $ticket))
        ->assertSessionHas('success');
    expect($ticket->requester_id)->toBe($client->id)
        ->and($ticket->category_id)->toBe($category->id)
        ->and($ticket->priority)->toBe('urgent')
        ->and($ticket->status)->toBe('open');
});

it('keeps client ticket access limited to tickets they requested', function () {
    $client = User::factory()->create(['role' => 'client']);
    $otherClient = User::factory()->create(['role' => 'client']);
    $ownTicket = makeTicket($client);
    $otherTicket = makeTicket($otherClient);

    $this->actingAs($client)->get(route('tickets.index'))
        ->assertOk()->assertSee($ownTicket->reference)->assertDontSee($otherTicket->reference);
    $this->actingAs($client)->get(route('tickets.show', $otherTicket))->assertForbidden();
});

it('preserves ticket filters and offers useful actions for an empty result', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $agent = User::factory()->create(['role' => 'agent']);
    $ownTicket = makeTicket($admin, $agent);
    $ownTicket->update([
        'title' => 'VPN indisponible sur le poste principal',
        'priority' => 'urgent',
        'status' => 'pending',
    ]);
    $otherTicket = makeTicket(User::factory()->create(['role' => 'client']), $agent);

    $filters = [
        'scope' => 'mine',
        'q' => 'VPN',
        'status' => 'pending',
        'priority' => 'urgent',
        'category' => $ownTicket->category_id,
        'agent' => $agent->id,
    ];

    $this->actingAs($admin)->get(route('tickets.index', $filters))
        ->assertOk()
        ->assertSee($ownTicket->reference)
        ->assertDontSee($otherTicket->reference)
        ->assertSee('value="pending" selected', false)
        ->assertSee('Exporter CSV');

    $this->get(route('tickets.export', $filters))
        ->assertOk()
        ->assertHeader('content-type', 'text/csv; charset=UTF-8');

    $this->get(route('tickets.index', ['scope' => 'mine', 'q' => 'aucun-resultat']))
        ->assertOk()
        ->assertSee('Aucun ticket trouvé')
        ->assertSee('Réinitialiser les filtres')
        ->assertSee('Nouvelle demande')
        ->assertSee(route('tickets.index', ['scope' => 'mine']), false);
});

it('hides internal notes from clients and rejects attempts to add one', function () {
    $client = User::factory()->create(['role' => 'client']);
    $agent = User::factory()->create(['role' => 'agent']);
    $ticket = makeTicket($client, $agent);
    Comment::create(['ticket_id' => $ticket->id, 'user_id' => $agent->id, 'body' => 'Visible response', 'is_internal' => false]);
    Comment::create(['ticket_id' => $ticket->id, 'user_id' => $agent->id, 'body' => 'Confidentiel équipe', 'is_internal' => true]);

    $this->actingAs($client)->get(route('tickets.show', $ticket))
        ->assertOk()->assertSee('Visible response')->assertDontSee('Confidentiel équipe');
    $this->actingAs($client)->post(route('tickets.comments.store', $ticket), [
        'body' => 'Tentative de note privée',
        'is_internal' => true,
    ])->assertForbidden();
});

it('allows an assigned agent to update a ticket but not reassign it', function () {
    $client = User::factory()->create(['role' => 'client']);
    $agent = User::factory()->create(['role' => 'agent']);
    $anotherAgent = User::factory()->create(['role' => 'agent']);
    $ticket = makeTicket($client, $agent);

    $this->actingAs($agent)->patch(route('tickets.update', $ticket), ['status' => 'in_progress'])
        ->assertRedirect();
    expect($ticket->fresh()->status)->toBe('in_progress');

    $this->actingAs($agent)->patch(route('tickets.update', $ticket), ['assigned_agent_id' => $anotherAgent->id])
        ->assertForbidden();
    expect($ticket->fresh()->assigned_agent_id)->toBe($agent->id);
});

it('keeps administration routes unavailable to agents', function () {
    $agent = User::factory()->create(['role' => 'agent']);

    $this->actingAs($agent)->get(route('users.index'))->assertForbidden();
    $this->actingAs($agent)->post(route('users.store'), [])->assertForbidden();
    $this->actingAs($agent)->delete(route('users.destroy', User::factory()->create()))->assertForbidden();
    $this->actingAs($agent)->get(route('categories.index'))->assertForbidden();
});

it('allows administrators to create active and inactive accounts with a selected role', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get(route('users.index'))
        ->assertOk()
        ->assertSee('Créer un compte')
        ->assertSee('Mot de passe provisoire');

    $this->post(route('users.store'), [
        'name' => 'Nora Agent',
        'email' => 'nora@example.test',
        'role' => 'agent',
        'password' => 'TemporaryPass123',
        'password_confirmation' => 'TemporaryPass123',
        'is_active' => '1',
    ])->assertRedirect(route('users.index', ['role' => 'agent']))
        ->assertSessionHas('success');

    $createdUser = User::where('email', 'nora@example.test')->firstOrFail();
    expect($createdUser->name)->toBe('Nora Agent')
        ->and($createdUser->role)->toBe('agent')
        ->and($createdUser->is_active)->toBeTrue()
        ->and(Hash::check('TemporaryPass123', $createdUser->password))->toBeTrue();

    $this->post(route('users.store'), [
        'name' => 'Compte suspendu',
        'email' => 'suspendu@example.test',
        'role' => 'client',
        'password' => 'TemporaryPass123',
        'password_confirmation' => 'TemporaryPass123',
        'is_active' => '0',
    ])->assertRedirect(route('users.index', ['role' => 'client']));

    expect(User::where('email', 'suspendu@example.test')->value('is_active'))->toBeFalse();
});

it('rejects invalid account creation without persisting an account', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->post(route('users.store'), [
        'name' => 'Duplicate User',
        'email' => $admin->email,
        'role' => 'superadmin',
        'password' => 'short',
        'password_confirmation' => 'different',
        'is_active' => '1',
    ])->assertSessionHasErrors(['email', 'role', 'password']);

    expect(User::where('name', 'Duplicate User')->exists())->toBeFalse();
});

it('only deletes accounts without support history and protects the signed-in account', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $unusedClient = User::factory()->create(['role' => 'client']);
    $clientWithTicket = User::factory()->create(['role' => 'client']);
    makeTicket($clientWithTicket);
    $assignedAgent = User::factory()->create(['role' => 'agent']);
    makeTicket(User::factory()->create(['role' => 'client']), $assignedAgent);
    $commentAuthor = User::factory()->create(['role' => 'client']);
    $commentTicket = makeTicket(User::factory()->create(['role' => 'client']));
    Comment::create([
        'ticket_id' => $commentTicket->id,
        'user_id' => $commentAuthor->id,
        'body' => 'Réponse conservée dans l’historique.',
    ]);
    $articleAuthor = User::factory()->create(['role' => 'admin']);
    Article::create([
        'author_id' => $articleAuthor->id,
        'title' => 'Guide interne',
        'slug' => 'guide-interne',
        'body' => 'Contenu du guide.',
        'status' => 'draft',
    ]);
    $logAuthor = User::factory()->create(['role' => 'agent']);
    $logTicket = makeTicket(User::factory()->create(['role' => 'client']));
    StatusLog::create([
        'ticket_id' => $logTicket->id,
        'user_id' => $logAuthor->id,
        'event' => 'updated',
        'new_value' => 'Ticket mis à jour',
    ]);

    $this->actingAs($admin)->delete(route('users.destroy', $clientWithTicket))
        ->assertSessionHasErrors('user');
    expect(User::whereKey($clientWithTicket->id)->exists())->toBeTrue();

    foreach ([$assignedAgent, $commentAuthor, $articleAuthor, $logAuthor] as $userWithHistory) {
        $this->delete(route('users.destroy', $userWithHistory))
            ->assertSessionHasErrors('user');
        expect(User::whereKey($userWithHistory->id)->exists())->toBeTrue();
    }

    $this->delete(route('users.destroy', $admin))
        ->assertSessionHasErrors('user');
    expect(User::whereKey($admin->id)->exists())->toBeTrue();

    $this->delete(route('users.destroy', $unusedClient))
        ->assertRedirect(route('users.index'))
        ->assertSessionHas('success');
    expect(User::whereKey($unusedClient->id)->exists())->toBeFalse();
});

it('keeps an active administrator when another administrator changes roles', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $anotherAdmin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->patch(route('users.update', $admin), [
        'role' => 'client',
        'is_active' => '1',
    ])->assertStatus(422);

    expect($admin->fresh()->role)->toBe('admin')
        ->and($admin->fresh()->is_active)->toBeTrue();

    $this->patch(route('users.update', $anotherAdmin), [
        'role' => 'client',
        'is_active' => '1',
    ])->assertRedirect();

    expect(User::where('role', 'admin')->where('is_active', true)->count())->toBe(1);
});

it('shows published knowledge base articles publicly and keeps article management admin-only', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $client = User::factory()->create(['role' => 'client']);
    $published = Article::create([
        'author_id' => $admin->id,
        'title' => 'Se connecter au réseau',
        'slug' => 'se-connecter-au-reseau',
        'excerpt' => 'Les étapes de connexion au réseau du bureau.',
        'body' => "Étape 1 : ouvrez les paramètres réseau.\nÉtape 2 : sélectionnez le réseau du bureau.",
        'status' => 'published',
        'published_at' => now(),
    ]);
    $draft = Article::create([
        'author_id' => $admin->id,
        'title' => 'Guide interne en préparation',
        'slug' => 'guide-interne-en-preparation',
        'body' => 'Contenu non publié.',
        'status' => 'draft',
    ]);

    $this->actingAs($client)->get(route('articles.index'))
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee($draft->title);
    $this->get(route('articles.show', $published))
        ->assertOk()
        ->assertSee('Étape 1 : ouvrez les paramètres réseau.');
    $this->get(route('articles.show', $draft))->assertNotFound();
    $this->get(route('articles.manage'))->assertForbidden();

    $this->actingAs($admin)->get(route('articles.manage'))
        ->assertOk()
        ->assertSee($draft->title)
        ->assertSee('Nouvel article');
    $this->get(route('articles.create'))
        ->assertOk()
        ->assertSee('Créer un article')
        ->assertSee('30 000 caractères maximum');
});

it('allows administrators to publish a knowledge base article with the existing form fields', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->post(route('articles.store'), [
        'title' => 'Configurer l’accès distant',
        'excerpt' => 'Les étapes de connexion au réseau à distance.',
        'body' => "Étape 1 : ouvrez votre client VPN.\nÉtape 2 : connectez-vous.",
        'status' => 'published',
    ])->assertRedirect(route('articles.manage'))
        ->assertSessionHas('success');

    $article = Article::where('title', 'Configurer l’accès distant')->firstOrFail();
    expect($article->author_id)->toBe($admin->id)
        ->and($article->status)->toBe('published')
        ->and($article->slug)->not->toBeEmpty()
        ->and($article->published_at)->not->toBeNull();
});

it('renders dashboard, reports, profile, and settings for the right roles', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($admin)->get(route('dashboard'))->assertOk()
        ->assertSee('Statistiques des tickets')
        ->assertSee('Par catégorie')
        ->assertSee('Tickets urgents')
        ->assertSee('Tickets récents')
        ->assertSee('Répartition par priorité');
    $this->get(route('reports.index'))->assertOk()
        ->assertSee('Tendance des demandes')
        ->assertSee('value="30" selected', false);
    $this->get(route('reports.index', ['period' => 7]))->assertOk()
        ->assertSee('value="7" selected', false)
        ->assertSee('Créations regroupées par intervalle · 7 jours');
    $this->get(route('profile.edit'))->assertOk()->assertSee('Mon profil');
    $this->get(route('settings.index'))->assertOk()->assertSee('Paramètres');

    $client = User::factory()->create(['role' => 'client']);
    $this->actingAs($client)->get(route('reports.index'))->assertForbidden();
});

it('limits the urgent dashboard queue to tickets visible to the signed-in user', function () {
    $client = User::factory()->create(['role' => 'client']);
    $otherClient = User::factory()->create(['role' => 'client']);
    $ownUrgentTicket = makeTicket($client);
    $ownUrgentTicket->update(['priority' => 'urgent']);
    $otherUrgentTicket = makeTicket($otherClient);
    $otherUrgentTicket->update(['priority' => 'urgent']);

    $this->actingAs($client)->get(route('dashboard'))->assertOk()
        ->assertSee($ownUrgentTicket->reference)
        ->assertDontSee($otherUrgentTicket->reference);
});

it('returns only public ticket data through the Sanctum API', function () {
    $client = User::factory()->create(['role' => 'client']);
    $agent = User::factory()->create(['role' => 'agent']);
    $ticket = makeTicket($client, $agent);
    Comment::create(['ticket_id' => $ticket->id, 'user_id' => $agent->id, 'body' => 'Réponse publique API', 'is_internal' => false]);
    Comment::create(['ticket_id' => $ticket->id, 'user_id' => $agent->id, 'body' => 'Note réservée à l’équipe', 'is_internal' => true]);

    $login = $this->postJson('/api/v1/auth/login', [
        'email' => $client->email,
        'password' => 'password',
        'device_name' => 'tests',
    ])->assertOk()->assertJsonPath('user.role', 'client');

    $this->withToken($login->json('token'))->getJson('/api/v1/tickets/'.$ticket->id)
        ->assertOk()->assertJsonPath('data.reference', $ticket->reference)
        ->assertJsonFragment(['body' => 'Réponse publique API'])
        ->assertJsonMissing(['body' => 'Note réservée à l’équipe'])
        ->assertJsonMissingPath('data.requester.email');
});

it('creates tickets and public comments through the API with correct response codes', function () {
    $client = User::factory()->create(['role' => 'client']);
    $category = Category::create(['name' => 'Réseau']);
    $login = $this->postJson('/api/v1/auth/login', [
        'email' => $client->email,
        'password' => 'password',
        'device_name' => 'tests',
    ])->assertOk();
    $token = $login->json('token');

    $created = $this->withToken($token)->postJson('/api/v1/tickets', [
        'title' => 'Connexion VPN indisponible',
        'description' => 'La connexion VPN ne répond plus.',
        'category_id' => $category->id,
        'priority' => 'urgent',
    ])->assertCreated()->assertJsonPath('data.status', 'open');

    $ticketId = $created->json('data.id');
    $this->withToken($token)->postJson("/api/v1/tickets/{$ticketId}/comments", [
        'body' => 'Le problème continue.',
    ])->assertCreated()->assertJsonPath('data.body', 'Le problème continue.');

    $this->withToken($token)->postJson("/api/v1/tickets/{$ticketId}/comments", [
        'body' => 'Note interne refusée',
        'is_internal' => true,
    ])->assertForbidden();
});

it('creates realistic demonstration accounts and tickets', function () {
    $this->seed();

    expect(User::where('role', 'admin')->count())->toBe(1)
        ->and(User::where('role', 'agent')->count())->toBe(3)
        ->and(User::where('role', 'client')->count())->toBe(5)
        ->and(Ticket::count())->toBeGreaterThanOrEqual(20);
});
