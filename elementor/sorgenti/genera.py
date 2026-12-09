#!/usr/bin/env python3
"""
Genera i template Elementor (JSON) del sito dell'Associazione L'Aliante.

Uso:
    python3 genera.py                 # scrive i JSON in ../json/
    python3 genera.py --test CARTELLA # variante per il sito di prova (ID categorie diversi)

Regole seguite:
- colori e caratteri dei testi vengono dai Global di Elementor (Impostazioni sito),
  così cambiando quelli cambia tutto il sito;
- solo widget di Elementor e Pro Elements, nessun widget HTML o codice;
- ogni impostazione di layout ha la variante tablet e mobile;
- le immagini sono segnaposto da sostituire.
"""
import json
import os
import sys
import urllib.parse

# --------------------------------------------------------------------------
# Dati dell'associazione (uguali al tema WordPress)
# --------------------------------------------------------------------------
SITO = "https://www.associazione-aliante.it"
EMAIL = "ass.aliante@libero.it"
PEC = "aliantebologna@pec.it"
CELL, CELL_TEL = "328 878 5956", "tel:+393288785956"
TEL, TEL_TEL = "051 633 5079", "tel:+390516335079"
CF = "91188510373"
IBAN = [("Emil Banca", "IT76 X070 7202 4030 0000 0082 085"),
        ("Banca Prossima", "IT47 Q030 6909 6061 0000 0147 020")]
PAYPAL_DONA = "https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=B4BG6FTJV6H4G"
PAYPAL_SOSTIENICI = "https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=EW3XSHAE8PGRN"
FACEBOOK = "https://www.facebook.com/associazionealiante"
STATUTO = SITO + "/wp-content/uploads/2025/01/ALIANTE-STATUTO-PDF-FIRMATO.pdf"
PRIVACY = "https://www.iubenda.com/privacy-policy/98669370"
MAPPA = "https://www.openstreetmap.org/search?query=Via%20Andreini%2027%2C%20Bologna"

# ID delle categorie (term_taxonomy_id) sul sito vero. Se le notizie non compaiono,
# nel widget basta scegliere di nuovo la categoria (vedi il PDF).
CATEGORIE = {"home": 14, "news": 3, "eventi": 2, "fratelli": 13}
CATEGORIE_TEST = {"home": 4, "news": 5, "eventi": 3, "fratelli": 2}

# Colori fuori dai Global (sfondi e dettagli). I colori dei testi usano i Global.
CIELO = "#DCEBF2"
CIELO_2 = "#EEF5F9"
NOTTE_2 = "#24486D"
GRIGIO = "#4A5B6C"
ROSSO_SCURO = "#8F2C22"
BIANCO = "#FFFFFF"

# Larghezza massima dei contenuti, margini laterali e spaziature (px)
LARGHEZZA = 1152
LATI = {"desktop": 40, "tablet": 32, "mobile": 16}


# --------------------------------------------------------------------------
# Mattoni
# --------------------------------------------------------------------------
_n = [0]


def uid():
    _n[0] += 1
    return format(0x1a2b000 + _n[0] * 7919, "x")[-7:]


def px(d, t=None, m=None, unit="px"):
    """Valore responsive: restituisce un dict con chiavi '', '_tablet', '_mobile'."""
    out = {"": {"unit": unit, "size": d, "sizes": []}}
    if t is not None:
        out["_tablet"] = {"unit": unit, "size": t, "sizes": []}
    if m is not None:
        out["_mobile"] = {"unit": unit, "size": m, "sizes": []}
    return out


def box(top, right=None, bottom=None, left=None, unit="px"):
    right = top if right is None else right
    bottom = top if bottom is None else bottom
    left = right if left is None else left
    return {"unit": unit, "top": str(top), "right": str(right), "bottom": str(bottom),
            "left": str(left), "isLinked": top == right == bottom == left}


def resp(nome, valori):
    """Espande {'': x, '_tablet': y} in {'nome': x, 'nome_tablet': y}."""
    return {nome + k: v for k, v in valori.items()}


def gap(d, t=None, m=None):
    def g(v):
        return {"column": str(v), "row": str(v), "isLinked": True, "unit": "px", "size": v}
    out = {"flex_gap": g(d)}
    if t is not None:
        out["flex_gap_tablet"] = g(t)
    if m is not None:
        out["flex_gap_mobile"] = g(m)
    return out


def colore(chiave, valore):
    """Colore: 'primary', 'secondary', 'text', 'accent' -> Global; altrimenti esadecimale."""
    if valore in ("primary", "secondary", "text", "accent"):
        return {}, {chiave: "globals/colors?id=" + valore}
    return {chiave: valore}, {}


def el(tipo, impostazioni, figli=None, glob=None, widget=None, inner=False):
    s = dict(impostazioni)
    if glob:
        s["__globals__"] = glob
    e = {"id": uid(), "elType": tipo, "settings": s, "elements": figli or [], "isInner": inner}
    if widget:
        e["widgetType"] = widget
    return e


def contenitore(figli, direzione="column", dir_tablet=None, dir_mobile=None, larghezza=None,
                gap_=None, padding=None, sfondo=None, raggio=None, allinea=None, giustifica=None,
                wrap=False, tag=None, bordo=None, piena=False, inner=True, extra=None, classe=None):
    s = {"content_width": "full" if (piena or inner) else "boxed",
         "flex_direction": direzione}
    if not inner and not piena:
        s["boxed_width"] = {"unit": "px", "size": LARGHEZZA + 2 * LATI["desktop"], "sizes": []}
    if dir_tablet:
        s["flex_direction_tablet"] = dir_tablet
    if dir_mobile:
        s["flex_direction_mobile"] = dir_mobile
    if larghezza:
        s.update(resp("width", larghezza))
    if gap_:
        s.update(gap_)
    else:
        s.update(gap(0))
    if padding:
        for k, v in padding.items():
            s["padding" + k] = v
    else:
        s["padding"] = box(0)
    if sfondo:
        s["background_background"] = "classic"
        s["background_color"] = sfondo
    if raggio is not None:
        s["border_radius"] = box(raggio)
    if allinea:
        s["flex_align_items"] = allinea
    if giustifica:
        s["flex_justify_content"] = giustifica
    if wrap:
        s["flex_wrap"] = "wrap"
    if tag:
        s["html_tag"] = tag
    if bordo:
        s.update(bordo)
    if classe:
        s["css_classes"] = classe
    if extra:
        s.update(extra)
    return el("container", s, figli, inner=inner)


def griglia(figli, colonne, col_tablet, col_mobile, gap_px=24, inner=True, extra=None):
    s = {"container_type": "grid", "content_width": "full",
         "grid_columns_grid": {"unit": "fr", "size": colonne, "sizes": []},
         "grid_columns_grid_tablet": {"unit": "fr", "size": col_tablet, "sizes": []},
         "grid_columns_grid_mobile": {"unit": "fr", "size": col_mobile, "sizes": []},
         "grid_rows_grid": {"unit": "fr", "size": 1, "sizes": []},
         "grid_rows_grid_tablet": {"unit": "fr", "size": 1, "sizes": []},
         "grid_rows_grid_mobile": {"unit": "fr", "size": 1, "sizes": []},
         "grid_auto_flow": "row",
         "grid_gaps": {"column": str(gap_px), "row": str(gap_px), "isLinked": True, "unit": "px", "size": gap_px},
         "grid_gaps_mobile": {"column": "16", "row": "16", "isLinked": True, "unit": "px", "size": 16},
         "padding": box(0)}
    if extra:
        s.update(extra)
    return el("container", s, figli, inner=inner)


def sezione(figli, sfondo=None, sopra=80, sotto=80, gap_px=32, tag="section", allinea=None):
    """Sezione a tutta larghezza con contenuto centrato largo al massimo LARGHEZZA."""
    pad = {
        "": box(sopra, LATI["desktop"], sotto, LATI["desktop"]),
        "_tablet": box(round(sopra * .8), LATI["tablet"], round(sotto * .8), LATI["tablet"]),
        "_mobile": box(round(sopra * .6), LATI["mobile"], round(sotto * .6), LATI["mobile"]),
    }
    return contenitore(figli, inner=False, padding=pad, sfondo=sfondo,
                       gap_=gap(gap_px, round(gap_px * .85), round(gap_px * .7)), tag=tag, allinea=allinea)


def titolo(testo, tag="h2", col="primary", dim=None, allinea=None, link=None, larg_max=None, extra=None, car=None):
    """car: carattere globale da usare ('primary', 'secondary', 'text', 'accent'); se manca, i titoli
    usano 'primary' e prendono la dimensione dal livello (H1-H6) o da dim."""
    s = {"title": testo, "header_size": tag}
    c, g = colore("title_color", col)
    s.update(c)
    if car:
        g["typography_typography"] = "globals/typography?id=" + car
    elif dim:
        s["typography_typography"] = "custom"
        s.update(resp("typography_font_size", px(*dim)))
        s["typography_line_height"] = {"unit": "em", "size": 1.1, "sizes": []}
    else:
        g["typography_typography"] = "globals/typography?id=primary"
    if allinea:
        s["align"] = allinea
    if link:
        s["link"] = {"url": link, "is_external": "", "nofollow": ""}
    if larg_max:
        s["_element_width"] = "initial"
        s.update(resp("_element_custom_width", larg_max))
    if extra:
        s.update(extra)
    return el("widget", s, glob=g, widget="heading")


def testo(html, col="text", dim=None, allinea=None, larg_max=None, extra=None):
    s = {"editor": html}
    c, g = colore("text_color", col)
    s.update(c)
    if dim:
        s["typography_typography"] = "custom"
        s.update(resp("typography_font_size", px(*dim)))
    else:
        g["typography"] = "globals/typography?id=text"
    if allinea:
        s["align"] = allinea
    if larg_max:
        s["_element_width"] = "initial"
        s.update(resp("_element_custom_width", larg_max))
    if extra:
        s.update(extra)
    return el("widget", s, glob=g, widget="text-editor")


def pulsante(testo_, url, stile="pieno", allinea=None, esterno=False, extra=None):
    """'pieno' usa lo stile pulsanti del Kit (rosso); 'linea' è il pulsante bordato blu."""
    s = {"text": testo_, "link": {"url": url, "is_external": "on" if esterno else "", "nofollow": ""},
         "size": "md"}
    g = {"typography": "globals/typography?id=accent"}
    if stile == "linea":
        s.update({"background_color": "#00000000", "border_border": "solid",
                  "border_width": box(2), "hover_color": BIANCO})
        g.update({"button_text_color": "globals/colors?id=primary",
                  "border_color": "globals/colors?id=primary",
                  "button_background_hover_color": "globals/colors?id=primary"})
    elif stile == "chiaro":
        s.update({"background_color": BIANCO})
        g.update({"button_text_color": "globals/colors?id=primary"})
    else:
        g.update({"background_color": "globals/colors?id=secondary"})
        s.update({"button_text_color": BIANCO, "hover_color": BIANCO,
                  "button_background_hover_color": ROSSO_SCURO})
    if allinea:
        s["align"] = allinea
    if extra:
        s.update(extra)
    return el("widget", s, glob=g, widget="button")


def immagine(alt, altezza=(220, 200, 180), link=None, raggio=12):
    """Segnaposto: l'associazione sostituirà la foto dal pannello di Elementor."""
    s = {"image_size": "large",
         "_title": alt,
         "width": {"unit": "%", "size": 100, "sizes": []},
         "object-fit": "cover",
         "image_border_radius": box(raggio)}
    s.update(resp("height", px(*altezza)))
    if link:
        s["link_to"] = "custom"
        s["link"] = {"url": link, "is_external": "", "nofollow": ""}
    return el("widget", s, widget="image")


def elenco_link(voci, divisori=True, icona="fas fa-chevron-right", col="primary", dim=17):
    items = []
    for t, u in voci:
        it = {"text": t, "_id": uid(),
              "selected_icon": {"value": icona, "library": "fa-solid"} if icona else {"value": "", "library": ""}}
        if u:
            it["link"] = {"url": u, "is_external": "on" if u.startswith("http") and SITO not in u else "",
                          "nofollow": ""}
        items.append(it)
    s = {"view": "traditional", "icon_list": items,
         "space_between": {"unit": "px", "size": 14, "sizes": []},
         "icon_size": {"unit": "px", "size": 12, "sizes": []},
         "text_indent": {"unit": "px", "size": 8, "sizes": []},
         "icon_typography_typography": "custom",
         "icon_typography_font_size": {"unit": "px", "size": dim, "sizes": []},
         "icon_typography_line_height": {"unit": "em", "size": 1.4, "sizes": []},
         "text_color_hover": "#B23A2E"}
    g = {"icon_color": "globals/colors?id=secondary", "text_color": "globals/colors?id=" + col}
    if divisori:
        s.update({"divider": "yes", "divider_style": "solid", "divider_color": CIELO,
                  "divider_weight": {"unit": "px", "size": 1, "sizes": []}})
    return el("widget", s, glob=g, widget="icon-list")


def dati(righe):
    """Righe 'etichetta / valore' (codice fiscale, IBAN): un Icon List senza icone, testo in grassetto."""
    figli = []
    for etichetta, valore, grande in righe:
        figli.append(contenitore([
            testo('<p>%s</p>' % etichetta, col=GRIGIO, dim=(15, 15, 15)),
            titolo(valore, tag="p", col="secondary" if grande else "primary",
                   dim=(26, 24, 22) if grande else None, car=None if grande else "accent"),
        ], gap_=gap(4), padding={"": box(14, 0)},
            bordo={"border_border": "solid", "border_width": box(1, 0, 0, 0), "border_color": CIELO}))
    return contenitore(figli, extra={"border_border": "solid", "border_width": box(0, 0, 1, 0),
                                     "border_color": CIELO})


def riquadro(figli, sfondo=CIELO_2, bordo=False, gap_px=14):
    b = {"border_border": "solid", "border_width": box(2), "border_color": CIELO} if bordo else None
    return contenitore(figli, sfondo=sfondo, raggio=18, gap_=gap(gap_px),
                       padding={"": box(32), "_tablet": box(28), "_mobile": box(22)}, bordo=b)


def separatore(spazio=8):
    return el("widget", {"style": "solid", "weight": {"unit": "px", "size": 1, "sizes": []},
                         "color": CIELO, "gap": {"unit": "px", "size": spazio, "sizes": []}}, widget="divider")


def link_testuale(t, url, allinea=None):
    """Link in grassetto sottolineato ('Leggi chi siamo'), fatto con un titolo cliccabile."""
    return titolo(t, tag="p", link=url, allinea=allinea, car="accent", extra={"title_hover_color": "#B23A2E"})


def testata_pagina(t, sottotitolo, briciole=None):
    figli = []
    if briciole:
        figli.append(elenco_link(briciole, divisori=False, icona=None, dim=15))
        figli[-1]["settings"]["view"] = "inline"
        figli[-1]["settings"]["space_between"] = {"unit": "px", "size": 16, "sizes": []}
    figli.append(titolo(t, tag="h1"))
    figli.append(testo("<p>%s</p>" % sottotitolo, col=NOTTE_2, dim=(21, 20, 18), larg_max=px(64, 85, 100, unit="%")))
    return sezione(figli, sfondo=CIELO, sopra=64, sotto=56, gap_px=12, tag="header")


def colonne(principale, laterale):
    """Testo a sinistra (2/3) e riquadri a destra (1/3); su tablet e telefono uno sotto l'altro."""
    return contenitore([
        contenitore(principale, larghezza=px(64, 100, 100, unit="%"), gap_=gap(20, 18, 16)),
        contenitore(laterale, larghezza=px(32, 100, 100, unit="%"), gap_=gap(20, 18, 16)),
    ], direzione="row", dir_tablet="column", dir_mobile="column", gap_=gap(48, 40, 32),
        giustifica="space-between", allinea="flex-start")


# Colori del tema scritti per esteso -> colori globali del kit, così cambiando il kit cambia tutto.
COLORI_GLOBALI = {"#16324F": "primary", "#B23A2E": "secondary", "#F2B83B": "accent"}


def globalizza(elementi):
    for e in elementi:
        s = e["settings"]
        for chiave in [k for k, v in s.items() if isinstance(v, str) and v.upper() in COLORI_GLOBALI
                       and not k.startswith("_")]:
            s.setdefault("__globals__", {})[chiave] = "globals/colors?id=" + COLORI_GLOBALI[s.pop(chiave).upper()]
        globalizza(e.get("elements", []))
    return elementi


def documento(titolo_, tipo, contenuto, impostazioni=None):
    return {"version": "0.4", "title": titolo_, "type": tipo,
            "content": globalizza(contenuto), "page_settings": impostazioni or {}}


def query_posts(prefisso, categoria, quanti):
    return {prefisso + "post_type": "post",
            prefisso + "include": ["terms"],
            prefisso + "include_term_ids": [str(CAT[categoria])] if categoria else [],
            prefisso + "orderby": "post_date", prefisso + "order": "desc",
            prefisso + "ignore_sticky_posts": "yes"}


def dinamico(nome, impostazioni=None):
    return tag_dinamico(nome, impostazioni or {})


def tag_dinamico(nome, impostazioni):
    return '[elementor-tag id="%s" name="%s" settings="%s"]' % (
        uid(), nome, urllib.parse.quote(json.dumps(impostazioni, separators=(",", ":"))))


# --------------------------------------------------------------------------
# Pagine
# --------------------------------------------------------------------------
def pagina_home():
    hero = sezione([
        titolo("Tempo libero, musica, movimento e teatro, insieme.", tag="h1", dim=(68, 52, 38),
               larg_max=px(68, 85, 100, unit="%")),
        testo("<p>L'Aliante è un'associazione di volontariato nata da genitori di giovani con disabilità. "
              "Da Bologna lavoriamo per la loro autonomia e la loro dignità, ogni settimana.</p>",
              col=NOTTE_2, dim=(21, 20, 18), larg_max=px(55, 75, 100, unit="%")),
        contenitore([
            pulsante("Fai una donazione", "/sostienici-2/dona-ora/"),
            pulsante("Diventa volontario", "/chi-siamo/il-volontariato/", stile="linea"),
        ], direzione="row", dir_mobile="row", wrap=True, gap_=gap(12), extra={"margin": box(12, 0, 0, 0)}),
    ], sfondo=CIELO, sopra=96, sotto=104, gap_px=16)

    giostra = sezione([
        el("widget", dict({
            "template_id": "",
            "posts_per_page": 4,
            "slides_to_show": "1", "slides_to_show_tablet": "1", "slides_to_show_mobile": "1",
            "slides_to_scroll": "1",
            "autoplay": "", "infinite": "yes", "speed": 500,
            "arrows": "yes", "pagination": "fraction", "fraction_position": "outside",
            "image_spacing_custom": {"unit": "px", "size": 0, "sizes": []},
            "arrows_position": "inside",
            "arrows_normal_background_background": "classic",
            "arrows_normal_background_color": BIANCO,
            "arrows_color": "#16324F",
            "arrows_size": {"unit": "px", "size": 18, "sizes": []},
        }, **query_posts("post_query_", "home", 4)), widget="loop-carousel"),
    ], sopra=40, sotto=32, gap_px=0)

    news = sezione([
        contenitore([
            titolo("News dall'Aliante"),
            link_testuale("Tutte le news", "/category/news/"),
        ], direzione="row", dir_mobile="column", giustifica="space-between", allinea="center",
            gap_=gap(12, 12, 4), extra={"flex_align_items_mobile": "flex-start"}),
        el("widget", dict({
            "_skin": "classic",
            "classic_columns": "2", "classic_columns_tablet": "1", "classic_columns_mobile": "1",
            "classic_posts_per_page": 2,
            "classic_thumbnail": "left", "classic_thumbnail_size_size": "medium",
            "classic_item_ratio": {"unit": "px", "size": 0.66, "sizes": []},
            "classic_image_width": {"unit": "%", "size": 32, "sizes": []},
            "classic_image_width_mobile": {"unit": "%", "size": 34, "sizes": []},
            "classic_title_tag": "h3", "classic_show_excerpt": "yes", "classic_excerpt_length": 24,
            "classic_meta_data": [], "classic_show_read_more": "",
            "classic_column_gap": {"unit": "px", "size": 40, "sizes": []},
            "classic_row_gap": {"unit": "px", "size": 28, "sizes": []},
            "classic_title_typography_typography": "custom",
            "classic_title_typography_font_size": {"unit": "px", "size": 21, "sizes": []},
            "classic_title_typography_font_size_mobile": {"unit": "px", "size": 18, "sizes": []},
            "classic_title_typography_text_decoration": "none",
            "classic_title_spacing": {"unit": "px", "size": 8, "sizes": []},
            "classic_excerpt_typography_typography": "custom",
            "classic_excerpt_typography_font_size": {"unit": "px", "size": 16, "sizes": []},
            "classic_excerpt_color": GRIGIO,
            "classic_img_border_radius": box(10),
        }, **query_posts("posts_", "news", 2)), widget="posts",
            glob={"classic_title_color": "globals/colors?id=primary",
                  "classic_title_typography_typography": "globals/typography?id=primary"}),
    ], sopra=56, sotto=72, gap_px=28)

    def pilastro(t, txt, extra, link):
        return contenitore([immagine("Foto: " + t, altezza=(150, 170, 180)),
                            titolo(t), testo("<p>%s</p>" % txt)] + extra + ([link_testuale(*link)] if link else []),
                           gap_=gap(14))

    tre = sezione([griglia([
        pilastro("Chi siamo", "L'Aliante è un'associazione libera, apartitica, senza scopo di lucro e aperta a tutti, "
                 "fondata da genitori di giovani e adulti con disabilità.", [], ("Leggi chi siamo", "/chi-siamo/")),
        pilastro("Le attività", "Il nostro obiettivo è favorire l'inclusione dei ragazzi con disabilità nella società. "
                 "Ecco cosa facciamo insieme:", [elenco_link([
                     ("Giornate al Provvidone", "/attivita/giornate-al-provvidone/"),
                     ("Uscite nel tempo libero", "/attivita/attivita-ed-uscite-nel-tempo-libero/"),
                     ("Palestra alle scuole Salvemini", "/attivita/palestra-alle-scuole-salvemini/"),
                     ("Teatro", "/attivita/attivita-teatrale/"),
                     ("Arte terapia in via Andreini", "/attivita/arte-terapia-nel-laboratorio-di-via-andreini/"),
                     ("Weekend e vacanze", "/attivita/weekend-e-vacanze/")], dim=16)], None),
        pilastro("Il sogno", "La grande scommessa dell'associazione è il progetto “Insieme a noi per il dopo di noi”, "
                 "per pianificare il futuro dei nostri ragazzi quando le famiglie non potranno più essere al loro fianco.",
                 [], ("Scopri il progetto", "/insieme-a-noi-per-il-dopo-di-noi/")),
    ], 3, 1, 1, gap_px=40)], sfondo=CIELO_2, sopra=72, sotto=72)

    sostieni = sezione([contenitore([
        contenitore([
            titolo("Ogni gita, ogni prova di teatro, ogni weekend parte da qui.", col=BIANCO),
            testo("<p>L'Aliante vive grazie a volontari, famiglie e sostenitori. Puoi aiutarci con il 5x1000, "
                  "con un bonifico o con una donazione online.</p>", col=CIELO, dim=(19, 19, 17)),
            pulsante("Dona ora", "/sostienici-2/dona-ora/"),
            titolo("Tutti i modi per sostenerci", tag="p", col=BIANCO, link="/sostienici-2/", car="accent",
                   extra={"title_hover_color": "#F2B83B"}),
        ], larghezza=px(48, 100, 100, unit="%"), gap_=gap(18)),
        contenitore([
            titolo("Il tuo 5x1000 all'Aliante", tag="h3"),
            testo("<p>Nella dichiarazione dei redditi firma nel riquadro del volontariato e scrivi il nostro "
                  "codice fiscale.</p>", col=GRIGIO, dim=(17, 17, 16)),
            dati([("Codice fiscale", CF, True)] + [("IBAN " + b, i, False) for b, i in IBAN]),
        ], larghezza=px(46, 100, 100, unit="%"), sfondo=BIANCO, raggio=18, gap_=gap(10),
            padding={"": box(32), "_tablet": box(28), "_mobile": box(22)}),
    ], direzione="row", dir_tablet="column", dir_mobile="column", giustifica="space-between",
        allinea="center", gap_=gap(48, 36, 28))], sfondo="#16324F", sopra=80, sotto=80)
    sostieni["settings"].pop("background_color")
    sostieni["settings"]["__globals__"] = {"background_color": "globals/colors?id=primary"}

    return documento("Aliante – Home", "page", [hero, giostra, news, tre, sostieni],
                     {"hide_title": "yes", "template": "elementor_header_footer"})


def riquadro_sostieni():
    return riquadro([
        titolo("Vuoi darci una mano?", tag="h3"),
        testo("<p>Puoi diventare volontario, associarti con 25 euro l'anno o sostenerci con una donazione.</p>",
              dim=(17, 17, 16)),
        pulsante("Sostienici", "/sostienici-2/"),
    ])


def pagina_chi_siamo():
    p = lambda t: testo("<p>%s</p>" % t)
    principale = [
        p("L'Aliante è un'associazione libera, apartitica, priva di ogni finalità di lucro e aperta a tutti. "
          "È stata fondata da genitori di giovani e adulti con disabilità per migliorare l'autonomia delle persone "
          "con disabilità, promuovere la solidarietà e rispondere ai loro bisogni sociali."),
        p("Dal 2001 è iscritta ai registri del volontariato della Provincia di Bologna e dei Comuni del circondario. "
          "È ONLUS di diritto: le donazioni in suo favore godono dei benefici fiscali previsti dalla legge."),
        titolo("La nostra missione"),
        p("Fin dai primi anni l'Aliante si è data un obiettivo: migliorare la qualità di vita delle persone con "
          "disabilità, aiutarle a conquistare più autonomia e difendere il loro diritto alla relazione e a una pari "
          "dignità sociale."),
        el("widget", {"blockquote_content": "Creare le condizioni per la non discriminazione, le pari opportunità e "
                      "la possibilità di vivere nella collettività in piena visibilità.",
                      "tweet_button": "", "author_name": "",
                      "blockquote_skin": "border", "alignment": "left",
                      "border_color": "#F2B83B", "border_width": {"unit": "px", "size": 4, "sizes": []},
                      "border_gap": {"unit": "px", "size": 20, "sizes": []},
                      "_padding": box(8, 0)},
           glob={"content_text_color": "globals/colors?id=primary",
                 "content_typography_typography": "globals/typography?id=secondary"}, widget="blockquote"),
        p("Per questo ci battiamo contro ogni forma di ghettizzazione ed esclusione."),
        immagine("Ragazzi e volontari dell'Aliante insieme", altezza=(380, 340, 220)),
        titolo("Come lavoriamo"),
        p("Con l'aiuto di operatori specializzati, l'Aliante promuove iniziative per i ragazzi con disabilità che "
          "puntano a una civiltà dell'inclusione: non deve essere solo la persona con disabilità a fare uno sforzo "
          "per partecipare alla vita sociale, anche la società deve essere pronta ad accogliere."),
        p("Le nostre attività sono in parte ludiche e in parte educative. Ludiche, perché il divertimento aiuta i "
          "ragazzi a partecipare attivamente. Educative, perché l'educazione deve continuare nel tempo per non "
          "perdere le capacità conquistate."),
        link_testuale("Scopri le nostre attività", "/attivita/"),
    ]
    laterale = [
        riquadro([titolo("Conosci meglio l'Aliante", tag="h3"), elenco_link([
            ("Il nome, la storia", "/chi-siamo/il-nome-la-storia/"),
            ("Il volontariato", "/chi-siamo/il-volontariato/"),
            ("Consulenza legale", "/chi-siamo/consulenza-legale/"),
            ("Il progetto “Insieme a noi per il dopo di noi”", "/insieme-a-noi-per-il-dopo-di-noi/"),
            ("Amministrazione trasparente", "/amministrazione-trasparente/"),
            ("Leggi lo Statuto (PDF)", STATUTO)], dim=16)]),
        riquadro_sostieni(),
    ]
    return documento("Aliante – Chi siamo", "page", [
        testata_pagina("Chi siamo", "Un'associazione libera, apartitica e senza scopo di lucro, fondata da genitori "
                       "di giovani e adulti con disabilità."),
        sezione([colonne(principale, laterale)], sopra=56, sotto=80),
    ], {"hide_title": "yes", "template": "elementor_header_footer"})


def pagina_attivita():
    schede = [
        ("Giornate al Provvidone", "/attivita/giornate-al-provvidone/",
         "Il Provvidone è una casa colonica a Castel Maggiore gestita dal Dipartimento di Salute Mentale: un'oasi di "
         "pace dove i ragazzi fanno arte terapia, teatro e altre attività."),
        ("Weekend e vacanze", "/attivita/weekend-e-vacanze/",
         "Settimane di vacanza in località turistiche per sperimentare autonomia, relazioni, distacco dalla famiglia "
         "e la vita in ambienti nuovi."),
        ("Palestra alle scuole Salvemini", "/attivita/palestra-alle-scuole-salvemini/",
         "Psicomotricità e arte terapia con Monica Zunelli, ogni venerdì."),
        ("Attività teatrale", "/attivita/attivita-teatrale/", "Il laboratorio di teatro con Tita Ruggeri."),
        ("Arte terapia in via Andreini", "/attivita/arte-terapia-nel-laboratorio-di-via-andreini/",
         "Il corso di acquerello nella nostra sede di via Andreini, concessa dal Comune di Bologna."),
        ("Uscite nel tempo libero", "/attivita/attivita-ed-uscite-nel-tempo-libero/",
         "Uscite e attività per vivere il tempo libero insieme, come tutti i ragazzi."),
    ]
    carte = [riquadro([
        immagine("Foto: " + t, altezza=(170, 180, 180)),
        titolo(t, tag="h3", link=u),
        testo("<p>%s</p>" % d, dim=(17, 17, 16)),
        link_testuale("Scopri di più", u),
    ], sfondo=BIANCO, bordo=True, gap_px=12) for t, u, d in schede]
    foto = [immagine("Foto %d delle attività" % (i + 1), altezza=(170, 170, 130), raggio=10) for i in range(12)]
    return documento("Aliante – Attività", "page", [
        testata_pagina("Le nostre attività", "I ragazzi dell'Aliante non vivono in un mondo a parte: vivono nella "
                       "società e passano il tempo libero divertendosi come tutti i ragazzi."),
        sezione([
            testo("<p>L'obiettivo dell'Aliante è sempre stato favorire l'inclusione dei ragazzi con disabilità nella "
                  "società. Le attività che organizziamo sono, da sempre, ludiche ed educative insieme.</p>",
                  larg_max=px(66, 90, 100, unit="%")),
            griglia(carte, 3, 2, 1, gap_px=24),
        ], sopra=56, sotto=72),
        sezione([titolo("Qualche momento insieme"), griglia(foto, 4, 3, 2, gap_px=12)], sfondo=CIELO_2,
                sopra=64, sotto=72, gap_px=24),
    ], {"hide_title": "yes", "template": "elementor_header_footer"})


def pagina_contatti():
    p = lambda t, **k: testo("<p>%s</p>" % t, **k)
    rq = [
        riquadro([titolo("Sede operativa", tag="h3"), p("Via Andreini 27/b<br>40127 Bologna"),
                  elenco_link([(CELL, CELL_TEL), ("Telefono e fax: " + TEL, TEL_TEL), ("Apri la mappa", MAPPA)],
                              divisori=False, icona="fas fa-arrow-right")]),
        riquadro([titolo("Scrivici", tag="h3"),
                  elenco_link([("Email: " + EMAIL, "mailto:" + EMAIL), ("PEC: " + PEC, "mailto:" + PEC),
                               ("Seguici su Facebook", FACEBOOK)], divisori=False, icona="fas fa-arrow-right")]),
        riquadro([titolo("Sede legale", tag="h3"),
                  p("Casa della Solidarietà<br>Via del Fanciullo 6<br>40033 Casalecchio di Reno (BO)"),
                  p("Codice fiscale " + CF)]),
        riquadro([titolo("Comunicazione, social e raccolta fondi", tag="h3"), p("Pia Di Cesare"),
                  elenco_link([("pia.dicesare@gmail.com", "mailto:pia.dicesare@gmail.com")], divisori=False,
                              icona="fas fa-arrow-right")]),
    ]

    def campo(cid, tipo, etichetta, obbl, larg, segnaposto=""):
        return {"_id": uid(), "custom_id": cid, "field_type": tipo, "field_label": etichetta,
                "placeholder": segnaposto, "required": "true" if obbl else "",
                "width": str(larg), "width_tablet": str(larg), "width_mobile": "100",
                **({"rows": 6} if tipo == "textarea" else {}),
                **({"acceptance_text": 'Ho letto la <a href="%s">privacy policy</a> e acconsento all\'uso dei miei '
                                       'dati per ricevere una risposta.' % PRIVACY} if tipo == "acceptance" else {})}

    modulo = el("widget", {
        "form_name": "Contatti",
        "form_fields": [campo("nome", "text", "Nome e cognome", True, 50),
                        campo("email", "email", "Email", True, 50),
                        campo("telefono", "tel", "Telefono", False, 50),
                        campo("motivo", "select", "Ti scriviamo per", False, 50),
                        campo("messaggio", "textarea", "Messaggio", True, 100),
                        campo("privacy", "acceptance", "Privacy", True, 100)],
        "input_size": "md", "show_labels": "true", "mark_required": "true", "label_position": "above",
        "button_text": "Invia il messaggio", "button_size": "md", "button_width": "100",
        "button_width_mobile": "100", "button_align": "start",
        "submit_actions": ["email", "collect_submissions"],
        "email_to": EMAIL, "email_subject": "[Sito] Nuovo messaggio dal modulo contatti",
        "email_content": "[all-fields]", "email_from_name": "Sito Associazione L'Aliante",
        "email_reply_to": "[field id=\"email\"]", "email_content_type": "plain",
        "success_message": "Grazie, il tuo messaggio è arrivato. Ti risponderemo il prima possibile.",
        "error_message": "Il messaggio non è stato inviato. Riprova o scrivici a " + EMAIL + ".",
        "required_field_message": "Questo campo è obbligatorio.",
        "invalid_message": "Controlla i campi evidenziati.",
        "custom_messages": "yes",
        "column_gap": {"unit": "px", "size": 16, "sizes": []},
        "row_gap": {"unit": "px", "size": 16, "sizes": []},
        "field_background_color": BIANCO, "field_border_color": "#8BA3B8",
        "field_border_width": box(2), "field_border_radius": box(6),
        "button_border_radius": box(999),
        "button_hover_color": BIANCO, "button_background_hover_color": ROSSO_SCURO,
        "button_text_color": BIANCO,
    }, glob={"label_color": "globals/colors?id=primary", "field_text_color": "globals/colors?id=text",
             "label_typography_typography": "globals/typography?id=accent",
             "field_typography_typography": "globals/typography?id=text",
             "button_typography_typography": "globals/typography?id=accent",
             "button_background_color": "globals/colors?id=secondary"}, widget="form")
    # Opzioni del menu a tendina
    modulo["settings"]["form_fields"][3]["field_options"] = (
        "Informazioni sulle attività\nDiventare volontario\nDonazioni e 5x1000\nAltro")
    return documento("Aliante – Contatti", "page", [
        testata_pagina("Contatti", "Scrivici o chiamaci per conoscere le attività, diventare volontario o sostenere "
                       "l'associazione."),
        sezione([griglia(rq, 2, 2, 1, gap_px=20)], sopra=56, sotto=40),
        sezione([riquadro([
            titolo("Scrivici da qui"),
            testo("<p>Per informazioni sulle attività, per diventare volontario o per qualsiasi domanda. "
                  "I campi con * sono obbligatori.</p>"),
            modulo])], sopra=0, sotto=80),
    ], {"hide_title": "yes", "template": "elementor_header_footer"})


def pagina_sostienici():
    p = lambda t, **k: testo("<p>%s</p>" % t, **k)
    vantaggio = lambda cifra, t, d: riquadro([
        titolo(cifra, tag="p", col="secondary", dim=(40, 36, 34)), titolo(t, tag="h3"), p(d, dim=(17, 17, 16))],
        gap_px=8)
    principale = [
        titolo("Dona con PayPal"),
        p("Il modo più semplice e sicuro: clicca sul pulsante e segui le istruzioni di PayPal."),
        pulsante("Dona con PayPal", PAYPAL_SOSTIENICI, esterno=True),
        titolo("Dona con bonifico", extra={"_margin": box(16, 0, 0, 0)}),
        p("Bonifico e assegno danno diritto ai benefici fiscali spiegati qui sotto. Le donazioni in contanti no."),
        riquadro([dati([("IBAN " + b, i, False) for b, i in IBAN])]),
        titolo("Quanto risparmi sulle tasse", extra={"_margin": box(16, 0, 0, 0)}),
        p("L'Aliante è un'organizzazione di volontariato (ODV). La legge sul Terzo Settore riconosce il valore del "
          "lavoro dei volontari e garantisce a chi li sostiene un risparmio fiscale più alto che in passato."),
        griglia([
            vantaggio("35%", "Persone fisiche: detrazione",
                      "Detrai il 35% della donazione dall'Irpef, fino a un massimo di 30.000 € donati. "
                      "Conviene con un reddito fino a 28.000 €."),
            vantaggio("10%", "Persone fisiche e imprese: deduzione",
                      "Deduci la donazione dal reddito complessivo, fino al 10% del reddito. L'eccedenza si può "
                      "recuperare nei 4 anni successivi. Conviene con redditi più alti."),
        ], 2, 2, 1, gap_px=16),
        p("Esempio: una persona che dona 100 € può detrarre 35 € dall'Irpef dell'anno successivo. Con un reddito "
          "più alto, deducendo la donazione può risparmiare 42 € o più, in base alla propria aliquota.",
          col=GRIGIO, dim=(16, 16, 15)),
        titolo("Associati", extra={"_margin": box(16, 0, 0, 0)}),
        p('La quota associativa annuale è di 25 euro. <a href="/contatti/">Contattaci per diventare socio.</a>'),
        titolo("Dona il tuo tempo", extra={"_margin": box(16, 0, 0, 0)}),
        p('I volontari sono il cuore dell\'Aliante. <a href="/chi-siamo/il-volontariato/">Scopri come diventare '
          'volontario.</a>'),
    ]
    laterale = [riquadro([
        titolo("Il tuo 5x1000 all'Aliante", tag="h3"),
        p("Nella dichiarazione dei redditi firma nel riquadro del volontariato e scrivi il nostro codice fiscale. "
          "Non ti costa nulla.", dim=(17, 17, 16)),
        dati([("Codice fiscale", CF, True)]),
    ], sfondo=BIANCO, bordo=True)]
    return documento("Aliante – Sostienici", "page", [
        testata_pagina("Sostienici", "Ogni piccolo aiuto può fare la differenza: una donazione, il 5x1000, la quota "
                       "associativa o il tuo tempo da volontario."),
        sezione([colonne(principale, laterale)], sopra=56, sotto=80),
    ], {"hide_title": "yes", "template": "elementor_header_footer"})


def pagina_dona_ora():
    p = lambda t, **k: testo("<p>%s</p>" % t, **k)
    principale = [
        titolo("Con PayPal"),
        p("Puoi donare in modo semplice e sicuro: clicca sul pulsante e segui le istruzioni di PayPal."),
        pulsante("Dona con PayPal", PAYPAL_DONA, esterno=True),
        titolo("Con bonifico bancario", extra={"_margin": box(16, 0, 0, 0)}),
        riquadro([dati([("IBAN " + b, i, False) for b, i in IBAN])]),
        p('Le donazioni con bonifico o assegno danno diritto alle agevolazioni fiscali previste per le '
          'organizzazioni di volontariato. <a href="/sostienici-2/">Scopri quanto risparmi.</a>',
          col=GRIGIO, dim=(16, 16, 15)),
    ]
    laterale = [riquadro([titolo("Altri modi per aiutarci", tag="h3"), elenco_link([
        ("Il 5x1000 all'Aliante", "/sostienici-2/"),
        ("Diventa socio con 25 euro l'anno", "/sostienici-2/"),
        ("Diventa volontario", "/chi-siamo/il-volontariato/")], dim=16)])]
    return documento("Aliante – Dona ora", "page", [
        testata_pagina("Dona ora", "Anche un piccolo contributo ci aiuta a finanziare le attività dei ragazzi.",
                       briciole=[("Home", "/"), ("Sostienici", "/sostienici-2/")]),
        sezione([colonne(principale, laterale)], sopra=56, sotto=80),
    ], {"hide_title": "yes", "template": "elementor_header_footer"})


def impostazioni_schede(prefisso, colonne_=3):
    """Aspetto comune delle schede articolo (Posts e Archive Posts, skin Cards)."""
    k = prefisso
    return {
        k + "columns": str(colonne_), k + "columns_tablet": "2", k + "columns_mobile": "1",
        k + "thumbnail": "top", k + "thumbnail_size_size": "medium_large",
        k + "item_ratio": {"unit": "px", "size": 0.42, "sizes": []},
        k + "item_ratio_mobile": {"unit": "px", "size": 0.36, "sizes": []},
        k + "title_tag": "h3", k + "show_excerpt": "yes", k + "excerpt_length": 20,
        k + "meta_data": ["date"], k + "show_read_more": "yes", k + "read_more_text": "Leggi tutto",
        k + "show_badge": "yes", k + "badge_taxonomy": "category", k + "show_avatar": "",
        k + "column_gap": {"unit": "px", "size": 24, "sizes": []},
        k + "row_gap": {"unit": "px", "size": 28, "sizes": []},
        k + "card_bg_color": BIANCO, k + "card_border_color": CIELO,
        k + "card_border_width": {"unit": "px", "size": 2, "sizes": []},
        k + "card_border_radius": {"unit": "px", "size": 18, "sizes": []},
        k + "card_padding": {"unit": "px", "size": 24, "sizes": []},
        k + "box_shadow_box_shadow_type": "", k + "hover_effect": "none",
        k + "meta_border_color": CIELO,
        k + "badge_bg_color": CIELO, k + "badge_color": "#16324F",
        k + "badge_radius": {"unit": "px", "size": 999, "sizes": []},
        k + "title_typography_typography": "custom",
        k + "title_typography_font_size": {"unit": "px", "size": 20, "sizes": []},
        k + "title_typography_line_height": {"unit": "em", "size": 1.25, "sizes": []},
        k + "title_typography_text_decoration": "none",
        k + "title_spacing": {"unit": "px", "size": 10, "sizes": []},
        k + "excerpt_typography_typography": "custom",
        k + "excerpt_typography_font_size": {"unit": "px", "size": 16, "sizes": []},
        k + "excerpt_color": GRIGIO, k + "meta_color": GRIGIO,
        k + "read_more_color": "#B23A2E",
    }


def glob_schede(prefisso):
    return {prefisso + "title_color": "globals/colors?id=primary"}


def paginazione():
    return {"pagination_type": "numbers_and_prev_next", "pagination_page_limit": "",
            "pagination_numbers_shorten": "yes",
            "pagination_prev_label": "« Più recenti", "pagination_next_label": "Meno recenti »",
            "pagination_align": "center",
            "pagination_spacing": {"unit": "px", "size": 12, "sizes": []},
            "pagination_spacing_top": {"unit": "px", "size": 40, "sizes": []},
            "pagination_color": "#16324F", "pagination_hover_color": "#B23A2E",
            "pagination_active_color": "#B23A2E"}


def pagina_blog():
    filtri = contenitore([
        pulsante("Tutte le news", "/category/news/", stile="linea"),
        pulsante("Eventi", "/category/eventi/", stile="linea"),
        pulsante("Conosci mio fratello", "/category/fratelli/", stile="linea"),
        pulsante("I Notiziari", "/i-notiziari-di-aliante/", stile="linea"),
    ], direzione="row", dir_mobile="row", wrap=True, gap_=gap(10))
    posts = el("widget", dict({"_skin": "cards", "cards_posts_per_page": 12},
                              **impostazioni_schede("cards_"), **query_posts("posts_", None, 12),
                              **paginazione()), glob=glob_schede("cards_"), widget="posts")
    posts["settings"]["posts_include"] = []
    return documento("Aliante – Blog", "page", [
        testata_pagina("News ed eventi", "Le feste, le gite, gli spettacoli e le novità dell'Aliante, "
                       "dal più recente."),
        sezione([filtri, posts], sopra=48, sotto=80, gap_px=32),
    ], {"hide_title": "yes", "template": "elementor_header_footer"})


# --------------------------------------------------------------------------
# Theme Builder: intestazione, piè di pagina, articolo, archivio, scheda carosello
# --------------------------------------------------------------------------
def intestazione():
    marchio = contenitore([
        el("widget", {"__dynamic__": {"image": dinamico("site-logo")},
                      "width": {"unit": "px", "size": 96, "sizes": []},
                      "width_mobile": {"unit": "px", "size": 72, "sizes": []},
                      "align": "left", "link_to": "custom", "link": {"url": "/"}},
           widget="theme-site-logo"),
        titolo("Associazione<br>L'Aliante", tag="p", link="/", car="secondary",
               extra={"hide_mobile": "hidden-mobile"}),
    ], direzione="row", dir_mobile="row", allinea="center", gap_=gap(12, 12, 8),
        extra={"width": {"unit": "%", "size": 26, "sizes": []}, "width_tablet": {"unit": "%", "size": 55, "sizes": []},
               "width_mobile": {"unit": "%", "size": 30, "sizes": []}})
    menu = el("widget", {
        "menu": "principale", "layout": "horizontal", "align_items": "right", "pointer": "background",
        "animation_background": "fade", "submenu_icon": {"value": "fas fa-chevron-down", "library": "fa-solid"},
        "dropdown": "tablet", "full_width": "stretch", "text_align": "aside", "toggle": "burger",
        "toggle_align": "right",
        "color_menu_item": "#16324F", "color_menu_item_hover": "#16324F",
        "pointer_color_menu_item_hover": CIELO_2, "color_menu_item_active": "#16324F",
        "pointer_color_menu_item_active": CIELO_2,
        "padding_horizontal_menu_item": {"unit": "px", "size": 12, "sizes": []},
        "padding_vertical_menu_item": {"unit": "px", "size": 10, "sizes": []},
        "menu_space_between": {"unit": "px", "size": 2, "sizes": []},
        "border_radius_menu_item": {"unit": "px", "size": 6, "sizes": []},
        "color_dropdown_item": "#16324F", "background_color_dropdown_item": BIANCO,
        "color_dropdown_item_hover": "#16324F", "background_color_dropdown_item_hover": CIELO_2,
        "dropdown_border_border": "solid", "dropdown_border_width": box(1), "dropdown_border_color": CIELO,
        "dropdown_border_radius": box(6),
        "padding_horizontal_dropdown_item": {"unit": "px", "size": 16, "sizes": []},
        "padding_vertical_dropdown_item": {"unit": "px", "size": 12, "sizes": []},
        "dropdown_top_distance": {"unit": "px", "size": 8, "sizes": []},
        "toggle_color": "#16324F", "toggle_background_color": CIELO_2,
        "toggle_size": {"unit": "px", "size": 22, "sizes": []},
        "toggle_border_width": {"unit": "px", "size": 1, "sizes": []},
        "toggle_border_radius": {"unit": "px", "size": 6, "sizes": []},
        "_element_width": "auto", "_flex_grow": "1",
    }, glob={"menu_typography_typography": "globals/typography?id=accent",
             "dropdown_typography_typography": "globals/typography?id=accent"}, widget="nav-menu")
    destra = contenitore([menu, pulsante("Sostienici", "/sostienici-2/",
                                         extra={"text_padding": box(10, 18),
                                                "text_padding_mobile": box(9, 14),
                                                "_element_width": "auto"})],
                         direzione="row", dir_tablet="row", dir_mobile="row", allinea="center",
                         giustifica="flex-end", gap_=gap(12, 12, 8),
                         extra={"flex_wrap": "nowrap", "width": {"unit": "%", "size": 74, "sizes": []},
                                "width_tablet": {"unit": "%", "size": 45, "sizes": []},
                                "width_mobile": {"unit": "%", "size": 70, "sizes": []}})
    s = contenitore([marchio, destra], inner=False, direzione="row", dir_tablet="row", dir_mobile="row",
                    allinea="center", giustifica="space-between", sfondo=BIANCO, tag="header",
                    padding={"": box(12, LATI["desktop"]), "_tablet": box(10, LATI["tablet"]),
                             "_mobile": box(8, LATI["mobile"])},
                    bordo={"border_border": "solid", "border_width": box(0, 0, 1, 0), "border_color": CIELO},
                    extra={"min_height": {"unit": "px", "size": 72, "sizes": []},
                           "sticky": "top", "sticky_on": ["desktop", "tablet", "mobile"], "z_index": 50})
    return documento("Aliante – Intestazione", "header", [s])


def piede():
    p = lambda t, **k: testo("<p>%s</p>" % t, dim=(16, 16, 15), **k)
    anno = titolo("", tag="p", col=GRIGIO, car="text", extra={
        "__dynamic__": {"title": tag_dinamico("current-date-time", {
            "date_format": "custom", "time_format": "default", "custom_format": "Y",
            "before": "© ", "after": " Associazione di volontariato L'Aliante"})}})
    col = griglia([
        contenitore([titolo("Associazione di volontariato L'Aliante", tag="h3", dim=(19, 19, 18)),
                     p("Sede legale: Casa della Solidarietà, Via del Fanciullo 6<br>40033 Casalecchio di Reno (BO)"
                       "<br>Sede operativa: Via Andreini 27/b, 40127 Bologna<br>CF " + CF)], gap_=gap(10)),
        contenitore([titolo("Contatti", tag="h3", dim=(19, 19, 18)),
                     elenco_link([(EMAIL, "mailto:" + EMAIL), (CELL, CELL_TEL), ("Tutti i contatti", "/contatti/"),
                                  ("Seguici su Facebook", FACEBOOK)], divisori=False, icona=None, dim=16)],
                    gap_=gap(10)),
        contenitore([titolo("Trasparenza", tag="h3", dim=(19, 19, 18)),
                     elenco_link([("Amministrazione trasparente", "/amministrazione-trasparente/"),
                                  ("Statuto (PDF)", STATUTO), ("Privacy policy", PRIVACY)],
                                 divisori=False, icona=None, dim=16)], gap_=gap(10)),
    ], 3, 3, 1, gap_px=32, extra={"grid_columns_grid": {"unit": "custom", "size": "2fr 1fr 1fr", "sizes": []},
                                  "grid_columns_grid_tablet": {"unit": "custom", "size": "1fr 1fr", "sizes": []},
                                  "grid_columns_grid_mobile": {"unit": "fr", "size": 1, "sizes": []}})
    # Tablet: la prima colonna occupa tutta la riga
    col["elements"][0]["settings"]["grid_column_tablet"] = "span 2"
    s = sezione([col, separatore(), anno], sfondo=CIELO, sopra=48, sotto=32, gap_px=20, tag="footer")
    return documento("Aliante – Piè di pagina", "footer", [s])


def articolo():
    info = el("widget", {"view": "inline", "icon_list": [
        {"_id": uid(), "type": "date", "date_format": "default", "selected_icon": {"value": "far fa-calendar", "library": "fa-regular"}},
        {"_id": uid(), "type": "terms", "taxonomy": "category", "link": "yes",
         "selected_icon": {"value": "far fa-folder", "library": "fa-regular"}}],
        "space_between": {"unit": "px", "size": 20, "sizes": []},
        "icon_color": "#B23A2E", "text_color": NOTTE_2,
        "icon_typography_typography": "custom",
        "icon_typography_font_size": {"unit": "px", "size": 16, "sizes": []}}, widget="post-info")
    testa = sezione([info, el("widget", {"__dynamic__": {"title": dinamico("post-title")},
                                         "header_size": "h1", "title_color": "#16324F"},
                                     glob={"typography_typography": "globals/typography?id=primary"},
                                     widget="theme-post-title")],
                    sfondo=CIELO, sopra=56, sotto=48, gap_px=12, tag="header")
    corpo = contenitore([
        el("widget", {"__dynamic__": {"image": dinamico("post-featured-image")},
                      "image_size": "large", "width": {"unit": "%", "size": 100, "sizes": []},
                      "image_border_radius": box(12)}, widget="theme-post-featured-image"),
        el("widget", {"align": "left"}, glob={"text_color": "globals/colors?id=text",
                                              "typography_typography": "globals/typography?id=text"},
           widget="theme-post-content"),
        separatore(16),
        el("widget", {"show_label": "yes", "prev_label": "Articolo precedente", "next_label": "Articolo successivo",
                      "show_arrow": "yes", "arrow": "fa fa-angle-left", "show_title": "yes",
                      "show_borders": "", "label_color": GRIGIO, "text_color": "#16324F",
                      "label_typography_typography": "custom",
                      "label_typography_font_size": {"unit": "px", "size": 14, "sizes": []},
                      },
           glob={"title_typography_typography": "globals/typography?id=accent"}, widget="post-navigation"),
    ], gap_=gap(28, 24, 20), extra={"width": {"unit": "px", "size": 780, "sizes": []},
                                    "width_tablet": {"unit": "%", "size": 100, "sizes": []},
                                    "width_mobile": {"unit": "%", "size": 100, "sizes": []}})
    corpo_s = sezione([corpo], sopra=48, sotto=48, allinea="center", tag="article")
    altre = sezione([titolo("Leggi anche"), el("widget", dict(
        {"_skin": "cards", "cards_posts_per_page": 3, "posts_post_type": "related",
         "posts_related_taxonomies": ["category"], "posts_related_fallback": "fallback_recent",
         "posts_include": ["terms"]}, **{k: v for k, v in impostazioni_schede("cards_").items()}),
        glob=glob_schede("cards_"), widget="posts")], sfondo=CIELO_2, sopra=56, sotto=64, gap_px=24)
    return documento("Aliante – Articolo", "single-post", [testa, corpo_s, altre])


def archivio():
    titolo_arch = el("widget", {"__dynamic__": {"title": dinamico("archive-title", {"include_context": ""})},
                                "header_size": "h1", "title_color": "#16324F"},
                     glob={"typography_typography": "globals/typography?id=primary"},
                     widget="theme-archive-title")
    elenco = el("widget", dict({"_skin": "archive_cards",
                                "nothing_found_message": "Non ci sono ancora articoli in questa sezione."},
                               **impostazioni_schede("archive_cards_"), **paginazione()),
                glob=glob_schede("archive_cards_"), widget="archive-posts")
    return documento("Aliante – Archivio", "archive", [
        sezione([titolo_arch], sfondo=CIELO, sopra=64, sotto=56, tag="header"),
        sezione([elenco], sopra=48, sotto=80),
    ])


def scheda_carosello():
    """Elemento del carosello in homepage: foto in evidenza e titolo dell'articolo."""
    return documento("Aliante – Scheda carosello", "loop-item", [contenitore([
        el("widget", {"__dynamic__": {"image": dinamico("post-featured-image")},
                      # Altezze in proporzione 1170×399 (le immagini in evidenza della categoria "home"):
                      # il banner si vede intero; le foto di altre misure vengono ritagliate, così il
                      # carosello non cambia altezza da una scheda all'altra.
                      "image_size": "full", "width": {"unit": "%", "size": 100, "sizes": []},
                      "height": {"unit": "px", "size": 393, "sizes": []},
                      "height_tablet": {"unit": "px", "size": 280, "sizes": []},
                      "height_mobile": {"unit": "px", "size": 124, "sizes": []},
                      "object-fit": "cover",
                      "image_border_radius": box(18), "image_border_radius_mobile": box(10),
                      "link_to": "none"},
           widget="theme-post-featured-image"),
        el("widget", {"__dynamic__": {"title": dinamico("post-title"), "link": dinamico("post-url")},
                      "header_size": "p", "title_color": "#16324F"},
           glob={"typography_typography": "globals/typography?id=accent"}, widget="theme-post-title"),
    ], inner=False, gap_=gap(14, 12, 10), extra={"content_width": "full"})],
        {"preview_type": "single/post"})


# --------------------------------------------------------------------------
PAGINE = [
    ("01-home.json", pagina_home),
    ("02-chi-siamo.json", pagina_chi_siamo),
    ("03-attivita.json", pagina_attivita),
    ("04-contatti.json", pagina_contatti),
    ("05-sostienici.json", pagina_sostienici),
    ("06-dona-ora.json", pagina_dona_ora),
    ("07-blog.json", pagina_blog),
    ("10-intestazione.json", intestazione),
    ("11-pie-di-pagina.json", piede),
    ("12-articolo.json", articolo),
    ("13-archivio.json", archivio),
    ("14-scheda-carosello.json", scheda_carosello),
]

if __name__ == "__main__":
    test = "--test" in sys.argv
    if test:
        cartella = sys.argv[sys.argv.index("--test") + 1]
        CAT = CATEGORIE_TEST
    else:
        cartella = os.path.join(os.path.dirname(os.path.abspath(__file__)), "..", "json")
        CAT = CATEGORIE
    os.makedirs(cartella, exist_ok=True)
    for nome, f in PAGINE:
        _n[0] = sum(map(ord, nome)) * 100  # ID stabili tra una generazione e l'altra
        with open(os.path.join(cartella, nome), "w", encoding="utf-8") as fh:
            json.dump(f(), fh, ensure_ascii=False, indent=1)
    print("Scritti %d file in %s" % (len(PAGINE), os.path.abspath(cartella)))
