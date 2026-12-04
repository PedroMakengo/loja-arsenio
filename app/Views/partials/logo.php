<?php
/* Logótipo AP E-Commerce.
   $tamanho: 'sm' | 'md' (monograma "AP" + "E-COMMERCE" em texto, para barras) | 'lg' (logo completo empilhado).
   $claro = true em fundos sempre escuros (rodapé). Sem $claro, troca sozinho para a versão clara
   no modo escuro e dentro de .zona-escura (variante dark: do Tailwind). */
$tamanho = $tamanho ?? 'md';
$claro   = $claro ?? false;
$img = function (string $ficheiro, string $classe, int $w, int $h, string $extra = '') { ?>
    <picture class="<?= $extra ?>">
        <source srcset="<?= asset("img/$ficheiro.webp") ?>" type="image/webp">
        <img src="<?= asset("img/$ficheiro.png") ?>" alt="" class="<?= $classe ?>" width="<?= $w ?>" height="<?= $h ?>" decoding="async">
    </picture>
<?php };
$par = function (string $base, string $classe, int $w, int $h) use ($img, $claro) {
    if ($claro) { $img("$base-claro", $classe, $w, $h); return; }
    $img($base, $classe, $w, $h, 'dark:hidden');
    $img("$base-claro", $classe, $w, $h, 'hidden dark:block');
};
?>
<?php if ($tamanho === 'lg'): ?>
<span class="inline-flex" role="img" aria-label="<?= e(NOME_SITE) ?>">
    <?php $par('logo', 'h-20 sm:h-24 w-auto', 532, 256); ?>
</span>
<?php else: $alturaMono = $tamanho === 'sm' ? 'h-8' : 'h-9 sm:h-10'; ?>
<span class="inline-flex items-center gap-2" role="img" aria-label="<?= e(NOME_SITE) ?>">
    <?php $par('logo-marca', "$alturaMono w-auto", 407, 160); ?>
    <span class="font-display font-bold uppercase leading-none tracking-[0.22em] <?= $tamanho === 'sm' ? 'text-[10px]' : 'hidden min-[380px]:inline text-[10px] sm:text-[11px]' ?> <?= $claro ? 'text-white' : 'text-tinta' ?>" aria-hidden="true">E-Commerce</span>
</span>
<?php endif; ?>
<?php $claro = false; unset($img, $par); ?>
