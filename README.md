# Profile Edit Guard

**Profile Edit Guard** ist ein Joomla-Systemplugin, das ausgewaehlten Benutzern die Bearbeitung ihres eigenen Profils im Frontend verbietet.

Die normale Profilansicht bleibt erreichbar. Das Joomla-Backend und alle nicht ausgewaehlten Benutzer bleiben unveraendert.

## Anforderungen

- Joomla 4 oder Joomla 5
- PHP-Version entsprechend der eingesetzten Joomla-Version

## Installation und Einrichtung

1. Das Release-ZIP unter **System -> Installieren -> Erweiterungen** installieren.
2. Unter **System -> Plugins** das Plugin **System - Profilbearbeitung sperren** oeffnen und aktivieren.
3. Im Feld **Benutzer ohne Profilbearbeitung** einen oder mehrere Benutzer auswaehlen und speichern.

Ohne Auswahl blockiert das Plugin niemanden.

## Verhalten

Fuer konfigurierte Benutzer werden diese Frontend-Aufrufe abgefangen:

- `com_users`, Aufgabe `profile.edit`, `profile.save` oder `profile.apply`
- Profilansicht mit `view=profile` und `layout=edit`

Der Benutzer wird mit einer Warnung zur normalen Profilansicht weitergeleitet. Gaeste, das Backend und andere Funktionen von `com_users` sind nicht betroffen.

## Release erstellen

In PowerShell im Projektverzeichnis ausfuehren:

```powershell
.\build.ps1
```

Das Skript fragt nach der Version, aktualisiert damit die Manifestdatei und erzeugt `dist/plg_system_profileeditguard_v<VERSION>.zip`. Das Archiv enthaelt nur das Manifest, den Programmcode, die Sprachdateien und die Lizenz.

## Entwicklung

- `profileeditguard.xml`: Joomla-Manifest, Metadaten und Plugin-Konfiguration
- `services/provider.php`: Registrierung im Joomla-DI-Container
- `src/Extension/Profileeditguard.php`: Sperrlogik und Weiterleitung
- `src/Field/BlockedusersField.php`: Mehrfachauswahl aller Joomla-Benutzer
- `language/`: deutsche und englische Sprachdateien

## Lizenz

Dieses Projekt steht unter der [GNU Affero General Public License v3.0 oder neuer](LICENSE).
