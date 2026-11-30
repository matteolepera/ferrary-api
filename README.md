# Ferrary API

Il backend di **Ferrary**, l'archivio di tutte le Ferrari.
Contiene i dati e li fornisce al sito, **[ferrary-web](https://github.com/matteolepera/ferrary-web)**, che si installa dopo questo.

## Cosa serve

- **[Laravel Herd](https://herd.laravel.com)**: installa PHP e Composer, i programmi che fanno funzionare l'API.
- **[DBngin](https://dbngin.com)**: avvia il database. Aprilo, premi **+**, scegli **MySQL 8.4**, premi **Create** e poi **Start**.

## Installazione

Apri il terminale (su Mac l'app **Terminale**, su Windows **PowerShell**) ed esegui i comandi uno alla volta.

**1. Scarica il progetto ed entra nella sua cartella**

```bash
git clone https://github.com/matteolepera/ferrary-api.git
cd ferrary-api
```

Non hai Git? Su GitHub premi **Code → Download ZIP**, estrai la cartella e, nel terminale, entraci con `cd`.

**2. Scarica le librerie del progetto**

```bash
composer install
```

**3. Crea il file delle impostazioni**

```bash
cp .env.example .env
php artisan key:generate
```

Poi apri il file `.env` con un editor di testo e scegli email e password con cui entrerai nell'area admin:

```dotenv
MASTER_EMAIL=tua-email@esempio.it
MASTER_PASSWORD=almeno-8-caratteri
```

**4. Crea il database con tutte le Ferrari**

```bash
php artisan migrate --seed
php artisan storage:link
```

Se ti chiede di creare il database, premi Invio. Il primo comando crea le tabelle e carica l'archivio, il secondo rende visibili le foto.

## Avvio

```bash
composer dev
```

L'API è accesa su <http://localhost:8000> finché il terminale resta aperto.
Ora installa il sito seguendo il README di **[ferrary-web](https://github.com/matteolepera/ferrary-web)**.

## Se qualcosa non va

- **`php` o `composer` non trovati**: chiudi e riapri il terminale.
- **`Connection refused`**: il database è spento, premi **Start** in DBngin.
- **`Access denied`**: nel file `.env` scrivi in `DB_USERNAME` e `DB_PASSWORD` l'utente e la password del tuo MySQL.

## Per gli sviluppatori

La documentazione degli endpoint è su <http://localhost:8000/docs/api>.
`php artisan ferrary:import` ricarica l'archivio dai file di `database/data`, e `composer check` controlla il codice ed esegue i test.
I test usano un database a parte: copia `.env` in `.env.testing`, imposta `APP_ENV=testing` e `DB_DATABASE=ferrary_testing`, poi crealo con `php artisan migrate --env=testing`.
