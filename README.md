# Ferrary API

API REST dell'archivio **Ferrary**: il catalogo di tutte le Ferrari, dalle stradali alle Formula 1, con l'area riservata in cui lo staff lo cura.
Fornisce i dati al sito [ferrary-web](https://github.com/matteolepera/ferrary-web).

## Funzionalità

**Catalogo pubblico**

- Oltre 200 modelli organizzati in famiglie, ciascuno con le sue versioni.
- Schede tecniche complete: dimensioni, prestazioni, motorizzazione termica, ibrida o elettrica, risultati in gara.
- Cataloghi di motori, designer e piloti, collegati alle versioni.
- Ricerca e filtri per famiglia, tipo di veicolo, alimentazione e anni di produzione.
- Contenuti in italiano e in inglese, scelti in base alla lingua del visitatore.

**Area riservata**

- Creazione e modifica di modelli, versioni, motori, designer e piloti, con validazione completa dei dati.
- Galleria fotografica per ogni versione, con copertina e ordinamento.
- Pubblicazione immediata o programmata a una data futura, e bozze invisibili al pubblico.
- Cestino con ripristino ed eliminazione definitiva.
- Staff con tre ruoli (Master, Admin, Moderatore) e permessi distinti.
- Registro di tutte le modifiche: chi ha cambiato cosa, e con quali valori.

## Tecnologie

- **Laravel 13** su **PHP 8.4**, con **MySQL 8.4**
- **Sanctum** per l'autenticazione dello staff, tramite cookie di sessione
- **Scramble** per la documentazione OpenAPI generata dal codice
- **Spatie Activitylog** e **Spatie Translatable** per il registro e i contenuti bilingue
- **Pest**, **Larastan** e **Pint** per test, analisi statica e stile

## Architettura

Gli endpoint pubblici, sotto `/api`, mostrano solo i contenuti pubblicati e non richiedono accesso.
Quelli dello staff, sotto `/api/admin`, richiedono il login e sono regolati da policy per ruolo.

I dati dell'archivio vivono in file JSON in `database/data`, uno per famiglia: il comando `php artisan ferrary:import` li carica nel database e si può rilanciare senza creare duplicati.

```text
app/
├── Http/Controllers/Api/   endpoint pubblici e Admin/
├── Http/Requests/          validazione dei dati in ingresso
├── Http/Resources/         forma delle risposte JSON
├── Models/                 modelli Eloquent e comportamenti condivisi
└── Policies/               permessi per ruolo
database/data/              l'archivio in JSON
tests/Feature/              test per area funzionale
```

## Avvio in locale

Requisiti: PHP 8.3 o successivo, Composer e MySQL 8.

```bash
git clone https://github.com/matteolepera/ferrary-api.git
cd ferrary-api
composer install
cp .env.example .env
php artisan key:generate
```

Nel file `.env` imposta le credenziali del database (`DB_*`) e quelle dell'utente master (`MASTER_EMAIL`, `MASTER_PASSWORD`). Poi:

```bash
php artisan migrate --seed
php artisan storage:link
composer dev
```

L'API è disponibile su <http://localhost:8000>, e la documentazione interattiva su <http://localhost:8000/docs/api>.

## Comandi utili

| Comando | Descrizione |
| --- | --- |
| `composer dev` | Avvia il server di sviluppo |
| `composer check` | Formattazione, analisi statica e test |
| `php artisan ferrary:import` | Aggiorna l'archivio dai file JSON |
| `php artisan app:make-master <email>` | Crea l'utente master o gli trasferisce il ruolo |

I test usano un database separato, configurato in `.env.testing` (`APP_ENV=testing`, `DB_DATABASE=ferrary_testing`).
