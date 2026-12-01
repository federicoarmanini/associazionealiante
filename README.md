# Sito dell'Associazione L'Aliante

Nuova versione statica di [associazione-aliante.it](https://www.associazione-aliante.it/): HTML e CSS semplici, senza WordPress né librerie esterne.

## Struttura

| File | Pagina |
| --- | --- |
| `index.html` | Homepage |
| `chi-siamo/index.html` | Chi siamo |
| `attivita/index.html` | Attività |
| `contatti/index.html` | Contatti |
| `sostienici-2/index.html` | Sostienici |
| `sostienici-2/dona-ora/index.html` | Dona ora |
| `assets/stile.css` | Grafica comune a tutte le pagine |
| `assets/sito.js` | Menu, carosello della homepage, pulsanti "Copia" |

Gli indirizzi sono gli stessi del sito WordPress, così i link già condivisi continuano a funzionare.

## Come modificare

- **Testi**: apri il file HTML della pagina e cambia il testo tra i tag.
- **Menu e piè di pagina**: sono ripetuti in ogni pagina. Se li cambi, cambiali in tutti i file.
- **Foto**: per ora vengono caricate dal sito attuale (`/wp-content/uploads/...`). Se il sito WordPress viene spento, la cartella `wp-content/uploads` va copiata sul nuovo server.

## Provarlo sul computer

I link iniziano con `/`, quindi il sito va aperto tramite un piccolo server locale e non facendo doppio clic sul file:

```bash
python3 -m http.server 8000
```

Poi apri http://localhost:8000 nel browser.

## Pagine ancora da rifare

Il nome e la storia, Il volontariato, Consulenza legale, Amministrazione trasparente, le singole attività, Eventi, News, I Notiziari, Amici, il progetto "Insieme a noi per il dopo di noi" e i singoli articoli. Finché non sono rifatte, i link portano alle pagine WordPress esistenti, purché il nuovo sito sia pubblicato insieme a WordPress.
