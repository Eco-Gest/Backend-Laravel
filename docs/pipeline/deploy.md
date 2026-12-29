# Guide de Déploiement Production (OVH + Docker)

## 1. Préparation du VPS

1. Connectez-vous à votre VPS.
2. Installez Docker et Docker Compose.
3. Créez le dossier de destination :
   ```bash
   mkdir -p /var/www/ecogest/backend
   chown -R $USER:$USER /var/www/ecogest
   ```

## 2. Configuration GitHub Secrets

La liste complète des secrets attendus par le pipeline est dans [pipeline.md](pipeline.md#secrets-github-à-créer).

## 3. Configuration SSL (Nginx Host)

Le conteneur Docker est publié sur le port **8080**. Il est recommandé d'utiliser Nginx directement sur le VPS (hors Docker) comme reverse proxy pour gérer le SSL facilement avec Certbot.

Exemple de config `/etc/nginx/sites-available/mon-domaine.conf` sur le VPS :

```nginx
server {
    server_name api.mon-domaine.com;

    location / {
        proxy_pass http://127.0.0.1:8080;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
```

`X-Forwarded-For` est indispensable : l'API y lit l'adresse des visiteurs pour ses limites de débit. Elle ne
fait confiance qu'aux proxys d'adresse privée (`app/Http/Middleware/TrustProxies.php`). Fermer le port 8080
aux connexions extérieures dans le pare-feu.

Puis lancez : `sudo certbot --nginx -d api.mon-domaine.com`
