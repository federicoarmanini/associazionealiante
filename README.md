# Sito dell'Associazione L'Aliante

Tema WordPress per [associazione-aliante.it](https://www.associazione-aliante.it/), il sito dell'Associazione di volontariato L'Aliante di Bologna.

## Cosa c'è

| Percorso | Contenuto |
| --- | --- |
| [`tema-wordpress/aliante/`](tema-wordpress/aliante/) | I file sorgente del tema |
| [`tema-wordpress/aliante.zip`](tema-wordpress/aliante.zip) | Il tema pronto da caricare in WordPress |
| [`tema-wordpress/testi-da-incollare/`](tema-wordpress/testi-da-incollare/) | I testi nuovi di Chi siamo, Attività, Contatti, Sostienici e Dona ora |
| [`tema-wordpress/INSTALLAZIONE.md`](tema-wordpress/INSTALLAZIONE.md) | La guida all'installazione, passo per passo |

## In breve

- Il tema è accessibile, leggero e senza librerie esterne. I caratteri sono inclusi, quindi non si usa Google Fonts.
- È compatibile con WordPress 4.9 e successivi e con PHP 5.6 e successivi. Conviene comunque usare le versioni più recenti.
- Pagine, articoli, foto e menu restano quelli del sito attuale: cambia solo l'aspetto.
- Recapiti, IBAN, codice fiscale e PayPal si modificano da **Aspetto → Personalizza → Dati dell'associazione**.

## Aggiornare lo zip dopo una modifica

Se modifichi i file in `tema-wordpress/aliante/`, rigenera lo zip dalla cartella `tema-wordpress`:

```bash
zip -r aliante.zip aliante
```

Poi caricalo di nuovo da **Aspetto → Temi → Aggiungi nuovo → Carica tema** e scegli **Sostituisci il tema attuale con quello caricato**.
