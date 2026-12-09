# CreaBootstrapBlocks

**Plugin Name:** CreaBootstrapBlocks  
**Plugin URI:** https://github.com/creationell-dev/crea-bootstrap-blocks  
**Description:** Rückwärtskompatibler Ersatz für das stillgelegte Plugin All Bootstrap Blocks — dieselben Blöcke, dieselben Attribute, dasselbe Markup, gebaut auf Blockstudio.  
**Version:** 1.1.1  
**Author:** creationell® – die Werbeagentur <marketing@creationell.de>  
**Author URI:** https://www.creationell.de/  
**Contributors:** JPKCom  
**Tags:** bootstrap, blocks, gutenberg, layout, grid  
**Requires at least:** 6.9  
**Tested up to:** 7.2  
**Requires PHP:** 8.3  
**Requires Plugins:** blockstudio  
**Stable tag:** 1.1.1  
**License:** GPL-2.0-or-later  
**License URI:** https://www.gnu.org/licenses/gpl-2.0.html  
**Text Domain:** crea-bootstrap-blocks  
**Domain Path:** /languages  
**Update URI:** https://github.com/creationell-dev/crea-bootstrap-blocks

Ersetzt das am 18. Juni 2026 dauerhaft stillgelegte Plugin **All Bootstrap Blocks** ohne Datenverlust und ohne sichtbare Layoutänderung.

---

## Description

**CreaBootstrapBlocks setzt [Blockstudio](https://blockstudio.dev) ab Version 7.6 voraus.** Blockstudio ist das Block-Framework, auf dem sämtliche Blöcke dieses Plugins registriert und gerendert werden. Ohne aktives Blockstudio registriert CreaBootstrapBlocks keinen einzigen Block, zeigt eine Hinweismeldung im Backend und bleibt im Übrigen untätig — es gibt keinen Ersatzmodus und keine abgespeckte Variante.

Blockstudio steht unter **GPL-2.0** und ist quelloffen unter [github.com/inline0/blockstudio](https://github.com/inline0/blockstudio) verfügbar; es braucht keinen Lizenzschlüssel, um zu laufen. Es liegt allerdings **nicht auf wordpress.org** und ist in diesem Paket nicht enthalten — es wird getrennt installiert.

**CreaBootstrapBlocks** ist der rückwärtskompatible Nachfolger des eingestellten Plugins *All Bootstrap Blocks* (Blocknamensraum `areoi/*`). Es baut dessen **47 Blöcke** nach — mit identischen Attributnamen, -typen und -defaults, äquivalentem Markup, denselben CSS-Klassen und demselben generierten Inline-CSS. Bestehende Seiteninhalte werden **einmalig per WP-CLI migriert** — dieser Schritt gehört zur Umstellung dazu und ist im Abschnitt *Installation* als Teil B beschrieben. Für noch nicht migrierte Fundstellen gibt es übergangsweise einen Render-Fallback und einen abschaltbaren `areoi/*`-Alias.

Bootstrap CSS und JavaScript kommen standardmäßig vom Theme. Optional liefert das Plugin eine exakt gepinnte Bootstrap-5.3.x-Fassung samt Icons mit; CSS und JavaScript stammen dabei aus derselben Version.

### Key Features

- **Rückwärtskompatibler Attributvertrag** — Attributnamen, -typen und -defaults werden 1:1 aus dem Vorgänger übernommen, auch nirgends belegte
- **Äquivalentes Markup** — Blöcke geben `creabb-*` und zusätzlich die alten `areoi-*`-Klassen aus, damit vorhandene Theme-Styles unverändert weiter greifen. Das ist eine dauerhaft unterstützte Betriebsart, kein Provisorium (siehe *Muss ich mein Theme anpassen?*)
- **Generiertes Inline-CSS** — `.block-<kennung>`-Selektoren, nach Breakpoint in `@media`-Blöcken gebündelt, mit validierten Werten
- **Legacy-Alias** — zu jedem der 47 Blöcke ein ausgeblendetes `areoi/*`-Gegenstück, abschaltbar per Konstante oder Backend-Schalter
- **WP-CLI-Migration** — `wp creabb doctor`, `migrate scan|run|verify|rollback` und `cleanup`; der Lauf ist idempotent, schreibt ein Backup und rechnet sich selbst nach
- **Eigene Blockstile und Frontend-Logik** — die fünf blockeigenen Stylesheets des Vorgängers und sein Frontend-JavaScript (Tabs, Popover, Tooltip, Modal, Collapse, Offcanvas, Toast), in Vanilla-JS statt jQuery
- **Optionale Bootstrap-Assets** — CSS, JS-Bundle und Icons einzeln zuschaltbar, standardmäßig aus, kein CDN, kein SCSS-Compiler
- **Agentendokumentation** — maschinenlesbarer Blockvertrag und Volltextreferenz unter `llm/`, plus lesende Fähigkeiten über die WordPress Abilities API
- **Kein Lizenz-Gate, keine Telemetrie** — GPL-2.0-or-later, alle Funktionen dauerhaft aktiv
- **Self-Hosted-Updater** (seit 1.0.4) — Updates erscheinen wie bei jedem anderen Plugin unter Dashboard → Aktualisierungen; jedes Paket wird vor der Installation gegen die SHA-256-Prüfsumme im Update-Manifest geprüft und nur über HTTPS geladen. Ein Updater bedient alle installierten Creationell-Plugins, auch inaktive, solange eines mit diesem Updater aktiv ist. Installationen mit 1.0.3 oder älter brauchen einmal ein Update von Hand, es sei denn, auf derselben Website ist ein Creationell-Plugin mit Updater 2.0 aktiv (CreaCaptcha ab 1.3.0) — dann bietet dieses das Update an

---

## Installation

**Es gibt zwei Ausgangslagen, und sie verlangen unterschiedlich viel Arbeit.** Lesen Sie zuerst diese Tabelle:

| Ihre Ausgangslage | Was zu tun ist |
|---|---|
| **Neue Seite**, auf der noch nie Blöcke aus All Bootstrap Blocks standen | Nur **Teil A**. Danach sind Sie fertig. |
| **Bestehende Seite** mit `areoi/*`-Inhalten | **Teil A und Teil B.** Teil A allein genügt nicht — siehe den Kasten. |

> **Achtung: Der naheliegende Weg ist der falsche.**
>
> *Neues Plugin hochladen → aktivieren → altes Plugin deaktivieren* — damit ist die Umstellung **nicht** erledigt.
>
> Die Seite sieht danach im Frontend richtig aus, und genau darin liegt die Gefahr. Ihre Inhalte stehen weiterhin als `areoi/*` in der Datenbank und werden nur über ein mitgeliefertes Notfallnetz gerendert. **Sobald jemand einen solchen Block im Editor öffnet und die Seite speichert, sind dessen Einstellungen verloren** — Abstände, Farben, Spaltenbreiten, alles.
>
> Damit die Inhalte dauerhaft sicher sind, muss der Blocknamensraum einmalig in der Datenbank umgeschrieben werden. Das ist **Teil B**, es geschieht mit einem einzigen Befehl, und das alte Plugin muss dafür bis zum vorletzten Schritt **aktiv bleiben**.

### Teil A — Plugin installieren

**A1.** **Blockstudio ≥ 7.6 installieren und aktivieren.** Ohne diese Abhängigkeit lässt sich CreaBootstrapBlocks nicht aktivieren (`Requires Plugins`-Header) und registriert keine Blöcke.

**A2.** Das ZIP des jüngsten Releases herunterladen und unter *Plugins → Installieren → Plugin hochladen* einspielen.

**A3.** CreaBootstrapBlocks aktivieren. **Das alte Plugin All Bootstrap Blocks bleibt dabei aktiv.** Beide Plugins nebeneinander zu betreiben ist beabsichtigt und für Teil B sogar nötig.

**A4.** Unter *Design → CreaBootstrapBlocks* prüfen, ob die Diagnose Blockstudio erkennt.

Ihre Seite läuft ab hier unverändert weiter — es ist kein Eingriff nötig, um sie lauffähig zu **halten**. Stehen auf der Seite `areoi/*`-Inhalte, machen Sie jetzt mit Teil B weiter; sonst sind Sie fertig.

### Teil B — Bestehende Inhalte umstellen

Die Umstellung tauscht **nur das Plugin**. Inhalte, Theme und Layout bleiben, wie sie sind: Der Blocknamensraum in `post_content` wird umgeschrieben, die Attribute wandern in den Blockstudio-Container, und die alten `areoi-*`-CSS-Klassen werden weiterhin ausgegeben. **Am Theme ist nichts zu tun.**

Teil B läuft über die Kommandozeile (WP-CLI); über die WordPress-Oberfläche lässt er sich nicht erledigen. Rechnen Sie mit wenigen Minuten.

#### Vorbereiten

```bash
# B1 — Vorbedingungen prüfen. Schreibt nichts.
wp creabb doctor

# B2 — Inventar: welche areoi-Blöcke, in welchen Fundstellen, wie oft.
wp creabb migrate scan
wp creabb migrate scan --format=json > inventar-vorher.json
```

`doctor` gibt zehn Zeilen aus. Zwei davon dürfen an dieser Stelle `warn` sein und sind es meist auch: *Alt-Plugin (all-bootstrap-blocks)* — es läuft absichtlich noch mit — und *Legacy-CSS-Klassen*, wenn das Theme gegen `areoi-*` stylt. Jede rote Zeile beendet den Lauf.

```bash
# B3 — Den Zustand VOR der Umstellung festhalten, um später dagegen vergleichen zu können.
wp creabb snapshot urls --out=urls.txt
wp creabb snapshot create --out=snapshot-vorher --urls=urls.txt
```

**Nehmen Sie die Seite jetzt vom Netz** und lassen Sie sie bis nach B6 offline:

```bash
wp maintenance-mode activate
```

`migrate run` hat keine Nebenläufigkeitssicherung: Wer währenddessen einen Beitrag speichert, dessen Wert überschreibt der Lauf.

#### Durchführen

```bash
# B4 — Trockenlauf. Schreibt nichts, rechnet aber vollständig nach.
wp creabb migrate run --dry-run

# B5 — Die eigentliche Migration, mit Backup.
wp creabb migrate run --backup=/pfad/zum/backup-JJJJ-MM-TT.sql.gz

# B6 — Nachkontrolle. Muss null areoi-Treffer melden.
wp creabb migrate verify
```

**`--backup` erwartet einen Dateipfad, kein Verzeichnis.** Das Kommando weist ein bereits vorhandenes Ziel ab — es zu überschreiben zerstörte den Rückweg eines früheren Laufs.

> **Das Backup gehört nicht in den Webbaum.** Ein Datenbankabzug unter `wp-content/uploads/` ist über HTTP abrufbar — an einer echten Installation nachgemessen: `wp-content/uploads/probe.sql.gz` antwortete anonym mit **HTTP 200** und gab ihren Inhalt heraus. Ein Migrationsbackup enthält die vollständige Datenbank samt Benutzern und Passworthashes, und sein Name ist vorhersagbar. Wählen Sie ein Verzeichnis **außerhalb** des Webbaums, etwa `/var/backups/`. Geht das auf Ihrem Webspace nicht, nehmen Sie das Backup trotzdem — ein Backup an schlechter Stelle ist besser als keines — und **löschen Sie es in Schritt B10**. `wp creabb doctor` und `migrate run` weisen beide auf diesen Zustand hin.

Der Lauf ist **idempotent**: Blöcke, die bereits einen `blockstudio`-Schlüssel tragen, werden übersprungen, ein zweiter Durchgang ändert also nichts. Angefasst wird ausschließlich der Blockbegrenzer; alles zwischen den Begrenzern bleibt Byte für Byte stehen.

#### Nachweisen

```bash
# B7 — HTML und Inline-CSS vorher gegen nachher halten.
wp creabb snapshot create --out=snapshot-nachher --urls=urls.txt
wp creabb snapshot diff snapshot-vorher snapshot-nachher
```

Der Diff normalisiert Nonces, Cache-Buster und Zeitstempel weg und meldet jede verbleibende Abweichung. Die Reihenfolge innerhalb von `class`-Attributen wird **nicht** normalisiert — sie ist Teil des Vertrags, und eine Verschiebung soll auffallen.

> **Messen Sie zuerst die Rauschgrenze — die Fehlerzahl allein sagt nichts.** Viele Plugins erzeugen bei *jedem* Aufruf anderes Markup: zufällige Element-IDs von E-Mail-Verschleierern, Formular-IDs, Werbe- und Trackingbausteine. Auf einer echten Bestandsseite haben wir am 2026-09-10 **904 Markup-Abweichungen zwischen zwei Aufnahmen desselben, unveränderten Zustands** gemessen. Nehmen Sie deshalb **vor** der Migration zweimal hintereinander auf und vergleichen Sie die beiden:
>
> ```bash
> wp creabb snapshot create --out=snapshot-rauschen --urls=urls.txt
> wp creabb snapshot diff snapshot-vorher snapshot-rauschen
> ```
>
> Was dort schon rot ist, ist Eigenschaft der Seite und nicht Ihrer Migration. Erst was **darüber hinaus** in B7 auftaucht, ist ein Befund.
>
> **Und beide Seiten müssen denselben Cache-Zustand haben.** Eine aus dem Seitencache bediente Vorher-Aufnahme gegen eine frisch gerenderte Nachher-Aufnahme zu halten erzeugt Abweichungen, die niemand verursacht hat. Leeren Sie den Cache vor jeder Aufnahme.
>
> **Nach B8 ist der CSS-Teil des Vergleichs nicht mehr gültig.** Er hält das Stylesheet des Alt-Plugins gegen das des Nachbaus; ist das Alt-Plugin weg, fehlt die Vorher-Seite. Der Diff sagt das selbst — `css-reference-missing`. Wiederholen Sie den Vergleich also nicht nach dem Abschalten.

#### Abschließen

```bash
# B8 — Jetzt erst das Alt-Plugin deaktivieren.
wp plugin deactivate all-bootstrap-blocks
```

Ab hier rendert ausschließlich CreaBootstrapBlocks. Falls die Seite noch offline ist:

```bash
wp maintenance-mode deactivate
```

Solange beide Plugins aktiv waren, druckten beide ihr generiertes Inline-CSS in denselben Kopf; bei gleicher Spezifität gewann die später gedruckte Regel. **Eine Abnahme des erzeugten CSS ist deshalb erst nach B8 aussagekräftig.**

Das Alt-Plugin kann jetzt auch gelöscht werden (`wp plugin delete all-bootstrap-blocks`) — der Rückweg hängt am Backup, nicht am Plugin-Ordner.

```bash
# B9 — Alt-Optionen räumen. Erst nach Ihrer Abnahme: bis dahin sind sie der Rückweg.
wp creabb cleanup --legacy-options --yes
```

`wp creabb cleanup` weigert sich, solange `migrate verify` nicht sauber durchläuft. Ohne `--yes` zeigt es die Liste und fragt nach.

```bash
# B10 — Den Datenbankabzug aus dem Webbaum schaffen.
```

**Wenn das Backup in `wp-content/uploads/` oder sonst im Webbaum liegt, muss es nach der Abnahme weg** — oder wenigstens an einen Ort außerhalb des Webbaums. Solange es dort steht, ist Ihre vollständige Datenbank für jeden herunterladbar, der den Dateinamen errät. Das gilt auch für den Dump, den `wp creabb migrate rollback` gelesen hat.

#### Wenn etwas schiefgeht

```bash
wp creabb migrate rollback --from=/pfad/zum/backup-JJJJ-MM-TT.sql.gz --yes
```

Ohne `--yes` fragt das Kommando nach. Danach das Alt-Plugin wieder aktivieren. Der Rückweg ist so lange offen, wie B9 nicht gelaufen ist.

---

## FAQ

**Reicht es, das neue Plugin hochzuladen, zu aktivieren und das alte zu deaktivieren?**
Nein — das ist der häufigste Irrtum bei der Umstellung. Damit ist nur **Teil A** der Installation erledigt. Ihre Inhalte tragen danach immer noch den alten Blocknamensraum `areoi/*` und werden lediglich über ein Notfallnetz gerendert; beim nächsten Speichern im Editor verlieren sie ihre Einstellungen. Erst **Teil B** — `wp creabb migrate run` — schreibt den Namensraum dauerhaft um. Und das alte Plugin wird nicht am Anfang deaktiviert, sondern erst in Schritt B8, wenn die Umstellung nachgewiesen ist.

**Brauche ich eine kostenpflichtige Blockstudio-Lizenz?**
Nein. Blockstudio steht unter GPL-2.0, ist quelloffen unter [github.com/inline0/blockstudio](https://github.com/inline0/blockstudio) verfügbar und läuft ohne Lizenzschlüssel. Es ist aber die Laufzeitgrundlage aller Blöcke, liegt nicht auf wordpress.org und ist in diesem Paket nicht enthalten — installieren müssen Sie es also selbst.

**Muss ich mein Theme anpassen?**
Nein. Solange `CREA_BOOTSTRAP_BLOCKS_LEGACY_CLASSES` auf `true` steht — und das ist der Standard —, geben alle Blöcke die alten `areoi-*`-Klassen zusätzlich zu den neuen `creabb-*`-Klassen aus, an derselben Position im `class`-Attribut. Ein Theme, das gegen `.areoi-element`, `.areoi-element.container` oder `.areoi-has-url` stylt, greift unverändert weiter. **Das ist eine dauerhaft unterstützte Betriebsart.** Wer sein Theme irgendwann auf `creabb-*` umstellt, ergänzt dort zuerst die neuen Selektoren, rollt aus, sieht nach — und schaltet erst danach die Konstante auf `false`. Umgekehrt verlöre die Seite zwischen beiden Schritten ihr Layout.

**Können beide Plugins gleichzeitig laufen?**
Ja, und während der Umstellung ist es nötig. Solange beide aktiv sind, drucken beide ihr generiertes Inline-CSS in denselben Kopf; bei gleicher Spezifität gewinnt die später gedruckte Regel. Eine Abnahme des erzeugten CSS ist deshalb erst aussagekräftig, **nachdem** das Alt-Plugin deaktiviert ist (Schritt B8).

**Bringt das Plugin Bootstrap mit?**
Optional. Standardmäßig sind alle drei Asset-Schalter aus, Bootstrap kommt dann vom Theme. Wer sie einschaltet, bekommt eine exakt gepinnte 5.3.x-Fassung, bei der CSS und JavaScript aus derselben Version stammen.

**Ändert die Migration meine Inhalte?**
Sie ersetzt den Blocknamensraum und hebt die Attribute in den Blockstudio-Container. Alles zwischen den Blockbegrenzern bleibt Byte für Byte stehen. Der Lauf ist idempotent und wird über einen Schlüssel- und Wertevergleich je `block_id` gegen das Backup verifiziert.

**Was passiert mit nicht migrierten Seiten?**
Im **Frontend** rendern sie unverändert weiter: Zu jedem Block gibt es ein ausgeblendetes `areoi/*`-Gegenstück, und ein Render-Fallback hebt flach gespeicherte Attribute zur Laufzeit in den Blockstudio-Container. Im **Editor** dagegen gehen die Werte verloren, sobald jemand einen solchen Block öffnet und speichert — die Einstellungen des Blocks fallen dann auf ihre Standardwerte zurück. Der Fallback ist ein Netz für den Übergang, kein Ersatz für die Migration. Wer eine Seite dauerhaft betreiben will, fährt Teil B.

**Wohin gehört das Migrationsbackup?**
Außerhalb des Webbaums — nicht nach `wp-content/uploads/`. Ein `.sql.gz` liegt dort öffentlich abrufbar; nachgemessen antwortet der Server anonym mit HTTP 200 und gibt die Datei heraus. Das Backup ist ein vollständiger Datenbankabzug samt Benutzern und Passworthashes, und der in dieser Anleitung vorgeschlagene Name `backup-JJJJ-MM-TT.sql.gz` ist zu erraten. Wenn Ihr Webspace kein Verzeichnis außerhalb erlaubt, nehmen Sie das Backup trotzdem und löschen es nach der Abnahme (Schritt B10). `wp creabb doctor` meldet ein öffentlich ausgeliefertes Backup-Ziel als `warn`, und `migrate run` wiederholt die Warnung beim Schreiben.

**Warum meldet der Snapshot-Diff Fehler, obwohl nichts kaputt ist?**
Weil viele Plugins bei jedem Seitenaufruf anderes Markup erzeugen — zufällige Element-IDs, Formular-IDs, Trackingbausteine. Gemessen: 904 Markup-Abweichungen zwischen zwei Aufnahmen desselben unveränderten Zustands. Messen Sie deshalb erst die Rauschgrenze (zwei Aufnahmen vor der Migration gegeneinander) und lesen Sie das Ergebnis von B7 dagegen. Achten Sie außerdem darauf, dass beide Aufnahmen denselben Cache-Zustand haben.

**Werden auch Revisionen migriert?**
Ja, standardmäßig. `--skip-revisions` lässt sie stehen; dann braucht auch die Nachkontrolle das Flag: `wp creabb migrate verify --skip-revisions`.

**Wie kommen Updates, und was prüft der Updater?**
Neue Versionen erscheinen unter Dashboard → Aktualisierungen wie bei jedem anderen Plugin. Der eingebaute Updater liest das Update-Manifest des öffentlichen Repos und installiert nur ein ZIP, dessen SHA-256-Prüfsumme zum Manifest passt. Fehlt die Prüfsumme, ist das Manifest nicht erreichbar oder kommt das Paket nicht über HTTPS, bricht das Update ab, statt ungeprüft zu installieren.

- **Ein Updater für alle Creationell-Plugins.** Jedes Creationell-Plugin bringt dieselbe Updater-Kopie mit. Die neueste geladene Kopie übernimmt die Updates aller installierten Creationell-Plugins — auch inaktiver, deren eigener Code gar nicht läuft, und aktiver, die ohne eigenen Updater ausgeliefert wurden (CreaBootstrapBlocks 1.0.0 bis 1.0.3). Das setzt voraus, dass mindestens ein Creationell-Plugin mit diesem Updater aktiv ist; sind alle deaktiviert, läuft kein Updater, und es wird nichts angeboten. Erkannt wird ein Creationell-Plugin an seiner Plugin-URI `https://github.com/creationell-dev/<slug>` im Ordner `<slug>/<slug>.php`.
- **Auch ohne Blockstudio.** Der Updater startet unabhängig von der Umgebungsprüfung; eine Installation, auf der Blockstudio fehlt oder zu alt ist, bekommt ein Update genauso angeboten.
- **Arbeitskopien bleiben unberührt.** Ein Plugin in einem Git-, SVN-, Mercurial- oder Bazaar-Checkout (auch Git-Worktree) bekommt die neue Version angezeigt, aber kein Ein-Klick-Update — es würde den Arbeitsstand ersetzen. Es zählt nur der Plugin-Ordner selbst: Liegt `wp-content` oder die ganze Website in einem Git-Repository, werden die Plugins normal aktualisiert. Ein aktives Plugin in einem umbenannten Ordner (z. B. `crea-bootstrap-blocks-main`) bekommt ebenfalls die neue Version angezeigt, aber kein Ein-Klick-Update; ein inaktives in einem umbenannten Ordner wird nicht erkannt und zeigt kein Update.
- **Installation per URL.** `wp plugin install <url>` wird ebenfalls gegen das Manifest geprüft, wenn die URL ein Release-Asset von `github.com/creationell-dev` ist oder die Datei `crea-bootstrap-blocks.zip` bzw. `creationell-captcha.zip` heißt — vorausgesetzt, ein Creationell-Plugin mit diesem Updater ist aktiv. Geprüft wird gegen ein frisch geladenes Manifest, und das nennt die Prüfsumme genau einer Version: Per URL lässt sich nur die aktuelle Version installieren. Eine Release-URL einer anderen Version (etwa für einen Rollback) wird mit einer eigenen Meldung abgelehnt, die die aktuelle Version nennt. Eine ältere Version wird als ZIP über *Plugins → Installieren → Plugin hochladen* oder als lokale Datei (`wp plugin install ./crea-bootstrap-blocks.zip --force`) eingespielt — ein hochgeladenes oder lokales ZIP wird **nicht** gegen das Manifest geprüft; die Prüfsumme vorher selbst mit der Datei `crea-bootstrap-blocks.zip.sha256` des Releases vergleichen.
- **Schonende Abrufe.** Manifeste werden etwa einen Tag zwischengespeichert (auf Multisite einmal fürs ganze Netzwerk) und beim Anzeigen von Update-Daten nur für Benutzer mit dem Recht `update_plugins`, per Cron oder WP-CLI abgerufen — höchstens fünf ungecachte pro Seitenaufruf. Ist der Manifest-Host gestört oder langsam, pausieren diese Abrufe für alle Creationell-Plugins 15 Minuten. Ist der Abruf eines Plugins fehlgeschlagen, wird dessen Manifest beim Anzeigen eine Stunde lang nicht erneut geladen. Ein angeklicktes Update, eine Installation per URL und „Details ansehen" versuchen es in beiden Fällen trotzdem.
- **Multisite.** Mindestens ein Creationell-Plugin mit diesem Updater muss netzwerkweit oder auf der Hauptseite aktiv sein; ein nur auf einer Unterseite aktives Plugin kann keine Updates anbieten (installiert wird dann auch nichts Ungeprüftes).
- **Deinstallation.** Beim Löschen des Plugins entfernt `uninstall.php` Manifest-Cache, Fehlermarke und Sperre des Updaters. Die mit den anderen Creationell-Plugins geteilte Host-Sperre (höchstens 15 Minuten gültig) wird nur gelöscht, wenn kein anderes Creationell-Plugin mehr installiert ist. Wird ein anderes Creationell-Plugin gelöscht, entfernt der Updater dessen Manifest-Cache, Fehlermarke und Sperre ebenfalls — auch für ein Plugin, das keinen eigenen Updater dieser Fassung mitbringt und dessen Deinstallation diese Einträge deshalb nicht kennt (etwa CreaBootstrapBlocks bis 1.0.5); die Host-Sperre bleibt.

**Was ist mit FSE-Templates im Theme?**
`templates/*.html` und `parts/*.html` liegen als Dateien im Theme, nicht in der Datenbank — die Migration fasst sie nicht an. `wp creabb doctor` meldet, ob dort `areoi/`-Blöcke stehen; sie sind von Hand im Theme-Repo umzustellen.

---

## Developer Reference

### Konstanten

Alle Konstanten lassen sich in der `wp-config.php` vorbelegen und haben dann Vorrang vor der Backend-Einstellung.

| Konstante | Standardwert | Zweck |
|---|---|---|
| `CREA_BOOTSTRAP_BLOCKS_VERSION` | `1.1.1` | Aktuelle Plugin-Version |
| `CREA_BOOTSTRAP_BLOCKS_LEGACY_CLASSES` | `true` | Gibt zusätzlich zu `creabb-*` auch die alten `areoi-*`-Klassen aus. Darf dauerhaft `true` bleiben |
| `CREA_BOOTSTRAP_BLOCKS_LEGACY_BLOCKS` | `true` | Registriert zu jedem Block ein ausgeblendetes `areoi/*`-Gegenstück |
| `CREA_BOOTSTRAP_BLOCKS_DEBUG` | `false` | Schaltet die Protokollierung des Plugins frei |

### WP-CLI

Getestet mit **WP-CLI 3.0.1**. Keines der Kommandos `wp creabb …` nutzt eine Schnittstelle, die WP-CLI 3 entfernt oder geändert hat. Drei Dinge sollten Sie trotzdem kennen:

- **WP-CLI 3 kürzt lange Werte in Tabellen.** In `--format=table` und `--format=csv` wird jeder Wert, der länger als 2.048 Bytes ist, abgeschnitten und mit `...` beendet. `--format=json` (und `yaml`) zeigt ihn vollständig. Betroffen ist vor allem `wp creabb doctor`: Eine Meldung, die jeden betroffenen Block oder jede betroffene Datei aufzählt, kann so lang werden. Lesen Sie sie dann mit `wp creabb doctor --format=json`.
- **`wp creabb migrate verify --format=<format>`** gibt zusätzlich eine Tabelle je Fundstelle aus (Spalten `source` und `areoi_left`, auch Fundstellen mit 0). Erlaubt sind `table`, `csv`, `json` und `yaml`. Mit `table` kommt die Tabelle zu den gewohnten Zeilen hinzu; mit `csv`, `json` oder `yaml` steht auf stdout nur die Tabelle, ein Rest wird als Warnung auf stderr gemeldet. Das Urteil ist in jedem Format der Exit-Code: 0 sauber, 1 Rest. Ohne `--format` bleibt die Ausgabe wie bisher. Bis 1.0.5 wurde die Option angenommen und ignoriert.
- **Ohne Terminal endet eine Rückfrage still mit Exit 0.** `cleanup --legacy-options` und `migrate rollback` fragen vor dem Schreiben nach. Läuft das Kommando ohne Terminal — in einem Skript, per Cronjob, über SSH ohne Eingabe —, bekommt die Rückfrage keine Antwort; WP-CLI beendet den Lauf dann **mit Exit 0, ohne etwas zu tun**. Das gilt für 2.12 wie für 3.x. In Skripten deshalb immer `--yes` angeben und das Ergebnis nachprüfen (`wp creabb migrate verify`), statt sich auf den Exit-Code zu verlassen.

### Abilities API

Das Plugin meldet sechs **ausschließlich lesende** Fähigkeiten in der Kategorie `crea-bootstrap-blocks` an: `list-blocks`, `get-block-schema`, `build-block-markup`, `validate-block-markup`, `get-docs` und `diagnose` (jeweils mit dem Präfix `crea-bootstrap-blocks/`). Keine davon schreibt; Migration, Rollback und jeder Schreibzugriff bleiben bei der WP-CLI.

- **Berechtigung.** `diagnose` verlangt `manage_options`, die übrigen fünf `edit_posts`. Ab WordPress 7.2 steht die Fähigkeit zusätzlich als `required_capabilities` an der Ability, sodass Clients sie vor dem Aufruf sehen; auf 6.9 bis 7.1 prüft allein der `permission_callback` — mit demselben Ergebnis.
- **REST.** Alle sechs sind unter `wp-abilities/v1` erreichbar und werden per GET aufgerufen. `list-blocks` und `diagnose` brauchen keine Eingabe; ein Aufruf ohne Parameter ist gültig.
- **MCP.** Alle sechs tragen `meta.mcp.public = true` und werden damit über den MCP Adapter an KI-Clients angeboten — Auffinden **und** Ausführen, jeweils mit der Berechtigung des angemeldeten Benutzers.
- **Fehler.** Bricht eine Fähigkeit intern ab, antwortet sie mit dem Fehlercode `crea_bootstrap_blocks_ability_failed` (HTTP 500) und einer Meldung ohne Einzelheiten; Ursache und Fundstelle landen bei eingeschaltetem `CREA_BOOTSTRAP_BLOCKS_DEBUG` im Protokoll. Dort steht auch, wenn eine Ability oder die Kategorie nicht angemeldet werden konnte.

**MCP abschalten.** Der Filter `crea_bootstrap_blocks_ability_mcp_public` entscheidet je Fähigkeit. Er bekommt den Vorgabewert `true` und den vollständigen Namen; nur ein echtes `true` gibt frei, jeder andere Rückgabewert hält die Fähigkeit für MCP geschlossen. REST und PHP bleiben davon unberührt.

```php
// Alle sechs Fähigkeiten für MCP sperren:
add_filter( 'crea_bootstrap_blocks_ability_mcp_public', '__return_false' );

// Nur die Diagnose sperren:
add_filter(
    'crea_bootstrap_blocks_ability_mcp_public',
    static fn ( bool $public, string $name ): bool => 'crea-bootstrap-blocks/diagnose' === $name ? false : $public,
    10,
    2
);
```

Der Filter muss vor `wp_abilities_api_init` hängen, also in einem Plugin oder Must-Use-Plugin, nicht erst in einem Template.

### Mitgelieferte Fremdbestandteile

Unter `assets/vendor/bootstrap/` liegen Bootstrap 5.3.8 und Bootstrap Icons 1.13.1, beide unter der MIT-Lizenz und damit mit GPL-2.0-or-later verträglich. Die Lizenztexte, die Bezugsquellen (`UPSTREAM.txt`) und die Prüfsummen jeder ausgelieferten Datei (`CHECKSUMS.txt`) liegen daneben. CSS und JavaScript stammen zwingend aus derselben Bootstrap-Version.

---

## Changelog

### 1.1.1

- Removed a dead link from the update manifest: the WordPress.org contributor profile `creationell-dev` does not exist and returned 404.

### 1.1.0

**Tested with WordPress 7.2.** The self-hosted updater moves to version 2.0.0, the
abilities get the WordPress 7.2 capability declaration and are offered to AI clients
through the MCP Adapter, and the WP-CLI commands are checked against WP-CLI 3.

**Updater 2.0.0 — one updater for every Creationell plugin**

- The updater is now shared with the other Creationell plugins (CreaCaptcha). The newest
  copy that is loaded serves updates for all installed Creationell plugins, **including
  inactive ones** in their `<slug>/` folder, as long as at least one Creationell plugin
  with updater 2.0 is active. It also serves an active Creationell plugin that was
  released without an updater (CreaBootstrapBlocks 1.0.0 to 1.0.3).
- Installations that are a version-control checkout or sit, active, in a renamed folder
  are frozen: WordPress still shows the new version, but no package is offered, so
  nothing is overwritten. An inactive copy in a renamed folder is not recognised.
- Every package must come over HTTPS and match the SHA-256 checksum in the manifest.
  This now also applies when a release package of a Creationell plugin is installed from
  its URL, for example with `wp plugin install <url>`, while a Creationell plugin with
  this updater is active. Such an install is checked against a freshly fetched manifest,
  which carries the checksum of the current release only: by URL, only the current
  release can be installed. A release URL of another version (a rollback, for example)
  is refused with its own message. A ZIP uploaded under Plugins → Add New → Upload
  Plugin or installed from a local file is not checked against the manifest.
- If the manifest host fails or is slow, display fetches pause for 15 minutes for all
  Creationell plugins; after a failed fetch, that plugin's manifest is not fetched again
  for display for an hour. A clicked update, an install by URL and "View details" try
  again in both cases.
- Six hooks instead of four. The cache uses new keys; the old
  `crea_bootstrap_blocks_git_update_*` entries are no longer read and expire within a day.
  Uninstalling the plugin removes both the old and the new entries, also when several
  plugins are uninstalled in one request.
- Closed a gap: `wp plugin uninstall --deactivate` in one call no longer writes the update
  cache back after it was deleted.
- Deleting another Creationell plugin also removes its update cache, failure marker and
  fetch lock, even when that plugin brings no updater 2.0 of its own (for example
  CreaBootstrapBlocks up to 1.0.5). The shared host breaker stays.

**Abilities API**

- On WordPress 7.2 every ability also declares its capability as `required_capabilities`:
  `manage_options` for `diagnose`, `edit_posts` for the other five. On 6.9 to 7.1 nothing
  changes; the permission check gives the same result as before.
- All six abilities are offered to AI clients through the MCP Adapter
  (`meta.mcp.public`). The new filter `crea_bootstrap_blocks_ability_mcp_public` switches
  this off per ability or for all of them; only a strict `true` keeps an ability exposed.
  REST and PHP access are unchanged. The README section "Abilities API" has the recipe.
- `list-blocks` and `diagnose` can be called without any input. Before, a call without
  input was rejected by the input validation.
- An error inside an ability no longer ends in a fatal error on WordPress 6.9. On 7.0 and
  later, WordPress already caught it, but answered with `ability_callback_exception` and
  passed the internal exception message to the caller. On every version the ability now
  answers with the error `crea_bootstrap_blocks_ability_failed` (HTTP 500) and a generic
  message; the details go to the log when `CREA_BOOTSTRAP_BLOCKS_DEBUG` is on.
- A failed registration of an ability or of the category is logged as well.

**WP-CLI**

- Tested with WP-CLI 3.0.1.
- `wp creabb migrate verify --format=<format>` now does what its help always said: it
  prints a table with one row per source (`source`, `areoi_left`) in `table`, `csv`,
  `json` or `yaml`. With `csv`, `json` and `yaml` only the data goes to stdout; the exit
  code stays the verdict. Without `--format` the output is unchanged. Other values are
  rejected by WP-CLI before the command runs.
- `wp creabb migrate scan --format=json|csv|yaml` on a site without any `areoi/*` or
  `creabb/*` block now prints the empty data (`[]` in `json`) instead of a success line,
  so `--format=json > file.json` always writes JSON. `table` keeps the success line.
- `wp creabb snapshot urls --out` and `wp creabb snapshot create` say "1 URL" instead of
  "1 URLs", in English and German.
- `wp creabb snapshot diff` counted its stock-wide section `(Bestand)` as a URL: the
  summary line and the `urls` value of `--format=json` were one too high. Both now count
  compared URLs only, and a run that compared no URL ends with exit code 2 again. Its
  help explains the expected deviations and the exit codes itself.
- German translation: the `wp creabb doctor` warning about a backup directory served by
  the web server showed a garbled dash ("â") instead of "—".
- Every message that counts something picks the singular or plural form by its number,
  in English and German ("1 legacy option removed", "1 carrier rewritten"), instead of a
  fixed plural or "(s)". This covers `cleanup`, `doctor`, `migrate` and `snapshot`, and
  the untranslated German findings of `snapshot diff`.
- `wp help creabb …` shows no internal developer notes and no German paragraphs any more:
  the help of every `wp creabb` command is English, and `wp creabb migrate` and
  `wp creabb snapshot` have a real short description. Options and behaviour are unchanged.
- German texts use umlauts and ß instead of "ae", "oe", "ue" and "ss" ("Größe" instead of
  "Groesse"): both translations, the untranslated findings of `migrate` and
  `snapshot diff`, and the agent documentation under `llm/`.
- The help of `wp creabb doctor --format` explains that WP-CLI 3 cuts values longer than
  2,048 bytes in `table` and `csv`; `json` and `yaml` print them complete.
- For development: the translation build runs under WP-CLI 3 (and refuses other major
  versions before writing anything), and the WP-CLI stubs for static analysis are at 3.0.

**Release and maintenance**

- The workflow that builds the public release uses current, pinned action versions and
  phpDocumentor 3.10.0. Its fallback values for "Tested up to" and "Tags" now match this
  README.
- CI also runs on every push to `main`. Dependabot also watches the Composer
  dependencies; those updates are merged by hand after a local check.
- The release sync checks its access token before it starts, so an expired token stops
  the run at once instead of after the build.
- Code comments in the shipped files no longer name internal developer documents, by
  file name or by title; where a comment relied on one of their rules, it now states the
  rule. The README names the bundled Bootstrap and Bootstrap Icons versions.
- No change to blocks, attributes, class names, markup, generated CSS or settings.
  Updating from 1.0.5 changes nothing on existing pages.

### 1.0.5

- The plugin banners are included. Up to 1.0.4 the update manifest pointed at two banner
  images that were never published, so the "View details" dialog showed an empty header.
- No change to blocks, attributes, class names, markup, settings or the updater.

### 1.0.4

**Updates are delivered automatically from now on.** Versions 1.0.0 to 1.0.3 contain no
updater: the update manifest was published with every release, but nothing in the plugin
read it, so WordPress never offered an update. 1.0.4 adds the self-hosted updater.

- **Installations running 1.0.3 or older have to be updated to 1.0.4 once by hand** —
  upload the ZIP under Plugins → Add New → Upload Plugin, or use
  `wp plugin install <zip> --force`. From 1.0.4 on, new versions appear under
  Dashboard → Updates like any other plugin.
- Every package is checked against the SHA-256 checksum in the manifest before it is
  installed; without a usable checksum, or with a package URL that is not HTTPS, nothing
  is installed. The checked file is the one that gets installed.
- The manifest is cached for a day, a failed fetch is remembered for five minutes. On a
  multisite network both are kept once per network.
- New header `Update URI: https://github.com/creationell-dev/crea-bootstrap-blocks`:
  WordPress no longer asks wordpress.org about this plugin and will never offer a
  package from there under the same name.
- Uninstalling the plugin also removes the updater's cache.
- No change to blocks, attributes, class names, markup or settings.

### 1.0.3

Right-to-left pages (Arabic, Persian, Hebrew) mirror two more things.

- **Spacing set in the block settings follows the reading direction.** Left and right
  padding and margin are written as `padding-inline-start`/`-inline-end` and
  `margin-inline-start`/`-inline-end`. On left-to-right pages they act exactly as before;
  on right-to-left pages "left" is the start of the line, so the spacing mirrors with the
  layout. Top and bottom are unchanged. Block attributes and the editor controls stay the
  same.
- **Button groups mirror their corners.** The joined corners and the 1 px overlap of a
  horizontal button group use logical properties, so the first button keeps its rounded
  corners at the start of the line in both directions. Vertical groups are unchanged.
- No change to blocks, attributes, class names or markup. Left-to-right pages look the
  same after the update.
- Two edge cases mirror now: right-to-left content whose editors swapped left and right
  by hand to work around the old behaviour, and blocks inside an element set to
  `dir="rtl"` on an otherwise left-to-right page.
- The migration check `wp creabb snapshot diff` accepts the logical names as an expected
  deviation (`css-logical-side`) when the value and the side match the original.

Accessible names for three elements the original leaves unnamed:

- **Progress bars** carry `aria-label="Progress"` (translated).
- **The overlay link of Post Grid items** carries the post title as its name; it covers
  the whole card and has no text of its own.
- **Modals** point `aria-labelledby` to their heading. The front-end script sets it when
  the page loads; the heading gets an ID if it has none. Modals that already have a name,
  or no heading, are left alone.
- Nothing changes visibly. `wp creabb snapshot diff` books the two added `aria-label`
  attributes as an expected deviation (`aria-name-added`).

### 1.0.2

Maintenance release. Fixes a failing stylesheet request in the block editor.

- **Post Grid and Media Grid no longer reference the Content Grid stylesheet through a
  relative `@import`.** In the block editor and the site editor, block CSS is inlined into
  the editor canvas, where the relative path resolved against the editor page instead of
  the plugin folder. Every editor load requested `/content-grid/style.css` at the site root
  and received a 404. Both blocks now ship the shared grid rules in their own stylesheet,
  so the rules load the same way in the editor and on the front end.
- The shared rules keep a single source: the Content Grid stylesheet. The two copies are
  generated from it and checked for drift in the test suite.
- No change to blocks, attributes, class names, markup or generated CSS. Updating from
  1.0.1 changes nothing on existing pages.

### 1.0.1

Wartungsfassung. Der erste echte Migrationslauf auf einer Bestandsinstanz hat zwei Dinge
gefunden — eines davon sicherheitsrelevant.

- **Sicherheit: Das Migrationsbackup wird nicht mehr stillschweigend in ein öffentlich
  abrufbares Verzeichnis gelegt.** `wp creabb doctor` meldete ein Backup-Ziel bisher als
  `ok`, sobald es beschreibbar war — auch `wp-content/uploads/`, aus dem sich ein
  Datenbankabzug über HTTP herunterladen lässt. Die Zeile meldet jetzt `warn`, nennt den
  Grund und den Ausweg, und `wp creabb migrate run` wiederholt die Warnung an der Stelle,
  an der die Datei entsteht. Kein Abbruch: Wo es kein Verzeichnis außerhalb des Webbaums
  gibt, ist ein Backup an schlechter Stelle besser als keines — es muss nur nach der
  Abnahme wieder weg.
- **Die Anleitung zur Umstellung erreicht jetzt das Update-Manifest.** Der Abschnitt
  *Installation* endete bisher nach dem Aktivieren des Plugins; die Migration stand
  darunter in einem eigenen Kapitel und wurde beim Erzeugen des Manifests abgeschnitten.
  Wer nur die Installationsanweisung las, konnte „hochladen, aktivieren, altes Plugin
  deaktivieren" für vollständig halten — und verlöre beim nächsten Speichern im Editor die
  Blockeinstellungen. *Installation* führt jetzt **Teil A** (Plugin einspielen) und
  **Teil B** (Inhalte umstellen), benennt den falschen Weg ausdrücklich und zählt die
  Schritte eindeutig als A1–A4 und B1–B10.
- **Neu in der Anleitung:** die Rauschgrenze des Vorher-Nachher-Vergleichs wird vor der
  Migration gemessen, statt eine nackte Fehlerzahl zu deuten; beide Aufnahmen brauchen
  denselben Cache-Zustand; der CSS-Teil des Vergleichs ist nach dem Abschalten des
  Alt-Plugins gegenstandslos. Dazu der Wartungsmodus als konkreter Befehl und `--yes` bei
  `cleanup` und `rollback`.
- Keine Änderung an Blöcken, Attributen, Markup oder erzeugtem CSS. Ein Update von 1.0.0
  ändert an bestehenden Seiten nichts.

### 1.0.0

Erste veröffentlichte Fassung. (Eine Version 0.1.0 ist nie ausgeliefert worden; ihr
Changelog-Eintrag ist hier aufgegangen.)

- **Alle 47 Blöcke** des Vorgängers samt vollständigem Attributvertrag — Layout (`container`, `row`, `column`, `div`), Karten und Buttons, die drei Stripblöcke sowie die 33 Blöcke der zweiten Ausbaustufe (Akkordeon, Navigation, die zehn Overlays, Karussell, Fortschritt, die fünf großen Strips, `breadcrumb` und `post-grid`).
- Zu jedem Block ein ausgeblendeter `areoi/*`-Aliasblock, abschaltbar über Konstante oder Backend-Schalter.
- **WP-CLI-Migration:** `wp creabb doctor`, `migrate scan|run|verify|rollback` und `cleanup --legacy-options`, dazu `snapshot urls|create|diff` für den Vorher-Nachher-Vergleich von HTML und Inline-CSS.
- Generiertes Inline-CSS je Breakpoint, Render-Fallback für flach gespeicherte Attribute, Backend unter *Design → CreaBootstrapBlocks* mit den Tabs Assets, Kompatibilität und Diagnose.
- Die fünf blockeigenen Stylesheets des Vorgängers und sein Frontend-JavaScript, in Vanilla-JS statt jQuery.
- Übersetzungen für `de_DE` und `de_DE_formal`, Agentendokumentation unter `llm/`, sechs lesende Fähigkeiten der WordPress Abilities API.
- Optionale Bootstrap-Assets (CSS, JS-Bundle, Icons), alle drei standardmäßig aus.
- **Editor-Seitenleiste:** Die Felder stehen in benannten Gruppen statt als lange Liste — 39 der 47 Blöcke haben sie, die übrigen führen ein oder zwei Felder. Jedes Feld trägt einen Hilfetext, die wichtigste Gruppe steht oben und startet aufgeklappt, und die Breakpoint-Optionen liegen in einer Reiterleiste XS bis XXL.
- **Vorschaubilder im Inserter** für alle 47 Blöcke, als SVG-Schema statt als Screenshot (188 kB statt 2,2 MB); über `CREA_BOOTSTRAP_BLOCKS_INSERTER_PREVIEWS` abschaltbar.
- **Drei eigene Editor-Bedienelemente**, damit die gespeicherte Form dem Vertrag entspricht: Auswahllisten und Farbwähler schreiben denselben Wert wie das Vorgängerplugin, und die Bildauswahl von `media-grid-image` öffnet die Mediathek, statt eine Anhang-ID zu verlangen.
- **Kindblock-Schranken wie im Original:** 21 Blöcke geben vor, was in sie hinein darf, und füllen sich beim Einfügen mit ihrer Grundstruktur.
- Das Plugin-CSS wirkt jetzt auch in der Editor-Leinwand — Abstände und Layout sehen dort aus wie im Frontend.
- Noch nicht enthalten: der Self-Hosted-Updater.
