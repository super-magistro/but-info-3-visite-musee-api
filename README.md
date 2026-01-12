# Lancer la stack

1. Mettre dans un `.env` à la racine du projet (**c'est important que ce soit un `.env` et PAS un `.env.local` ou
   autre...**) :

```dotenv
# Uniquement sous linux ou Mac OSX
# Décommenter ces valeurs

#USER_NAME=jmalki01
#USER_ID=58708
#GROUP_NAME=jmalki01
#GROUP_ID=2001
DATABASE_NAME= # à remplir avec nos valeurs
DATABASE_USER=
DATABASE_USER_PASSWORD=
DATABASE_ROOT_PASSWORD=
DATABASE_PORT=
```

2. Exécuter `docker compose up --build`

3. Si pour une raison ou pour une autre il y a eu une erreur dans votre premier lancement de la stack, effectuer :

```bash
docker compose down -v 
```

Cela réinitialise les volumes, car Docker ne crée la base de données qu'au tout premier démarrage du conteneur.

# Importer un JSON de data existantes

1. Mettre le fichier dans `/src/sfapi`

2. Lancer la stack

3. Exécuter les migrations `php bin/console d:m:m`

    4. Exécuter la commande d'import
        * LR : `php bin/console app:import-json museum-de-la-rochelle.json museum-de-la-rochelle`
        * Rochefort : `php bin/console app:import-json musee-hebre-rochefort.json musee-hebre-rochefort`