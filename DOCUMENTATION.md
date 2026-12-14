# Composant Workflow — mini-projet

*Kokou Etonam Dokanu — M2 Humanités numériques*

Source : documentation Symfony, **Utilities > [Workflows](https://symfony.com/doc/current/workflow.html)**.

## Objectif

Gérer le circuit de validation d'une notice d'œuvre avec une machine à états, au lieu de modifier son statut à la main dans le contrôleur. J'ai adapté l'exemple `blog_publishing` de la documentation à des notices d'oeuvre .

```mermaid
stateDiagram-v2
    [*] --> brouillon
    brouillon --> en_relecture : soumettre
    en_relecture --> publiee : publier
    en_relecture --> rejetee : rejeter
    rejetee --> brouillon : corriger
```

Règle métier ajoutée : une notice sans description ne peut pas être soumise.

## Installation

```bash
composer require symfony/workflow
```
Base SQLite (`.env`) : `DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"`, puis `make:migration`, `doctrine:migrations:migrate` et `symfony serve`. La démo est sur `/notices`.

## Ce que j'ai fait

| Fichier | Rôle | Section de la doc |
|---|---|---|
| `config/packages/workflow.yaml` | Workflow `publication_notice` de type `state_machine` (un seul statut à la fois), `marking_store` de type `method` sur la propriété `statut`, 4 places, 4 transitions, `audit_trail` activé | [Creating a Workflow](https://symfony.com/doc/current/workflow.html#creating-a-workflow), [Workflows and State Machines](https://symfony.com/doc/current/workflow/workflow-and-state-machine.html) |
| `src/Entity/Notice.php` | Entité avec `getStatut()` et `setStatut()`, utilisés par le marking store | [Creating a Workflow](https://symfony.com/doc/current/workflow.html#creating-a-workflow) |
| `src/Controller/NoticeController.php` | Injection avec `#[Target('publication_notice')]`, puis `can()` et `apply()` : le statut n'est jamais modifié directement | [Accessing the Workflow in a Class](https://symfony.com/doc/current/workflow.html#accessing-the-workflow-in-a-class) |
| `src/EventListener/NoticeGuardListener.php` | `#[AsGuardListener]` sur `soumettre` : `setBlocked()` si la description est vide | [Guard Events](https://symfony.com/doc/current/workflow.html#guard-events), [Blocking Transitions](https://symfony.com/doc/current/workflow.html#blocking-transitions) |
| `templates/notice/index.html.twig` | `workflow_transitions()` affiche seulement les boutons autorisés ; `workflow_can()` et `workflow_has_marked_place()` expliquent le blocage | [Usage in Twig](https://symfony.com/doc/current/workflow.html#usage-in-twig) |

## Démonstration

1. Notice sans description : pas de bouton `soumettre` (guard).
2. Notice avec description : `soumettre`, puis seuls `publier` et `rejeter` sont proposés.
3. `rejeter`, puis `corriger` : retour en `brouillon`.
4. Une transition forcée par l'URL est refusée par `can()`.
5. Les transitions sont tracées dans `var/log/dev.log` (audit trail).

Graphe du workflow : `php bin/console workflow:dump publication_notice --dump-format=mermaid` ([How to Dump Workflows](https://symfony.com/doc/current/workflow/dumping-workflows.html)).
