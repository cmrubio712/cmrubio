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
  { src: "/daniela/fotos/02.jpg", texto: "❤️ Esa mirada que enamora ❤️" },
  { src: "/daniela/fotos/03.jpg", texto: "Sandía y su bebida rosada, obviamente 🍉" },
  { src: "/daniela/fotos/04.jpg", texto: "¿Un cóctel color mango? Ya me estarás extrañando 🥭" },
  { src: "/daniela/fotos/05.jpg", texto: "Esa carita cuando algo está buenísimo 🥤" },
  { src: "/daniela/fotos/10.jpg", texto: "Qué vista… (pero yo prefiero la de al lado) 😏" },
  { src: "/daniela/fotos/06.jpg", texto: "Pensando en algo… ¿en mí? 🤔" },
  { src: "/daniela/fotos/07.jpg", texto: "Primero la foto, después se come 📸🍣" },
  { src: "/daniela/fotos/08.jpg", pos: "center 72%", texto: "Bucara-MANGA: hasta la ciudad sabe quién manda 🥭" },
  { src: "/daniela/fotos/09.jpg", texto: "Flores para mi Sandía 💐" },
  { src: "/daniela/fotos/11.jpg", texto: "Mi lugar favorito 🍉🥭" },
];

// Reasons for the jar, in a shuffled order (the number on each note comes
// from its position here; the jar also draws them in random order).
// While this list is empty, placeholder notes are shown.
export const razones = [
  "Por tu tenacidad y constancia",
  "Por tu calma en medio del caos",
  "Por todos tus mensajes",
  "Por tus chistes que siempre me hacen reír",
  "Por tu curiosidad y ganas de aprender",
  "Por reírnos juntos de nuestra torpeza",
  "Por ser un apoyo constante, no solo en los días buenos",
  "Por cómo has marcado mi historia de forma positiva",
  "Por hacer que lo complicado sea simple",
  "Por la confianza mutua que vamos construyendo",
  "Por tu nobleza",
  "Por tu ternura",
  "Porque no necesito un gran motivo: simplemente eres tú",
  "Por ser mi refugio después de un día pesado",
  "Por tu paciencia",
  "Por construir algo real paso a paso",
  "Por los pequeños detalles que nadie más nota",
  "Por la calidez de tus abrazos",
  "Por tu fortaleza interior",
  "Por darme perspectiva cuando me ahogo en un vaso de agua",
  "Por compartir música, series, comidas o anécdotas",
  "Por tu mirada",
  "Por dejarme estar ahí cuando las cosas se complican",
  "Por los silencios cómodos donde no hace falta decir nada",
  "Por cómo caminas",
  "Por tu generosidad con tu tiempo y tu atención",
  "Por hacer que el tiempo contigo valga más que todo el oro del Perú",
  "Por cada recuerdo tuyo que me saca una sonrisa",
  "Por tu lealtad",
  "Por cómo nos entendemos a la distancia",
  "Por tu forma única de ver el mundo",
  "Por hacerme sentir elegido cada día",
  "Por esa primera vez que te vi caminando por el aeropuerto",
  "Por tu valentía para enfrentar lo que nos toca vivir",
  "Por tu espontaneidad",
  "Por ser parte del mejor capítulo de mi vida",
  "Porque me haces querer quedarme",
  "Por sentir que somos un equipo",
  "Por cada recuerdo bonito que ya tenemos guardado",
  "Por cada historia que aún nos falta por vivir",
  "Por hacer que el futuro se sienta valioso",
  "Por la química y la conexión que se siente al instante",
  "Por cuidar de mí en cosas prácticas y cotidianas",
  "Por tu sentido del humor",
  "Por cómo nos complementamos",
  "Por hacerme sentir en casa aun estando lejos de casa",
  "Por el aroma de tu cabello",
  "Porque amarte me sale natural",
  "Por no rendirte fácil ante los baches",
  "Por lo que hemos superado juntos",
  "Por decirme la verdad con cariño, incluso cuando cuesta",
  "Por hacer que me sienta amado de verdad",
  "Por tener nuestros propios apodos",
  "Por ser mi cómplice al otro lado del continente",
  "Por tu hermosa sonrisa",
  "Por siempre escucharme",
  "Porque contigo todo tiene más sentido",
  "Por darme paz cuando alrededor solo hay ruido",
  "Por tu pasión por lo que te importa",
  "Por tu autenticidad y por ser tal como eres",
  "Por animarme cuando dudo de mí",
  "Por compartir gustos y también por descubrir cosas nuevas juntos",
  "Por inspirarme a mejorar como persona",
  "Por cómo me tratas aun cuando nadie nos observa",
  "Porque me haces sentir tuyo",
  "Por tener principios claros",
  "Por hacer que los días ordinarios se sientan especiales",
  "Por tu inteligencia y agudeza",
  "Porque tu existencia mejora la mía",
  "Por el esfuerzo que pones para hablarme cuando ya no quisieras hablar más",
  "Por secar mis lágrimas del corazón",
  "Por convertir planes simples en recuerdos para toda la vida",
  "Por hacerme ilusión por fechas, planes o metas futuras contigo",
  "Por disfrutar tanto de salir como de quedarnos en casa",
  "Por hacerme sentir importante sin tener que pedirlo",
  "Por poder ser 100% yo mismo contigo",
  "Por nuestras propias bromas internas que nadie más entendería",
  "Por creer en mí cuando yo no lo hago",
  "Por admitir cuando te equivocas",
  "Por darle un sentido especial a mi rutina",
  "Por tu capacidad de adaptarte a los cambios de la vida",
  "Por tus buenos días y tus buenas noches",
  "Por tu gran corazón",
  "Por tu sensibilidad",
  "Por cómo vives la vida",
  "Por la forma en que ríes",
  "Por las ganas que me da de imaginar lo que viene",
  "Por ser alguien a quien quiero tener cerca a lo largo de mi vida",
  "Por los malos entendidos que terminan en buenos entendidos",
  "Por tu honestidad",
  "Por los momentos que se volvieron inolvidables",
  "Por no perder tu esencia a pesar de todo",
  "Por ese primer beso que nunca olvidaré",
  "Por el viaje, paseos y tardes que ya se quedaron grabados",
  "Por cómo se ilumina la vida cuando me hablas",
  "Por hacerme sentir seguro contigo",
  "Por seguir creciendo y mejorando cada día",
  "Por hacer que quiera planear algo a largo plazo",
  "Por tu voz cuando me hablas con tanto amor",
  "Por la facilidad con la que fluye hablarte",
  "Por entenderme cuando ni yo me entiendo",
  "Por sentir que siempre hay algo nuevo que descubrir de ti",
  "Por respetarme",
];

// The real letter, shown at the end. Set texto to the poem (line breaks are
// kept). While texto is empty, a placeholder is shown.
export const poema = {
  titulo: "",
  texto: `Dani de mi vida,
Dani de mi corazón,
a tu lado no busco una huida,
a tu lado encuentro la razón.

A tu lado el mundo es perfecto,
y si piensas que esto es un calvario,
yo pienso todo lo contrario:
solo quiero acompañarte en el trayecto
y que así todo se sienta correcto.

Seremos tú y yo contra el mundo,
con este amor tan profundo.
Es así que llega nuestro primer mes juntos,
sin importar el ruido ni los asuntos,
solo con un "te amo" rotundo.`,
  firma: "— Tu Mango 🥭",
};
