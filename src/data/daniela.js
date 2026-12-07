// Content for cmrubio.com/daniela — edit this file, the page reads from it.
//
// Note: this repo is public on GitHub, so anything written here (and any
// photo in public/daniela/) can be seen there by anyone who looks.

// When it all started. Month index is 0-based: 10 = November.
// Interpreted in the viewer's local time zone.
export const inicio = { year: 2026, month: 10, day: 7 };

// The intentionally generic first letter. The finale makes fun of it.
// Blank lines start a new paragraph.
export const cartaGenerica = `Querida Daniela:

Te escribo para desearte un feliz primer mes.

Ha sido un mes muy bonito. Eres una persona muy especial para mí y estoy muy contento de estar contigo.

Espero que sigamos así de bien y que tengamos muchos meses más.

Con cariño,
Carlos`;

// Photos for the stories. Put the files in public/daniela/fotos/ and list
// them here in order. While this list is empty, placeholder slides are shown.
//   src:   path under public/, e.g. "/daniela/fotos/01.jpg"
//   fecha: short label shown above the caption (optional)
//   texto: caption (optional)
export const fotos = [
  // { src: "/daniela/fotos/01.jpg", fecha: "7 nov", texto: "Donde empezó todo" },
];

// Reasons for the jar. While this list is empty, placeholder notes are shown.
export const razones = [
  // "Cómo te ríes cuando algo te da mucha risa de verdad.",
];

// The real letter, shown at the end. Set texto to the poem (line breaks are
// kept). While texto is empty, a placeholder is shown.
export const poema = {
  titulo: "",
  texto: ``,
  firma: "— Tu Mango 🥭",
};
