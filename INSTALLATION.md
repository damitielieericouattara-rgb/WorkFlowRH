# Installation XAMPP/WAMP

1. Copier le dossier `WorkFlowRH` dans `C:\xampp\htdocs\WorkFlowRH` ou `C:\wamp64\www\WorkFlowRH`.
2. Démarrer Apache et MySQL.
3. Ouvrir phpMyAdmin puis importer `database/schema.sql`.
4. Vérifier `includes/config/database.php` :
   - host `127.0.0.1`
   - port `3306`
   - base `workflowrh`
   - utilisateur `root`
   - mot de passe vide par défaut XAMPP.
5. Activer `mod_rewrite` dans Apache si les routes `/api/v1/...` ne répondent pas.
6. Ouvrir `http://localhost/WorkFlowRH/login.php`.
7. Se connecter avec `superadmin@workflowrh.local` et `Admin@2026`.

En production, activer HTTPS, définir des variables d’environnement, renforcer les permissions du dossier `uploads`, et planifier une sauvegarde quotidienne de la base.
