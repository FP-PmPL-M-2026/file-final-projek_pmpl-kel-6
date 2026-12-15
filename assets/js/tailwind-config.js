// Konfigurasi Tailwind CSS (Play CDN).
// Prefix "tw-" dipakai agar class Tailwind tidak bentrok dengan Bootstrap,
// dan preflight dimatikan supaya reset bawaan Bootstrap tetap berlaku.
tailwind.config = {
  prefix: 'tw-',
  corePlugins: { preflight: false },
  theme: {
    extend: {
      colors: {
        hutan: '#174333',
        gelap: '#102a22',
        lime: '#dff57a',
        kertas: '#f4f7f3',
        tinta: '#152a23',
        redup: '#5b6b65',
        garis: '#dde5e0'
      }
    }
  }
};
