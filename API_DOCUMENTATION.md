# Documentation de l'API (Ephod Consulting)

Cette documentation est destinée à l'intégration Front-End (React, Vue, HTML/JS natif, etc.).
Le back-end Laravel agit actuellement comme un système "Headless" (API REST). Toutes les routes retournent des données au format **JSON**.

L'URL de base (Base URL) de l'API en développement est habituellement `http://localhost:8000`. 
En production, il s'agira du nom de domaine (ex: `https://api.ephodconsulting.com/`).

---

## 1. Endpoints de Consultation (GET)

### 🏠 Accueil
*Retourne les données principales pour peupler la page d'accueil.*
- **Endpoint :** `GET /`
- **Format de Réponse :**
```json
{
  "latestProjects": [ ... ], // Les 3 derniers projets terminés
  "services": [ ... ],       // Les 6 premiers services
  "partners": [ ... ]        // Tous les partenaires
}
```

### 👥 Équipe (Qui sommes-nous)
*Retourne la liste des consultants membres de l'équipe.*
- **Endpoint :** `GET /qui-sommes-nous`
- **Format de Réponse :**
```json
{
  "consultants": [
    {
      "id": 1,
      "nom": "Jean Doe",
      "poste_fr": "Consultant Senior",
      "photo_path": "consultants/XyZ.jpg",
      "linkedin_url": "https://linkedin.com/in/jeandoe"
    }
  ]
}
```

### 🛠 Nos Services
*Retourne le catalogue complet des services.*
- **Endpoint :** `GET /nos-services`
- **Format de Réponse :**
```json
{
  "services": [ ... ]
}
```

### 🏆 Nos Réalisations (Terminées)
*Retourne la liste paginée ou complète des projets terminés.*
- **Endpoint :** `GET /nos-realisations`
- **Format de Réponse :**
```json
{
  "realisations": [ ... ] // Où status = 'COMPLETED'
}
```

### 🚧 En Cours de Réalisation
*Retourne la liste des projets en cours.*
- **Endpoint :** `GET /en-cours-de-realisation`
- **Format de Réponse :**
```json
{
  "realisations": [ ... ] // Où status = 'ONGOING'
}
```

### 💼 Offres d'Emploi
*Retourne les offres actives (dont la date limite n'est pas passée).*
- **Endpoint :** `GET /offres-d-emploi`
- **Format de Réponse :**
```json
{
  "offres": [ ... ]
}
```

---

## 2. Endpoints d'Action (POST)

### ✉️ Formulaire de Contact
*Enregistre un message en BDD et déclenche l'envoi d'un email de notification asynchrone.*
- **Endpoint :** `POST /contact`
- **Headers requis :**
  - `Accept: application/json`
  - `Content-Type: application/json`
- **Rate Limiting :** 5 requêtes par minute (Anti-spam)
- **Payload (Body) :**
```json
{
  "name": "Jean Dupont",
  "email": "jean.dupont@email.com",
  "phone": "0102030405",  // Optionnel
  "subject": "Devis",      // Optionnel
  "content": "Bonjour, je souhaite un devis..."
}
```
- **Réponses Attendues :**
  - `200 OK` : 
    ```json
    { "success": "Votre message a été envoyé avec succès." }
    ```
  - `422 Unprocessable Entity` (Erreurs de validation) :
    ```json
    {
      "message": "The given data was invalid.",
      "errors": {
        "email": ["L'adresse email est requise."],
        "content": ["Le contenu du message est requis."]
      }
    }
    ```

---

## 3. SEO (Sitemap)

### 🗺 Sitemap XML
*Généré dynamiquement. Doit être soumis à Google Search Console.*
- **Endpoint :** `GET /sitemap.xml`
- **Format de Réponse :** Fichier de type `application/xml`

---

## Informations sur les Images (Stockage)
Toutes les images retournées par l'API (ex: `photo_path` ou `image_path`) s'accompagnent uniquement de leur chemin interne (ex: `services/image.jpg`).
Le Front-End devra y concaténer l'url du stockage :
- `<img src="http://localhost:8000/storage/services/image.jpg" />`
(Attention à bien faire un `php artisan storage:link` sur votre serveur pour rendre le dossier accessible).
