# Ps14 Textmedia

Erweitert die Core-Elemente „Bilder“, „Text & Bild“ und „Text & Media“
um eigene Templates für TYPO3 v14.

## Inhaltselemente

| CType | Inhalt | Optionen |
|---|---|---|
| `image` | Ein oder mehrere Bilder als Galerie (`media-group`) | Spalten (`imagecols`, max. 4), Ausrichtung |
| `textpic` | Text mit einem oder mehreren Bildern (Galerie) | Position über, unter oder neben dem Text (`imageorient`) |
| `textmedia` | Text mit genau einem Video (`assets`) und optionalem Vorschaubild (`image`) | Video über oder unter dem Text; je Video Autoplay, Steuerelemente (`tx_textmedia_controls`), Endlosschleife (`tx_textmedia_loop`) |

Die Bilder rendert das Partial `Media/Main` aus ps14_foundation, das Video
`Media/Rendering/Video`. `textpic` nutzt den `TextImageProcessor` aus
ps14_foundation (Galerie und FlexForm).

## Installation

1. `composer require ps14/ps14_textmedia`
2. Site Set `ps14/textmedia` in `packages/ps14_site/Configuration/Sets/Site/config.yaml`
   unter `dependencies` eintragen (hängt von `foundation/settings` ab, lädt
   danach: Foundation > ps14-Pakete > Sitepackage).
3. Schema aktualisieren (`typo3 extension:setup`).
4. Styles für die BEM-Blöcke `textmedia` und `media-group` im Sitepackage.

## Anpassungen

- Templates und Partials liegen auf Key `50` und lassen sich im
  Sitepackage überschreiben (Key `120`, gleiche relative Pfade).
- Bildgrößen des Vorschaubilds: `tt_content.textmedia.settings.images.preview`.
- Ein Projekt kann ein Element bei seinem bisherigen Template lassen, z. B.
  `tt_content.textpic.templateName = TextImage` nach dem Import.
