# Tema WordPress "L'Aliante": installazione

Il tema dà al sito WordPress attuale la nuova grafica. Pagine, articoli, foto e menu restano quelli di oggi: cambia solo l'aspetto. Si continua a scrivere e pubblicare dal pannello di WordPress come sempre.

## Prima di iniziare

1. **Fai un backup del sito** (file e database), dal pannello del provider oppure con un plugin come UpdraftPlus.
2. **Aggiorna WordPress, se puoi.** Il sito usa WordPress 4.9.26, una versione del 2018 che non riceve più aggiornamenti di sicurezza. Il tema funziona anche sulla 4.9, ma conviene passare all'ultima versione e a PHP 7.4 o successivo. Chiedi al provider quale versione di PHP è attiva.

## 1. Carica il tema

1. In WordPress vai su **Aspetto → Temi → Aggiungi nuovo → Carica tema**.
2. Scegli il file `aliante.zip` (si trova in questa cartella) e premi **Installa ora**.
3. Premi **Anteprima dal vivo** per vedere il sito con il nuovo tema prima di attivarlo. Se va bene, premi **Attiva e pubblica**.

Se qualcosa non va, riattiva il vecchio tema da **Aspetto → Temi**: non si perde nulla.

## 2. Controlla il menu

Vai su **Aspetto → Menu**. Il menu "principale" deve risultare assegnato a **Menu principale**. Di solito WordPress lo collega da solo, perché il nome della posizione è lo stesso del vecchio tema.

- La voce che porta a "Sostienici" diventa il pulsante rosso. Consiglio di trascinarla in fondo al menu, dopo "Contatti".
- Per rendere rossa un'altra voce: apri **Impostazioni schermata** (in alto a destra), attiva **Classi CSS** e scrivi `dona` nel campo della voce.

## 3. Inserisci i dati dell'associazione

In **Aspetto → Personalizza → Dati dell'associazione** trovi, già compilati:

- titolo e testo della homepage
- codice fiscale, IBAN, codice del pulsante PayPal, quota associativa
- indirizzi, telefoni, email, PEC, Facebook
- link a Statuto e privacy policy
- ID di Google Tag Manager

Se un dato cambia, lo modifichi qui e si aggiorna in tutto il sito: homepage, piè di pagina, pagine Contatti e Sostienici.

Il logo si cambia da **Aspetto → Personalizza → Identità del sito → Logo**. Se non ne scegli uno, il tema usa quello attuale dei 25 anni.

## 4. Incolla i testi nuovi (consigliato)

La cartella `testi-da-incollare` contiene i testi riscritti di cinque pagine:

| File | Pagina |
| --- | --- |
| `chi-siamo.html` | Chi siamo |
| `attivita.html` | Attività |
| `contatti.html` | Contatti |
| `sostienici.html` | Sostienici |
| `dona-ora.html` | Dona ora |

Per ognuna:

1. Apri la pagina in WordPress con **Modifica**.
2. Passa alla scheda **Testo**, non "Visuale". Con l'editor a blocchi: aggiungi un blocco **HTML personalizzato**.
3. Sostituisci tutto il contenuto con quello del file e premi **Aggiorna**.

I testi usano degli shortcode che prendono i dati dal punto 3:

| Shortcode | Cosa mostra |
| --- | --- |
| `[aliante_5x1000]` | Il riquadro del 5x1000 con il codice fiscale da copiare |
| `[aliante_iban]` | Gli IBAN, ognuno con il suo pulsante "Copia" |
| `[aliante_paypal]` | Il pulsante "Dona con PayPal". Per un altro pulsante: `[aliante_paypal codice="..."]` |
| `[aliante_vantaggi]` | I riquadri su detrazione e deduzione fiscale |
| `[aliante_contatti]` | Sedi, telefoni ed email |
| `[aliante_modulo]` | Modulo di contatto (nella pagina Contatti compare da solo) |

Si possono usare anche in qualunque altra pagina o articolo.

## Modulo di contatto

Nella pagina **Contatti** il modulo compare da solo, sotto i recapiti. Per metterlo in un'altra pagina, scrivi `[aliante_modulo]` nel testo.

- **Dove arrivano i messaggi.** Arrivano all'email dell'associazione. Per usare un altro indirizzo, compila **Personalizza → Dati dell'associazione → Modulo di contatto**. Rispondendo all'email, rispondi direttamente a chi ha scritto.
- **Copia di sicurezza.** Ogni messaggio viene salvato anche in Bacheca, nella voce **Messaggi**. La colonna "Avviso email" dice se l'email è partita. Se c'è scritto "Non partito", il messaggio è comunque lì.
- **Fai una prova subito dopo l'attivazione.** Molti hosting spediscono male le email di WordPress, che finiscono nello spam o non partono. Se succede, installa il plugin gratuito **WP Mail SMTP** e collegalo alla casella dell'associazione (per Libero: server `smtp.libero.it`, porta 465, SSL).
- **Antispam.** Non serve nessun captcha: il modulo scarta da solo i programmi automatici e accetta al massimo 5 messaggi all'ora dallo stesso indirizzo.
- **Privacy.** Per inviare bisogna accettare la privacy policy. Nell'informativa di iubenda va aggiunto il trattamento "modulo di contatto" (nome, email, telefono). Cancella i messaggi vecchi da **Messaggi** quando non servono più.

## Come funziona il tema

- **Homepage**: il carosello e le "News dall'Aliante" mostrano gli ultimi articoli della categoria **home** che hanno un'immagine in evidenza. Per mettere un articolo in homepage, spunta la categoria "home" e scegli un'immagine in evidenza, meglio se larga 1170 × 399 pixel. Il banner del 5x1000 si aggiunge da solo.
- **Pagine con sottopagine** (Chi siamo, Attività, Sostienici): sotto il testo compaiono in automatico le schede delle sottopagine.
- **Sottopagine**: hanno una colonna laterale con le altre pagine della stessa sezione.
- **Eventi e News**: tutti gli articoli in una sola pagina, divisi per anno.
- **Caratteri**: sono inclusi nel tema e non vengono scaricati da Google, così non serve il consenso ai cookie per i font.

### Dopo l'aggiornamento di WordPress

Con WordPress 5 o successivo gli articoli si scrivono con l'editor a blocchi. Il tema dà la grafica del sito a pulsanti, citazioni, tabelle, file da scaricare e colonne. Nell'editor i colori disponibili sono solo quelli del sito, così le pagine restano coerenti.

Per l'icona che compare nella scheda del browser, carica il logo quadrato da **Aspetto → Personalizza → Identità del sito → Icona del sito**. Finché non lo fai, il tema usa l'aliante.

## Plugin

- **Google Analytics by MonsterInsights**: si può disattivare. Usa Universal Analytics, che Google ha spento nel 2023. Il tema include già Google Tag Manager.
- **Ginger (cookie)**: Google Tag Manager andrebbe caricato solo dopo il consenso. Va verificato che il banner dei cookie lo blocchi, oppure va sostituito con il banner di iubenda (la privacy policy è già su iubenda).
- **MetaSlider**: lasciarlo attivo, perché è usato nella pagina "Weekend e vacanze".
