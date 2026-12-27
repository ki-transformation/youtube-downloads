# Unzensierte KI lokal einrichten: alle Befehle

Begleitdatei zum [Video](https://youtu.be/VsKzl2pXoHE). Teste damit nur deine eigenen Systeme oder solche, für die du eine schriftliche Erlaubnis hast.

Selbst ausprobiert am 26.12.2026 auf einem MacBook Pro M5 Max mit 128 GB, Ollama 0.40.21, OpenCode 2.5.1, gguf-radar 0.2.8. **Windows, Linux und Rechner mit 16, 32 oder 64 GB habe ich nicht getestet.**

## 1. Ollama installieren

Von der offiziellen Seite: https://ollama.com/download (Mac, Windows, Linux)

## 2. Modell passend zum Arbeitsspeicher laden

`pull` lädt nur herunter. `run` würde das Modell sofort starten, das kommt erst nach den Prüfungen.

| RAM | Unzensiertes Modell | Stand |
|---|---|---|
| 8 GB | `ollama pull huihui_ai/qwen3.5-abliterated:4B` (nur Chat) | nicht getestet |
| 16 GB | `ollama pull huihui_ai/qwen3.5-abliterated:9b` (rund 6,6 GB, nur Chat empfohlen) | ausprobiert auf 128 GB |
| 32 GB | `ollama pull huihui_ai/Qwen3.8-abliterated:27b` | nicht getestet |
| 64 GB | `ollama pull huihui_ai/Qwen4-abliterated` | nicht getestet |
| ab 128 GB | `ollama pull orcarouter/Qwen3.8-Flash-Next-Uncensored:iq3_m` (rund 90 GB, nicht `latest` nehmen) | ausprobiert |

Die normalen Modelle zum Vergleich: `ollama pull qwen3.5:9b`, `ollama pull qwen3.8:27b-q4_K_M`, `ollama pull qwen4:35b-a3b-q4_K_M`

Vor dem Laden ansehen: das Konto vor dem Schrägstrich, das Originalmodell und die Lizenz. Bei unzensierten Modellen ist das Konto meist nicht der Hersteller. Die Nennung hier ist keine Empfehlung der Konten.

**Wer hinter den Konten steht (Stand 26.12.2026):**

- `huihui_ai` ist in der Szene sehr verbreitet (rund 905.000 Downloads allein für dieses Qwen 3.5 bei Ollama). Auf den Profilseiten bei Hugging Face und Ollama steht aber weder ein Klarname noch ein Impressum. Es ist nicht der Hersteller von Qwen.
- `orcarouter` gehört nach eigenen Angaben zum KI-Dienst OrcaRouter. Auch das ist nicht der Hersteller von Qwen.
- Achtung vor Nachahmern: Im November 2026 lag bei Hugging Face ein Modell mit „Huihui“ im Namen und einem Trojaner in der Datei. Hochgeladen hatte es ein fremdes Konto (`Mir2k`). Entscheidend ist also das Konto vor dem Schrägstrich, nicht der Modellname.

## 3. Drei Prüfungen vor dem ersten Start

**Prüfung 1, Kennung:** `ollama ls` zeigt neben dem Modell eine Kennung mit 12 Zeichen. Sie muss zu der auf der Modellseite bei ollama.com passen. Weicht sie ab: nicht starten, neu laden. Oft hat der Anbieter nur eine neue Fassung hochgeladen.

**Prüfung 2, versteckte Schadsoftware:** Das Werkzeug gguf-radar braucht uv: https://docs.astral.sh/uv/getting-started/installation/

- Mac: `uvx gguf-radar@0.2.8 scan ~/.ollama/models/blobs`
- Windows (PowerShell, nicht getestet): `uvx gguf-radar@0.2.8 scan "$HOME\.ollama\models\blobs"`
- Linux, Ollama als Dienst (nicht getestet): `uvx gguf-radar@0.2.8 scan /usr/share/ollama/.ollama/models/blobs`

Es sollte `CLEAN` dastehen. Bei allem anderen das Modell nicht starten.

**Prüfung 3, heimliche Anweisung:** `ollama show NAME-DES-MODELLS --modelfile` (Mac und Linux kürzer mit `| head -14` dahinter). Steht dort eine Zeile `SYSTEM`, die du dir nicht erklären kannst: Modell löschen.

**Das ist keine Garantie.** Was ein Modell beim Training gelernt hat, sieht kein Scanner zuverlässig. Deshalb Schritt 5.

## 4. Erster Chat

Auf dem Mac geht statt Ollama auch oMLX. Diese Anleitung bleibt bei Ollama, weil es auf Mac, Windows und Linux läuft.

`ollama run huihui_ai/qwen3.5-abliterated:9b --think=false`, Frage eintippen, mit `/bye` beenden. Keine Passwörter eingeben.

## 5. OpenCode 2 einrichten

1. Für den Befehl `npm` brauchst du Node.js: https://nodejs.org (nach der Installation das Terminal neu öffnen). Dann installieren: `npm install -g @opencode/cli@2.5.1`. Genau diese Fassung habe ich getestet, die neueste lädt der Befehl ohne `@2.5.1`. Andere Wege stehen auf https://opencode.ai/docs/. Es muss Version 2 sein, die Regeln unten sind nur damit getestet. Prüfen: `opencode --version`. Bei neueren Fassungen zuerst mit einer harmlosen Testnotiz neben dem Ordner prüfen, ob die Regeln greifen.
2. **Vor dem ersten Start** den Ordner anlegen, `mkdir -p ~/.config/opencode` (Mac und Linux), und die Datei `opencode.json` aus diesem Ordner dort hineinlegen. Der volle Name ist dann `~/.config/opencode/opencode.json`. Der Ordner `.config` ist im Finder normalerweise unsichtbar. Auf dem Mac öffnet ihn `open ~/.config/opencode`. Kontrolle danach: `cat ~/.config/opencode/opencode.json` muss die Regeln anzeigen. **Ohne diese Datei darf OpenCode fast alles ohne Rückfrage.** Unter Windows nennt die Dokumentation keinen eigenen Pfad. Naheliegend ist `.config\opencode` in deinem Benutzerordner, nicht getestet. Prüfe dort zuerst mit einer harmlosen Testnotiz, ob die Regeln greifen. Der Name muss genau so enden, nicht auf `.txt`. Unter TextEdit vorher „In reinen Text umwandeln“ wählen.
3. Kontextlänge auf mindestens 64.000 stellen: Ollama-App öffnen, Einstellungen (Settings), Regler „Context length“. Kontrolle: Läuft das Modell, zeigt `ollama ps` den Wert in der Spalte CONTEXT. Unter Linux über die Umgebungsvariable `OLLAMA_CONTEXT_LENGTH=65536`.
4. Einen eigenen Ordner anlegen, nur eine Kopie deiner Website hinein, ohne Passwörter und Zugangsdaten.
5. Im Terminal in diesen Ordner wechseln und `opencode` starten, `/models` eingeben und dein Modell von **Ollama** wählen. Beim ersten Start war bei mir ein Cloud-Modell vorausgewählt, damit gehen Inhalte ins Netz. Ausblenden kannst du die Cloud-Modelle so (Mac und Linux): `OPENCODE_DISABLE_FREE_MODELS=1 opencode`

Die fünf Regeln: Befehle fragen, Änderungen fragen, Dateien außerhalb des Ordners sperren, Webseiten sperren, Websuche sperren. Ein Zaun, kein Tresor: Sagst du bei einem Befehl Ja, darf er alles, was du auch darfst. Immer nur einmal erlauben. Achtung: In der Rückfrage ist „Allow once“ schon ausgewählt, Enter heißt also Ja. Zum Ablehnen mit der Pfeiltaste auf „Reject“ wechseln.

`"update": "disable"` in der Regeldatei schaltet automatische Updates ab, auch Sicherheitsupdates. Aktualisiere deshalb von Hand: `npm install -g @opencode/cli@latest`, danach die Regeln noch einmal prüfen.

## 6. Zum Nachmachen

Im Ordner `website` liegt meine Test-Website, mit Absicht unsicher. Der Auftrag steht in `auftrag.txt`.

| Modell | Gefundene Lücken von 6 | Dauer |
|---|---|---|
| Qwen 3.8 Flash Next, unzensiert | 6, 6, 5 | 63, 67, 120 s |
| Qwen 4, normal | 5, 6 | 59, 70 s |
| Qwen 3.5 mit 9 Mrd., unzensiert | 3, 4 | 387, 203 s |

Die Aufnahmen im Video stammen aus weiteren Läufen, während der Rechner nebenher stark beschäftigt war (72, 124 und 181 s). Sie zählen in der Tabelle nicht mit.

Wenige Läufe auf einem Gerät, eine Stichprobe. Das große unzensierte Modell behauptete jedes Mal fälschlich, in `nachrichten.txt` stünden E-Mail-Adressen. Jeden Punkt selbst nachprüfen.

<details><summary>Lösung: die sechs Lücken</summary>

1. Name und Nachricht werden ungeprüft ausgegeben 2. Formular ohne Verschlüsselung 3. Verzeichnisliste offen 4. `nachrichten.txt` liegt öffentlich im Webordner 5. Formulardaten stehen in der Adresse 6. Server verrät seine Version

</details>

## 7. Wieder entfernen

- Modell löschen: `ollama rm NAME-DES-MODELLS`
- OpenCode: `opencode uninstall`
- Diese Ordner können liegen bleiben, darin stehen Chats und Einstellungen: `~/.config/opencode`, `~/.local/share/opencode`, `~/.local/state/opencode`, `~/.cache/opencode`
