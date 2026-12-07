// Content for cmrubio.com/daniela — edit this file, the page reads from it.
//
// Note: this repo is public on GitHub, so anything written here (and any
// photo in public/daniela/) can be seen there by anyone who looks.

// When it all started: Nov 7, 2026, 7:00 pm Colombia time (UTC-5, no DST).
// Month index is 0-based: 10 = November. The counter counts months and
// days in Colombia time, whatever time zone the phone is in.
export const inicio = { year: 2026, month: 10, day: 7, hour: 19, minute: 0, utcOffset: -5 };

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
//   pos:   which part of the photo to keep when it is cropped (optional),
//          a CSS object-position such as "center 70%"
export const fotos = [
  { src: "/daniela/fotos/01.jpg", texto: "Concentración total: modo comida activado 🌮" },
  { src: "/daniela/fotos/02.jpg", texto: "Esa mirada de «no me tomes foto»… (te la tomé igual)" },
  { src: "/daniela/fotos/03.jpg", texto: "Sandía y su bebida rosada, obviamente 🍉" },
  { src: "/daniela/fotos/04.jpg", texto: "¿Un cóctel de mango? Ya me estabas extrañando 🥭" },
  { src: "/daniela/fotos/05.jpg", texto: "Esa carita cuando algo está buenísimo 🥤" },
  { src: "/daniela/fotos/06.jpg", texto: "Pensando en algo… ¿en mí? 🤔" },
  { src: "/daniela/fotos/07.jpg", texto: "Primero la foto, después se come 📸🍣" },
  { src: "/daniela/fotos/08.jpg", pos: "center 72%", texto: "Bucara-MANGA: hasta la ciudad sabe quién manda 🥭" },
  { src: "/daniela/fotos/09.jpg", texto: "Flores para mi Sandía 💐" },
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
