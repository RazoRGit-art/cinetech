# Plan de maintenance : CinéTech

Document de référence de la Tierce Maintenance Applicative (TMA) : comment un ticket est qualifié, traité et livré.

## Contexte

- Application reprise sans tests automatisés ; maintenance assurée en solo.
- Référente métier : Claire Moreau (Responsable Exploitation & Marketing).
- Environnement : PHP 8.4+ (8.5 en développement), Symfony 8.1, MySQL 8.

## Engagements de service (SLA)

| Priorité | Exemple | GTI (prise en charge) | GTR (rétablissement) |
|---|---|---|---|
| P0 | Crash 500, faille critique | < 1 h | < 4 h |
| P1 | Lenteur forte, faille CSRF, erreur de calcul | < 1 jour ouvré | prochain patch |
| P2 / P3 | Évolution, refactoring, cosmétique | planifiée | lot suivant |

## Qualification d'un ticket

Chaque demande devient une Issue GitHub avec :

- **Type ISO/IEC 14764** : `type:corrective`, `type:evolutive`, `type:adaptive`, `type:preventive`
- **Sévérité** : `sev:blocker`, `sev:major`, `sev:minor`, `sev:cosmetic`
- **Priorité** : `prio:P0` à `prio:P3`
- **Lot SemVer** (milestone) : `v1.0.1` (hotfix et sécurité), `v1.1.0` (évolutif, adaptatif, préventif), `v2.0.0` (refonte avec ruptures)
- Un corps structuré : contexte, étapes pour reproduire, résultat attendu / obtenu, checklist DoD.

## Workflow de traitement

1. **Prise en charge** : le ticket passe de *Ready* à *In Progress* sur le Kanban.
2. **Reproduction** : rejouer le scénario en local avant toute modification.
3. **Diagnostic** : `var/log/dev.log` (ou `symfony server:log`) et le Web Profiler (Exception, Logs, Doctrine pour les N+1).
4. **Isolation Git** : `hotfix/issue-XX` depuis `main` pour une urgence, sinon `fix/issue-XX-…` ou `feature/issue-XX-…` depuis `develop`.
5. **Correctif + test de non-régression** : 1 bug corrigé = 1 test PHPUnit ajouté.
6. **Pull Request** avec `Closes #XX`, ticket en *Review / QA*, puis merge et passage en *Done*.

## Definition of Done

- [ ] Branche dédiée depuis `main` ou `develop`
- [ ] Cause racine documentée (Journal RCA)
- [ ] Test PHPUnit couvrant la règle ou la route
- [ ] `php bin/phpunit` à 100 % et vérifié contre le sabotage
- [ ] `composer audit` sans vulnérabilité
- [ ] Pull Request relue avant merge

## Journal RCA

### Module Legacy : `/legacy/rapport` en erreur 500 (issue #14, PR #15)

| Rubrique | Contenu |
|---|---|
| Reproduction | Intégrer les 3 fichiers fournis, ouvrir `/legacy/rapport` |
| Attendu | HTTP 200, chiffres conformes au cahier des charges |
| Obtenu | HTTP 500 : `TypeError: strtoupper(): Argument #1 ($string) must be of type string, null given` (`LegacyBoxOfficeService.php:11`) |
| Cause racine | `formatBadge()` ne gère pas un tag `null` ; `calculateAverageRating()` divise par `count([])` |
| Bugs silencieux | notes `null` comptées comme 0 ; 65 ans exclu du tarif senior (`> 65`) ; remise abonné non cumulable (`elseif`) |
| Correctif | badge `[STANDARD]`, moyenne sur les seules notes renseignées (0 si aucune), `>= 65`, remises appliquées l'une après l'autre |
| Verrou | `LegacyBoxOfficeServiceTest` (15 cas) + `LegacyReportControllerTest` ; 8 sabotages sur 8 détectés |

## Historique des versions

| Version | Contenu |
|---|---|
| v1.0.1 | Verrouillage `ROLE_ADMIN`, avis liés au compte (XSS échappé, CSRF), module Legacy corrigé, dépendances à jour (`composer audit` propre) |
| v1.1.0 | Watchlist personnelle (voter anti-IDOR, taux de complétion, temps restant), filtre par note minimale |
| v2.0.0 (prévu) | Refonte billetterie VIP : paiement Stripe, QR code, abonnement |
