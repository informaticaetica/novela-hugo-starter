# contemporaryart.app

Da questo repository si gestiscono il sito WordPress contemporaryart.app (cartella `wordpress/`, più gli strumenti WordPress.com) e il gioco «Notte in galleria» (`static/galleria/`).

## Regole date dal proprietario

- **Scopo del sito**: promuovere la conoscenza dell'arte internazionale (13 nov 2026).
- **Ogni articolo ha due versioni, italiana e inglese, come articoli separati e abbinati**, con cura per la SEO (14 nov 2026: scelta del proprietario, dopo aver provato per un giorno le due lingue nella stessa pagina). Vale anche per le pagine (Info/About, Artisti/Artists, Contatti/Contact, Comincia da qui/Start here).
  - L'articolo inglese è un articolo a sé, creato con `meta: {"caa_versione_inglese_di": <ID dell'articolo italiano>}`: da quel campo il plugin ricava tutto il resto (elenchi separati, indice inglese sotto `/en/`, link fra le versioni, hreflang, menu nella lingua giusta).
  - Titolo, indirizzo (slug) e riassunto in inglese; stessa categoria e stessi tag dell'italiano; data un minuto dopo l'originale. Il riassunto (excerpt) va sempre compilato, in entrambe le versioni: diventa la descrizione per i motori di ricerca.
  - Traduzione fedele: stessi dati e stessi link dell'italiano.
  - Se arriva un articolo con le due lingue nella stessa pagina, va diviso: la parte inglese diventa l'articolo abbinato, quella italiana resta parola per parola.
  - Scelta mia, non del proprietario: le versioni inglesi si pubblicano con `_jetpack_dont_email_post_to_subs: true` e `jetpack_publicize_feature_enabled: false`, per non mandare due volte lo stesso articolo a iscritti e social.
- **Monografie degli artisti** (15 nov 2026): categoria «Artisti» (slug `artisti`, ID 73), una coppia italiano/inglese per artista della lista in `wordpress/pagine/artisti.html`.
  - Titolo «Nome Cognome: sottotitolo» (anche in inglese): il plugin trasforma in link il nome nelle pagine Artisti / Artists quando trova la monografia, nella lingua della pagina. Il nome nel titolo deve essere scritto come nell'elenco.
  - Solo fatti verificati su fonti esterne, che si elencano in fondo all'articolo. I dati di mercato vengono dal rapporto Artprice 2026 (`wordpress/` non lo contiene: si scarica da `imgpublic.artprice.com/pdf/the-contemporary-art-market-report-2026.pdf`). Nessuna immagine di opere: solo copertine originali (`copertina-artisti`, ID 529).
  - La data dell'articolo non può essere nel futuro rispetto all'ora del sito, altrimenti WordPress lo programma invece di pubblicarlo.
  - Scelta mia, non del proprietario: senza email agli iscritti (`_jetpack_dont_email_post_to_subs: true`); la newsletter, se vuole, la decide lui.
- **Backup su GitHub abbandonato** (15 nov 2026): il proprietario ha detto di lasciar perdere. Non riproporre la pianificazione settimanale; i file già salvati in `wordpress/backup/` restano come sono. Il file `.claude/settings.json` per le autorizzazioni permanenti non si può scrivere da una sessione (lo blocca il sistema): lo crea il proprietario.
- **Il gioco online si aggiorna solo quando lo dice il proprietario** (12 nov 2026). Il 1 gen 2027 l'ha chiesto: sul sito il plugin «Notte in galleria» è ora alla 1.2.1.
  - **Sezione Accardi** (1 gen 2027): pagina madre «Sezione Accardi» (ID 542, `/accardi/`) con dentro la pagina del gioco «Notte in galleria» (ID 468, `/accardi/notte-in-galleria/`), entrambe protette da password (la conosce il proprietario: non si scrive nel repository, che può essere pubblico) e con l'avviso in alto «Vietata la diffusione. Ad uso esclusivo di Angelo Accardi» (shortcode `[nig_avviso]`, visibile anche prima della password).
  - Le due pagine sono nell'elenco `caa_pagine_escluse` del plugin veste: fuori da menu, elenchi, ricerca, mappa del sito e motori di ricerca; senza pulsanti di condivisione. Si raggiungono solo con l'indirizzo. Sono solo in italiano (scelta mia: sono riservate, niente versione inglese).
  - Telefono: il gioco riempie lo schermo, chiede di ruotarlo in orizzontale, parte con la grafica semplice; la partita a due resta solo da computer. Provato con un browser a schermo da telefono, non su telefoni veri.
  - La password protegge le pagine, non i file del gioco: chi conosce l'indirizzo diretto di `wp-content/plugins/notte-in-galleria/gioco/index.html` lo apre senza password.
- Sul sito, niente lunghe serie di modifiche una per una: il proprietario ha interrotto l'aggiornamento di 56 articoli uno alla volta. (Interpretazione mia: preferire una sola modifica al plugin.)

## Dove stanno le cose

- `wordpress/contemporary-art-veste/`: plugin del sito (veste grafica, «solo arte», due lingue, descrizioni per i motori). Si impacchetta con `wordpress/costruisci-veste.sh` e si prova con `wordpress/prove-veste/esegui.sh` prima di caricarlo.
- `wordpress/pagine/`: contenuto di pagine pubblicate a mano. `artisti.html` è la pagina Artisti; `manifesto-precedente.html` è la pagina «1 Start here» com'era prima della riscrittura del 14 nov 2026, da usare per ripristinarla.
- `wordpress/notte-in-galleria/` e `wordpress/costruisci-plugin.sh`: plugin del gioco.
