# Public design system

Figtree 400, 600 and 800 are bundled from the existing Fontsource dependency. The provisional Senang Platform wordmark uses text. The original inline SVG associates categories with a conceptual stack. It is decorative and represents no connected accounts. Product marks use validated local files or generic initials. No screenshots purport to depict provider software.

The public entry points are resources/css/site.css and resources/js/site.js. Blade components live under resources/views/components/site. The layout, header, footer, card, mark, search, pager, questions, access, pricing, tutorial and arrow components share one vocabulary.

|Token or pattern|Use|
|---|---|
|Night #061535 and ink #0B1831|Hero, footer, headings|
|Blue #1654DB and cyan #51E6FF|Actions on light backgrounds and accents on navy|
|Copy #475569, mist #F4F8FF, line #DCE4F0|Body, section contrast and separators|
|16px radius, 16–24px gap, 44–78px sections|Cards and section rhythm|
|90% fluid container capped at 1280px|Four columns, then three at 1150, two at 1000 and one at 600|
|46px buttons and inputs, 3px focus outline|Form and keyboard affordances|

Mobile navigation collapses through JS at 1000px. Without JS the links remain visible. Details and summary provide native disclosures. Escape closes resources first and returns focus. Tutorials use an on-demand dialog and return focus to the initiating link. Both billing periods are available without JS. Reduced motion disables transitions. Labels use Laravel translations and repository English copy. Review longer translations and assistive technology before adding Bahasa Malaysia.
