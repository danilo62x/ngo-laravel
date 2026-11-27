<?php

namespace App\Support;

/**
 * Canonical mock data for the NGO / donations template — mirrors
 * ngo/react src/data/{mock,query,types}.ts.
 *
 * Raw values (titles, slugs, numbers, dates) live here; human labels render via
 * the JS i18n bundle (causes, statuses…). The resolved arrays are serialized
 * into the page (window.NG) so the Alpine stores (ng-ngo:
 * campaigns/donations/donors/projects/volunteers) read the same source.
 */
class NgData
{
    /** Cause categories used across campaigns, projects and dashboard breakdowns. */
    public const CAUSES = ['educacao', 'saude', 'meioAmbiente', 'animais', 'social'];

    /** Icon + brand color per cause (mirrors CAUSE_META). @return array<string,array<string,string>> */
    public static function causeMeta(): array
    {
        return [
            'educacao' => ['icon' => 'book-open', 'color' => '#465fff'],
            'saude' => ['icon' => 'heart', 'color' => '#f04438'],
            'meioAmbiente' => ['icon' => 'leaf', 'color' => '#12b76a'],
            'animais' => ['icon' => 'paw', 'color' => '#f79009'],
            'social' => ['icon' => 'users', 'color' => '#7a5af8'],
        ];
    }

    /** Curated Unsplash sets por tema (IDs verificados): charity = voluntários/doação; people = retratos. */
    private const IMG = [
        'charity' => ['1532629345422-7515f3d16bb6', '1469571486292-0ba58a3f068b', '1559027615-cd4628902d4a', '1578357078586-491adf1aa5ba', '1503428593586-e225b39bddfe'],
        'people'  => ['1500648767791-00dcc994a43e', '1494790108377-be9c29b29330', '1507003211169-0a1dd7228f2d', '1438761681033-6461ffad8d80', '1633332755192-727a05c4013d', '1573496359142-b8d87734a5a2'],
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

    /** URL da imagem de campanha (determinístico via seed). */
    private static function img(string $seed): string
    {
        $ids = self::IMG['charity'];
        return self::unsplash($ids[self::imgHash("ngo-{$seed}") % count($ids)], 800, 500);
    }

    /** URL do avatar de doador (determinístico via n). */
    private static function av(int $n): string
    {
        $ids = self::IMG['people'];
        return self::unsplash($ids[self::imgHash("donor{$n}") % count($ids)], 96, 96);
    }

    /** @return list<array<string,mixed>> */
    public static function campaigns(): array
    {
        return [
            ['id' => 1, 'title' => 'Escola para Todos', 'slug' => 'escola-para-todos', 'cause' => 'educacao', 'goal' => 120000, 'raised' => 87400, 'donors' => 412, 'image' => self::img('school'), 'deadline' => '2026-08-30', 'status' => 'ativa', 'featured' => true, 'description' => 'Reforma de três salas de aula e compra de material didático para 240 crianças em situação de vulnerabilidade na periferia da cidade.'],
            ['id' => 2, 'title' => 'Saúde na Comunidade', 'slug' => 'saude-na-comunidade', 'cause' => 'saude', 'goal' => 200000, 'raised' => 143200, 'donors' => 689, 'image' => self::img('health'), 'deadline' => '2026-07-15', 'status' => 'ativa', 'featured' => true, 'description' => 'Mutirões médicos mensais com clínicos, dentistas e exames gratuitos em bairros sem acesso à atenção básica de saúde.'],
            ['id' => 3, 'title' => 'Reflorestar o Vale', 'slug' => 'reflorestar-o-vale', 'cause' => 'meioAmbiente', 'goal' => 80000, 'raised' => 80000, 'donors' => 305, 'image' => self::img('forest'), 'deadline' => '2026-03-01', 'status' => 'concluida', 'featured' => false, 'description' => 'Plantio de 10.000 mudas nativas para recuperar a mata ciliar do Vale do Ribeirão, protegendo nascentes e a fauna local.'],
            ['id' => 4, 'title' => 'Lar dos Animais', 'slug' => 'lar-dos-animais', 'cause' => 'animais', 'goal' => 60000, 'raised' => 38900, 'donors' => 521, 'image' => self::img('animals'), 'deadline' => '2026-09-20', 'status' => 'ativa', 'featured' => true, 'description' => 'Castração, vacinação e abrigo temporário para cães e gatos resgatados das ruas, com programa de adoção responsável.'],
            ['id' => 5, 'title' => 'Cesta Solidária', 'slug' => 'cesta-solidaria', 'cause' => 'social', 'goal' => 150000, 'raised' => 96750, 'donors' => 834, 'image' => self::img('food'), 'deadline' => '2026-06-30', 'status' => 'ativa', 'featured' => true, 'description' => 'Distribuição mensal de cestas básicas para 500 famílias em insegurança alimentar, com acompanhamento socioassistencial.'],
            ['id' => 6, 'title' => 'Bibliotecas Vivas', 'slug' => 'bibliotecas-vivas', 'cause' => 'educacao', 'goal' => 45000, 'raised' => 12300, 'donors' => 98, 'image' => self::img('library'), 'deadline' => '2026-10-10', 'status' => 'ativa', 'featured' => false, 'description' => 'Criação de cinco bibliotecas comunitárias com acervo, mediadores de leitura e oficinas culturais para jovens.'],
            ['id' => 7, 'title' => 'Água Limpa para Todos', 'slug' => 'agua-limpa-para-todos', 'cause' => 'saude', 'goal' => 95000, 'raised' => 51200, 'donors' => 247, 'image' => self::img('water'), 'deadline' => '2026-11-05', 'status' => 'ativa', 'featured' => false, 'description' => 'Instalação de filtros e cisternas em comunidades rurais para garantir acesso a água potável e reduzir doenças.'],
            ['id' => 8, 'title' => 'Energia Solar Social', 'slug' => 'energia-solar-social', 'cause' => 'meioAmbiente', 'goal' => 130000, 'raised' => 24600, 'donors' => 76, 'image' => self::img('solar'), 'deadline' => '2026-12-01', 'status' => 'ativa', 'featured' => false, 'description' => 'Painéis solares em escolas e centros comunitários, reduzindo custos e ensinando energia limpa às novas gerações.'],
            ['id' => 9, 'title' => 'Resgate Animal de Emergência', 'slug' => 'resgate-animal-emergencia', 'cause' => 'animais', 'goal' => 40000, 'raised' => 40000, 'donors' => 612, 'image' => self::img('rescue'), 'deadline' => '2026-02-10', 'status' => 'concluida', 'featured' => false, 'description' => 'Atendimento veterinário de urgência e transporte para animais vítimas de maus-tratos e desastres ambientais.'],
            ['id' => 10, 'title' => 'Inverno Aquecido', 'slug' => 'inverno-aquecido', 'cause' => 'social', 'goal' => 70000, 'raised' => 0, 'donors' => 0, 'image' => self::img('winter'), 'deadline' => '2026-06-20', 'status' => 'rascunho', 'featured' => false, 'description' => 'Campanha de arrecadação de agasalhos e cobertores para pessoas em situação de rua durante os meses mais frios.'],
        ];
    }

    public static function findCampaign(string $slug): ?array
    {
        foreach (self::campaigns() as $c) {
            if ($c['slug'] === $slug) {
                return $c;
            }
        }
        return null;
    }

    /** @return list<string> */
    private const DONOR_NAMES = [
        'Ana Beatriz Souza', 'Carlos Eduardo Lima', 'Mariana Ferreira', 'João Pedro Alves',
        'Fernanda Oliveira', 'Rafael Mendes', 'Juliana Castro', 'Bruno Carvalho',
        'Patrícia Gomes', 'Lucas Martins', 'Camila Rocha', 'Thiago Barbosa',
        'Larissa Pinto', 'Gabriel Nunes', 'Beatriz Cardoso', 'Diego Ribeiro',
        'Aline Teixeira', 'Marcelo Dias', 'Sofia Almeida', 'Rodrigo Fernandes',
        'Vanessa Correia', 'Felipe Araújo', 'Isabela Monteiro', 'Eduardo Cunha',
        'Natália Freitas', 'Gustavo Pereira', 'Renata Lopes', 'André Vieira',
        'Carolina Ramos', 'Vinícius Moraes',
    ];

    /** @return list<array<string,mixed>> */
    public static function donors(): array
    {
        $out = [];
        foreach (self::DONOR_NAMES as $i => $name) {
            $id = $i + 1;
            $count = (($id * 7) % 9) + 1;
            $recurring = $id % 3 === 0;
            $totalDonated = 50 + (($id * 137) % 40) * 25 + $count * 30;
            $monthsAgo = ($id * 5) % 28;
            $since = (new \DateTime('2024-01-01'))->modify('+' . ($monthsAgo * 13) . ' day')->format('Y-m-d');
            // email: lowercase, strip accents, spaces -> dots
            $ascii = self::deaccent(mb_strtolower($name));
            $email = preg_replace('/\s+/', '.', $ascii) . '@email.com';
            $out[] = [
                'id' => $id,
                'name' => $name,
                'email' => $email,
                'phone' => '(11) 9' . substr((string) (8000 + $id), 0, 4) . '-' . substr((string) (1000 + $id * 7), 0, 4),
                'avatar' => self::av($id),
                'totalDonated' => $totalDonated,
                'donationCount' => $count,
                'recurring' => $recurring,
                'since' => $since,
            ];
        }
        return $out;
    }

    private static function deaccent(string $s): string
    {
        $tr = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
        return $tr === false ? $s : preg_replace('/[^a-z0-9.\s]/', '', $tr);
    }

    private const AMOUNTS = [25, 50, 50, 75, 100, 100, 150, 200, 250, 300, 500];
    private const STATUSES = ['confirmada', 'confirmada', 'confirmada', 'confirmada', 'pendente', 'falha'];
    private const METHODS = ['pix', 'card', 'card', 'pix', 'boleto'];

    /** @return list<array<string,mixed>> */
    public static function donations(): array
    {
        $donors = self::donors();
        $campaigns = self::campaigns();
        $activeCampaigns = array_values(array_filter($campaigns, fn ($c) => $c['status'] !== 'rascunho'));
        $out = [];
        for ($i = 0; $i < 52; $i++) {
            $id = $i + 1;
            $donor = $donors[$i % count($donors)];
            $campaign = $activeCampaigns[($id * 3) % count($activeCampaigns)];
            $type = $id % 4 === 0 ? 'recorrente' : 'unica';
            $status = self::STATUSES[$id % count(self::STATUSES)];
            $daysAgo = ($id * 6) % 180;
            $date = (new \DateTime('today'))->modify('-' . $daysAgo . ' day')->format('Y-m-d');
            $out[] = [
                'id' => $id,
                'donorId' => $donor['id'],
                'donorName' => $donor['name'],
                'campaignId' => $campaign['id'],
                'campaignTitle' => $campaign['title'],
                'amount' => self::AMOUNTS[($id * 2) % count(self::AMOUNTS)],
                'type' => $type,
                'date' => $date,
                'status' => $status,
                'method' => self::METHODS[$id % count(self::METHODS)],
            ];
        }
        return $out;
    }

    /** @return list<array<string,mixed>> */
    public static function projects(): array
    {
        return [
            ['id' => 1, 'name' => 'Centro de Reforço Escolar', 'description' => 'Aulas de reforço gratuitas em português e matemática para 120 alunos do ensino fundamental.', 'cause' => 'educacao', 'budget' => 90000, 'spent' => 63000, 'progress' => 70, 'status' => 'andamento', 'volunteers' => 14, 'startDate' => '2025-02-01'],
            ['id' => 2, 'name' => 'Clínica Móvel', 'description' => 'Unidade de saúde itinerante levando atendimento médico a comunidades isoladas.', 'cause' => 'saude', 'budget' => 180000, 'spent' => 121000, 'progress' => 67, 'status' => 'andamento', 'volunteers' => 9, 'startDate' => '2024-09-15'],
            ['id' => 3, 'name' => 'Viveiro Comunitário', 'description' => 'Produção de mudas nativas e oficinas de educação ambiental para escolas.', 'cause' => 'meioAmbiente', 'budget' => 55000, 'spent' => 55000, 'progress' => 100, 'status' => 'concluido', 'volunteers' => 22, 'startDate' => '2024-03-10'],
            ['id' => 4, 'name' => 'Adote um Amigo', 'description' => 'Programa de feiras de adoção e acompanhamento pós-adoção de animais resgatados.', 'cause' => 'animais', 'budget' => 48000, 'spent' => 19500, 'progress' => 41, 'status' => 'andamento', 'volunteers' => 31, 'startDate' => '2025-05-01'],
            ['id' => 5, 'name' => 'Cozinha Solidária', 'description' => 'Preparo e distribuição de 800 refeições diárias para pessoas em situação de rua.', 'cause' => 'social', 'budget' => 140000, 'spent' => 88000, 'progress' => 63, 'status' => 'andamento', 'volunteers' => 27, 'startDate' => '2024-11-20'],
            ['id' => 6, 'name' => 'Inclusão Digital', 'description' => 'Laboratório de informática e cursos de tecnologia para jovens de baixa renda.', 'cause' => 'educacao', 'budget' => 75000, 'spent' => 9800, 'progress' => 13, 'status' => 'planejado', 'volunteers' => 6, 'startDate' => '2026-07-01'],
            ['id' => 7, 'name' => 'Saúde da Mulher', 'description' => 'Campanhas de prevenção, exames e rodas de conversa sobre saúde feminina.', 'cause' => 'saude', 'budget' => 62000, 'spent' => 41000, 'progress' => 66, 'status' => 'andamento', 'volunteers' => 11, 'startDate' => '2025-01-08'],
            ['id' => 8, 'name' => 'Hortas Urbanas', 'description' => 'Implantação de hortas comunitárias para gerar renda e alimento saudável.', 'cause' => 'meioAmbiente', 'budget' => 38000, 'spent' => 12000, 'progress' => 32, 'status' => 'planejado', 'volunteers' => 18, 'startDate' => '2026-08-15'],
        ];
    }

    /** @return list<array<string,mixed>> */
    public static function volunteers(): array
    {
        return [
            ['id' => 1, 'name' => 'Helena Castro', 'area' => 'Educação', 'avatar' => self::av(101), 'availability' => 'parcial', 'hours' => 12],
            ['id' => 2, 'name' => 'Otávio Lima', 'area' => 'Saúde', 'avatar' => self::av(102), 'availability' => 'eventual', 'hours' => 6],
            ['id' => 3, 'name' => 'Bianca Reis', 'area' => 'Meio Ambiente', 'avatar' => self::av(103), 'availability' => 'integral', 'hours' => 30],
            ['id' => 4, 'name' => 'Murilo Santos', 'area' => 'Animais', 'avatar' => self::av(104), 'availability' => 'parcial', 'hours' => 16],
            ['id' => 5, 'name' => 'Letícia Farias', 'area' => 'Social', 'avatar' => self::av(105), 'availability' => 'eventual', 'hours' => 8],
            ['id' => 6, 'name' => 'Caio Tavares', 'area' => 'Logística', 'avatar' => self::av(106), 'availability' => 'parcial', 'hours' => 14],
            ['id' => 7, 'name' => 'Priscila Andrade', 'area' => 'Comunicação', 'avatar' => self::av(107), 'availability' => 'integral', 'hours' => 28],
            ['id' => 8, 'name' => 'Rogério Pacheco', 'area' => 'Captação', 'avatar' => self::av(108), 'availability' => 'eventual', 'hours' => 5],
        ];
    }

    /** Last-8-months dashboard period series. @return array<string,mixed> */
    public static function periodSeries(): array
    {
        return [
            'categories' => ['Out', 'Nov', 'Dez', 'Jan', 'Fev', 'Mar', 'Abr', 'Mai'],
            'raised' => [38200, 41500, 62800, 35400, 47900, 58300, 51200, 67400],
            'donors' => [210, 248, 412, 198, 276, 354, 301, 389],
        ];
    }

    /** Public-site testimonials. @return list<array<string,mixed>> */
    public static function testimonials(): array
    {
        return [
            ['id' => 1, 'name' => 'Doadora há 3 anos', 'role' => 'educacao', 'avatar' => self::av(201), 'quoteKey' => 'home.testimonials.t1'],
            ['id' => 2, 'name' => 'Voluntário', 'role' => 'animais', 'avatar' => self::av(202), 'quoteKey' => 'home.testimonials.t2'],
            ['id' => 3, 'name' => 'Família atendida', 'role' => 'social', 'avatar' => self::av(203), 'quoteKey' => 'home.testimonials.t3'],
        ];
    }

    // ── Derived metrics (mirror ngo/react src/data/query.ts) ──────────────────

    /** @return array<string,mixed> */
    public static function metrics(): array
    {
        $campaigns = self::campaigns();
        $donations = self::donations();
        $donors = self::donors();

        $monthCutoff = (new \DateTime('today'))->modify('-30 day');
        $monthRaised = 0;
        foreach ($donations as $d) {
            if ($d['status'] === 'confirmada' && new \DateTime($d['date']) >= $monthCutoff) {
                $monthRaised += $d['amount'];
            }
        }

        $active = array_filter($campaigns, fn ($c) => $c['status'] === 'ativa');
        $totalGoal = array_sum(array_map(fn ($c) => $c['goal'], $active));
        $totalRaised = array_sum(array_map(fn ($c) => $c['raised'], $active));

        return [
            'monthRaised' => $monthRaised,
            'activeDonors' => count(array_filter($donors, fn ($d) => $d['donationCount'] > 0)),
            'recurringDonations' => count(array_filter($donations, fn ($d) => $d['type'] === 'recorrente')),
            'activeCampaigns' => count($active),
            'goalProgress' => $totalGoal <= 0 ? 0 : (int) min(100, round(($totalRaised / $totalGoal) * 100)),
        ];
    }

    /** Amount raised per cause (non-zero kept, in CAUSES order). @return list<array<string,mixed>> */
    public static function byCause(): array
    {
        $campaigns = self::campaigns();
        $out = [];
        foreach (self::CAUSES as $cause) {
            $amount = array_sum(array_map(
                fn ($c) => $c['raised'],
                array_filter($campaigns, fn ($c) => $c['cause'] === $cause)
            ));
            if ($amount > 0) {
                $out[] = ['cause' => $cause, 'amount' => $amount];
            }
        }
        return $out;
    }

    /** Recent confirmed donors for a campaign detail page. @return list<array<string,mixed>> */
    public static function campaignDonors(int $campaignId, int $limit = 6): array
    {
        $out = array_values(array_filter(
            self::donations(),
            fn ($d) => $d['campaignId'] === $campaignId && $d['status'] === 'confirmada'
        ));
        return array_slice($out, 0, $limit);
    }
}
