-- =====================================================================
-- 016 — Nova marca: AP E-Commerce.
-- Os textos de marca gravados nos dados iniciais (002 e 008) deixam de
-- dizer "DIOTEKNO". Só altera os valores que ainda são os de origem,
-- por isso não mexe no que a equipa já tenha editado no painel.
-- =====================================================================

UPDATE zonas_entrega SET transportadora = 'Frota AP E-Commerce'
 WHERE transportadora = 'Frota DIOTEKNO';

UPDATE blog_categorias SET descricao = 'Lançamentos, chegadas à loja e novidades AP E-Commerce'
 WHERE slug = 'noticias' AND descricao = 'Lançamentos, chegadas à loja e novidades DIOTEKNO';
