# workflow-demo

Mini-projet Symfony pour le TP noté : découverte du composant **[Workflow](https://symfony.com/doc/current/workflow.html)**.

L'exemple `blog_publishing` de la documentation est repris et appliqué à des notices d'œuvres, comme dans un catalogue de musée : rédaction, relecture, puis publication ou rejet. Une notice sans description ne peut pas être soumise.

📄 Documentation détaillée : [DOCUMENTATION.md](DOCUMENTATION.md)

## Lancer le projet

Prérequis : PHP 8.2+, Composer, Symfony CLI, extension `pdo_sqlite`.

```bash
git clone https://github.com/dokanoukok-debug/workflow-demo.git
cd workflow-demo
composer install
php bin/console doctrine:migrations:migrate
symfony serve
```

Puis ouvrir http://127.0.0.1:8000/notices

## Auteur

Kokou Etonam Dokanu — M2 Humanités numériques
