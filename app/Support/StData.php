<?php

namespace App\Support;

/**
 * Mock catalog data for the streaming template — a faithful PHP port of
 * streaming/react src/data/mock.ts. Everything is deterministic so the
 * seed-based Unsplash images are stable between requests.
 *
 * The arrays produced here are serialized to window.ST in the Blade <head>
 * and drive the Alpine stores + window.stHelpers (catalog/query logic).
 */
class StData
{
    /* ------------------------------------------------------------------ */
    /* Genres                                                              */
    /* ------------------------------------------------------------------ */

    /** @return array<int,array{id:int,slug:string,key:string,icon:string}> */
    public static function genres(): array
    {
        return [
            ['id' => 1, 'slug' => 'acao', 'key' => 'action', 'icon' => 'zap'],
            ['id' => 2, 'slug' => 'drama', 'key' => 'drama', 'icon' => 'film'],
            ['id' => 3, 'slug' => 'comedia', 'key' => 'comedy', 'icon' => 'message-circle'],
            ['id' => 4, 'slug' => 'ficcao', 'key' => 'scifi', 'icon' => 'rocket'],
            ['id' => 5, 'slug' => 'terror', 'key' => 'horror', 'icon' => 'shield'],
            ['id' => 6, 'slug' => 'documentario', 'key' => 'documentary', 'icon' => 'globe'],
            ['id' => 7, 'slug' => 'animacao', 'key' => 'animation', 'icon' => 'star'],
            ['id' => 8, 'slug' => 'crime', 'key' => 'crime', 'icon' => 'lock'],
        ];
    }

    public static function findGenre(string $slug): ?array
    {
        foreach (self::genres() as $g) {
            if ($g['slug'] === $slug) {
                return $g;
            }
        }

        return null;
    }

    /* ------------------------------------------------------------------ */
    /* Curated Unsplash helpers (IDs verificados)                          */
    /* cinema: posters, backdrops, stills — imagens de cinema e projeção. */
    /* ------------------------------------------------------------------ */

    private const IMG_CINEMA = [
        '1440404653325-ab127d49abc1', '1524985069026-dd778a71c7b4', '1536440136628-849c177e76a1',
        '1485846234645-a62644f84728', '1517604931442-7e0c8ed2963c', '1542204165-65bf26472b9b',
        '1489599849927-2ee91cede3ba', '1478720568477-152d9b164e26', '1518676590629-3dcbd9c5a5c9',
        '1688678004647-945d5aaf91c1', '1595769816263-9b910be24d5f',
    ];

    private static function imgHash(string $s): int
    {
        $h = 0;
        $len = strlen($s);
        for ($i = 0; $i < $len; $i++) {
            $h = ($h * 31 + ord($s[$i])) & 0xFFFFFFFF;
        }
        return $h;
    }

    private static function unsplash(string $id, int $w, int $h): string
    {
        return "https://images.unsplash.com/photo-{$id}?w={$w}&h={$h}&fit=crop&q=70&auto=format";
    }

    private static function poster(int $seed): string
    {
        $ids = self::IMG_CINEMA;
        return self::unsplash($ids[self::imgHash("st-poster-{$seed}") % count($ids)], 360, 540);
    }

    private static function backdrop(int $seed): string
    {
        $ids = self::IMG_CINEMA;
        return self::unsplash($ids[self::imgHash("st-back-{$seed}") % count($ids)], 1280, 720);
    }

    private static function still(int $seed, int $n): string
    {
        $ids = self::IMG_CINEMA;
        return self::unsplash($ids[self::imgHash("st-still-{$seed}-{$n}") % count($ids)], 320, 180);
    }

    /** Curated image for auth sidebar (cinema projector). */
    public static function authSidebarUrl(): string
    {
        return self::unsplash('1609619385002-f40f1df9b7eb', 1200, 1600);
    }

    private const CAST = [
        ['Helena Vasquez', 'Bruno Tanaka', 'Marina Alencar'],
        ['Diego Ferraro', 'Yara Lima', 'Caio Mendes'],
        ['Sofia Reis', 'Otávio Brandão', 'Letícia Couto'],
        ['Rafael Drummond', 'Nina Salgado', 'Téo Vieira'],
        ['Clara Bittencourt', 'Igor Pacheco', 'Manuela Rocha'],
    ];

    private const DIRECTORS = ['Ana Beatriz Costa', 'Gustavo Henrique', 'Patrícia Nunes', 'Leonardo Maia', 'Fernanda Albuquerque'];

    private const EP_TITLES = [
        'Recomeço', 'O Limiar', 'Marés Altas', 'Sombras', 'Eco Distante', 'Ponto Cego',
        'Última Chamada', 'Fronteira', 'Silêncio', 'Quebra', 'Origem', 'Desfecho',
    ];

    private const EP_SYNOPSIS = [
        'As peças começam a se encaixar enquanto o passado retorna.',
        'Uma decisão difícil muda o rumo de todos.',
        'Segredos vêm à tona na hora menos esperada.',
        'O grupo enfrenta seu maior obstáculo até aqui.',
        'Uma reviravolta coloca tudo em risco.',
    ];

    /** @return array<int,array> */
    private static function buildSeasons(int $seed, int $count, int $epsPerSeason): array
    {
        $seasons = [];
        for ($s = 1; $s <= $count; $s++) {
            $episodes = [];
            for ($e = 1; $e <= $epsPerSeason; $e++) {
                $episodes[] = [
                    'id' => "t{$seed}-s{$s}-e{$e}",
                    'number' => $e,
                    'title' => self::EP_TITLES[($seed + $s + $e) % count(self::EP_TITLES)],
                    'duration' => 38 + (($seed + $e) % 5) * 6,
                    'synopsis' => self::EP_SYNOPSIS[($seed + $e) % count(self::EP_SYNOPSIS)],
                    'still' => self::still($seed, $s * 10 + $e),
                ];
            }
            $seasons[] = ['id' => "t{$seed}-s{$s}", 'number' => $s, 'episodes' => $episodes];
        }

        return $seasons;
    }

    /** Title seeds — mirrors the SEEDS array in mock.ts (order preserved). */
    private static function seeds(): array
    {
        return [
            ['slug' => 'horizonte-perdido', 'name' => 'Horizonte Perdido', 'type' => 'movie', 'genres' => ['ficcao', 'acao'], 'year' => 2024, 'maturity' => '14', 'rating' => 8.7, 'runtime' => 142, 'featured' => true, 'trending' => true, 'tagline' => 'Além do que os olhos alcançam.', 'synopsis' => 'Quando uma anomalia surge nos confins do sistema solar, uma tripulação improvável precisa atravessar o desconhecido antes que a Terra perca seu único sinal de esperança.'],
            ['slug' => 'cidade-cinza', 'name' => 'Cidade Cinza', 'type' => 'series', 'genres' => ['crime', 'drama'], 'year' => 2023, 'maturity' => '16', 'rating' => 9.1, 'seasons' => [3, 8], 'trending' => true, 'tagline' => 'Toda metrópole esconde seus mortos.', 'synopsis' => 'Uma detetive obstinada mergulha na corrupção de uma cidade onde ninguém é inocente e cada pista cobra seu preço.'],
            ['slug' => 'noite-sem-fim', 'name' => 'Noite Sem Fim', 'type' => 'movie', 'genres' => ['terror', 'drama'], 'year' => 2022, 'maturity' => '18', 'rating' => 7.4, 'runtime' => 108, 'tagline' => 'O amanhecer não virá.', 'synopsis' => 'Um grupo de amigos isolados em uma cabana descobre que a escuridão lá fora tem vontade própria.'],
            ['slug' => 'maestro', 'name' => 'Maestro', 'type' => 'movie', 'genres' => ['drama'], 'year' => 2024, 'maturity' => '12', 'rating' => 8.2, 'runtime' => 126, 'trending' => true, 'tagline' => 'Cada nota é uma escolha.', 'synopsis' => 'A ascensão e queda de um regente genial cuja obsessão pela perfeição ameaça destruir tudo o que ele ama.'],
            ['slug' => 'risada-final', 'name' => 'Risada Final', 'type' => 'series', 'genres' => ['comedia'], 'year' => 2023, 'maturity' => '14', 'rating' => 8.0, 'seasons' => [2, 10], 'tagline' => 'O humor é a melhor vingança.', 'synopsis' => 'Comediantes fracassados montam um clube clandestino e descobrem que o palco pode mudar (e bagunçar) suas vidas.'],
            ['slug' => 'profundezas', 'name' => 'Profundezas', 'type' => 'movie', 'genres' => ['documentario'], 'year' => 2024, 'maturity' => 'L', 'rating' => 8.5, 'runtime' => 95, 'tagline' => 'O oceano ainda guarda segredos.', 'synopsis' => 'Uma jornada pelas regiões inexploradas do fundo do mar e as criaturas impossíveis que vivem ali.'],
            ['slug' => 'codigo-vermelho', 'name' => 'Código Vermelho', 'type' => 'series', 'genres' => ['acao', 'crime'], 'year' => 2025, 'maturity' => '16', 'rating' => 8.4, 'seasons' => [1, 8], 'featured' => true, 'trending' => true, 'tagline' => 'A contagem regressiva começou.', 'synopsis' => 'Uma força-tarefa de elite tem 72 horas para impedir um ataque que pode paralisar o país inteiro.'],
            ['slug' => 'jardim-de-vidro', 'name' => 'Jardim de Vidro', 'type' => 'movie', 'genres' => ['drama', 'comedia'], 'year' => 2021, 'maturity' => '12', 'rating' => 7.8, 'runtime' => 118, 'tagline' => 'Famílias se quebram com elegância.', 'synopsis' => 'Três irmãos se reencontram após anos para vender a casa da infância e revelam fissuras nunca curadas.'],
            ['slug' => 'ultima-fronteira', 'name' => 'A Última Fronteira', 'type' => 'series', 'genres' => ['ficcao'], 'year' => 2024, 'maturity' => '14', 'rating' => 8.9, 'seasons' => [2, 9], 'trending' => true, 'tagline' => 'A humanidade tem um novo lar — e um novo inimigo.', 'synopsis' => 'Colonos de um planeta distante lutam para sobreviver enquanto descobrem que não estão sozinhos.'],
            ['slug' => 'sangue-frio', 'name' => 'Sangue Frio', 'type' => 'movie', 'genres' => ['crime', 'acao'], 'year' => 2023, 'maturity' => '18', 'rating' => 7.6, 'runtime' => 134, 'tagline' => 'Nenhuma dívida fica sem cobrança.', 'synopsis' => 'Um ex-assassino é arrastado de volta ao submundo quando seu único amigo desaparece sem deixar rastros.'],
            ['slug' => 'estrelas-cadentes', 'name' => 'Estrelas Cadentes', 'type' => 'movie', 'genres' => ['animacao', 'ficcao'], 'year' => 2024, 'maturity' => 'L', 'rating' => 8.6, 'runtime' => 102, 'trending' => true, 'tagline' => 'Um desejo pode atravessar galáxias.', 'synopsis' => 'Uma garotinha e um robô perdido cruzam o universo em busca de uma estrela que realiza desejos.'],
            ['slug' => 'o-veredito', 'name' => 'O Veredito', 'type' => 'series', 'genres' => ['drama', 'crime'], 'year' => 2022, 'maturity' => '16', 'rating' => 8.3, 'seasons' => [4, 6], 'tagline' => 'A justiça tem um preço.', 'synopsis' => 'Uma advogada idealista enfrenta o sistema ao defender casos que ninguém mais quer tocar.'],
            ['slug' => 'tempestade-seca', 'name' => 'Tempestade Seca', 'type' => 'movie', 'genres' => ['drama', 'acao'], 'year' => 2025, 'maturity' => '14', 'rating' => 7.9, 'runtime' => 121, 'tagline' => 'A terra rachada também sangra.', 'synopsis' => 'Em uma região castigada pela seca, um fazendeiro luta contra a natureza e a ganância para salvar sua comunidade.'],
            ['slug' => 'mascara-de-cera', 'name' => 'Máscara de Cera', 'type' => 'movie', 'genres' => ['terror'], 'year' => 2020, 'maturity' => '16', 'rating' => 6.9, 'runtime' => 96, 'tagline' => 'Sorria para a eternidade.', 'synopsis' => 'Visitantes de um museu de cera abandonado percebem tarde demais que as estátuas têm um passado sombrio.'],
            ['slug' => 'verao-de-79', 'name' => 'Verão de 79', 'type' => 'series', 'genres' => ['drama', 'comedia'], 'year' => 2023, 'maturity' => '12', 'rating' => 8.1, 'seasons' => [3, 7], 'tagline' => 'Algumas memórias nunca esfriam.', 'synopsis' => 'Um grupo de adolescentes vive o último verão antes da vida adulta em uma cidade litorânea dos anos 70.'],
            ['slug' => 'engrenagem', 'name' => 'Engrenagem', 'type' => 'series', 'genres' => ['ficcao', 'crime'], 'year' => 2025, 'maturity' => '16', 'rating' => 8.8, 'seasons' => [1, 10], 'featured' => true, 'trending' => true, 'tagline' => 'Toda máquina tem uma falha.', 'synopsis' => 'Em uma cidade controlada por inteligência artificial, uma hacker descobre uma conspiração que pode libertar — ou condenar — a humanidade.'],
            ['slug' => 'caca-ao-tesouro', 'name' => 'Caça ao Tesouro', 'type' => 'movie', 'genres' => ['acao', 'comedia'], 'year' => 2022, 'maturity' => '10', 'rating' => 7.2, 'runtime' => 110, 'tagline' => 'X marca o caos.', 'synopsis' => 'Dois rivais relutantes seguem um mapa centenário por três continentes atrás de uma fortuna perdida.'],
            ['slug' => 'silencio-na-neve', 'name' => 'Silêncio na Neve', 'type' => 'movie', 'genres' => ['drama', 'terror'], 'year' => 2024, 'maturity' => '14', 'rating' => 7.7, 'runtime' => 113, 'tagline' => 'Algumas verdades congelam.', 'synopsis' => 'Uma escritora se isola em uma estação remota e começa a duvidar do que é real quando uma tempestade a aprisiona.'],
            ['slug' => 'reino-animal', 'name' => 'Reino Animal', 'type' => 'movie', 'genres' => ['documentario'], 'year' => 2023, 'maturity' => 'L', 'rating' => 9.0, 'runtime' => 88, 'trending' => true, 'tagline' => 'A natureza não pede licença.', 'synopsis' => 'Uma série de retratos íntimos da vida selvagem nos quatro cantos do planeta.'],
            ['slug' => 'a-herdeira', 'name' => 'A Herdeira', 'type' => 'series', 'genres' => ['drama'], 'year' => 2024, 'maturity' => '14', 'rating' => 8.0, 'seasons' => [2, 8], 'tagline' => 'Toda fortuna esconde um segredo.', 'synopsis' => 'Ao herdar um império, uma jovem precisa decidir entre o legado da família e seus próprios princípios.'],
            ['slug' => 'foguete-de-papel', 'name' => 'Foguete de Papel', 'type' => 'movie', 'genres' => ['animacao'], 'year' => 2025, 'maturity' => 'L', 'rating' => 8.4, 'runtime' => 91, 'tagline' => 'Sonhar também é voar.', 'synopsis' => 'Um menino tímido constrói foguetes de papel que, em sua imaginação, o levam a mundos extraordinários.'],
            ['slug' => 'linha-de-fogo', 'name' => 'Linha de Fogo', 'type' => 'movie', 'genres' => ['acao'], 'year' => 2023, 'maturity' => '16', 'rating' => 7.5, 'runtime' => 128, 'tagline' => 'Não há recuo.', 'synopsis' => 'Um esquadrão isolado precisa defender uma posição estratégica até o amanhecer com munição contada.'],
            ['slug' => 'segredos-de-familia', 'name' => 'Segredos de Família', 'type' => 'series', 'genres' => ['drama', 'crime'], 'year' => 2021, 'maturity' => '16', 'rating' => 8.2, 'seasons' => [5, 6], 'tagline' => 'O sangue cobra juros.', 'synopsis' => 'Um patriarca doente reúne a família, e velhas traições começam a vir à tona uma a uma.'],
            ['slug' => 'pesadelo-suburbano', 'name' => 'Pesadelo Suburbano', 'type' => 'movie', 'genres' => ['terror', 'ficcao'], 'year' => 2024, 'maturity' => '16', 'rating' => 7.1, 'runtime' => 99, 'tagline' => 'A vizinhança perfeita.', 'synopsis' => 'Um casal recém-mudado para um condomínio idílico percebe que a perfeição esconde algo profundamente errado.'],
            ['slug' => 'ritmo-da-rua', 'name' => 'Ritmo da Rua', 'type' => 'movie', 'genres' => ['drama', 'comedia'], 'year' => 2025, 'maturity' => '12', 'rating' => 7.9, 'runtime' => 106, 'tagline' => 'A batida vem de baixo.', 'synopsis' => 'Jovens dançarinos da periferia disputam uma competição nacional enquanto reinventam suas próprias histórias.'],
            ['slug' => 'o-relojoeiro', 'name' => 'O Relojoeiro', 'type' => 'series', 'genres' => ['ficcao', 'drama'], 'year' => 2024, 'maturity' => '14', 'rating' => 8.6, 'seasons' => [2, 8], 'trending' => true, 'tagline' => 'O tempo não perdoa.', 'synopsis' => 'Um artesão descobre que seus relógios podem alterar pequenos momentos do passado — com consequências enormes.'],
            ['slug' => 'praia-vermelha', 'name' => 'Praia Vermelha', 'type' => 'movie', 'genres' => ['crime', 'drama'], 'year' => 2022, 'maturity' => '16', 'rating' => 7.3, 'runtime' => 117, 'tagline' => 'O paraíso tem maré de sangue.', 'synopsis' => 'Em uma cidade turística, o corpo de um magnata aparece na praia e todos têm um motivo para tê-lo matado.'],
            ['slug' => 'galaxia-perdida', 'name' => 'Galáxia Perdida', 'type' => 'series', 'genres' => ['ficcao', 'animacao'], 'year' => 2025, 'maturity' => '10', 'rating' => 8.3, 'seasons' => [1, 12], 'tagline' => 'O mapa estelar foi apagado.', 'synopsis' => 'Uma tripulação infantil de exploradores espaciais tenta encontrar o caminho de volta para casa.'],
            ['slug' => 'contra-o-relogio', 'name' => 'Contra o Relógio', 'type' => 'movie', 'genres' => ['acao', 'crime'], 'year' => 2024, 'maturity' => '14', 'rating' => 7.8, 'runtime' => 119, 'trending' => true, 'tagline' => 'Cada segundo conta.', 'synopsis' => 'Um negociador tem uma única noite para salvar reféns de um assalto que dá tudo errado.'],
            ['slug' => 'as-quatro-estacoes', 'name' => 'As Quatro Estações', 'type' => 'series', 'genres' => ['drama'], 'year' => 2023, 'maturity' => '12', 'rating' => 8.0, 'seasons' => [4, 5], 'status' => 'draft', 'tagline' => 'Um ano. Quatro vidas.', 'synopsis' => 'Quatro histórias entrelaçadas atravessam as estações de uma pequena cidade no interior.'],
            ['slug' => 'eco-da-montanha', 'name' => 'Eco da Montanha', 'type' => 'movie', 'genres' => ['drama', 'documentario'], 'year' => 2025, 'maturity' => 'L', 'rating' => 8.1, 'runtime' => 97, 'status' => 'draft', 'tagline' => 'Onde o silêncio fala mais alto.', 'synopsis' => 'Um alpinista solitário enfrenta a montanha mais perigosa do mundo e os fantasmas que carrega consigo.'],
        ];
    }

    /** @return array<int,array> */
    public static function titles(): array
    {
        $cast = self::CAST;
        $directors = self::DIRECTORS;
        $out = [];
        foreach (self::seeds() as $i => $s) {
            $id = $i + 1;
            $isMovie = $s['type'] === 'movie';
            $seasons = isset($s['seasons']) ? self::buildSeasons($id, $s['seasons'][0], $s['seasons'][1]) : null;
            // addedAt mirrors: new Date(2024, 11 - (i % 11), 1 + (i % 27))
            $month = 11 - ($i % 11); // 0-based JS month
            $day = 1 + ($i % 27);
            $addedAt = sprintf('%04d-%02d-%02dT03:00:00.000Z', 2024, $month + 1, $day);

            $out[] = [
                'id' => $id,
                'slug' => $s['slug'],
                'name' => $s['name'],
                'type' => $s['type'],
                'genres' => $s['genres'],
                'year' => $s['year'],
                'maturity' => $s['maturity'],
                'synopsis' => $s['synopsis'],
                'tagline' => $s['tagline'],
                'poster' => self::poster($id),
                'backdrop' => self::backdrop($id),
                'rating' => $s['rating'],
                'runtime' => $isMovie ? ($s['runtime'] ?? null) : null,
                'seasons' => $seasons,
                'cast' => $cast[$i % count($cast)],
                'director' => $directors[$i % count($directors)],
                'featured' => $s['featured'] ?? false,
                'trending' => $s['trending'] ?? false,
                'status' => $s['status'] ?? 'published',
                'addedAt' => $addedAt,
            ];
        }

        return $out;
    }

    public static function findTitle(string $slug): ?array
    {
        foreach (self::titles() as $t) {
            if ($t['slug'] === $slug) {
                return $t;
            }
        }

        return null;
    }

    /* ------------------------------------------------------------------ */
    /* Plans                                                               */
    /* ------------------------------------------------------------------ */

    /** @return array<int,array> */
    public static function plans(): array
    {
        return [
            ['id' => 1, 'slug' => 'basico', 'key' => 'basic', 'price' => 18.9, 'screens' => 1, 'quality' => '720p', 'downloads' => false],
            ['id' => 2, 'slug' => 'padrao', 'key' => 'standard', 'price' => 29.9, 'screens' => 2, 'quality' => '1080p', 'downloads' => true, 'highlight' => true],
            ['id' => 3, 'slug' => 'premium', 'key' => 'premium', 'price' => 44.9, 'screens' => 4, 'quality' => '4K HDR', 'downloads' => true],
        ];
    }

    /* ------------------------------------------------------------------ */
    /* Subscribers (~24)                                                   */
    /* ------------------------------------------------------------------ */

    /** @return array<int,array> */
    public static function subscribers(): array
    {
        $names = [
            'Amanda Ribeiro', 'Bruno Carvalho', 'Camila Souza', 'Daniel Figueiredo', 'Elaine Martins',
            'Felipe Andrade', 'Gabriela Lopes', 'Henrique Dias', 'Isabela Moreira', 'João Pedro Cruz',
            'Karen Teixeira', 'Lucas Barbosa', 'Mariana Castro', 'Nelson Aguiar', 'Olívia Fontes',
            'Paulo Sérgio Melo', 'Quésia Ramos', 'Rodrigo Pinto', 'Sabrina Nogueira', 'Thiago Cardoso',
            'Úrsula Batista', 'Vinícius Rocha', 'Wesley Pereira', 'Yasmin Cunha',
        ];
        $planCycle = ['premium', 'padrao', 'padrao', 'basico'];
        $statusCycle = ['active', 'active', 'active', 'active', 'paused', 'active', 'cancelled', 'active'];

        $out = [];
        foreach ($names as $i => $name) {
            $id = $i + 1;
            $first = strtolower(explode(' ', $name)[0]);
            // since: new Date(2023 + (i % 2), i % 12, 1 + (i % 27))
            $year = 2023 + ($i % 2);
            $month = $i % 12; // 0-based JS month
            $day = 1 + ($i % 27);
            $since = sprintf('%04d-%02d-%02dT03:00:00.000Z', $year, $month + 1, $day);

            $out[] = [
                'id' => $id,
                'name' => $name,
                'email' => "{$first}@email.com",
                'avatar' => 'https://i.pravatar.cc/120?img='.(($i % 60) + 1),
                'planSlug' => $planCycle[$i % count($planCycle)],
                'status' => $statusCycle[$i % count($statusCycle)],
                'since' => $since,
                'hoursWatched' => 40 + (($i * 37) % 320),
            ];
        }

        return $out;
    }

    /* ------------------------------------------------------------------ */
    /* Watch progress seeds (continue watching)                            */
    /* ------------------------------------------------------------------ */

    /** @return array<int,array> */
    public static function progressSeeds(): array
    {
        return [
            ['titleSlug' => 'cidade-cinza', 'progress' => 62, 'episodeId' => 't2-s1-e3', 'watchedAt' => '2026-05-28T20:10:00Z'],
            ['titleSlug' => 'horizonte-perdido', 'progress' => 35, 'episodeId' => null, 'watchedAt' => '2026-05-29T22:40:00Z'],
            ['titleSlug' => 'engrenagem', 'progress' => 18, 'episodeId' => 't16-s1-e2', 'watchedAt' => '2026-05-30T19:05:00Z'],
            ['titleSlug' => 'o-relojoeiro', 'progress' => 80, 'episodeId' => 't26-s1-e6', 'watchedAt' => '2026-05-27T21:30:00Z'],
            ['titleSlug' => 'maestro', 'progress' => 47, 'episodeId' => null, 'watchedAt' => '2026-05-26T18:00:00Z'],
        ];
    }

    /** Default watchlist mirrors stores/watch.ts initial state. */
    public static function watchlistSeed(): array
    {
        return ['engrenagem', 'maestro', 'estrelas-cadentes'];
    }

    /* ------------------------------------------------------------------ */
    /* Dashboard metrics + analytics series                                */
    /* ------------------------------------------------------------------ */

    public static function metrics(): array
    {
        return [
            'subscribers' => 48230,
            'subscribersDelta' => 6.4,
            'churn' => 3.2,
            'churnDelta' => -0.5,
            'hoursWatched' => 1284000,
            'hoursWatchedDelta' => 9.1,
            'mrr' => 1432870,
            'mrrDelta' => 5.8,
        ];
    }

    private const MONTHS = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];

    /** @return array<int,array{label:string,views:int,hours:int}> */
    public static function viewsSeries(): array
    {
        $out = [];
        foreach (self::MONTHS as $i => $label) {
            $out[] = [
                'label' => $label,
                'views' => 180000 + (int) round(sin($i / 2) * 40000) + $i * 9000,
                'hours' => 90000 + (int) round(cos($i / 2) * 22000) + $i * 4200,
            ];
        }

        return $out;
    }

    /** @return array<int,array{genre:string,views:int}> */
    public static function genreShare(): array
    {
        return [
            ['genre' => 'drama', 'views' => 412000],
            ['genre' => 'acao', 'views' => 358000],
            ['genre' => 'ficcao', 'views' => 296000],
            ['genre' => 'crime', 'views' => 241000],
            ['genre' => 'comedia', 'views' => 188000],
            ['genre' => 'animacao', 'views' => 142000],
            ['genre' => 'terror', 'views' => 98000],
            ['genre' => 'documentario', 'views' => 76000],
        ];
    }

    /** @return array<int,array{slug:string,views:int}> */
    public static function topTitles(): array
    {
        return [
            ['slug' => 'cidade-cinza', 'views' => 184200],
            ['slug' => 'engrenagem', 'views' => 162900],
            ['slug' => 'ultima-fronteira', 'views' => 151300],
            ['slug' => 'horizonte-perdido', 'views' => 138700],
            ['slug' => 'codigo-vermelho', 'views' => 121400],
            ['slug' => 'o-relojoeiro', 'views' => 109800],
        ];
    }

    /** @return array<int,int> */
    public static function retentionSeries(): array
    {
        return [100, 92, 84, 79, 71, 66, 58, 51, 47, 41];
    }

    /** @return array<int,array{device:string,value:int}> */
    public static function deviceShare(): array
    {
        return [
            ['device' => 'tv', 'value' => 46],
            ['device' => 'mobile', 'value' => 28],
            ['device' => 'desktop', 'value' => 18],
            ['device' => 'tablet', 'value' => 8],
        ];
    }
}
