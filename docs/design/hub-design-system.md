# Workspace design system

The Hub uses the public Figtree face, focus treatment, buttons, image fallback, filters, pagination and pricing. The Hub stylesheet adds midnight navy #0B172B navigation, cyan branding, blue #1D56D6 actions and white surfaces on a pale gradient ending in #F8FAFC. Headings use #101828. Keep the setup illustration decorative and hidden from assistive technology.

Cards show the product name, category, short description, independent account warning and a named internal details link. Text and a current-page attribute communicate state alongside colour. Setup uses native labelled selects, a checkbox fieldset and explicit save. Resetting selections requires a save to persist.

Above 900 px a fixed, independently scrollable sidebar anchors the workspace. At smaller widths JavaScript enables a drawer with a close button, Tab containment and Escape focus return. Without JavaScript links remain in flow. At 650 px and below forms and cards stack. The native account disclosure works by keyboard. Avoid motion-dependent feedback. [Browser evidence](../testing/phase-04-screenshots/) covers synthetic content only.
