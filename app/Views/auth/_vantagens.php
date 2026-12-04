<?php /** Painel lateral de /entrar e /registar com a identidade AP E-Commerce (só desktop). */ ?>
<aside class="zona-escura relative hidden lg:flex flex-col justify-between overflow-hidden rounded-2xl bg-fundo p-10" aria-label="Vantagens da conta <?= e(NOME_SITE) ?>">
    <!-- Diagonais e brilho do monograma "AP" -->
    <div class="pointer-events-none absolute inset-y-0 right-[18%] w-36 -skew-x-[22deg] bg-white/[0.04]" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-y-0 right-[8%] w-10 -skew-x-[22deg] bg-gradient-to-b from-[#00C2FF]/25 to-transparent" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#005CF0]/40 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -left-24 -bottom-32 h-72 w-72 rounded-full bg-[#00C2FF]/15 blur-3xl" aria-hidden="true"></div>

    <div class="relative">
        <?php $tamanho = 'lg'; require RAIZ . '/app/Views/partials/logo.php'; ?>
        <p class="mt-8 font-display text-3xl font-bold leading-tight">Tudo o que precisa,<br><span class="bg-electrico bg-clip-text text-transparent">a um clique de distância.</span></p>
        <p class="mt-3 max-w-sm text-suave">Com a sua conta acompanha as encomendas, guarda favoritos e paga mais depressa da próxima vez.</p>
    </div>

    <ul class="relative mt-10 space-y-4">
        <?php foreach ([
            ['camiao',  'Acompanhe cada encomenda', 'Do pagamento à entrega, com aviso por email.'],
            ['coracao', 'Guarde os seus favoritos', 'E volte a eles em qualquer dispositivo.'],
            ['cartao',  'Checkout mais rápido',     'Moradas guardadas, pagamento em segundos.'],
            ['escudo',  'Compra segura',            'Produtos novos, com garantia e factura.'],
        ] as [$ic, $t, $d]): ?>
        <li class="flex items-start gap-3">
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-marca-suave text-ciano ring-1 ring-linha"><?= icone($ic, 'h-5 w-5') ?></span>
            <div>
                <p class="text-sm font-bold"><?= $t ?></p>
                <p class="text-sm text-suave"><?= $d ?></p>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>
</aside>
