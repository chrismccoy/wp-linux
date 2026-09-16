module.exports = {
  content: [
    './*.php',
    './template-parts/**/*.php',
    './template-pages/**/*.php',
    './inc/**/*.php',
    './js/**/*.js',
  ],
  theme: {
    extend: {
      fontFamily: {
        mono: [
          'JetBrains Mono',
          'ui-monospace',
          'SFMono-Regular',
          'Menlo',
          'Consolas',
          'monospace',
        ],
      },
      colors: {
        term: {
          bg: '#0f1113',
          panel: '#181a1d',
          border: '#2a2e33',
          green: '#a3be8c',
          greenhover: '#b5d0a0',
          cyan: '#88c0d0',
          yellow: '#ebcb8b',
          dim: '#8a9199',
          red: '#cd7b83',
        },
      },
      fontSize: {
        '3xs': ['10px', { lineHeight: '1' }],
        '2xs': ['11px', { lineHeight: '1.45' }],
      },
      maxWidth: {
        content: '736px',
      },
      minHeight: {
        tap: '44px',
      },
    },
  },
  plugins: [],
};
