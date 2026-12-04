<?php
/** @var array $banners @var array $categoriasDestaque @var array $maisVendidos @var array $ofertas @var array $novidades @var array $marcas @var ?string $fimOfertas */
// Fundo de cada tema (sem fotografia): gradiente com um foco de luz atrás do produto.
// "grafite" e "azul" usam as cores do logo AP (azul-noite, azul eléctrico, ciano).
$temas = [
    'grafite' => ['bg-[radial-gradient(85%_120%_at_80%_40%,#005CF0_0%,#0A1E66_45%,#050B1F_100%)]', 'bg-[#00C2FF]'],
    'azul'    => ['bg-[linear-gradient(115deg,#0036B0_0%,#005CF0_55%,#00A8F0_100%)]', 'bg-white'],
    'verde'   => ['bg-[radial-gradient(90%_120%_at_78%_45%,#14C79A_0%,#0A6B55_48%,#053A30_100%)]', 'bg-[#7CF2D6]'],
    'coral'   => ['bg-[radial-gradient(90%_120%_at_78%_45%,#FF5C93_0%,#C8124F_48%,#5E0524_100%)]', 'bg-[#FFB3CC]'],
];
?>

<!-- ============ BANNER PRINCIPAL ============ -->
<section class="container pt-4 lg:pt-6" aria-roledescription="carrossel" aria-label="Destaques">
    <div class="relative" data-carrossel>
        <div class="flex overflow-x-auto snap-x snap-mandatory sem-scrollbar rounded-3xl" data-carrossel-pista>
            <?php foreach ($banners as $i => $b):
                [$fundo, $brilho] = $temas[$b['tema']] ?? $temas['grafite'];
                $foto  = $b['imagem'] ?? null;
                $temProduto = $b['produto_id'] && $b['produto_preco'] !== null;
                $desc  = $temProduto ? descontoPercent($b['produto_preco_anterior'] ? (float) $b['produto_preco_anterior'] : null, (float) $b['produto_preco']) : null;
                $carga = $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"';
            ?>
            <div class="relative w-full shrink-0 snap-start overflow-hidden text-white <?= $foto ? 'bg-grafite' : $fundo ?> <?= $b['link'] ? 'cursor-pointer' : '' ?>"
                 <?= $b['link'] ? 'data-card="' . e(url($b['link'])) . '"' : '' ?> role="group" aria-roledescription="destaque" aria-label="<?= $i + 1 ?> de <?= count($banners) ?>">

                <?php if ($foto): ?>
                <!-- Fotografia real a ocupar o banner; véu escuro do lado do texto para garantir leitura -->
                <img src="<?= asset('img/' . $foto) ?>" alt="" class="absolute inset-0 h-full w-full object-cover object-[70%_center]" width="2400" height="900" <?= $carga ?>>
                <div class="absolute inset-0 bg-gradient-to-t from-[#060A18]/90 via-[#060A18]/40 to-transparent md:bg-gradient-to-r md:from-[#060A18]/85 md:via-[#060A18]/45 md:to-transparent" aria-hidden="true"></div>
                <?php else: ?>
                <!-- Profundidade: faixas inclinadas como as diagonais do monograma "AP" -->
                <div class="pointer-events-none absolute inset-y-0 right-[8%] w-40 -skew-x-[22deg] bg-white/[0.06] md:right-[26%]" aria-hidden="true"></div>
                <div class="pointer-events-none absolute inset-y-0 right-[2%] w-12 -skew-x-[22deg] bg-gradient-to-b from-[#00C2FF]/30 to-transparent md:right-[20%]" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -left-32 -bottom-40 h-96 w-96 rounded-full bg-[#00C2FF]/10 blur-3xl" aria-hidden="true"></div>
                <?php endif; ?>

                <div class="relative grid items-center gap-6 px-6 pt-8 pb-16 sm:px-10 sm:py-12 lg:px-14 <?= $foto ? 'min-h-[440px] sm:min-h-[420px] lg:min-h-[460px] content-end md:content-center md:grid-cols-2' : 'md:grid-cols-[1.1fr_1fr] lg:min-h-[460px]' ?>">
                    <div class="max-w-xl">
                        <?php if ($desc): ?>
                        <span class="mb-4 inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs sm:text-sm font-semibold backdrop-blur-sm ring-1 ring-white/20">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#FF8A63]"></span> Poupe <?= $desc ?>% por tempo limitado
                        </span>
                        <?php endif; ?>
                        <h2 class="font-display text-[2rem] leading-[1.02] sm:text-5xl lg:text-[3.75rem] font-extrabold tracking-tight [text-wrap:balance]"><?= e($b['titulo']) ?></h2>
                        <?php if ($b['subtitulo']): ?>
                        <p class="mt-4 text-[15px] sm:text-lg leading-relaxed text-white/80 max-w-md"><?= e($b['subtitulo']) ?></p>
                        <?php endif; ?>
                        <?php if ($b['link']): ?>
                        <a href="<?= url($b['link']) ?>" class="btn group mt-6 sm:mt-8 h-12 px-6 gap-2 rounded-full bg-white text-grafite font-semibold shadow-lg shadow-black/20 hover:bg-white/90">
                            <?= e($b['texto_botao'] ?: 'Ver mais') ?>
                            <?= icone('seta-dir', 'h-4 w-4 transition-transform group-hover:translate-x-0.5') ?>
                        </a>
                        <?php endif; ?>
                    </div>

                    <?php if ($temProduto && !$foto): ?>
                    <div class="relative mx-auto w-full max-w-[250px] sm:max-w-xs md:max-w-[360px] md:justify-self-end md:mr-6">
                        <div class="absolute -inset-6 rounded-full <?= $brilho ?> opacity-30 blur-3xl" aria-hidden="true"></div>
                        <!-- Fotografia oficial num cartão branco: as fotos dos fabricantes vêm em fundo branco -->
                        <div class="relative rotate-2 rounded-[2rem] bg-white p-5 sm:p-7 shadow-[0_40px_80px_-20px_rgba(0,0,0,0.55)] ring-1 ring-white/40">
                            <img src="<?= imagemProduto(['imagem' => $b['produto_imagem'], 'categoria_slug' => $b['categoria_slug']]) ?>" alt="<?= e($b['produto_nome']) ?>"
                                 class="-rotate-2 w-full aspect-square object-contain" width="420" height="420" <?= $carga ?>>
                        </div>
                        <?php require __DIR__ . '/_banner-preco.php'; ?>
                    </div>
                    <?php elseif ($temProduto): ?>
                    <div class="absolute bottom-20 right-8 lg:right-14 hidden md:block">
                        <?php require __DIR__ . '/_banner-preco.php'; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (count($banners) > 1): ?>
        <div class="absolute bottom-5 left-6 sm:left-10 lg:left-14 flex items-center gap-2" data-carrossel-pontos>
            <?php foreach ($banners as $i => $b): ?>
            <button type="button" class="h-1.5 rounded-full bg-white/35 transition-all w-1.5 hover:bg-white/60 aria-[current=true]:w-8 aria-[current=true]:bg-white"
                    data-ir="<?= $i ?>" aria-label="Ir para destaque <?= $i + 1 ?>" <?= $i === 0 ? 'aria-current="true"' : '' ?>></button>
            <?php endforeach; ?>
        </div>
        <div class="absolute bottom-4 right-4 sm:right-6 hidden md:flex gap-2">
            <button type="button" class="btn-icone rounded-full bg-white/15 text-white ring-1 ring-white/20 backdrop-blur-md hover:bg-white/25" data-anterior aria-label="Destaque anterior"><?= icone('seta-esq') ?></button>
            <button type="button" class="btn-icone rounded-full bg-white/15 text-white ring-1 ring-white/20 backdrop-blur-md hover:bg-white/25" data-seguinte aria-label="Destaque seguinte"><?= icone('seta-dir') ?></button>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- ============ CATEGORIAS EM DESTAQUE ============ -->
<section class="container mt-10" aria-labelledby="t-categorias">
    <div class="mb-4 flex items-end justify-between gap-4">
        <h2 id="t-categorias" class="titulo-seccao">Compre por categoria</h2>
        <a href="<?= url('/categorias') ?>" class="link text-sm">Todas as categorias</a>
    </div>
    <div class="faixa lg:grid lg:grid-cols-5 lg:gap-4">
        <?php foreach ($categoriasDestaque as $c): ?>
        <a href="<?= url('/categoria/' . $c['slug']) ?>" class="group w-36 sm:w-44 lg:w-auto cartao p-3 transition duration-200 hover:-translate-y-1 hover:border-marca/40 hover:shadow-brilho">
            <div class="aspect-[4/3] rounded-xl bg-white flex items-center justify-center overflow-hidden">
                <img src="<?= imagemCategoria($c['imagem'] ?? $c['slug']) ?>" alt="" class="h-[85%] w-[85%] object-contain transition-transform duration-300 group-hover:scale-105" loading="lazy" width="200" height="150">
            </div>
            <div class="mt-3 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <p class="font-display text-sm sm:text-base font-bold leading-tight group-hover:text-marca transition-colors"><?= e($c['nome']) ?></p>
                    <p class="mt-0.5 text-xs text-suave num"><?= (int) $c['total_produtos'] ?> produtos</p>
                </div>
                <span class="hidden sm:inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-marca-suave text-marca transition-colors group-hover:bg-marca group-hover:text-white dark:group-hover:text-grafite" aria-hidden="true"><?= icone('seta-dir', 'h-4 w-4') ?></span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============ PROMOÇÕES DO DIA ============ -->
<?php if ($ofertas): ?>
<?php // Faixa azul-noite (tokens escuros): as promoções destacam-se do resto da página branca ?>
<section class="zona-escura relative mt-12 overflow-hidden bg-fundo py-10" aria-labelledby="t-ofertas">
    <div class="pointer-events-none absolute -top-32 right-[-5%] h-80 w-80 rounded-full bg-[#005CF0]/30 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-40 left-[10%] h-72 w-72 rounded-full bg-[#FF3D7F]/15 blur-3xl" aria-hidden="true"></div>
    <div class="relative container">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3">
                <h2 id="t-ofertas" class="titulo-seccao">Promoções do dia</h2>
                <?php if ($fimOfertas): ?>
                <p class="inline-flex items-center gap-2 rounded-full bg-coral px-3.5 h-9 text-sm font-semibold text-white" data-contagem="<?= e($fimOfertas) ?>">
                    <?= icone('relogio', 'h-4 w-4') ?> Terminam em <span class="num font-display font-bold" data-contagem-texto>--:--:--</span>
                </p>
                <?php endif; ?>
            </div>
            <a href="<?= url('/promocoes') ?>" class="link text-sm !text-coral">Ver todas as promoções</a>
        </div>
        <div class="faixa sm:grid sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 sm:gap-4">
            <?php foreach ($ofertas as $p): ?>
            <div class="w-[46%] sm:w-auto"><?php require RAIZ . '/app/Views/partials/produto-card.php'; ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============ MAIS VENDIDOS ============ -->
<section class="container mt-12" aria-labelledby="t-vendidos">
    <div class="mb-4 flex items-end justify-between gap-4">
        <h2 id="t-vendidos" class="titulo-seccao">Os mais vendidos</h2>
        <a href="<?= url('/produtos?ordem=mais-vendidos') ?>" class="link text-sm">Ver mais</a>
    </div>
    <div class="faixa sm:grid sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 sm:gap-4">
        <?php foreach ($maisVendidos as $p): ?>
        <div class="w-[46%] sm:w-auto"><?php require RAIZ . '/app/Views/partials/produto-card.php'; ?></div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============ MARCAS PARCEIRAS ============ -->
<section class="container mt-12" aria-labelledby="t-marcas">
    <div class="mb-4 flex items-end justify-between gap-4">
        <h2 id="t-marcas" class="titulo-seccao">Marcas oficiais</h2>
        <a href="<?= url('/marcas') ?>" class="link text-sm">Todas as marcas</a>
    </div>
    <ul class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2 sm:gap-3">
        <?php foreach ($marcas as $m): ?>
        <li>
            <a href="<?= url('/marca/' . $m['slug']) ?>" class="flex h-16 items-center justify-center rounded-full border border-linha bg-superficie font-display text-base sm:text-lg font-bold text-tinta/70 transition hover:border-marca/40 hover:bg-marca-suave hover:text-marca">
                <?= e($m['nome']) ?>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</section>

<!-- ============ NOVIDADES ============ -->
<?php if ($novidades): ?>
<section class="container mt-12 mb-14" aria-labelledby="t-novidades">
    <div class="mb-4 flex items-end justify-between gap-4">
        <h2 id="t-novidades" class="titulo-seccao">Acabados de chegar</h2>
        <a href="<?= url('/novidades') ?>" class="link text-sm">Ver novidades</a>
    </div>
    <div class="faixa sm:grid sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 sm:gap-4">
        <?php foreach ($novidades as $p): ?>
        <div class="w-[46%] sm:w-auto"><?php require RAIZ . '/app/Views/partials/produto-card.php'; ?></div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============ ATENDIMENTO ============ -->
<section class="container mb-14">
    <div class="zona-escura relative overflow-hidden rounded-2xl bg-fundo p-6 sm:p-10 flex flex-col md:flex-row md:items-center gap-5 justify-between">
        <div class="pointer-events-none absolute inset-y-0 right-[30%] w-32 -skew-x-[22deg] bg-white/[0.04]" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-[#005CF0]/35 blur-3xl" aria-hidden="true"></div>
        <div class="relative">
            <p class="mb-2 text-xs font-bold uppercase tracking-[0.2em] text-ciano">Ajuda personalizada</p>
            <h2 class="font-display text-xl sm:text-3xl font-bold">Não sabe qual escolher?</h2>
            <p class="mt-1 text-suave max-w-xl">Diga-nos para que precisa e o orçamento. Um técnico responde no WhatsApp com 2 ou 3 opções.</p>
        </div>
        <a href="<?= e(linkWhatsapp('Olá! Preciso de ajuda para escolher um produto.')) ?>" target="_blank" rel="noopener" class="relative btn-whatsapp h-12 px-6 shrink-0">
            <?= icone('whatsapp') ?> Pedir recomendação
        </a>
    </div>
</section>
