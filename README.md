# Sito dell'Associazione L'Aliante

Tema WordPress per [associazione-aliante.it](https://www.associazione-aliante.it/), il sito dell'Associazione di volontariato L'Aliante di Bologna.

![Homepage su computer](docs/anteprime/home.jpg)

| Telefono | Sostienici | Attività |
| --- | --- | --- |
| <img src="docs/anteprime/home-mobile.jpg" alt="Homepage su telefono" width="220"> | <img src="docs/anteprime/sostienici.jpg" alt="Pagina Sostienici" width="360"> | <img src="docs/anteprime/attivita.jpg" alt="Pagina Attività" width="360"> |

Gli screenshot sono presi da una copia di prova di WordPress con le pagine e gli articoli veri del sito.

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
- Supera il controllo automatico di accessibilità (axe, criteri WCAG 2.1 AA) su homepage, pagine, elenchi, ricerca e pagina 404.
- Funziona con l'editor classico e con l'editor a blocchi: pulsanti, citazioni, tabelle, file e colonne hanno la grafica del sito, e l'editor mostra i colori del sito.
- Se non c'è un plugin SEO, il tema aggiunge da solo descrizione e anteprima per i social. Se manca un'icona del sito, usa l'aliante come icona.
- Nella pagina Contatti c'è un modulo di contatto. Manda un'email all'associazione e salva una copia di ogni messaggio in Bacheca. Ha un antispam senza captcha e chiede il consenso privacy.
- Le pagine si stampano pulite, senza menu e con gli indirizzi dei link.
- Recapiti, IBAN, codice fiscale e PayPal si modificano da **Aspetto → Personalizza → Dati dell'associazione**.

## Aggiornare lo zip dopo una modifica

Se modifichi i file in `tema-wordpress/aliante/`, rigenera lo zip dalla cartella `tema-wordpress`:

```bash
zip -r aliante.zip aliante
```

Poi caricalo di nuovo da **Aspetto → Temi → Aggiungi nuovo → Carica tema** e scegli **Sostituisci il tema attuale con quello caricato**.
