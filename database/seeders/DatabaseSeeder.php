<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ForumReply;
use App\Models\ForumTopic;
use App\Models\Game;
use App\Models\Platform;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::firstOrCreate([], [
            'site_name' => 'JV237',
            'tagline' => "le site d'actualité des jeux vidéo & tech",
            'meta_description' => 'Toute l’actualité des jeux vidéo, tests notés sur 20, astuces, vidéos et forums communautaires.',
            'social_youtube' => 'https://youtube.com',
            'social_twitch' => 'https://twitch.tv',
            'social_twitter' => 'https://x.com',
            'social_instagram' => 'https://instagram.com',
        ]);

        Admin::firstOrCreate(
            ['email' => 'admin@jv237.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
            ]
        );

        $editor = User::firstOrCreate(
            ['email' => 'redaction@jv237.com'],
            [
                'name' => 'Alex Mercier',
                'username' => 'alex_redac',
                'password' => Hash::make('password'),
                'rank_title' => 'Rédacteur en Chef',
                'xp' => 4200,
                'bio' => 'Journaliste spécialisé RPG, action-aventure et hardware PC.',
            ]
        );

        $player = User::firstOrCreate(
            ['email' => 'joueur@jv237.com'],
            [
                'name' => 'Kylian237',
                'username' => 'kylian237',
                'password' => Hash::make('password'),
                'rank_title' => 'Vétéran',
                'xp' => 1450,
            ]
        );

        $platforms = [
            ['name' => 'PC', 'slug' => 'pc', 'color' => '#0b495e', 'order' => 1],
            ['name' => 'PS5', 'slug' => 'ps5', 'color' => '#00698c', 'order' => 2],
            ['name' => 'Xbox Series', 'slug' => 'xbox-series', 'color' => '#30836f', 'order' => 3],
            ['name' => 'Switch 2', 'slug' => 'switch-2', 'color' => '#da460b', 'order' => 4],
            ['name' => 'Tech', 'slug' => 'tech', 'color' => '#424242', 'order' => 5],
            ['name' => 'Culture', 'slug' => 'culture', 'color' => '#590916', 'order' => 6],
        ];
        foreach ($platforms as $p) {
            Platform::updateOrCreate(['slug' => $p['slug']], $p);
        }

        $categories = [
            ['name' => 'News Jeu', 'slug' => 'news-jeu', 'color' => '#0b495e', 'order' => 1],
            ['name' => 'Test', 'slug' => 'test', 'color' => '#da460b', 'order' => 2],
            ['name' => 'Astuce', 'slug' => 'astuce', 'color' => '#30836f', 'order' => 3],
            ['name' => 'Vidéo', 'slug' => 'video', 'color' => '#c60000', 'order' => 4],
            ['name' => 'High-Tech', 'slug' => 'high-tech', 'color' => '#00698c', 'order' => 5],
            ['name' => 'Guide d\'achat', 'slug' => 'guide-achat', 'color' => '#424242', 'order' => 6],
        ];
        foreach ($categories as $c) {
            Category::updateOrCreate(['slug' => $c['slug']], $c);
        }

        $catMap = Category::pluck('id', 'slug');

        $gamesData = [
            ['title' => 'Grand Theft Auto VI', 'slug' => 'grand-theft-auto-vi', 'developer' => 'Rockstar Games', 'publisher' => 'Take-Two', 'status' => 'upcoming', 'rank_order' => 1, 'platforms_json' => ['PS5', 'Xbox Series'], 'cover_image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=600&q=80', 'summary' => 'Retour à Vice City et Leonida dans le monde ouvert le plus ambitieux de Rockstar.'],
            ['title' => 'Monster Hunter Wilds', 'slug' => 'monster-hunter-wilds', 'developer' => 'Capcom', 'publisher' => 'Capcom', 'status' => 'released', 'rank_order' => 1, 'platforms_json' => ['PC', 'PS5', 'Xbox Series'], 'cover_image' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=600&q=80', 'summary' => 'La chasse atteint une nouvelle dimension avec des biomes dynamiques.'],
            ['title' => 'Clair Obscur: Expedition 33', 'slug' => 'clair-obscur-expedition-33', 'developer' => 'Sandfall Interactive', 'publisher' => 'Kepler', 'status' => 'released', 'rank_order' => 2, 'platforms_json' => ['PC', 'PS5', 'Xbox Series'], 'cover_image' => 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?auto=format&fit=crop&w=600&q=80', 'summary' => 'RPG au tour par tour réactif signé par un studio français.'],
            ['title' => 'Elden Ring Nightreign', 'slug' => 'elden-ring-nightreign', 'developer' => 'FromSoftware', 'publisher' => 'Bandai Namco', 'status' => 'popular', 'rank_order' => 1, 'platforms_json' => ['PC', 'PS5', 'Xbox Series'], 'cover_image' => 'https://images.unsplash.com/photo-1552820728-8b83bb6b773f?auto=format&fit=crop&w=600&q=80', 'summary' => 'Action-RPG coopératif autonome dans l’univers de Limveld.'],
            ['title' => 'Mario Kart World', 'slug' => 'mario-kart-world', 'developer' => 'Nintendo', 'publisher' => 'Nintendo', 'status' => 'popular', 'rank_order' => 2, 'platforms_json' => ['Switch 2'], 'cover_image' => 'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?auto=format&fit=crop&w=600&q=80', 'summary' => 'Le nouvel épisode phare de la Nintendo Switch 2 en monde ouvert.'],
            ['title' => 'Death Stranding 2: On The Beach', 'slug' => 'death-stranding-2', 'developer' => 'Kojima Productions', 'publisher' => 'Sony', 'status' => 'released', 'rank_order' => 3, 'platforms_json' => ['PS5'], 'cover_image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=600&q=80', 'summary' => 'Sam Porter Bridges reprend la route au-delà de l’UCA.'],
            ['title' => 'Ghost of Yotei', 'slug' => 'ghost-of-yotei', 'developer' => 'Sucker Punch', 'publisher' => 'Sony', 'status' => 'upcoming', 'rank_order' => 2, 'platforms_json' => ['PS5'], 'cover_image' => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=600&q=80', 'summary' => 'Une nouvelle héroïne au pied du mont Yotei en 1603.'],
            ['title' => 'Fable', 'slug' => 'fable-reboot', 'developer' => 'Playground Games', 'publisher' => 'Xbox', 'status' => 'upcoming', 'rank_order' => 3, 'platforms_json' => ['PC', 'Xbox Series'], 'cover_image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=600&q=80', 'summary' => 'Le grand retour d’Albion avec l’humour britannique culte.'],
        ];

        $games = [];
        foreach ($gamesData as $g) {
            $games[$g['slug']] = Game::updateOrCreate(['slug' => $g['slug']], $g);
        }

        $articlesData = [
            [
                'title' => 'GTA 6 : Rockstar dévoile de nouveaux détails spectaculaires sur la carte de Leonida et le gameplay dynamique',
                'slug' => 'gta-6-nouveaux-details-carte-leonida',
                'type' => 'news',
                'category_id' => $catMap['news-jeu'],
                'game_id' => $games['grand-theft-auto-vi']->id,
                'is_featured' => true,
                'platforms_json' => ['PS5', 'Xbox Series'],
                'featured_image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Une plongée inédite dans les quartiers de Vice City, la météo dynamique et la gestion de la physique des véhicules.',
                'content' => '<p>Rockstar Games continue de faire monter la pression autour de <strong>Grand Theft Auto VI</strong>. D’après les dernières informations techniques partagées par le studio, le moteur RAGE 9 gère désormais une simulation atmosphérique en temps réel.</p><p>Les joueurs pourront explorer des zones urbaines denses ainsi que les marécages des Grassrivers avec une fluidité annoncée comme exemplaire sur PS5 et Xbox Series X.</p>',
                'views_count' => 14820,
            ],
            [
                'title' => 'Test Clair Obscur: Expedition 33 — Un chef-d’œuvre français qui réinvente le RPG au tour par tour',
                'slug' => 'test-clair-obscur-expedition-33',
                'type' => 'test',
                'category_id' => $catMap['test'],
                'game_id' => $games['clair-obscur-expedition-33']->id,
                'is_featured' => true,
                'score' => 19,
                'pros_json' => ['Direction artistique époustouflante', 'Système de combat nerveux et tactique', 'Bande-son magistrale', 'Écriture mature et émouvante'],
                'cons_json' => ['Quelques chutes de framerate mineures en mode Qualité', 'Caméra parfois capricieuse en exploration'],
                'platforms_json' => ['PC', 'PS5', 'Xbox Series'],
                'featured_image' => 'https://images.unsplash.com/photo-1538481199705-c710c4e965fc?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Sandfall Interactive signe un premier jeu d’une maîtrise rare, mêlant Belle Époque sombre et parades millimétrées.',
                'content' => '<p>Rarement un studio indépendant aura frappé aussi fort dès son coup d’essai. <strong>Clair Obscur: Expedition 33</strong> réussit le pari audacieux d’injecter l’adrénaline des jeux d’action dans un RPG au tour par tour classique.</p><p>Chaque affrontement exige lecture des patterns, esquives parfaites et synergies entre les membres de l’expédition.</p>',
                'views_count' => 9430,
            ],
            [
                'title' => 'Nintendo Switch 2 : tout ce qu’il faut savoir sur l’écran 120 Hz, le DLSS et le line-up de lancement',
                'slug' => 'nintendo-switch-2-ecran-120hz-dlss',
                'type' => 'tech',
                'category_id' => $catMap['high-tech'],
                'is_featured' => true,
                'platforms_json' => ['Switch 2', 'Tech'],
                'featured_image' => 'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Analyse matérielle complète de la nouvelle console hybride de Nintendo et de ses capacités en mode docké 4K.',
                'content' => '<p>Avec son écran 7,9 pouces compatible 120 Hz et HDR10, la <strong>Switch 2</strong> franchit un cap technique majeur. Grâce à la puce Nvidia custom et à l’upscaling DLSS, les titres tiers profitent d’une netteté inédite sur console Nintendo.</p>',
                'views_count' => 8120,
            ],
            [
                'title' => 'Monster Hunter Wilds : 7 astuces indispensables pour bien démarrer et forger les meilleures armes',
                'slug' => 'monster-hunter-wilds-astuces-demarrer',
                'type' => 'astuce',
                'category_id' => $catMap['astuce'],
                'game_id' => $games['monster-hunter-wilds']->id,
                'is_featured' => false,
                'platforms_json' => ['PC', 'PS5', 'Xbox Series'],
                'featured_image' => 'https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Mode Focus, blessures de monstres, Seikret et campements provisoires : optimisez vos premières chasses.',
                'content' => '<p>Le mode Focus change complètement la manière d’aborder les combats dans <strong>Monster Hunter Wilds</strong>. Pensez à cibler les plaies lumineuses avec votre attaque spéciale pour déclencher de lourds dégâts et étourdir les wyvernes.</p>',
                'views_count' => 6340,
            ],
            [
                'title' => 'Test Elden Ring Nightreign : la formule Souls passe à l’épreuve du roguelike coopératif',
                'slug' => 'test-elden-ring-nightreign',
                'type' => 'test',
                'category_id' => $catMap['test'],
                'game_id' => $games['elden-ring-nightreign']->id,
                'score' => 17,
                'pros_json' => ['Rythme effréné à 3 joueurs', 'Boss emblématiques revisités', 'Rejouabilité excellente'],
                'cons_json' => ['Moins adapté au jeu strictement solo', 'Répétitivité de certaines zones'],
                'platforms_json' => ['PC', 'PS5', 'Xbox Series'],
                'featured_image' => 'https://images.unsplash.com/photo-1552820728-8b83bb6b773f?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'FromSoftware bouscule ses habitudes avec des sessions de 40 minutes intenses en trio.',
                'content' => '<p><strong>Elden Ring Nightreign</strong> condense l’essence du combat FromSoftware dans un format survie sur trois cycles jour/nuit.</p>',
                'views_count' => 5890,
            ],
            [
                'title' => 'Vidéo : 15 minutes de gameplay commenté sur Death Stranding 2 en 4K 60 FPS',
                'slug' => 'video-gameplay-death-stranding-2-4k',
                'type' => 'video',
                'category_id' => $catMap['video'],
                'game_id' => $games['death-stranding-2']->id,
                'platforms_json' => ['PS5'],
                'featured_image' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?auto=format&fit=crop&w=1200&q=80',
                'video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
                'summary' => 'Découvrez les nouvelles infrastructures, les catastrophes météorologiques et le combat tactique.',
                'content' => '<p>Dans cette séquence commentée par la rédaction, on observe l’évolution nette des affrontements et de la météo dynamique sur PS5.</p>',
                'views_count' => 4190,
            ],
            [
                'title' => 'Guide d’achat : les meilleurs écrans OLED 240 Hz pour jouer sur PC et PS5 en 2026',
                'slug' => 'guide-achat-ecrans-oled-240hz-2026',
                'type' => 'guide',
                'category_id' => $catMap['guide-achat'],
                'platforms_json' => ['PC', 'PS5', 'Tech'],
                'featured_image' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Comparatif complet des dalles QD-OLED et WOLED avec HDMI 2.1 et temps de réponse quasi instantané.',
                'content' => '<p>Les moniteurs OLED 27 et 32 pouces deviennent enfin plus accessibles. Voici notre sélection testée en laboratoire.</p>',
                'views_count' => 3720,
            ],
            [
                'title' => 'Soluce GTA 6 : où trouver tous les véhicules secrets et codes de triche PS5 / Xbox',
                'slug' => 'soluce-gta-6-vehicules-secrets-codes',
                'type' => 'astuce',
                'category_id' => $catMap['astuce'],
                'game_id' => $games['grand-theft-auto-vi']->id,
                'platforms_json' => ['PS5', 'Xbox Series'],
                'featured_image' => 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?auto=format&fit=crop&w=1200&q=80',
                'summary' => 'Notre guide complet pour débloquer rapidement les meilleurs véhicules et bonus de Leonida.',
                'content' => '<p>Retrouvez notre liste mise à jour des emplacements clés et combinaisons à connaître.</p>',
                'views_count' => 7540,
            ],
        ];

        foreach ($articlesData as $idx => $a) {
            $article = Article::updateOrCreate(
                ['slug' => $a['slug']],
                array_merge($a, [
                    'user_id' => $editor->id,
                    'is_published' => true,
                    'published_at' => now()->subHours($idx * 4),
                ])
            );

            if ($article->comments()->count() === 0) {
                Comment::create([
                    'article_id' => $article->id,
                    'user_id' => $player->id,
                    'content' => 'Super article ! J’ai vraiment hâte de voir ce que ça donne manette en main.',
                ]);
            }
        }

        $topics = [
            ['title' => '[Officiel] Vos attentes pour Grand Theft Auto VI ?', 'slug' => 'officiel-attentes-gta-6', 'game_id' => $games['grand-theft-auto-vi']->id, 'platform_slug' => 'ps5', 'is_pinned' => true, 'content' => 'Partagez ici vos théories sur la carte de Leonida, la bande-son et le mode Online !'],
            ['title' => 'Clair Obscur Expedition 33 : quel build utilisez-vous en Acte 2 ?', 'slug' => 'clair-obscur-build-acte-2', 'game_id' => $games['clair-obscur-expedition-33']->id, 'platform_slug' => 'pc', 'is_pinned' => false, 'content' => 'Je cherche une bonne synergie autour de Maelle et Gustave pour les boss optionnels.'],
            ['title' => 'Switch 2 : vos jeux de lancement indispensables', 'slug' => 'switch-2-jeux-lancement', 'game_id' => $games['mario-kart-world']->id, 'platform_slug' => 'switch-2', 'is_pinned' => false, 'content' => 'Mario Kart World suffit-il dès le jour J ou prenez-vous autre chose ?'],
            ['title' => 'Config PC 2026 : RTX 5070 ou RX 9070 XT pour du 1440p 144Hz ?', 'slug' => 'config-pc-2026-rtx-5070-ou-rx-9070-xt', 'game_id' => null, 'platform_slug' => 'pc', 'is_pinned' => false, 'content' => 'J’hésite entre les deux cartes pour jouer à Monster Hunter Wilds en Ultra.'],
        ];

        foreach ($topics as $t) {
            $topic = ForumTopic::updateOrCreate(
                ['slug' => $t['slug']],
                array_merge($t, [
                    'user_id' => $player->id,
                    'views_count' => rand(120, 950),
                    'replies_count' => 1,
                    'last_reply_at' => now()->subMinutes(rand(5, 180)),
                ])
            );

            if ($topic->replies()->count() === 0) {
                ForumReply::create([
                    'topic_id' => $topic->id,
                    'user_id' => $editor->id,
                    'content' => 'Excellente question ! Personnellement je mise beaucoup sur la fluidité et la richesse du monde ouvert.',
                ]);
            }
        }
    }
}
