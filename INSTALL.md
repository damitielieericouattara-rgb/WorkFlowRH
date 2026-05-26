# Guide d'installation détaillé — WorkFlowRH

## Configuration Apache (XAMPP)

1. Ouvrir `C:\xampp\apache\conf\httpd.conf`
2. Décommenter : `LoadModule rewrite_module modules/mod_rewrite.so`
3. Pour le répertoire `htdocs`, autoriser `.htaccess` :
```apache
<Directory "C:/xampp/htdocs">
    AllowOverride All
    Require all granted
</Directory>
```
4. Redémarrer Apache

## Configuration MySQL

1. Démarrer MySQL dans le panneau XAMPP
2. Optionnel : définir un mot de passe root via phpMyAdmin → Comptes utilisateurs
3. Mettre à jour `includes/config/database.php` si mot de passe non vide

## Import base de données

### Méthode rapide
```
http://localhost/WorkFlowRH/install.php
```

### Méthode phpMyAdmin
1. `http://localhost/phpmyadmin`
2. Nouvelle base : `workflowrh`, interclassement `utf8mb4_unicode_ci`
3. Onglet Importer → fichier `database/schema.sql`
4. Si erreurs sur les triggers, exécuter séparément le bloc `DELIMITER` du fichier SQL

## Variables PHP recommandées (`php.ini`)

```ini
upload_max_filesize = 10M
post_max_size = 12M
session.cookie_httponly = 1
date.timezone = Africa/Abidjan
```

## Dépannage

| Problème | Solution |
|----------|----------|
| Erreur connexion BDD | Vérifier MySQL démarré et identifiants dans `database.php` |
| 404 sur pages views | Utiliser URL complète avec `/WorkFlowRH/` |
| CSS non chargé | Vérifier `base_path` dans `includes/config/app.php` |
| Token CSRF invalide | Vider cookies / se reconnecter |
| GPS refusé | Autoriser géolocalisation navigateur ou utiliser pointage manuel |

## Production (hors XAMPP)

- Activer HTTPS et décommenter la redirection dans `.htaccess`
- Mettre `APP_DEBUG=false` via variable d'environnement
- Changer tous les mots de passe par défaut
- Restreindre l'accès à `install.php` (supprimer ou protéger)
