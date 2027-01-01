#!/usr/bin/env bash
# Backup dei contenuti pubblici di contemporaryart.app: articoli, pagine, categorie, tag, media (dati e indirizzi).
# Usa l'interfaccia pubblica REST di WordPress: non servono password. Salva in wordpress/backup/AAAA-MM-GG/.
# Non include le bozze né gli articoli privati (servono accessi), né i file dei media (solo i loro dati).
set -uo pipefail
qui="$(cd "$(dirname "$0")" && pwd)"
sito="https://contemporaryart.app"
oggi="$(date +%F)"
dest="$qui/$oggi"
mkdir -p "$dest"
esito=0

scarica() {   # nome endpoint: una pagina alla volta, ogni pagina in un file a sé
  local nome="$1" endpoint="$2" pagina=1 totale=1 intest="$dest/.intestazioni"
  while [ "$pagina" -le "$totale" ]; do
    if ! curl -sS -m 120 -D "$intest" -o "$dest/$nome-$pagina.json" \
         "$sito/wp-json/wp/v2/$endpoint?per_page=50&page=$pagina"; then
      echo "errore: $nome, pagina $pagina" >&2
      esito=1
      break
    fi
    totale="$(grep -i '^x-wp-totalpages:' "$intest" | tr -d '\r' | awk '{print $2}')"
    totale="${totale:-1}"
    pagina=$((pagina + 1))
  done
  rm -f "$intest"
}

scarica articoli posts
scarica pagine pages
scarica categorie categories
scarica tag tags
scarica media media
curl -sS -m 60 -o "$dest/sito.json" "$sito/wp-json/" || { echo "errore: informazioni del sito" >&2; esito=1; }

python3 -I - "$dest" > "$dest/LEGGIMI.txt" <<'PY'
import json, glob, os, sys
cartella = sys.argv[1]
def conta(nome):
    n = 0
    for f in sorted(glob.glob(os.path.join(cartella, nome + '-*.json'))):
        try:
            n += len(json.load(open(f, encoding='utf-8')))
        except Exception:
            pass
    return n
print('Backup di contemporaryart.app del', os.path.basename(cartella))
print('Articoli pubblici:', conta('articoli'))
print('Pagine pubbliche:', conta('pagine'))
print('Categorie:', conta('categorie'))
print('Tag:', conta('tag'))
print('Media (solo dati):', conta('media'))
print()
print('Non inclusi: bozze, articoli privati, file dei media, impostazioni di WordPress.')
print('Il codice dei plugin è nel repository: wordpress/contemporary-art-veste e wordpress/notte-in-galleria.')
PY

echo "Backup salvato in $dest"
exit "$esito"
