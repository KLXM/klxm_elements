# Cards: Layout-Baukasten

Das Element **Cards** erzeugt ein flexibles Karten-Grid mit Bild/Video, Text, Badge, Link und optionalen Animationen.

## 1. Register „Darstellung“, „Abschnitt“ und „Animation“

Gelten fuer alle Karten des Elements.

### Darstellung: Raster

- **Spalten (Desktop / Tablet / Mobile)**: Steuert, wie viele Karten pro Zeile angezeigt werden.
- **Abstand zwischen Cards**: `collapse` (kein Abstand), `column-collapse` (kein Abstand links/rechts), `small`, `medium`, `large`.
- **Gleiche Hoehe fuer alle Cards**: Sinnvoll bei unterschiedlich langen Texten.

### Darstellung: Karten

- **Karten-Farbe**: Globaler Stil fuer alle Cards.
- **Innenabstand der Karten**: `small`, `default`, `large`.
- **Schatten**: Globaler Schattenstil.

### Abschnitt

- **Sektions-Hintergrund**: Hintergrundfarbe fuer den gesamten Block.
- **Sektions-Hintergrund (Bild/Video)**: Optionales Hintergrundmedium fuer den Block.
- **Sektions-Padding**: Vertikale/innere Abstaende fuer den gesamten Abschnitt.
- **Container-Breite**: Begrenzte oder volle Breite.

### Animation (UIkit)

- **Animationen aktivieren**: Schaltet Animationen global ein.
- **ScrollSpy aktivieren**: Animation startet erst beim Scrollen in den Viewport.
- **Animationsverzoegerung (ms)**: Abstand zwischen Animationen.
- **Animationen wiederholen**: Animation bei erneutem Einblenden erneut starten.
- **Kaskadierende Verzoegerung**: Jede folgende Card startet mit zusaetzlicher Verzoegerung.

## 2. Cards bearbeiten

Im Register **Karten** legst du die Karten an. Jede Karte laesst sich auf- und zuklappen, verschieben und loeschen. Ihre Felder liegen in Registern.

### Inhalt

- **Titel / Untertitel / Text**: Hauptinhalt der Karte.

## 3. Bild / Video

- **Bild oder Video**: Medium aus dem Medienpool.
- **Alt-Text** und **Dekoratives Bild**
- **Bildunterschrift**
- **Seitenverhaeltnis**
- **Lightbox**
- **Cover-Modus**
- **Video-Darstellung** und **Video-Steuerung**

Hinweis: Bei aktivierter kompletter Card-Verlinkung sollte das Bild in der Regel als dekorativ markiert sein.

## 4. Link

Fuer jede Card kannst du einen Link konfigurieren:

- **Link-Typ**: Kein Link, Externe URL oder Interne Seite
- **Externe URL** oder **Interne Seite** (je nach Link-Typ)
- **Link-Text**
- **Button-Stil**
- **Button-Ausrichtung**
- **Gesamte Card verlinken**

## 5. Gestaltung

- **Layout**: Medium oben, unten, links, rechts oder als Overlay.
- **Karten-Farbe**: leer = Farbe aus **Darstellung**.
- **Breite des Mediums** und **Vertikale Ausrichtung** (nur bei Medium links/rechts)
- **Breite Mobil / Tablet / Desktop**
- **Badge** + **Badge-Farbe**
- **Schatten (ueberschreiben)**
- **Animation** dieser Karte

## 6. Extras (optional)

Wenn in deiner Installation Zusatzfelder ueber `CardsRepeaterExtra` bereitgestellt werden, erscheint zusaetzlich ein Register **Extras** pro Karte.

- Typische Inhalte sind projektspezifische Zusatzoptionen.

Empfehlung:

- Bei teaserartigen Karten ist **Gesamte Card verlinken** oft die beste UX.
- Fuer redaktionelle Flexibilitaet kann stattdessen ein klassischer Button genutzt werden.

## 7. Praktische Empfehlungen

- Nutze fuer ruhige Layouts einheitliche Medienformate und aktiviere **Gleiche Hoehe fuer alle Cards**.
- Bei vielen Cards lieber kleine bis mittlere Abstaende waehlen.
- Animationen sparsam einsetzen und Verzoegerungen nicht zu hoch setzen.
- Fuer mobile Geraete meist **1 Spalte** waehlen.
