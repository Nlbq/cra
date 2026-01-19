# Guide de Sécurité - Configuration Git

Ce document explique comment protéger les fichiers sensibles lors du versionnement avec Git.

## Fichiers exclus du versionnement

Les fichiers suivants sont automatiquement exclus du dépôt Git grâce au fichier `.gitignore` :

### Fichiers d'environnement
- `.env` - Fichier de configuration contenant les credentials (base de données, clés de chiffrement, etc.)
- `env` - Fichier d'environnement alternatif
- `.env.*` - Tous les fichiers d'environnement (sauf `.env.example`)

### Fichiers de cache et logs
- `writable/cache/*` - Fichiers de cache (sauf `index.html`)
- `writable/logs/*` - Fichiers de logs (sauf `index.html`)
- `writable/debugbar/*.json` - Fichiers de debug (sauf `index.html`)
- `writable/session/*` - Fichiers de session (sauf `index.html`)
- `writable/uploads/*` - Fichiers uploadés par les utilisateurs (sauf `index.html`)

### Fichiers sensibles supplémentaires
- Clés et certificats (`.pem`, `.key`, `.crt`, `.cert`, `.p12`, `.pfx`)
- Fichiers de sauvegarde (`.bak`, `.backup`, `.old`, `.orig`)
- Fichiers temporaires (`.tmp`, `.temp`, `*.log`)

## Configuration initiale

### 1. Créer votre fichier `.env`

Copiez le fichier `env.example` vers `.env` :

```bash
cp env.example .env
```

### 2. Configurer les variables d'environnement

Éditez le fichier `.env` et remplissez les valeurs appropriées :

- **Base de données** : Configurez les identifiants de connexion
- **Clé de chiffrement** : Générez une clé sécurisée avec `php spark key:generate`
- **URL de base** : Définissez l'URL de votre application

### 3. Vérifier que `.env` n'est pas versionné

Vérifiez que votre fichier `.env` n'est pas suivi par Git :

```bash
git status
```

Le fichier `.env` ne doit **PAS** apparaître dans la liste des fichiers suivis.

## Vérification avant chaque commit

Avant de commiter vos changements, vérifiez toujours :

```bash
# Voir les fichiers qui seront commités
git status

# Vérifier qu'aucun fichier sensible n'est inclus
git diff --cached
```

## Si vous avez accidentellement commité un fichier sensible

Si vous avez déjà commité un fichier sensible (comme `.env`), suivez ces étapes :

1. **Retirer le fichier du dépôt** (mais le garder localement) :
   ```bash
   git rm --cached .env
   ```

2. **Ajouter `.env` au `.gitignore`** (déjà fait)

3. **Committer la suppression** :
   ```bash
   git commit -m "Retrait du fichier .env du versionnement"
   ```

4. **Si le fichier a été poussé sur un dépôt distant** :
   - Changez immédiatement tous les mots de passe et clés exposés
   - Considérez l'historique Git comme compromis
   - Utilisez `git filter-branch` ou `git filter-repo` pour nettoyer l'historique (avancé)

## Bonnes pratiques

1. **Ne jamais commiter** :
   - Les fichiers `.env` avec des valeurs réelles
   - Les mots de passe en clair
   - Les clés API ou tokens
   - Les certificats SSL

2. **Toujours utiliser** :
   - Le fichier `env.example` comme modèle
   - Des variables d'environnement pour les configurations sensibles
   - Des mots de passe forts et uniques

3. **Vérifier régulièrement** :
   - Que le `.gitignore` est à jour
   - Que les nouveaux fichiers sensibles sont exclus
   - L'historique Git pour détecter d'éventuelles fuites

## Commandes utiles

```bash
# Voir tous les fichiers ignorés
git status --ignored

# Vérifier qu'un fichier est bien ignoré
git check-ignore -v .env

# Lister tous les fichiers suivis par Git
git ls-files

# Vérifier les fichiers sensibles dans l'historique (à éviter)
git log --all --full-history -- .env
```

## Support

Si vous avez des questions ou des préoccupations concernant la sécurité, consultez la documentation officielle de CodeIgniter 4 ou contactez votre administrateur système.
