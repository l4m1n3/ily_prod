-- ============================================================================
-- Copie des articles de la boutique de Niamey (branch_id = 1)
-- vers la boutique de Maradi (branch_id = 5)
--
-- Règles :
--   * stock à 0 à Maradi (à saisir ensuite / via réapprovisionnement) ;
--   * même prix de vente, prix d'achat, description et seuil d'alerte ;
--   * un article déjà présent à Maradi sous le même nom n'est pas recopié
--     (Maradi garde ses prix locaux), sauf les "BOUQUET DE FLEUR" qui sont
--     des variantes de prix : ajoutés si le prix n'existe pas encore ;
--   * doublons internes à Niamey (même nom + même prix) copiés une seule fois ;
--   * l'article "erreur" n'est pas copié.
-- Les comparaisons de noms ignorent majuscules et accents (collation unicode_ci).
-- Le script peut être relancé sans créer de doublons.
-- ============================================================================

SET @niamey = 1;
SET @maradi = 5;

START TRANSACTION;

DROP TEMPORARY TABLE IF EXISTS tmp_a_copier;

CREATE TEMPORARY TABLE tmp_a_copier AS
SELECT MIN(n.id) AS id
FROM products n
WHERE n.branch_id = @niamey
  AND TRIM(n.name) <> 'erreur'
  AND NOT EXISTS (
        SELECT 1 FROM products m
        WHERE m.branch_id = @maradi
          AND TRIM(m.name) = TRIM(n.name)
          AND (m.price = n.price OR TRIM(n.name) <> 'BOUQUET DE FLEUR')
  )
GROUP BY TRIM(n.name), n.price;

INSERT INTO products
    (name, description, price, purchase_price, stock_quantity, branch_id,
     created_at, updated_at, alert_threshold)
SELECT n.name, n.description, n.price, n.purchase_price, 0, @maradi,
       NOW(), NOW(), n.alert_threshold
FROM products n
JOIN tmp_a_copier t ON t.id = n.id
ORDER BY n.id;

SELECT ROW_COUNT() AS articles_ajoutes_a_maradi;

DROP TEMPORARY TABLE tmp_a_copier;

COMMIT;
