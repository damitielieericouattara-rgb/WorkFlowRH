# WorkFlowRH

Application web RH et gestion de présence compatible XAMPP/WAMP, développée sans framework avec HTML, CSS, JavaScript vanilla, PHP 8+ et MySQL.

## Structure

- `assets/css`, `assets/js`, `assets/images` : styles, interactions AJAX, ressources visuelles.
- `api` : mini API REST JSON (`/api/v1/login`, `/api/v1/employees`, `/api/v1/attendance`, `/api/v1/leaves`, `/api/v1/payroll`).
- `admin`, `manager`, `employee` : interfaces par rôle avec dashboards, formulaires et validations.
- `config` et `includes/config` : configuration applicative et base de données.
- `controllers` : points d’extension pour actions métiers organisées.
- `includes` : bootstrap, sécurité, session, auth, helpers, génération PDF HTML imprimable.
- `models` : accès métier via PDO préparé.
- `database` : `schema.sql` complet avec tables, relations, triggers et données de test.
- `uploads` : contrats, documents, bulletins, avatars uploadés.
- `views/partials` : layout partagé, sidebar, topbar.

## Comptes de test

Mot de passe commun : `Admin@2026`

- `superadmin@workflowrh.local`
- `admin.rh@workflowrh.local`
- `manager@workflowrh.local`
- `employe@workflowrh.local`

## Ordre de développement suivi

1. Analyse du cahier des charges PDF.
2. Modèle relationnel MySQL, RBAC, audit, pointage, congés, paie, contrats.
3. Core PHP sécurisé : session, CSRF, PDO, rate limiting, uploads.
4. Modèles métier et mini API REST.
5. Dashboards par rôle.
6. UX responsive, dark mode, modals, toasts, recherche dynamique.
7. Exports CSV/Excel et fiches PDF imprimables via HTML.
8. Guide d’installation XAMPP.
