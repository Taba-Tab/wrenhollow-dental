/** Renders the 1200x630 share image from the theme's own drawing and fonts. */
import { chromium } from '@playwright/test';
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { ROOT } from './site.mjs';

const theme = join( ROOT, 'theme/wrenhollow/assets' );
const encode = ( file, type ) => `data:${ type };base64,${ readFileSync( join( theme, file ) ).toString( 'base64' ) }`;

const browser = await chromium.launch( { channel: 'chrome' } );
const page = await browser.newPage( { viewport: { width: 1200, height: 630 }, reducedMotion: 'reduce' } );
await page.setContent( `<style>
	@font-face { font-family: Literata; font-weight: 200 900; src: url(${ encode( 'fonts/literata-variable.woff2', 'font/woff2' ) }); }
	body { margin: 0; height: 630px; background: #ddbba6; border-bottom: 0; color: #12363b; font-family: Literata; position: relative; overflow: hidden; }
	h1 { position: absolute; left: 72px; top: 150px; margin: 0; font-size: 66px; font-weight: 500; line-height: 1.08; letter-spacing: -.02em; }
	p { position: absolute; left: 72px; bottom: 0; line-height: 72px; margin: 0; font-size: 28px; color: #faf7f2; z-index: 1; }
	.floor { position: absolute; inset: auto 0 0; height: 72px; background: #12363b; }
	img { position: absolute; right: 48px; bottom: 72px; width: 560px; }
</style><h1>Nervous about<br>the dentist?<br>You set the pace.</h1><div class="floor"></div>
<p>Wrenhollow Dental Studio, San Diego</p><img src="${ encode( 'images/hero-window-chair.svg', 'image/svg+xml' ) }">` );
await page.evaluate( () => document.fonts.ready );
await page.waitForTimeout( 300 );
await page.screenshot( { path: join( theme, 'images/share.png' ) } );
await browser.close();
