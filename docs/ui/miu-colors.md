# MIU Color Palette

Mount International University brand colors for UI components.

| Token         | Hex       | Usage                                      |
|---------------|-----------|--------------------------------------------|
| Primary       | `#1B2A4A` | Headers, nav, buttons, section backgrounds |
| Accent/Gold   | `#C8972B` | Highlights, badges, borders, CTAs          |
| White         | `#FFFFFF` | Card backgrounds, text on dark             |
| Light Gray    | `#F5F5F5` | Page background, table stripes             |
| Text Dark     | `#212121` | Body text                                  |
| Border        | `#DDDDDD` | Table borders, dividers                    |
| Success       | `#2E7D32` | Admitted status                            |
| Error         | `#C62828` | Rejected status                            |
| Warning       | `#F57F17` | Pending/review status                      |

## Usage Examples

### CSS Variables
```css
:root {
  --miu-primary: #1B2A4A;
  --miu-accent: #C8972B;
  --miu-white: #FFFFFF;
  --miu-light-gray: #F5F5F5;
  --miu-text: #212121;
}
```

### Tailwind Config
```js
colors: {
  'miu-primary': '#1B2A4A',
  'miu-accent':  '#C8972B',
}
```
