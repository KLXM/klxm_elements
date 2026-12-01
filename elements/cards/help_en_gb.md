# Cards: Layout Builder

The **Cards** element creates a flexible card grid with image/video, text, badge, link and optional animations.

## 1. Tabs “Display”, “Section” and “Animation”

They apply to all cards of the element.

### Grid

- **Columns (Desktop / Tablet / Mobile)**: Controls how many cards are shown per row.
- **Gap between Cards**: `collapse` (no gap), `column-collapse` (no left/right gap), `small`, `medium`, `large`.
- **Equal height for all cards**: Useful when text lengths vary.

### Card Style

- **Card Color**: Global style for all cards.
- **Card Padding**: `small`, `default`, `large`.
- **Shadow**: Global shadow style.

### Section

- **Section Background**: Background color for the whole block.
- **Section Background (Image/Video)**: Optional background media for the block.
- **Section Padding**: Vertical/inner spacing for the whole section.
- **Container Width**: Limited or full width.

### Animations (UIkit)

- **Enable animations**: Enables animations globally.
- **Enable ScrollSpy**: Animation starts when cards enter the viewport.
- **Animation delay (ms)**: Delay between card animations.
- **Repeat animations**: Restart animation when cards become visible again.
- **Cascading delay**: Each following card starts with an additional delay.

## 2. Editing Cards

Create the cards in the **Cards** tab. Each card can be collapsed, moved and removed. Its fields are organised in tabs.

### Content

- **Title / Subtitle / Text**: Main card content.

## 3. Image / video

- **Image or Video**: Media file from the media pool.
- **Alt Text** and **Decorative Image**
- **Caption**
- **Aspect Ratio**
- **Lightbox**
- **Cover Mode**
- **Video Display** and **Video Controls**

Note: If full-card linking is enabled, the image should usually be marked as decorative.

## 4. Link

You can configure a link for each card:

- **Link Type**: No link, External URL or Internal page
- **External URL** or **Internal page** (depending on link type)
- **Link Text**
- **Button Style**
- **Button Alignment**
- **Link entire card**

## 5. Design

- **Layout**: media top, bottom, left, right or overlay.
- **Card Color**: empty = colour from **Display**.
- **Media width** and **Vertical Alignment** (only for media left/right)
- **Width Mobile / Tablet / Desktop**
- **Badge** + **Badge Color**
- **Shadow (override)**
- **Animation** of this card

## 6. Extras (optional)

If additional fields are provided in your installation via `CardsRepeaterExtra`, an extra **Extras** tab is shown per card.

- Typical content: project-specific additional options.

Recommendation:

- For teaser-like cards, **Link entire card** is often the best UX.
- For editorial flexibility, a classic button can be used instead.

## 7. Practical Recommendations

- Use consistent media formats and enable **Equal height for all cards** for calm, aligned layouts.
- With many cards, prefer small to medium gaps.
- Use animations sparingly and avoid excessive delays.
- On mobile devices, **1 column** is usually best.
