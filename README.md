# Sito dell'Associazione L'Aliante

> **Tema WordPress**: la cartella [`tema-wordpress/`](tema-wordpress/) contiene il tema "L'Aliante", da installare sul sito WordPress attuale. Le istruzioni sono in [`tema-wordpress/INSTALLAZIONE.md`](tema-wordpress/INSTALLAZIONE.md). Il resto del repository è la versione statica dello stesso sito, senza WordPress.

Nuova versione statica di [associazione-aliante.it](https://www.associazione-aliante.it/): HTML e CSS semplici, senza WordPress né librerie esterne.

## Struttura

- `index.html`: homepage
- `chi-siamo/`, `attivita/`, `contatti/`, `sostienici-2/`: le pagine principali, con le loro sottopagine (per esempio `attivita/weekend-e-vacanze/`)
- `category/eventi/`, `category/news/`, `category/fratelli/`: gli elenchi degli articoli, divisi per anno
- una cartella per ogni articolo (per esempio `finalmente-al-mare/`), con dentro il suo `index.html`
- `assets/stile.css`: la grafica comune a tutte le pagine
- `assets/sito.js`: menu, carosello della homepage, pulsanti "Copia"

Gli indirizzi sono gli stessi del sito WordPress, così i link già condivisi continuano a funzionare.

## Come modificare

- **Testi**: apri il file `index.html` della pagina e cambia il testo tra i tag.
- **Menu e piè di pagina**: sono ripetuti in ogni pagina. Se li cambi, fai un "trova e sostituisci" su tutti i file.
- **Nuovo articolo**:
  1. Copia la cartella di un articolo esistente e rinominala, per esempio `pranzo-di-pasqua-2027/`.
  2. Cambia titolo, data, testo e foto.
  3. Aggiungi una voce in cima all'elenco giusto (`category/eventi/index.html` o `category/news/index.html`).
  4. Se vuoi, aggiornala anche nella sezione "News dall'Aliante" della homepage.
- **Foto e PDF**: sono nella cartella `wp-content/uploads` del server attuale. Se il sito WordPress viene spento, quella cartella va copiata sul nuovo server.

## Provarlo sul computer

I link iniziano con `/`, quindi il sito va aperto tramite un piccolo server locale e non facendo doppio clic sul file:

```bash
python3 -m http.server 8000
```

Poi apri http://localhost:8000 nel browser.

## Cosa non c'è più rispetto a WordPress

- La ricerca interna e i commenti (non erano usati).
- Le pagine di prova (`/prova/`, `/pagina-di-esempio/`).
- Le pagine numerate degli elenchi (`/category/news/page/2/`…): ora ogni elenco sta in una sola pagina, divisa per anno.
